import assert from 'node:assert/strict';

const base = process.env.BA_TEST_URL || 'http://127.0.0.1:8000/index.php';
let cookie = '';
let csrf = '';
async function request(page, data) {
    const headers = cookie ? { Cookie: cookie } : {};
    const options = { headers, redirect: 'manual' };
    if (data) {
        options.method = 'POST';
        options.body = new URLSearchParams({ ...data, csrf });
    }
    const response = await fetch(`${base}?pagina=${page}`, options);
    const setCookie = response.headers.get('set-cookie');
    if (setCookie) cookie = setCookie.split(';')[0];
    const body = await response.text();
    const token = body.match(/name="csrf" value="([^\"]+)"/);
    if (token) csrf = token[1];
    return { status: response.status, location: response.headers.get('location'), body };
}
function check(condition, description) { assert.ok(condition, description); console.log('OK - ' + description); }

const email = `teste.${Date.now()}@example.com`;
const senha = 'BarberTeste2026!';
let response = await request('painel');
check(response.status === 303 && response.location.includes('login'), 'Painel bloqueado sem sessão');
response = await request('cadastro');
check(response.status === 200 && csrf.length > 0, 'Formulário de cadastro disponível');
let cadastro = { acao: 'cadastro', nome: 'Cliente de Teste', telefone: '87999999999', email, senha, confirmacao: senha };
response = await request('cadastro', { ...cadastro, confirmacao: 'senha-diferente' });
check(response.body.includes('não coincidem'), 'Validação de confirmação de senha');
response = await request('cadastro', cadastro);
check(response.status === 303 && response.location.includes('login'), 'Cadastro gravado e redirecionamento');
response = await request('login');
check(response.body.includes('Cadastro concluído'), 'Confirmação do cadastro');
await request('cadastro');
response = await request('cadastro', cadastro);
check(response.body.includes('Já existe uma conta'), 'Bloqueio de e-mail duplicado');
response = await request('login', { acao: 'login', email, senha: 'incorreta' });
check(response.body.includes('E-mail ou senha incorretos'), 'Rejeição de credenciais incorretas');
response = await request('login', { acao: 'login', email, senha });
check(response.status === 303 && response.location.includes('painel'), 'Autenticação válida');
response = await request('painel');
check(response.body.includes('Cliente de Teste') && response.body.includes('Seus agendamentos'), 'Painel exclusivo do cliente autenticado');
response = await request('painel', { acao: 'sair' });
check(response.status === 303 && response.location.includes('login'), 'Logout');
response = await request('painel');
check(response.status === 303, 'Sessão encerrada');

if (process.env.BA_TEST_ADMIN_EMAIL && process.env.BA_TEST_ADMIN_PASSWORD) {
    await request('login');
    response = await request('login', { acao: 'login', email: process.env.BA_TEST_ADMIN_EMAIL, senha: process.env.BA_TEST_ADMIN_PASSWORD });
    check(response.status === 303, 'Autenticação de administrador');
    response = await request('painel');
    check(response.body.includes('Gestão da barbearia') && response.body.includes('Administrador'), 'Painel de administrador');
    await request('painel', { acao: 'sair' });
}
console.log('Todos os testes executados passaram.');
