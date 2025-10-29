 <?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['PRODUTO_ID'];

    $stmt = $conn->prepare("DELETE FROM produtos WHERE PRODUTO_ID = :id");
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Produto deletado com sucesso!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Erro ao deletar produto."]);
    }
}
?>