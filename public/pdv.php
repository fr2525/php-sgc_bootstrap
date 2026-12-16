<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>PDV - Lista de Produtos com AJAX</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .busca-box { position: relative; width: 400px; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; font-size: 16px; }
        #sugestoes { border: 1px solid #ccc; max-height: 200px; overflow-y: auto; position: absolute; width: 100%; background: #fff; z-index: 10; }
        .sugestao-item { padding: 8px; cursor: pointer; border-bottom: 1px solid #eee; }
        .sugestao-item:hover { background: #f0f0f0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .total { font-size: 22px; font-weight: bold; margin-top: 15px; text-align: right; }
    </style>
</head>
<body>

    <h2>Tela de Vendas (PDV)</h2>

    <div class="busca-box">
        <input type="text" id="campoBusca" placeholder="Digite o código de barras ou nome do produto..." autofocus>
        <div id="sugestoes"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Cód. Barras</th>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço Unit.</th>
                <th>Subtotal</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody id="listaItens">
            <!-- Itens inseridos via JS -->
        </tbody>
    </table>

    <div class="total">Total: R$ <span id="valorTotal">0,00</span></div>

    <script>
        const campoBusca = document.getElementById('campoBusca');
        const divSugestoes = document.getElementById('sugestoes');
        const listaItens = document.getElementById('listaItens');
        const spanTotal = document.getElementById('valorTotal');

        let carrinho = [];

        // Dispara busca AJAX ao digitar ou bipar código de barras
        campoBusca.addEventListener('keyup', async (e) => {
            const termo = campoBusca.value.trim();
            
            if (termo.length < 2) {
                divSugestoes.innerHTML = '';
                return;
            }

            try {
                const url = `../banco_de_dados/buscarproduto.php?termo=${encodeURIComponent(termo)}`;
                const resposta = await fetch(url);
                const produtos = await resposta.json();

                // Se pressionou Enter (leitor de código de barras) e achou 1 exato, adiciona direto
                if (e.key === 'Enter' && produtos.length === 1) {
                    adicionarAoCarrinho(produtos[0]);
                    limparBusca();
                    return;
                }
                renderizarSugestoes(produtos);
            } catch (erro) {
                console.error("Erro na requisição AJAX:", erro);
            }
        });

        function renderizarSugestoes(prod) {
//            console.log("isArray(prod) = " + Array.isArray(prod));
            if (!Array.isArray(prod)) {
                console.error("O PHP não retornou uma lista:", prod);
                return;
            }
            console.log("isArray(prod) = " + Array.isArray(prod));
            divSugestoes.innerHTML = '';
            prod.forEach((produto) => {
                const div = document.createElement('div');
                div.className = 'sugestao-item';
                const valor = parseFloat(String(produto.prevenda1 || 0).replace(',', '.')) || 0;
                const precoFormatado = `R$ ${valor.toFixed(2).replace('.', ',')}`;
                div.textContent = `${produto.codbar} - ${produto.descricao} - precoFormatado`;
                div.onclick = () => {
                    console.log("Clicou no produto");
                    adicionarAoCarrinho(produto);
                    limparBusca();
                };
                divSugestoes.appendChild(div);
            });
        }

        function adicionarAoCarrinho(produto) {
            const existente = carrinho.find(item => item.id === produto.id);
            if (existente) {
                existente.qtd += 1;
            } else {
                carrinho.push({
                    id: produto.id,
                    codigo_barras: produto.codbar,
                    nome: produto.descricao,
                    preco: parseFloat(produto.prevenda1),
                    qtd: 1
                });
            }
            atualizarTabela();
        }

        function removerItem(index) {
            carrinho.splice(index, 1);
            atualizarTabela();
        }

        function atualizarTabela() {
            listaItens.innerHTML = '';
            let total = 0;

            carrinho.forEach((item, index) => {
                const subtotal = item.preco * item.qtd;
                total += subtotal;
                
                console.log("item.codbar" + item.codigo_barras);
                console.log("item.descricao" + item.nome);

                const tr = document.createElement('tr');
                const valor = parseFloat(String(item.preco || 0).replace(',', '.')) || 0;
                tr.innerHTML = `
                    <td>${item.codigo_barras}</td>
                    <td>${item.nome}</td>
                    <td>${item.qtd}</td>
                    <td>${valor.toFixed(2)}</td>
                    <td>R$ ${subtotal.toFixed(2).replace('.', ',')}</td>
                    <td><button onclick="removerItem(${index})">Cancelar</button></td>
                `;
                listaItens.appendChild(tr);
            });

            spanTotal.textContent = total.toFixed(2).replace('.', ',');
        }

        function limparBusca() {
            campoBusca.value = '';
            divSugestoes.innerHTML = '';
            campoBusca.focus();
        }
    </script>
</body>
</html>
