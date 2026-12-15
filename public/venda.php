<?php
session_start();
require_once '../banco_de_dados/conexao.php';

// Inicializa o carrinho na sessão se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$mensagem = "";

// 1. ADICIONAR PRODUTO POR CÓDIGO DE BARRAS
if (isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {
    $codigo_barras = trim($_POST['codigo_barras']);
    $qtd = max(1, (int) $_POST['quantidade']);

    $stmt = mysqli_prepare($conn, "SELECT id, codigo_barras, nome, preco, estoque FROM produtos WHERE codigo_barras = ?");
    mysqli_stmt_bind_param($stmt, "s", $codigo_barras);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($produto = mysqli_fetch_assoc($resultado)) {
        $id = $produto['id'];
        $qtd_atual_carrinho = isset($_SESSION['carrinho'][$id]) ? $_SESSION['carrinho'][$id]['quantidade'] : 0;

        if (($qtd_atual_carrinho + $qtd) <= $produto['estoque']) {
            if (isset($_SESSION['carrinho'][$id])) {
                $_SESSION['carrinho'][$id]['quantidade'] += $qtd;
            } else {
                $_SESSION['carrinho'][$id] = [
                    'id' => $produto['id'],
                    'codigo_barras' => $produto['codigo_barras'],
                    'nome' => $produto['nome'],
                    'preco' => (float) $produto['preco'],
                    'quantidade' => $qtd
                ];
            }
        } else {
            $mensagem = "Estoque insuficiente! Disponível: " . $produto['estoque'];
        }
    } else {
        $mensagem = "Produto com código '$codigo_barras' não encontrado.";
    }
    mysqli_stmt_close($stmt);
}

// 2. CANCELAR ITEM DO CARRINHO
if (isset($_GET['cancelar_item'])) {
    $id_cancelar = (int) $_GET['cancelar_item'];
    if (isset($_SESSION['carrinho'][$id_cancelar])) {
        unset($_SESSION['carrinho'][$id_cancelar]);
        $mensagem = "Item removido da venda.";
    }
}

// 3. CANCELAR TODA A VENDA ATUAL
if (isset($_GET['limpar_venda'])) {
    $_SESSION['carrinho'] = [];
    header("Location: pdv.php");
    exit;
}

// 4. FINALIZAR VENDA
if (isset($_POST['acao']) && $_POST['acao'] === 'finalizar') {
    if (empty($_SESSION['carrinho'])) {
        $mensagem = "Adicione pelo menos um produto antes de finalizar.";
    } else {
        $cliente_id = (int) $_POST['cliente_id'];
        $forma_pagamento = $_POST['forma_pagamento'];
        $desconto = (float) str_replace(',', '.', $_POST['desconto']);

        $subtotal = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $subtotal += $item['preco'] * $item['quantidade'];
        }

        $total = max(0, $subtotal - $desconto);

        // Inicia transação para garantir integridade entre venda, itens e estoque
        mysqli_begin_transaction($conn);

        try {
            // Grava cabeçalho da venda
            $stmt_venda = mysqli_prepare($conn, "INSERT INTO vendas (cliente_id, forma_pagamento, subtotal, desconto, total) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt_venda, "isddd", $cliente_id, $forma_pagamento, $subtotal, $desconto, $total);
            mysqli_stmt_execute($stmt_venda);
            $venda_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt_venda);

            // Prepara queries dos itens e atualização de estoque
            $stmt_item = mysqli_prepare($conn, "INSERT INTO venda_itens (venda_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            $stmt_estoque = mysqli_prepare($conn, "UPDATE produtos SET estoque = estoque - ? WHERE id = ? AND estoque >= ?");

            foreach ($_SESSION['carrinho'] as $item) {
                mysqli_stmt_bind_param($stmt_item, "iiid", $venda_id, $item['id'], $item['quantidade'], $item['preco']);
                mysqli_stmt_execute($stmt_item);

                mysqli_stmt_bind_param($stmt_estoque, "iii", $item['quantidade'], $item['id'], $item['quantidade']);
                mysqli_stmt_execute($stmt_estoque);

                if (mysqli_stmt_affected_rows($stmt_estoque) === 0) {
                    throw new Exception("Estoque insuficiente para o produto: " . $item['nome']);
                }
            }

            mysqli_stmt_close($stmt_item);
            mysqli_stmt_close($stmt_estoque);

            mysqli_commit($conn);
            $_SESSION['carrinho'] = [];
            $mensagem = "Venda #$venda_id concluída com sucesso!";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $mensagem = "Erro ao gravar venda: " . $e->getMessage();
        }
    }
}

// Busca clientes para o select
$str_sql = "SELECT id, nome FROM tb_clientes ORDER BY nome ASC";
$clientes_res = $link->query($str_sql);
// $clientes_res = mysqli_query($conn, "SELECT id, nome FROM clientes ORDER BY nome ASC");

// Calcula subtotal atual
$subtotal_geral = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $subtotal_geral += $item['preco'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>PDV - Frente de Caixa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .grid {
            display: flex;
            gap: 20px;
        }

        .col-esquerda {
            flex: 2;
        }

        .col-direita {
            flex: 1;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        input,
        select,
        button {
            padding: 10px;
            margin-top: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #343a40;
            color: #fff;
        }

        .btn-add {
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-finalizar {
            background: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 15px;
        }

        .btn-cancelar {
            color: #dc3545;
            text-decoration: none;
            font-weight: bold;
        }

        .alerta {
            padding: 10px;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .total-box {
            font-size: 22px;
            font-weight: bold;
            color: #28a745;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Frente de Caixa (PDV)</h2>

        <?php if ($mensagem): ?>
            <div class="alerta"><?= htmlspecialchars($mensagem) ?></div>
        <?php endif; ?>

        <div class="grid">
            <!-- Lado Esquerdo: Leitura de Código de Barras e Lista de Itens -->
            <div class="col-esquerda">
                <form method="POST" action="pdv.php">
                    <input type="hidden" name="acao" value="adicionar">
                    <div style="display: flex; gap: 10px;">
                        <div style="flex: 3;">
                            <label>Código de Barras:</label>
                            <input type="text" name="codigo_barras" autofocus required
                                placeholder="Bipe ou digite o código...">
                        </div>
                        <div style="flex: 1;">
                            <label>Qtd:</label>
                            <input type="number" name="quantidade" value="1" min="1" required>
                        </div>
                        <div style="flex: 1; display: flex; align-items: flex-end;">
                            <button type="submit" class="btn-add">Adicionar</button>
                        </div>
                    </div>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>Cód. Barras</th>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Unit.</th>
                            <th>Total</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($_SESSION['carrinho'])): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">Nenhum item adicionado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($_SESSION['carrinho'] as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['codigo_barras']) ?></td>
                                    <td><?= htmlspecialchars($item['nome']) ?></td>
                                    <td><?= $item['quantidade'] ?></td>
                                    <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                                    <td>R$ <?= number_format($item['preco'] * $item['quantidade'], 2, ',', '.') ?></td>
                                    <td>
                                        <a href="pdv.php?cancelar_item=<?= $item['id'] ?>" class="btn-cancelar"
                                            onclick="return confirm('Cancelar este item?')">[X] Cancelar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <?php if (!empty($_SESSION['carrinho'])): ?>
                    <p style="text-align: right; margin-top: 10px;">
                        <a href="pdv.php?limpar_venda=1" class="btn-cancelar"
                            onclick="return confirm('Deseja cancelar toda a venda?')">Cancelar Venda Atual</a>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Lado Direito: Fechamento -->
            <div class="col-direita">
                <form method="POST" action="pdv.php">
                    <input type="hidden" name="acao" value="finalizar">

                    <label>Cliente:</label>
                    <select name="cliente_id" required>
                        <?php while ($cli = mysqli_fetch_assoc($clientes_res)): ?>
                            <option value="<?= $cli['id'] ?>"><?= htmlspecialchars($cli['nome']) ?></option>
                        <?php endwhile; ?>
                    </select>