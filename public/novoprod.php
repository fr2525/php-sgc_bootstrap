<?php session_start() ?>
<!DOCTYPE html>

<?php include_once('../includes/header.inc.php');
include_once('../includes/menu.inc.php');
include_once('../banco_de_dados/conexao.php');
/* $dtcadastro = $registros['dtcadastro'];
   $ativo = $registros['ativo'];
*/

if (isset($_SESSION['descricao'])):
  $descricao = $_SESSION['descricao'];
else:
  $descricao = "";
endif;
if (isset($_SESSION['codbar'])):
  $codbar = $_SESSION['codbar'];
else:
  $codbar = "";
endif;
if (isset($_SESSION['codgrupo'])):
  $codgrupo = $_SESSION['codgrupo'];
else:
  $codgrupo = "";
endif;
if (isset($_SESSION['precocusto'])):
  $precocusto = $_SESSION['precocusto'];
else:
  $precocusto = 0;
endif;
if (isset($_SESSION['prevenda1'])):
  $prevenda1 = $_SESSION['prevenda1'];
else:
  $prevenda1 = 0;
endif;
if (isset($_SESSION['prevenda2'])):
  $prevenda2 = $_SESSION['prevenda2'];
else:
  $prevenda2 = 0;
endif;
if (isset($_SESSION['prevenda3'])):
  $prevenda3 = $_SESSION['prevenda3'];
else:
  $prevenda3 = 0;
endif;
if (isset($_SESSION['prevenda4'])):
  $prevenda4 = $_SESSION['prevenda4'];
else:
  $prevenda4 = 0;
endif;
if (isset($_SESSION['estinicial'])):
  $estinicial = $_SESSION['estinicial'];
else:
  $estinicial = 0;
endif;
if (isset($_SESSION['estatual'])):
  $estatual = $_SESSION['estatual'];
else:
  $estatual = 0;
endif;
if (isset($_SESSION['minimo'])):
  $minimo = $_SESSION['minimo'];
else:
  $minimo = 0;
endif;
if (isset($_SESSION['unidade'])):
  $unidade = $_SESSION['unidade'];
else:
  $unidade = "";
endif;
if (isset($_SESSION['indlucro'])):
  $indlucro = $_SESSION['indlucro'];
else:
  $indlucro = 0;
endif;
if (isset($_SESSION['dtultvenda'])):
  $dtultvenda = $_SESSION['dtultvenda'];
else:
  $dtultvenda = "";
endif;

if (isset($_SESSION['dtcadastro'])):
  $dtcadastro = $_SESSION['dtcadastro'];
else:
  $dtcadastro = "";
endif;
if (isset($_SESSION['ativo'])):
  $ativo = $_SESSION['ativo'];
else:
  $ativo = "1";
endif;

?>
<div class="container">
  <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
    <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
    <div>
      <span class="fw-bold">Novo Produto</span>
      <?php
      if (isset($_SESSION['msg'])):
        echo $_SESSION['msg'];
        session_unset();
      endif;
      ?>
    </div>
  </div>

  <div class="container border" style="background-color: #e0d9c0;">
    <form action="../banco_de_dados/createprod.php" id="formProduto" method="post">
      <div class="row mb-4">
        <!-- Campo descricao -->
        <div class="input-field col-8">
          <label for="descricao">Descricao</label>
          <input type="text" class="form-control" name="descricao" id="descricao" value="<?php echo $descricao ?>"
            maxlength="60" required autofocus>
        </div>
        <div class="input-field col-2">
          <label for="codbar">Cod. Barra</label>
          <input type="text" class="form-control" name="codbar" id="codbar" value="<?php echo $codbar ?>" maxlength="13"
            required>
        </div>
        <!-- Unidade -->
        <div class="input-field col-2">
          <label for="unidade">Unidade</label>
          <select name="uni_cod[]" id="unidade" class="form-select">
            <!-- <option disabled> Clique para escolher </option>  -->
            <?php
            $querySelect = $link->query("select uni_cod, uni_desc from tb_unidades ");
            while ($registros = $querySelect->fetch_assoc()):
              $id_uni = $registros['uni_cod'];
              $desc = $registros['uni_desc'];
              if ($id_uni == $unidade) {
                echo '<option selected="seleted" value=' . $id_uni . '>' . $desc . '</option>';
              } else {
                echo '<option value=' . $id_uni . '>' . $desc . '</option>';
              }
            endwhile;
            echo '</select>';

            ?>
        </div>
      </div>
      <!-- seleção do grupo para ver o codigo pela descricao  -->
      <div class="row mb-4">
        <div class="input-field col-4">
          <label for="codgrupo">Grupo do produto</label>
          <select name="codgrupo[]" id="codgrupo" class="form-select">
            <!-- <option disabled>Clique para escolher </option>  -->
            <?php
            $querySelect = $link->query("select id, descricao as grupo from tb_grupos ");
            while ($registros = $querySelect->fetch_assoc()):
              $id_grupo = $registros['id'];
              $grupo = $registros['grupo'];
              if ($id_grupo == $codgrupo) {
                echo '<option selected="seleted" value=' . $id_grupo . '>' . $grupo . '</option>';
              } else {
                echo '<option value=' . $id_grupo . '>' . $grupo . '</option>';
              }
            endwhile;
            echo '</select>';

            ?>
        </div>

        <!-- Campo Ativo/Inativo -->
        <div class="input-field col-2 mt-5 d-flex justify-content-end">
          <?php if ($ativo == 1) {
            ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="btnativo" id="btnativo" checked>
              <label class="form-check-label" for="btnativo">
                Ativo
              </label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="btnativo" id="btnInativo">
              <label class="form-check-label" for="btnativo">
                Inativo
              </label>
            </div>

          <?php } else {
            ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="btnativo" id="btnativo">
              <label class="form-check-label" for="btnativo">
                Ativo
              </label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="btnativo" id="btnInativo" checked>
              <label class="form-check-label" for="btnativo">
                Inativo
              </label>
            </div>
            <?PHP
          }

          ?>

        </div>


        <!-- Campo precocusto -->
        <div class="input-field col-1">
          <label for="precocusto">R$ Custo</label>
          <input type="text" class="form-control" name="precocusto" id="precocusto"
            value="<?php echo number_format($precocusto, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Campo indice de lucro -->
        <div class="input-field col-1">
          <label for="indlucro">% Lucro</label>
          <input type="text" class="form-control" name="indlucro" id="indlucro"
            value="<?php echo number_format($indlucro, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Campo prevenda1 -->
        <div class="input-field col-1">
          <label for="prevenda1">Preço 1</label>
          <input type="text" class="form-control" name="prevenda1" id="prevenda1"
            value="<?php echo number_format($prevenda1, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Campo prevenda2 -->
        <div class="input-field col-1">
          <label for="prevenda2">Preço 2</label>
          <input type="text" class="form-control" name="prevenda2" id="prevenda2"
            value="<?php echo number_format($prevenda2, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>
        <!-- Campo prevenda3 -->
        <div class="input-field col-1">
          <label for="prevenda3">Preço 3</label>
          <input type="text" class="form-control" name="prevenda3" id="prevenda3"
            value="<?php echo number_format($prevenda3, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>
        <!-- Campo prevenda4 -->
        <div class="input-field col-1">
          <label for="prevenda4">Preço 4</label>
          <input type="text" class="form-control" name="prevenda4" id="prevenda4"
            value="<?php echo number_format($prevenda4, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>
      </div>
      
         <div class="row mb-4"> 
        <!-- Estoque  Inicial -->
        <div class="input-field col-2">
          <label for="estinicial">Estoque inicial</label>
          <input type="text" class="form-control" name="estinicial" id="estinicial"
            value="<?php echo number_format($estinicial, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Estoque  Atual -->
        <div class="input-field col-2">
          <label for="estatual">Estoque atual</label>
          <input type="text" class="form-control" name="estatual" id="estatual"
            value="<?php echo number_format($estatual, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Campo Estoque Minimo -->
        <div class="input-field col-2">
          <label for="minimo">Estoque minimo</label>
          <input type="text" class="form-control" name="minimo" id="minimo"
            value="<?php echo number_format($minimo, 2, ',', '.'); ?>"
            onblur="javascript:this.value=formataValor(this.value);">

        </div>

        <!-- Ultima venda -->
        <div class="input-field col-2 campo-menor">
          <label for="dtultvenda">Ultima venda</label>
          <input type="text" class="form-control" name="dtultvenda" id="dtultvenda"
            value="<?php echo date('d/m/Y', strtotime($dtultvenda)); ?>" maxlength="10">

        </div>
        <!-- dtcadastro -->
        <div class="input-field col-2 campo-menor">
          <label for="dtcadastro">Data cadastro</label>
          <input type="text" class="form-control" disabled name="dtcadastro" id="dtcadastro"
            value="<?php echo date('d/m/Y', strtotime($dtcadastro)); ?>" maxlength="10">

        </div>
</div>
      
      <!-- Botoes -->
      <div class="container mb-4">
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
        <a href="lista_produtos.php"><button type="button" class="btn btn-link">Voltar</button></a>

      </div>
    </form>
  </div>
</div>

<script>
  function resetar() {
    var form = document.getElementById("formFornece");
    var cpf = form.cpf.value;

    var set = confirm("Deseja apagar os dados do formulário?");
    if (set) {
      //alert('Os campos do formulário foram resetados!');
      form.reset();
      form.cpf.focus();
    }
  }
</script>

<?php include_once('../includes/footer.inc.php');
?>