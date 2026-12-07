<?php session_start(); ?>
<!DOCTYPE html>

<?php include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';
?>

<?php
if (isset($_SESSION['uni_cod'])) {
    $uni_cod = $_SESSION['uni_cod'];
} else {
    $uni_cod = '';
}
if (isset($_SESSION['uni_desc'])) {
    $uni_desc = $_SESSION['uni_desc'];
} else {
    $uni_desc = '';
}
if (isset($_SESSION['uni_qtd'])) {
    $uni_qtd = $_SESSION['uni_qtd'];
} else {
    $uni_qtd = 0;
}

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Nova Unidade de produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/createunidade.php" id="formNovaunidade" method="post" class="col-12">
            <!-- Campo uni_cod -->
            <div class="row mb-4">
                <div class="col-1">
                    <label for="uni_cod">Cod.</label>
                    <input type="text" class="form-control" name="uni_cod" id="uni_cod" value="<?php echo $uni_cod ?>"
                        maxlength="2" required autofocus>
                </div>

                <!-- Campo descriçao -->
                <div class="col-6">
                    <label for="uni_desc">Descrição</label>
                    <input type="text" class="form-control" name="uni_desc" id="uni_desc"
                        value="<?php echo $uni_desc ?>" maxlength="100" required>
                </div>

                <!-- Campo Qtd -->
                <div class="col-2">
                    <label for="uni_qtd">Qtd.</label>
                    <input type="text" class="form-control" name="uni_qtd" id="uni_qtd"
                        value="<?php echo number_format($uni_qtd, 4, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">
                </div>
            </div>
            <!-- Botões -->
            <div class="container mb-4">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
                <a href="lista_unidades.php"><button type="button" class="btn btn-link">Voltar</button></a>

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