<?php

$mensagem = '';
$nome = '';
$telefone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(is_string($_POST['nome'] ?? null) ? $_POST['nome'] : '');
    $telefone = preg_replace('/\D/', '', is_string($_POST['telefone'] ?? null) ? $_POST['telefone'] : '');
    $email = strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
    $confirmacao = is_string($_POST['confirmacao'] ?? null) ? $_POST['confirmacao'] : '';

    if (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
        $mensagem = 'Informe um nome válido.';
    } elseif (!preg_match('/^\d{10,11}$/', $telefone)) {
        $mensagem = 'Informe um telefone com DDD (10 ou 11 dígitos).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $mensagem = 'Informe um e-mail válido.';
    } elseif (strlen($senha) < 8 || strlen($senha) > 72 || str_contains($senha, "\0")) {
        $mensagem = 'A senha deve ter pelo menos 8 caracteres e no máximo 72 bytes.';
    } elseif ($senha !== $confirmacao) {
        $mensagem = 'As senhas não coincidem.';
    } else {
        try {
            require __DIR__ . '/../config/conexao.php';

            $sql = 'INSERT INTO usuarios (nome, telefone, email, senha_hash) VALUES (?, ?, ?, ?)';
            $comando = $conexao->prepare($sql);
            $comando->execute([$nome, $telefone, $email, password_hash($senha, PASSWORD_DEFAULT)]);

            $mensagem = 'Cliente cadastrado com sucesso!';
            $nome = $telefone = $email = '';
        } catch (PDOException $erro) {
            $mensagem = $erro->getCode() === '23000'
                ? 'Este e-mail já está cadastrado.'
                : 'Não foi possível realizar o cadastro. Verifique o banco de dados.';
        }
    }
}

function escapar($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberAgenda - Cadastro de clientes</title>
    <script src="cadastro.js" defer></script>
</head>
<body>
    <h1>BarberAgenda</h1>
    <h2>Cadastro de clientes</h2>

    <?php if ($mensagem !== ''): ?>
        <p role="status"><?= escapar($mensagem) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label for="nome">Nome completo:</label><br>
            <input type="text" id="nome" name="nome" required minlength="3" maxlength="100" value="<?= escapar($nome) ?>">
        </p>
        <p>
            <label for="telefone">Telefone com DDD:</label><br>
            <input type="tel" id="telefone" name="telefone" required maxlength="15" value="<?= escapar($telefone) ?>">
        </p>
        <p>
            <label for="email">E-mail:</label><br>
            <input type="email" id="email" name="email" required maxlength="190" value="<?= escapar($email) ?>">
        </p>
        <p>
            <label for="senha">Senha:</label><br>
            <input type="password" id="senha" name="senha" required minlength="8" maxlength="72" autocomplete="new-password">
        </p>
        <p>
            <label for="confirmacao">Confirmar senha:</label><br>
            <input type="password" id="confirmacao" name="confirmacao" required minlength="8" maxlength="72" autocomplete="new-password">
        </p>
        <button type="submit">Cadastrar</button>
    </form>
    <p><a href="login.php">Entrar</a></p>
</body>
</html>
