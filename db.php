<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "cad_prod";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function buscarProduto($conn, $valor) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM produtos WHERE nome LIKE ?");
    $valor = "%$valor%";
    $stmt->bind_param("s", $valor);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>