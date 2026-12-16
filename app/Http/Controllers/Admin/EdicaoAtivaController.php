<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Support\EdicaoAtivaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EdicaoAtivaController extends Controller
{
    public function update(Request $request, EdicaoAtivaService $edicoes): RedirectResponse
    {
        $dados = $request->validate(
            ['evento_id' => ['required', 'integer', 'exists:eventos,id']],
            [
                'evento_id.required' => 'Selecione uma edição.',
                'evento_id.integer' => 'Edição inválida.',
                'evento_id.exists' => 'A edição selecionada não existe.',
            ],
        );

        $evento = Evento::query()->findOrFail($dados['evento_id']);

        Gate::authorize('view', $evento);

        $edicoes->definirEdicaoAtiva($evento);

        return redirect()
            ->route('admin.painel')
            ->with('toast', ['tipo' => 'sucesso', 'mensagem' => 'Edição ativa alterada para '.$evento->nome.'.']);
    }
}
