<?php

require __DIR__ . '/../config/sessao.php';

if (!isset($_SESSION['cliente_id'])) {
    header('Location: login.php', true, 303);
    exit;
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (tokenValido()) {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
        session_destroy();

        header('Location: login.php', true, 303);
        exit;
    }

    http_response_code(403);
    $mensagem = 'Recarregue a página e tente novamente.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberAgenda - Área do cliente</title>
</head>
<body>
    <h1>BarberAgenda</h1>
    <h2>Área do cliente</h2>
    <p>Olá, <?= htmlspecialchars($_SESSION['cliente_nome'], ENT_QUOTES, 'UTF-8') ?>!</p>

    <?php if ($mensagem !== ''): ?>
        <p role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <button type="submit">Sair</button>
    </form>
</body>
</html>
