<?php
header('Content-Type: application/json; charset=utf-8');

$dados = json_decode(file_get_contents('php://input'), true);
$itens = $dados['itens'] ?? [];

if (empty($itens)) {
    echo json_encode(['erro' => 'Carrinho vazio']);
    exit;
}

$pdo = new PDO('mysql:host=localhost;dbname=pdv_db;charset=utf-8', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

try {
    $pdo->beginTransaction();

    $total = 0;
    foreach ($itens as $item) {
        $total += (float) $item['preco'] * (int) $item['qtd'];
    }

    $stmtVenda = $pdo->prepare('INSERT INTO vendas (total) VALUES (?)');
    $stmtVenda->execute([$total]);
    $vendaId = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare('INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
    $stmtEstoque = $pdo->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ? AND estoque >= ?');

    foreach ($itens as $item) {
        $qtd = (int) $item['qtd'];
        $prodId = (int) $item['id'];
        $preco = (float) $item['preco'];

        $stmtEstoque->execute([$qtd, $prodId, $qtd]);
        if ($stmtEstoque->rowCount() === 0) {
            throw new Exception('Estoque insuficiente para: ' . $item['nome']);
        }

        $stmtItem->execute([$vendaId, $prodId, $qtd, $preco]);
    }

    $pdo->commit();
    echo json_encode(['sucesso' => true, 'venda_id' => $vendaId, 'total' => $total]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['erro' => $e->getMessage()]);
}
