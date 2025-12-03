<?php
header("Content-Type: application/json; charset=UTF-8");

$servername = "www.thyagoquintas.com.br";
$username = "engenharia_58";
$password = "capivara";
$dbname = "engenharia_58";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $e->getMessage()]);
    exit();
}
?>