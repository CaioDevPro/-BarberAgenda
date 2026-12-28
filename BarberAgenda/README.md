# BarberAgenda — Primeiro incremento

Projeto da disciplina Núcleo Temático – NT-ADS, UNIVASF, para a Telles Barbearia.

## Funcionalidade implementada

Cadastro de clientes (RF01): formulário com nome, telefone, e-mail e senha, validação dos dados e gravação no banco MySQL. O e-mail é único e a senha é armazenada por meio de hash. A interface utiliza HTML básico sem estilização personalizada.

## Tecnologias

PHP, MySQL, HTML, JavaScript e Git.

## Executar com o XAMPP

1. Coloque a pasta `BarberAgenda` dentro de `C:\xampp\htdocs`.
2. Inicie o Apache e o MySQL no painel do XAMPP.
3. Acesse `http://localhost/phpmyadmin` e importe o arquivo `database/schema.sql` caso o banco ainda não exista.
4. Acesse `http://localhost/BarberAgenda/public/` e preencha o formulário.
5. No phpMyAdmin, confira o registro criado na tabela `usuarios` do banco `barberagenda`.

As configurações padrão são compatíveis com a instalação local do XAMPP. Se precisar usar outro banco ou credenciais, crie `config/local.php` retornando um array com as chaves correspondentes de `config/conexao.php`. Não publique credenciais pessoais.

## Próximos incrementos

Login, perfis de acesso, estilização das páginas, serviços, horários disponíveis e agenda de atendimentos serão desenvolvidos gradualmente. Esta primeira versão é destinada ao ambiente local de desenvolvimento.
