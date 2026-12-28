const senha = document.getElementById('senha');
const confirmacao = document.getElementById('confirmacao');

function validarSenha() {
    confirmacao.setCustomValidity(
        senha.value === confirmacao.value ? '' : 'As senhas não coincidem.'
    );
}

senha.addEventListener('input', validarSenha);
confirmacao.addEventListener('input', validarSenha);
