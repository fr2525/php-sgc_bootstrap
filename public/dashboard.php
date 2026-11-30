<?php include_once('../banco_de_dados/conexao.php');

$sqlTotal = "SELECT id FROM tb_clientes WHERE ativo = 1";
$qrTotal = $link->query($sqlTotal);
$numTotalClientesAtivos = $qrTotal->num_rows;

$sqlTotal = "SELECT id FROM tb_clientes WHERE ativo = 0";
$qrTotal = $link->query($sqlTotal);
$numTotalClientesInativos = $qrTotal->num_rows;

$sqlTotal = "SELECT id FROM tb_fornecedores";
$qrTotal = $link->query($sqlTotal);
$numTotalFornece = $qrTotal->num_rows;

$numTotalarecebe = 0;
$numTotalapagar = 0;

if (isset($_SESSION['usuario'])):
    $usuario = $_SESSION['usuario'];
else:
    $usuario = 'Caro(a) Usuário(a)';
endif;
?>
<!DOCTYPE html>
<html lang="pt_BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard-row</title>
</head>

<body>
    <div class="container" style="width: 90%">
        <div class="body dashboard pt-3">
            <h5>Seja bem-vindo(a), <?php echo $usuario; ?>.</h5>
            <!-- <h5>Seja bem-vindo(a) Caro Usuário</h5>  -->
            <!-- Alterar a partir das rows -->
            <div class="row" style="width: 100%; padding-top: 40px;">
                <div class="card text-bg-success mb-3" style="max-width: 18rem; margin-left: 100px; margin-right: 100px">
                    <div class="card-header">Clientes</div>
                    <div class="card-body">
                        <h5 class="card-title">Ativos</h5>
                        <p class="card-text">
                        <h3><?php echo $numTotalClientesAtivos; ?></h3>
                        </p>
                    </div>
                </div>
                <div class="card text-bg-primary mb-3" style="max-width: 18rem; margin-right: 100px">
                    <div class="card-header">Clientes </div>
                    <div class="card-body">
                        <h5 class="card-title">Inativos</h5>
                        <p class="card-text">
                        <h3><?php echo $numTotalClientesInativos; ?></h3>
                        </p>
                    </div>
                </div>
                <div class="card text-bg-secondary mb-3" style="max-width: 18rem; margin-right: 100px">
                    <div class="card-header">Fornecedores</div>
                    <div class="card-body">
                        <h5 class="card-title">Ativos</h5>
                        <p class="card-text">
                        <h3><?php echo $numTotalFornece; ?></h3>
                        </p>
                    </div>
                </div>
            </div>
            <div class="row" style="width: 100%; padding-top: 40px;">
                <div class="card text-bg-success mb-3" style="max-width: 18rem; margin-left: 100px; margin-right: 100px">
                    <div class="card-header">Contas</div>
                    <div class="card-body">
                        <h5 class="card-title">A receber</h5>
                        <p class="card-text">
                        <h3><?php echo $numTotalarecebe; ?></h3>
                        </p>
                    </div>
                </div>
                <div class="card text-bg-danger mb-3" style="max-width: 18rem; margin-right: 100px">
                    <div class="card-header">Contas</div>
                    <div class="card-body">
                        <h5 class="card-title">A pagar</h5>
                        <p class="card-text">
                        <h3><?php echo $numTotalapagar; ?></h3>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>