<?php
session_start();
require '../banco_de_dados/conexao_pdo.php';

if (empty($_SESSION['carrinho'])) {
    header("Location: venda.php");
    exit;
}

try {
    $pdo->beginTransaction();

    $total = 0;
    foreach ($_SESSION['carrinho'] as $item) {
        $total += $item['preco'] * $item['qtd'];
    }

    $stmtVenda = $pdo->prepare("INSERT INTO tb_vendas (valortotal) VALUES (?)");
    $stmtVenda->execute([$total]);
    $vendaId = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare(
        "INSERT INTO tb_itemvenda (id_venda, codprod, qtdeA, precounit) VALUES (?, ?, ?, ?)"
    );
    $stmtEstoque = $pdo->prepare(
        "UPDATE tb_produtos SET estatual = estatual - ? WHERE id = ? AND estatual >= ?"
    );

    foreach ($_SESSION['carrinho'] as $item) {
        $stmtEstoque->execute([$item['qtd'], $item['id'], $item['qtd']]);
        if ($stmtEstoque->rowCount() === 0) {
            throw new Exception("Estoque insuficiente para: " . $item['nome']);
        }
        $stmtItem->execute([$vendaId, $item['id'], $item['qtd'], $item['preco']]);
    }

    $pdo->commit();
    $_SESSION['carrinho'] = [];
    echo "Venda #{$vendaId} concluída com sucesso!";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Erro ao finalizar venda: " . htmlspecialchars($e->getMessage());
}
