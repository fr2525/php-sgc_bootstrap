<?php session_start()  ?>
<!DOCTYPE html>

<?php include_once('../includes/header.inc.php');
include_once('../includes/menu.inc.php');
 /* $dtcadastro = $registros['dtcadastro'];
    $ativo = $registros['ativo'];
*/

if (isset($_SESSION['descricao'])) :
  $descricao = $_SESSION['descricao'];
else :
  $descricao = "";
endif;
if (isset($_SESSION['codbar'])) :
  $codbar = $_SESSION['codbar'];
else :
  $codbar = "";
endif;
if (isset($_SESSION['codgrupo'])) :
  $codgrupo = $_SESSION['codgrupo'];
else :
  $codgrupo = "";
endif;
if (isset($_SESSION['precocusto'])) :
  $precocusto = $_SESSION['precocusto'];
else :
  $precocusto = "";
endif;
if (isset($_SESSION['prevenda1'])) :
  $prevenda1 = $_SESSION['prevenda1'];
else :
  $prevenda1 = "";
endif;
if (isset($_SESSION['prevenda2'])) :
  $prevenda2 = $_SESSION['prevenda2'];
else :
  $prevenda2 = "";
endif;
if (isset($_SESSION['prevenda3'])) :
  $prevenda3 = $_SESSION['prevenda3'];
else :
  $prevenda3 = "";
endif;
if (isset($_SESSION['prevenda4'])) :
  $prevenda4 = $_SESSION['prevenda4'];
else :
  $prevenda4 = "";
endif;
if (isset($_SESSION['estinicial'])) :
  $estinicial = $_SESSION['estinicial'];
else :
  $estinicial = "";
endif;
if (isset($_SESSION['estatual'])) :
  $estatual = $_SESSION['estatual'];
else :
  $estatual = "";
endif;
if (isset($_SESSION['minimo'])) :
  $minimo = $_SESSION['minimo'];
else :
  $minimo = "";
endif;
if (isset($_SESSION['unidade'])) :
  $unidade = $_SESSION['unidade'];
else :
  $unidade = "";
endif;
if (isset($_SESSION['indlucro'])) :
  $indlucro = $_SESSION['indlucro'];
else :
  $indlucro = "";
endif;
if (isset($_SESSION['dtultvenda'])) :
  $dtultvenda = $_SESSION['dtultvenda'];
else :
  $dtultvenda = "";
endif;

if (isset($_SESSION['dtcadastro'])) :
  $dtcadastro = $_SESSION['dtcadastro'];
else :
  $dtcadastro = "";
endif;if (isset($_SESSION['ativo'])) :
  $ativo = $_SESSION['ativo'];
else :
  $ativo = "S";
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
  
  <div class="container border"  style="background-color: #e0d9c0;">
    <form action="../banco_de_dados/createprod.php" id="formProduto" method="post">

      <div class="row mb-4">
        <!-- Campo Nome -->
        <div class="col-6">
          <label for="nome" class="form-label">Nome</label>
          <input type="text" class="form-control" id="nome" placeholder="Seu nome">
        </div>

        <!-- Campo CPF  -->
        <div class="col-3">
          <label for="cpf" class="form-label">CPF/CNPJ</label>
          <input type="text" class="form-control" id="cpf" placeholder="CPF">
        </div>

        <!-- Campo Celular -->
        <div class="col-3">
          <label for="celular" class="form-label">Celular</label>
          <input type="text" class="form-control" id="celular" placeholder="Celular">
        </div>
      </div>

      <div class="row mb-4">
        <!-- Campo Endereço -->
        <div class="col-9">
          <label for="endereco" class="form-label">Endereço</label>
          <input type="text" class="form-control" id="endereco" placeholder="Seu endereço">
        </div>

        <!-- Campo Número  -->
        <div class="col-3">
          <label for="numero" class="form-label">No.</label>
          <input type="text" class="form-control" id="numero" placeholder="No.">
        </div>
      </div>

      <!-- Complemento / cidade / UF / CEP -->
      <div class="row mb-4">
        <!-- Campo complemento -->
        <div class="col-3">
          <label for="complemento" class="form-label">Complemento</label>
          <input type="text" class="form-control" id="complemento" placeholder="Complemento">
        </div>
        <!-- Campo bairro -->
        <div class="col-3">
          <label for="bairro" class="form-label">Bairro</label>
          <input type="text" class="form-control" id="bairro" placeholder="Bairro">
        </div>

        <!-- Campo Cidade  -->
        <div class="col-3">
          <label for="cidade" class="form-label">Cidade</label>
          <input type="text" class="form-control" id="cidade" placeholder="Cidade">
        </div>
        <!-- Campo Estado  -->
        <div class="col-1">
          <label for="estado" class="form-label">Estado</label>
          <input type="text" class="form-control" id="estado" placeholder="UF">
        </div>
        <!-- Campo Cep  -->
        <div class="col-2">
          <label for="cep" class="form-label">Cep</label>
          <input type="text" class="form-control" id="cep" placeholder="CEP">
        </div>

      </div>

      <div class="row mb-4">
        <!-- Campo Email ocupando 8 colunas -->
        <div class="col-8">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="nome@exemplo.com">
        </div>

      </div>
      <div class="container mb-4">
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
        <a href="lista_fornece.php"><button type="button" class="btn btn-link">Voltar</button></a>
        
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