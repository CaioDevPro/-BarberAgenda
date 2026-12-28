<?php

// Configuração padrão do MySQL no XAMPP.
$config = [
    'host' => '127.0.0.1',
    'porta' => 3306,
    'banco' => 'barberagenda',
    'usuario' => 'root',
    'senha' => '',
];

// Configurações pessoais, se necessárias, não devem ser publicadas no Git.
if (is_file(__DIR__ . '/local.php')) {
    $config = array_replace($config, require __DIR__ . '/local.php');
}

$conexao = new PDO(
    "mysql:host={$config['host']};port={$config['porta']};dbname={$config['banco']};charset=utf8mb4",
    $config['usuario'],
    $config['senha'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);
