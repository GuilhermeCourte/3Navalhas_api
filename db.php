<?php
$host = 'localhost';
$db_name = '3navalhas_db';
$username = 'root';
$password = '';

header("Content-Type: application/json");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Falha na conexão com o banco de dados.']);
    exit();
}