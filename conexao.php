<?php

$host = '127.0.0.1';
$porta = 3306;
$banco = 'margem_papelaria';
$usuario = 'root';
$senha = '';

$pdo = new PDO(
    "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
    $usuario,
    $senha,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_FOUND_ROWS => true,
    ]
);
