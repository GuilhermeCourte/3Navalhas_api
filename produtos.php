<?php
require 'db_connection.php';

$stmt = $conn->prepare("SELECT * FROM produtos WHERE PRODUTO_ATIVO = 1");
$stmt->execute();

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($produtos);
?>