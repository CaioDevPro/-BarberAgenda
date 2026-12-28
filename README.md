# BarberAgenda — Atividade 2

Sistema web de agendamento para a Telles Barbearia. Projeto da disciplina Núcleo Temático – NT-ADS, UNIVASF.

## Funcionalidades

- Cadastro de clientes com nome, telefone, e-mail único e senha armazenada como hash no MySQL.
- Login com o e-mail e a senha do cadastro. Após a autenticação, o cliente vê seu nome na área reservada.
- Logout pelo botão **Sair**. Para voltar à área reservada, é necessário entrar novamente.

## Executar no XAMPP

1. Coloque o projeto em `C:\xampp\htdocs\BarberAgenda` e inicie o Apache e o MySQL.
2. Se o banco ainda não existir, importe `database/schema.sql` no phpMyAdmin.
3. Abra [o cadastro](http://localhost/BarberAgenda/public/) ou [a tela de login](http://localhost/BarberAgenda/public/login.php).

Se precisar mudar a conexão, crie `config/local.php` com as chaves do arquivo `config/conexao.php`. Mantenha as credenciais pessoais fora do Git.

## Testes executados

As verificações foram executadas com requisições HTTP ao Apache do XAMPP, usando o banco MySQL do projeto. A conta temporária foi removida ao final.

| Caso | Resultado observado |
| --- | --- |
| Abrir cadastro e login | As duas páginas carregaram e os links entre elas estavam disponíveis. |
| Cadastrar com dados válidos | O cadastro foi realizado. |
| Enviar confirmação diferente ou e-mail duplicado | O cadastro exibiu a mensagem correspondente em cada caso. |
| Abrir a área do cliente sem sessão | Redirecionou para o login. |
| Entrar com e-mail inválido e senha vazia | A tela pediu um e-mail válido e a senha. |
| Entrar com senha errada ou e-mail inexistente | A tela exibiu a mesma mensagem para ambos os casos. |
| Entrar com o e-mail cadastrado em maiúsculas e a senha correta | A sessão foi renovada e a área do cliente exibiu o nome cadastrado. O HTML do nome foi escapado e a resposta desabilitou o cache. |
| Enviar login sem token ou logout com token inválido | Os dois envios foram rejeitados. |
| Sair e tentar acessar a área com o cookie anterior | O logout encerrou a sessão, expirou o cookie e o acesso com o cookie anterior foi bloqueado. |

## Dificuldades e pendências

O Git local do XAMPP tinha um histórico diferente do GitHub. A atualização do repositório parte da versão de cadastro publicada no GitHub.

A implementação do login e do logout e a execução do roteiro de testes foram realizadas com auxílio do Codex.

As contribuições individuais dos integrantes ainda precisam ser confirmadas pelo grupo para o relatório oficial.
