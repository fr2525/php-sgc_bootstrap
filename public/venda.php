<?php
session_start();
require '../banco_de_dados/conexao_pdo.php';

$_SESSION['carrinho'] = $_SESSION['carrinho'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'adicionar') {
    $produtoId = (int) ($_POST['produto_id'] ?? 0);
    $qtd = max(1, (int) ($_POST['quantidade'] ?? 1));

    $stmt = $pdo->prepare("SELECT id, descricao, prevenda1, estatual FROM tb_produtos WHERE id = ?");
    $stmt->execute([$produtoId]);
    $prod = $stmt->fetch();

    if ($prod && $prod['estatual'] >= $qtd) {
        $atual = $_SESSION['carrinho'][$produtoId]['qtd'] ?? 0;
        if ($atual + $qtd <= $prod['estatual']) {
            $_SESSION['carrinho'][$produtoId] = [
                'id' => $prod['id'],
                'nome' => $prod['descricao'],
                'preco' => (float) $prod['prevenda1'],
                'qtd' => $atual + $qtd
            ];
        }
    }
    header("Location: venda.php");
    exit;
}

$produtos = $pdo->query("SELECT id, descricao, prevenda1, estatual FROM tb_produtos WHERE estatual > 0 ORDER BY descricao")->fetchAll();
$total = 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tela de Vendas</title>
</head>
<body>
    <h1>Nova Venda</h1>

    <form method="POST">
        <input type="hidden" name="acao" value="adicionar">
        <label>Produto:</label>
        <select name="produto_id" required>
            <?php foreach ($produtos as $p): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['descricao']) ?> - R$ <?= number_format($p['prevenda1'], 2, ',', '.') ?> (Est: <?= $p['estatual'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Qtd:</label>
        <input type="number" name="quantidade" value="1" min="1" required>
        <button type="submit">Incluir</button>
    </form>

    <table border="1" cellpadding="6" style="margin-top: 16px;">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Unitário</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['carrinho'] as $item): ?>
                <?php $sub = $item['preco'] * $item['qtd']; $total += $sub; ?>
                <tr>
                    <td><?= htmlspecialchars($item['nome']) ?></td>
                    <td><?= $item['qtd'] ?></td>
                    <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format($sub, 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Total: R$ <?= number_format($total, 2, ',', '.') ?></h2>

    <?php if (!empty($_SESSION['carrinho'])): ?>
        <form method="POST" action="finalizar_venda.php">
            <button type="submit">Finalizar Venda</button>
        </form>
    <?php endif; ?>
</body>
</html>
