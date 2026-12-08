<?php
session_start();
include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';

include_once('../banco_de_dados/conexao.php');

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id'] = $id;
$querySelect = $link->query("select id,descricao,e_s from tb_tipomov where id='$id'");

while ($registros = $querySelect->fetch_assoc()):
    $id = $registros['id'];
    $descricao = $registros['descricao'];
    $e_s = $registros['e_s'];
endwhile;

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Edição de Tipo de Movimentação </span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/updatetipomov.php" id="formEditartipomov" method="post" class="col s12">
            <div class="row mb-4">
                <div class="input-field col-8">
                    <label for="descricao">Descrição</label>
                    <input type="text" class="form-control" name="descricao" id="descricao" value="<?php echo $descricao ?>"
                        maxlength="50" required autofocus>
                </div>

                <div class="input-field col-1">
                    <label for="e_s">E/S</label>
                    <input type="text" class="form-control" name="e_s" id="e_s"
                        value="<?php echo $e_s ?>" maxlength="1" required oninput="this.value = this.value.toUpperCase()">
                </div>

                <!-- Botões -->
                <div class="container mb-4 mt-4">
                    <button type="submit" class="btn btn-primary">Alterar</button>
                    <a href="lista_tiposmov.php"><button type="button" class="btn btn-link">Voltar</button></a>
                </div>

        </form>
    </div>

    <?php include_once('../includes/footer.inc.php') ?>