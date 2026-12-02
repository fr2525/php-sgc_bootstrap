<?php include_once('../includes/header.inc.php');
include_once('../includes/menu.inc.php')
    ?>

<div class="container text-center">
    <div class="d-flex justify-content-between align-items-center bg-light p-3">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Lista de Produtos</span>
        </div>
        <!-- Botão do lado direito -->
        <div>
            <a href="novoprod.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">Novo</a>
        </div>
    </div>

    <div class="col-12">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th>Unid.</th>
                    <th style='text-align: right'>Estoque</th>
                    <th style='text-align: right'>Preço de venda 1</th>
                    <th style='text-align: right'>Preço de venda 2</th>
                    <th style='text-align: center' colspan="2">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php include_once('../banco_de_dados/readprod.php'); ?>
            </tbody>
        </table>
    </div>

</div>

<?php include_once('../includes/footer.inc.php')
    ?>