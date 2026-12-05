<?php
$host    = getenv('DB_HOST') ?: 'db';
$usuario = getenv('DB_USER') ?: 'root';
$senha   = getenv('DB_PASS') ?: 'root';
$banco   = getenv('DB_NAME') ?: 'db_estoque_ti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Falha na conexão com o banco de dados: " . $e->getMessage());
}
?>