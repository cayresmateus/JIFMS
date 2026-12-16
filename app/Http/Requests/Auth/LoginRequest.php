<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public const MAX_TENTATIVAS = 5;

    public const SEGUNDOS_BLOQUEIO = 60;

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => Str::lower(trim((string) $this->input('email'))),
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Informe o e-mail institucional.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'Informe a senha.',
        ];
    }

    /**
     * Autentica apenas contas ativas. Falhas comuns (senha incorreta, e-mail inexistente ou
     * conta inativa) retornam a mesma mensagem para não expor a existência da conta.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->garantirSemBloqueio();

        $credenciais = [
            'email' => $this->string('email')->toString(),
            'password' => $this->string('password')->toString(),
            'ativo' => true,
        ];

        if (! Auth::attempt($credenciais, $this->boolean('remember'))) {
            RateLimiter::hit($this->chaveDeLimite(), self::SEGUNDOS_BLOQUEIO);

            throw ValidationException::withMessages([
                'email' => 'Credenciais inválidas ou conta sem permissão de acesso.',
            ]);
        }

        RateLimiter::clear($this->chaveDeLimite());
    }

    /**
     * @throws ValidationException
     */
    private function garantirSemBloqueio(): void
    {
        if (! RateLimiter::tooManyAttempts($this->chaveDeLimite(), self::MAX_TENTATIVAS)) {
            return;
        }

        event(new Lockout($this));

        $segundos = max(1, RateLimiter::availableIn($this->chaveDeLimite()));

        throw ValidationException::withMessages([
            'email' => 'Muitas tentativas de acesso. Aguarde '.$segundos.' '.($segundos === 1 ? 'segundo' : 'segundos').' para tentar novamente.',
        ]);
    }

    private function chaveDeLimite(): string
    {
        return Str::transliterate(Str::lower($this->string('email')->toString()).'|'.$this->ip());
    }
}
