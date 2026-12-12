<?php
session_start();
require_once '../banco_de_dados/conexao.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$mensagem = '';

// 1. Adicionar produto ao carrinho
if (isset($_POST['adicionar'])) {
    $produto_id = (int)$_POST['produto_id'];
    $quantidade = (int)$_POST['quantidade'];

    if ($quantidade > 0) {
        // Busca dados atuais do produto usando Prepared Statement
        $stmt = mysqli_prepare($conn, "SELECT id, nome, preco, estoque FROM produtos WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $produto_id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $produto = mysqli_fetch_assoc($resultado);

        if ($produto) {
            $qtd_atual_carrinho = isset($_SESSION['carrinho'][$produto_id]) ? $_SESSION['carrinho'][$produto_id]['quantidade'] : 0;
            
            if (($qtd_atual_carrinho + $quantidade) <= $produto['estoque']) {
                if (isset($_SESSION['carrinho'][$produto_id])) {
                    $_SESSION['carrinho'][$produto_id]['quantidade'] += $quantidade;
                } else {
                    $_SESSION['carrinho'][$produto_id] = [
                        'nome' => $produto['nome'],
                        'preco' => $produto['preco'],
                        'quantidade' => $quantidade
                    ];
                }
            } else {
                $mensagem = "Estoque insuficiente para {$produto['nome']}. Disponível: {$produto['estoque']}.";
            }
        }
    }
}

// 2. Remover item do carrinho
if (isset($_GET['remover'])) {
    $id_remover = (int)$_GET['remover'];
    unset($_SESSION['carrinho'][$id_remover]);
    header("Location: vendas.php");
    exit;
}

// 3. Finalizar venda e gravar no banco
if (isset($_POST['finalizar']) && !empty($_SESSION['carrinho'])) {
    mysqli_begin_transaction($conn);

    try {
        $total_venda = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $total_venda += $item['preco'] * $item['quantidade'];
        }

        // Insere o cabeçalho da venda
        $stmt_venda = mysqli_prepare($conn, "INSERT INTO vendas (valor_total) VALUES (?)");
        mysqli_stmt_bind_param($stmt_venda, "d", $total_venda);
        mysqli_stmt_execute($stmt_venda);
        $venda_id = mysqli_insert_id($conn);

        // Prepara queries dos itens e atualização de estoque
        $stmt_item = mysqli_prepare($conn, "INSERT INTO itens_venda (venda_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
        $stmt_estoque = mysqli_prepare($conn, "UPDATE produtos SET estoque = estoque - ? WHERE id = ? AND estoque >= ?");

        foreach ($_SESSION['carrinho'] as $prod_id => $item) {
            // Grava item
            mysqli_stmt_bind_param($stmt_item, "iiid", $venda_id, $prod_id, $item['quantidade'], $item['preco']);
            mysqli_stmt_execute($stmt_item);

            // Baixa estoque
            mysqli_stmt_bind_param($stmt_estoque, "iii", $item['quantidade'], $prod_id, $item['quantidade']);
            mysqli_stmt_execute($stmt_estoque);

            if (mysqli_stmt_affected_rows($stmt_estoque) === 0) {
                throw new Exception("Estoque insuficiente durante o fechamento para o produto: " . $item['nome']);
            }
        }

        // Confirma tudo no banco
        mysqli_commit($conn);
        $_SESSION['carrinho'] = [];
        $mensagem = "Venda #$venda_id finalizada com sucesso!";

    } catch (Exception $e) {
        // Desfaz alterações se algo falhar
        mysqli_rollback($conn);
        $mensagem = "Erro ao finalizar venda: " . $e->getMessage();
    }
}

// Busca produtos disponíveis para preencher o select
$res_produtos = mysqli_query($conn, "SELECT id, nome, preco, estoque FROM produtos WHERE estoque > 0 ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tela de Vendas (MySQLi)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .alerta { padding: 10px; background: #e0f7fa; border-left: 4px solid #00838f; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #333; color: #fff; }
        .form-grupo { display: flex; gap: 10px; margin-bottom: 20px; }
        select, input[type="number"] { padding: 8px; }
        button { padding: 8px 15px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 3px; }
        button.btn-finalizar { background: #007bff; font-size: 16px; margin-top: 15px; width: 100%; }
        .btn-remover { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Frente de Caixa / Vendas</h2>

    <?php if ($mensagem): ?>
        <div class="alerta"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <!-- Formulário de Adição de Produto -->
    <form method="POST" class="form-grupo">
        <select name="produto_id" required style="flex: 2;">
            <option value="">Selecione um produto...</option>
            <?php while ($prod = mysqli_fetch_assoc($res_produtos)): ?>
                <option value="<?= $prod['id'] ?>">
                    <?= htmlspecialchars($prod['nome']) ?> - R$ <?= number_format($prod['preco'], 2, ',', '.') ?> (Estoque: <?= $prod['estoque'] ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="quantidade" value="1" min="1" required style="width: 80px;">
        <button type="submit" name="adicionar">Adicionar Item</button>
    </form>

    <!-- Tabela do Carrinho -->
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Preço Unit.</th>
                <th>Qtd</th>
                <th>Subtotal</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_geral = 0;
            if (!empty($_SESSION['carrinho'])): 
                foreach ($_SESSION['carrinho'] as $id => $item): 
                    $subtotal = $item['preco'] * $item['quantidade'];
                    $total_geral += $subtotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['nome']) ?></td>
                    <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                    <td><?= $item['quantidade'] ?></td>
                    <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                    <td><a href="?remover=<?= $id ?>" class="btn-remover">Remover</a></td>
                </tr>
            <?php 
                endforeach; 
            else: 
            ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Nenhum item adicionado à venda.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" style="text-align: right;">TOTAL DA VENDA:</th>
                <th colspan="2">R$ <?= number_format($total_geral, 2, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <!-- Botão Finalizar -->
    <?php if (!empty($_SESSION['carrinho'])): ?>
        <form method="POST">
            <button type="submit" name="finalizar" class="btn-finalizar">Finalizar Venda</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
