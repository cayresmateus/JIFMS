<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContextoAutorizacao;
use App\Support\EdicaoAtivaService;
use App\Support\PainelResumoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PainelController extends Controller
{
    public function __invoke(
        Request $request,
        EdicaoAtivaService $edicoes,
        ContextoAutorizacao $contexto,
        PainelResumoService $resumo,
    ): View {
        $usuario = $request->user();
        $edicoesAcessiveis = $edicoes->eventosAcessiveis($usuario);
        $edicaoAtiva = $edicoes->resolverEdicaoAtiva($usuario, $edicoesAcessiveis);

        return view('admin.painel', [
            'edicaoAtiva' => $edicaoAtiva,
            'edicoesAcessiveis' => $edicoesAcessiveis,
            'indicadores' => $edicaoAtiva !== null ? $resumo->indicadores($usuario, $edicaoAtiva) : [],
            'delegacaoDoChefe' => $edicaoAtiva !== null ? $contexto->delegacaoAtivaComoChefe($usuario, $edicaoAtiva->id) : null,
            'semPessoaVinculada' => $usuario->pessoa_id === null && ! $contexto->ehAdministrador($usuario),
        ]);
    }
}
