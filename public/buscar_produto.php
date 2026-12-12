<?php
header('Content-Type: application/json; charset=utf-8');
//include_once('../banco_de_dados/conexao.php');


$pdo = new PDO('mysql:host=localhost;dbname=dbsgc;charset=utf8', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);


$codigo = trim($_GET['codigo'] ?? '');

if ($codigo === '') {
    echo json_encode(['erro' => 'Código vazio']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, codigo_barras, nome, preco, estoque 
                        FROM produtos WHERE codigo_barras = ? LIMIT 1');
$stmt->execute([$codigo]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    echo json_encode(['erro' => 'Produto não encontrado']);
    exit;
}

echo json_encode($produto);
