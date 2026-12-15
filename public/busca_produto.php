<?php
header('Content-Type: application/json; charset=utf-8');

$mysqli = new mysqli("localhost", "root", "", "seu_banco");
if ($mysqli->connect_error) {
    echo json_encode(["erro" => "Falha na conexão"]);
    exit;
}

$termo = $_GET['termo'] ?? '';

if (empty($termo)) {
    echo json_encode([]);
    exit;
}

// Busca por código de barras exato ou parte do nome
$sql = "SELECT id, codigo_barras, nome, preco, estoque 
        FROM produtos 
        WHERE codigo_barras = ? OR nome LIKE ? 
        LIMIT 10";

$stmt = $mysqli->prepare($sql);
$likeTermo = "%{$termo}%";
$stmt->bind_param("ss", $termo, $likeTermo);
$stmt->execute();
$resultado = $stmt->get_result();

$produtos = [];
while ($row = $resultado->fetch_assoc()) {
    $produtos[] = $row;
}

echo json_encode($produtos);
$stmt->close();
$mysqli->close();
