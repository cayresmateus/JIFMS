// Entry point for JIFMS frontend scripts (vanilla JS, progressive enhancement).

/**
 * Alternância de visibilidade de senha: <button data-toggle-senha aria-controls="id-do-input">.
 */
function iniciarToggleSenha() {
    document.querySelectorAll('[data-toggle-senha]').forEach((botao) => {
        const campo = document.getElementById(botao.getAttribute('aria-controls'));

        if (!campo) {
            return;
        }

        botao.addEventListener('click', () => {
            const mostrar = campo.type === 'password';

            campo.type = mostrar ? 'text' : 'password';
            botao.setAttribute('aria-pressed', String(mostrar));
            botao.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');

            const rotulo = botao.querySelector('[data-toggle-senha-rotulo]');

            if (rotulo) {
                rotulo.textContent = mostrar ? 'Ocultar' : 'Mostrar';
            }

            botao.querySelector('[data-icone-mostrar]')?.classList.toggle('hidden', mostrar);
            botao.querySelector('[data-icone-ocultar]')?.classList.toggle('hidden', !mostrar);
        });
    });
}

/**
 * Diálogos nativos e gaveta móvel.
 * Gatilho: [data-abrir-dialogo="id"]; fechar: [data-fechar-dialogo] dentro do <dialog>.
 * Light dismiss usa closedby="any"; há fallback por clique no backdrop quando não suportado.
 */
function iniciarDialogos() {
    const suportaClosedBy = 'closedBy' in HTMLDialogElement.prototype;

    document.querySelectorAll('[data-abrir-dialogo]').forEach((gatilho) => {
        const dialogo = document.getElementById(gatilho.dataset.abrirDialogo);

        if (!dialogo) {
            return;
        }

        gatilho.addEventListener('click', () => {
            if (!dialogo.open) {
                dialogo.showModal();
            }

            gatilho.setAttribute('aria-expanded', 'true');
        });

        dialogo.addEventListener('close', () => {
            gatilho.setAttribute('aria-expanded', 'false');
        });
    });

    document.querySelectorAll('dialog').forEach((dialogo) => {
        dialogo.querySelectorAll('[data-fechar-dialogo]').forEach((botao) => {
            botao.addEventListener('click', () => dialogo.close());
        });

        if (suportaClosedBy || dialogo.getAttribute('closedby') !== 'any') {
            return;
        }

        dialogo.addEventListener('click', (evento) => {
            if (evento.target !== dialogo) {
                return;
            }

            const area = dialogo.getBoundingClientRect();
            const dentro = area.top <= evento.clientY
                && evento.clientY <= area.top + area.height
                && area.left <= evento.clientX
                && evento.clientX <= area.left + area.width;

            if (!dentro) {
                dialogo.close();
            }
        });
    });

    // A gaveta móvel não faz sentido em telas largas: fecha ao atingir o breakpoint desktop.
    const desktop = window.matchMedia('(min-width: 1024px)');

    desktop.addEventListener('change', (evento) => {
        if (evento.matches) {
            document.querySelectorAll('dialog.jifms-drawer[open]').forEach((gaveta) => gaveta.close());
        }
    });
}

/**
 * Envio automático do seletor de edição: <select data-auto-submit>.
 */
function iniciarEnvioAutomatico() {
    document.querySelectorAll('select[data-auto-submit]').forEach((campo) => {
        campo.addEventListener('change', () => campo.form?.requestSubmit());
    });
}

/**
 * Notificações temporárias: fechamento manual e auto-dismiss pausado durante foco/hover.
 */
function iniciarToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        let timerId = null;

        const agendarRemocao = () => {
            window.clearTimeout(timerId);
            timerId = window.setTimeout(() => {
                if (!toast.contains(document.activeElement)) {
                    toast.remove();
                }
            }, 4000);
        };

        const pausarRemocao = () => window.clearTimeout(timerId);

        toast.querySelector('[data-fechar-toast]')?.addEventListener('click', () => {
            pausarRemocao();
            toast.remove();
        });

        toast.addEventListener('focusin', pausarRemocao);
        toast.addEventListener('focusout', agendarRemocao);
        toast.addEventListener('mouseenter', pausarRemocao);
        toast.addEventListener('mouseleave', agendarRemocao);

        agendarRemocao();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    iniciarToggleSenha();
    iniciarDialogos();
    iniciarEnvioAutomatico();
    iniciarToasts();
});
