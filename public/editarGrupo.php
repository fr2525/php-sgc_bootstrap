<?php
session_start();
include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';

include_once('../banco_de_dados/conexao.php');

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id'] = $id;
$querySelect = $link->query("select id,descricao,indlucro1,indlucro2 from tb_grupos where id='$id'");

while ($registros = $querySelect->fetch_assoc()):
    $id = $registros['id'];
    $descricao = $registros['descricao'];
    $indlucro1 = $registros['indlucro1'];
    $indlucro2 = $registros['indlucro2'];
endwhile;

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Edição de Grupo de produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/updateGrupo.php" id="formEditarGrupo" method="post" class="col s12">
            <div class="row mb-4">
                <div class="input-field col-8">
                    <label for="descricao">Descrição</label>
                    <input type="text" class="form-control" name="descricao" id="descricao"
                        value="<?php echo $descricao ?>" maxlength="100" required="" autofocus>

                </div>

                <!-- Campo indlucro1 -->
                <div class="input-field col-2">
                    <label for="indlucro1">% lucro 1</label>
                    <input type="text" class="form-control" name="indlucro1" id="indlucro1"
                        value="<?php echo number_format($indlucro1, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">


                </div>
                <!-- Campo indlucro2 -->
                <div class="input-field col-2">
                    <label for="indlucro2">% lucro 2</label>
                    <input type="text" class="form-control" name="indlucro2" id="indlucro2"
                        value="<?php echo number_format($indlucro2, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">
                </div>
                <!-- Botões -->
                <div class="container mb-4 mt-4">
                    <button type="submit" class="btn btn-primary">Alterar</button>
                    <a href="lista_grupos.php"><button type="button" class="btn btn-link">Voltar</button></a>
                </div>

        </form>
    </div>

    <?php include_once('../includes/footer.inc.php') ?>