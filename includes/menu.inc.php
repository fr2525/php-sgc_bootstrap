<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid" style="background-color: #f0d684;">
        <a class="navbar-brand" href="#">Gestão Comercial</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <!-- <a class="nav-link active" aria-current="page" href="venda.php">Vendas</a> -->
                    <a class="nav-link active" aria-current="page" href="pdv.php">Vendas</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Cadastros
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="lista_clientes.php">Clientes</a></li>
                        <li><a class="dropdown-item" href="lista_fornece.php">Fornecedores</a></li>
                        <li><a class="dropdown-item" href="lista_grupos.php">Grupos</a></li>
                        <li><a class="dropdown-item" href="lista_produtos.php">Produtos</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="lista_unidades.php">Unidades</a></li>
                        <li><a class="dropdown-item" href="lista_tiposmov.php">Tipos Movimentação</a></li>
                        <li><a class="dropdown-item" href="lista_tiposvenda.php">Tipos de Venda</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Movimentações
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="lista_pedidos.php"> Orçamentos</a></li>
                        <li><a class="dropdown-item" href="lista_cancelvenda.php"> Cancelar Venda</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="lista_compras.php"> Compras</a></li>
                        <li><a class="dropdown-item" href="lista_outrasmov.php"> Outras movim</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="lista_apagar.php"> Contas a pagar</a></li>
                        <li><a class="dropdown-item" href="lista_areceber.php"> Contas a receber</a></li>
                        <li><a class="dropdown-item"  href="lista_despesas.php"> Despesas</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="admin.php">Administração</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!--

<ul id="dropdown3" class="dropdown-content">
    <li><a href="lista_prodmaisvend.php"> Produtos + vendidos </a></li>
    <li><a href="lista_prodmenosvend.php"> Produtos - vendidos </a></li>
</ul>

<ul id="dropdown4" class="dropdown-content">    
    <li><a href="lista_vendas.php"> Consulta Vendas</a></li>
</ul>
-->

<!--
<nav class="purple">
    <div class="nav-wrapper">
        <div class="brand-logo light">&nbsp&nbsp&nbspGestão Comercial</div>
        <ul class="right">
            <li><a href="index.php"><i class="material-icons tiny">home</i></a></li>
           
            <li style="background-color: darkseagreen";><a class="dropdown-trigger" href="#!" data-target="dropdown1">Cadastros<i class="material-icons right">arrow_drop_down</i></a></li>
            <li style="background-color: darkseagreen";><a class="dropdown-trigger" href="#!" data-target="dropdown2">Movimentações<i class="material-icons right">arrow_drop_down</i></a></li>
            <li style="background-color: darkseagreen";><a class="dropdown-trigger" href="#!" data-target="dropdown3">Consulta Produtos<i class="material-icons right">arrow_drop_down</i></a></li>
            <li style="background-color: darkseagreen";><a class="dropdown-trigger" href="#!" data-target="dropdown4">Consulta Vendas<i class="material-icons right">arrow_drop_down</i></a></li>
            <li style="background-color: darkseagreen";><a href="admin.php"><i class="material-icons right">supervisor_account</i> Administração </a></li> 
        </ul>
    </div>
</nav>  -->