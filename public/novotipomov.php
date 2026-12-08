<?php session_start(); ?>
<!DOCTYPE html>

<?php include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';
?>

<?php
if (isset($_SESSION['descricao'])) {
    $descricao = $_SESSION['descricao'];
} else {
    $descricao = '';
}
if (isset($_SESSION['e_s'])) {
    $e_s = $_SESSION['e_s'];
} else {
    $e_s = 'S';
}
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Novo Tipo de movimentação de produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/createtipomov.php" id="formNovotipomov" method="post" class="col-12">
            <!-- Campo descricao -->
            <div class="row mb-4">
                <div class="col-8">
                    <label for="descricao">Descrição</label>
                    <input type="text" class="form-control" name="descricao" id="descricao" value="<?php echo $descricao ?>"
                        maxlength="50" required autofocus>
                </div>

                <!-- Campo E/S -->
                <div class="col-1">
                    <label for="e_s">E/S</label>
                    <input type="text" class="form-control" name="e_s" id="e_s"
                        value="<?php echo $e_s ?>" maxlength="1" required oninput="this.value = this.value.toUpperCase()">
                </div>

            </div>
            <!-- Botões -->
            <div class="container mb-4">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
                <a href="lista_tiposmov.php"><button type="button" class="btn btn-link">Voltar</button></a>

            </div>


        </form>
    </div>

    <script>

        function resetar() {
            var form = document.getElementById("formNovoGrupo");
            var descricao = form.descricao.value;

            var set = confirm("Deseja apagar os dados do formulário?");
            if (set) {
                //alert('Os campos do formulário foram resetados!');
                form.reset();
                form.descricao.focus();
            }
        }
    </script>

    <?php include_once('../includes/footer.inc.php') ?>