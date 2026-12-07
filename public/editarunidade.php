<?php
session_start();
include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';

include_once('../banco_de_dados/conexao.php');

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id'] = $id;
$querySelect = $link->query("select id,uni_cod,uni_desc,uni_qtd from tb_unidades where id='$id'");

while ($registros = $querySelect->fetch_assoc()):
    $id = $registros['id'];
    $uni_cod = $registros['uni_cod'];
    $uni_desc = $registros['uni_desc'];
    $uni_qtd = $registros['uni_qtd'];
endwhile;

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Edição de Unidade de produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/updateunidade.php" id="formEditarunidade" method="post" class="col s12">
            <div class="row mb-4">
                <div class="input-field col-1">
                    <label for="uni_cod">Cod.Unid</label>
                    <input type="text" class="form-control" name="uni_cod" id="uni_cod" value="<?php echo $uni_cod ?>"
                        maxlength="2" required autofocus>
                </div>

                <div class="input-field col-6">
                    <label for="uni_desc">Desc.Unid</label>
                    <input type="text" class="form-control" name="uni_desc" id="uni_desc"
                        value="<?php echo $uni_desc ?>" maxlength="100" required>
                </div>

                <!-- Campo indlucro1 -->
                <div class="input-field col-2">
                    <label for="uni_qtd">Qtd.</label>
                    <input type="text" class="form-control" name="uni_qtd" id="uni_qtd"
                        value="<?php echo number_format($uni_qtd, 4, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">
                </div>

                <!-- Botões -->
                <div class="container mb-4 mt-4">
                    <button type="submit" class="btn btn-primary">Alterar</button>
                    <a href="lista_unidades.php"><button type="button" class="btn btn-link">Voltar</button></a>
                </div>

        </form>
    </div>

    <?php include_once('../includes/footer.inc.php') ?>