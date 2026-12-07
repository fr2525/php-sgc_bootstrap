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
if (isset($_SESSION['indlucro1'])) {
    $indlucro1 = $_SESSION['indlucro1'];
} else {
    $indlucro1 = 0;
}
if (isset($_SESSION['indlucro2'])) {
    $indlucro2 = $_SESSION['indlucro2'];
} else {
    $indlucro2 = 0;
}

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Novo Grupo de produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/createGrupo.php" id="formNovoGrupo" method="post" class="col s12">
            <!-- Campo descricao -->
            <div class="row mb-4">
                <div class="col-8">
                    <label for="descricao">Descrição</label>
                    <input type="text" class="form-control" name="descricao" id="descricao" value="<?php echo $descricao ?>" maxlength="100"
                        required="" autofocus>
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
            </div>

            <!-- Botões -->
            <div class="container mb-4">
                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
                <a href="lista_grupos.php"><button type="button" class="btn btn-link">Voltar</button></a>
                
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