document.querySelectorAll('.show-password').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.textContent = visible ? 'Ocultar' : 'Mostrar';
        button.setAttribute('aria-pressed', String(visible));
    });
});

const telefone = document.getElementById('telefone');
telefone?.addEventListener('input', () => {
    const n = telefone.value.replace(/\D/g, '').slice(0, 11);
    telefone.value = n.length <= 2 ? n : `(${n.slice(0, 2)}) ${n.slice(2, n.length > 10 ? 7 : 6)}${n.length > (n.length > 10 ? 7 : 6) ? '-' + n.slice(n.length > 10 ? 7 : 6) : ''}`;
});

const senha = document.getElementById('senha');
const confirmacao = document.getElementById('confirmacao');
function validarConfirmacao() {
    if (confirmacao) confirmacao.setCustomValidity(confirmacao.value !== senha.value ? 'As senhas não coincidem.' : '');
}
confirmacao?.addEventListener('input', validarConfirmacao);
senha?.addEventListener('input', validarConfirmacao);
