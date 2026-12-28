<?php

require __DIR__ . '/../config/sessao.php';

if (isset($_SESSION['cliente_id'])) {
    header('Location: painel.php', true, 303);
    exit;
}

$_SESSION['token'] ??= bin2hex(random_bytes(32));
$mensagem = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    if (!tokenValido()) {
        http_response_code(403);
        $mensagem = 'Recarregue a página e tente novamente.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || $senha === '') {
        $mensagem = 'Informe um e-mail válido e a senha.';
    } else {
        try {
            require __DIR__ . '/../config/conexao.php';

            $sql = 'SELECT id, nome, senha_hash FROM usuarios WHERE email = ?';
            $comando = $conexao->prepare($sql);
            $comando->execute([$email]);
            $cliente = $comando->fetch(PDO::FETCH_ASSOC);

            if ($cliente && strlen($senha) <= 72 && !str_contains($senha, "\0")
                && password_verify($senha, $cliente['senha_hash'])) {
                session_regenerate_id(true);
                $_SESSION = [
                    'cliente_id' => $cliente['id'],
                    'cliente_nome' => $cliente['nome'],
                    'token' => bin2hex(random_bytes(32)),
                ];

                header('Location: painel.php', true, 303);
                exit;
            }

            $mensagem = 'E-mail ou senha incorretos.';
        } catch (PDOException $erro) {
            $mensagem = 'Não foi possível entrar. Verifique a conexão com o banco de dados.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberAgenda - Login</title>
</head>
<body>
    <h1>BarberAgenda</h1>
    <h2>Login de clientes</h2>

    <?php if ($mensagem !== ''): ?>
        <p role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <p>
            <label for="email">E-mail:</label><br>
            <input type="email" id="email" name="email" required maxlength="190" autocomplete="username"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="senha">Senha:</label><br>
            <input type="password" id="senha" name="senha" required maxlength="72" autocomplete="current-password">
        </p>
        <button type="submit">Entrar</button>
    </form>
    <p><a href="index.php">Cadastrar cliente</a></p>
</body>
</html>
