<!-- Comça aqui a tela de vendas com codigo de barra -->

<?php session_start() ?>
<!DOCTYPE html>

<?php
include_once('../includes/header.inc.php');
include_once('../includes/menu.inc.php');
include_once '../banco_de_dados/conexao.php';
?>

<div class="row container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <div>
            <span class="fw-bold text-center">Vendas</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="topo">
        <input type="text" id="codigo" placeholder="Bipe ou digite o código de barras e aperte Enter" autofocus
            autocomplete="off" onblur="buscarProduto()">
        <button type="button" onclick="buscarProduto()">Adicionar</button>
    </div>
    <div class="row container">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Produto</th>
                    <th>Preço unit.</th>
                    <th>Qtd</th>
                    <th>Subtotal</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody id="carrinho"></tbody>
        </table>
    </div>
    <div class="rodape">
        <div>Total: R$ <span id="total">0,00</span></div>
        <button type="button" onclick="finalizarVenda()">Finalizar Venda</button>
    </div>
</div>

<script type="text/javascript">
    let carrinho = [];
    const inputCodigo = document.getElementById('codigo');
    const msgEl = document.getElementById('msg');

    function focarCodigo() {
        inputCodigo.value = '';
        inputCodigo.focus();
    }

    inputCodigo.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            buscarProduto();
        }
    });

    async function buscarProduto() {

        const codigo = inputCodigo.value.trim();
        msgEl.textContent = '';
        if (!codigo) return;
        const resp = await fetch('../public/buscar_produto.php?codigo=${encodeURIComponent(codigo)}');
        const data = await resp.json();

        if (data.erro) {
            msgEl.textContent = data.erro;
            focarCodigo();
            return;
        }

        const existente = carrinho.find(item => item.id === data.id);
        if (existente) {
            existente.qtd += 1;
        } else {
            carrinho.push({
                id: data.id,
                codigo_barras: data.codigo_barras,
                nome: data.nome,
                preco: parseFloat(data.preco),
                qtd: 1
            });
        }

        renderizar();
        focarCodigo();
    }

    function removerItem(index) {
        carrinho.splice(index, 1);
        renderizar();
        focarCodigo();
    }

    function renderizar() {
        const tbody = document.getElementById('carrinho');
        tbody.innerHTML = '';
        let total = 0;

        carrinho.forEach((item, idx) => {
            const subtotal = item.preco * item.qtd;
            total += subtotal;
            tbody.innerHTML += `
          <tr>
            <td>${item.codigo_barras}</td>
            <td>${item.nome}</td>
            <td>R$ ${item.preco.toFixed(2).replace('.', ',')}</td>
            <td>${item.qtd}</td>
            <td>R$ ${subtotal.toFixed(2).replace('.', ',')}</td>
            <td><button type="button" onclick="removerItem(${idx})">Remover</button></td>
          </tr>
        `;
        });

        document.getElementById('total').textContent = total.toFixed(2).replace('.', ',');
    }

    async function finalizarVenda() {
        if (carrinho.length === 0) {
            msgEl.textContent = 'Adicione pelo menos um produto antes de finalizar.';
            return;
        }

        const resp = await fetch('finalizar_venda.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ itens: carrinho })
        });
        const data = await resp.json();

        if (data.erro) {
            msgEl.textContent = data.erro;
            return;
        }

        carrinho = [];
        renderizar();
        msgEl.style.color = '#1b5e20';
        msgEl.textContent = `Venda #${data.venda_id} concluída! Total: R$ ${parseFloat(data.total).toFixed(2).replace('.', ',')}`;
        focarCodigo();
    }
</script>

<?php include_once('../includes/footer.inc.php'); ?>