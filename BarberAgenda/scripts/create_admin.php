<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';
if (PHP_SAPI !== 'cli') exit(1);
if ($argc !== 4) {
    fwrite(STDERR, "Uso: php scripts/create_admin.php \"Nome\" \"email@exemplo.com\" \"87999999999\"\n");
    exit(1);
}
[$script, $nome, $email, $telefone] = $argv;
$email = strtolower(trim($email));
$telefone = preg_replace('/\D/', '', $telefone);
if (mb_strlen(trim($nome)) < 3 || mb_strlen(trim($nome)) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || !preg_match('/^\d{10,11}$/', $telefone)) {
    fwrite(STDERR, "Dados inválidos.\n"); exit(1);
}
fwrite(STDOUT, "Senha do administrador (8 a 72 caracteres; digitação visível neste terminal): ");
$senha = rtrim((string)fgets(STDIN), "\r\n");
if (strlen($senha) < 8 || strlen($senha) > 72 || str_contains($senha, "\0")) {
    fwrite(STDERR, "Senha inválida.\n"); exit(1);
}
try {
    $stmt = db()->prepare('INSERT INTO usuarios (nome, telefone, email, senha_hash, perfil) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([trim($nome), $telefone, $email, password_hash($senha, PASSWORD_DEFAULT), 'administrador']);
    echo "Administrador cadastrado com sucesso.\n";
} catch (PDOException $ex) {
    fwrite(STDERR, "Não foi possível cadastrar (verifique os dados e a conexão).\n"); exit(1);
}
