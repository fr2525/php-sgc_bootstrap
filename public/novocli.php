<?php session_start()  ?>
<!DOCTYPE html>

<?php include_once('../includes/header.inc.php');
include_once('../includes/menu.inc.php');

if (isset($_SESSION['cpf_cnpj'])) :
  $cpf_cnpj = $_SESSION['cpf_cnpj'];
else :
  $cpf_cnpj = "";
endif;
if (isset($_SESSION['nomecli'])) :
  $nomecli = $_SESSION['nomecli'];
else :
  $nomecli = "";
endif;

if (isset($_SESSION['endereco'])) :
  $endereco = $_SESSION['endereco'];
else :
  $endereco = "";
endif;
if (isset($_SESSION['numero'])) :
  $numero = $_SESSION['numero'];
else :
  $numero = "";
endif;
if (isset($_SESSION['complemento'])) :
  $complemento = $_SESSION['complemento'];
else :
  $complemento = "";
endif;
if (isset($_SESSION['bairro'])) :
  $bairro = $_SESSION['bairro'];
else :
  $bairro = "";
endif;
if (isset($_SESSION['cidade'])) :
  $cidade = $_SESSION['cidade'];
else :
  $cidade = "";
endif;
if (isset($_SESSION['estado'])) :
  $estado = $_SESSION['estado'];
else :
  $estado = "";
endif;
if (isset($_SESSION['cep'])) :
  $cep = $_SESSION['cep'];
else :
  $cep = "";
endif;

if (isset($_SESSION['email'])) :
  $email = $_SESSION['email'];
else :
  $email = "";
endif;
if (isset($_SESSION['celular'])) :
  $celular = $_SESSION['celular'];
else :
  $celular = "";
endif;

?>
<div class="container">
  <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
    <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
    <div>
      <span class="fw-bold">Novo Cliente</span>
       <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
    </div>
  </div>
  <div class="container border" style="background-color: #e0d9c0;">
    <form action="../banco_de_dados/createcli.php" id="formCliente" method="post">

      <div class="row mb-4">
        <!-- Campo Nome -->
        <div class="col-6">
          <label for="nomecli" class="form-label">Nome</label>
          <!-- <input type="text" class="form-control" id="nome" placeholder="Seu nome"> -->
          <input type="text" class="form-control" name="nomecli" value="<?php echo $nomecli ?>" id="nomecli" maxlength="40" required autofocus>
        </div>

        <!-- Campo CPF  -->
        <div class="col-3">
          <label for="cpf_cnpj" class="form-label">CPF/CNPJ</label>
          <input type="text" class="form-control" name="cpf_cnpj" id="cpf_cnpj" value="<?php echo $cpf_cnpj ?>" maxlength="20" required>
        </div>

        <!-- Campo Celular -->
        <div class="col-3">
          <label for="celular" class="form-label">Celular</label>
          <input type="text" class="form-control" name="celular" id="celular" value="<?php echo $celular ?>">
        </div>
      </div>

      <div class="row mb-4">
        <!-- Campo Endereço -->
        <div class="col-9">
          <label for="endereco" class="form-label">Endereço</label>
          <input type="text" class="form-control" name="endereco" id="endereco" value="<?php echo $endereco ?>" >
        </div>

        <!-- Campo Número  -->
        <div class="col-3">
          <label for="numero" class="form-label">No.</label>
          <input type="text" class="form-control" name="numero" id="numero" value="<?php echo $numero ?>">
        </div>
      </div>

      <!-- Complemento / cidade / UF / CEP -->
      <div class="row mb-4">
        <!-- Campo complemento -->
        <div class="col-3">
          <label for="complemento" class="form-label">Complemento</label>
          <input type="text" class="form-control" name="complemento" id="complemento" value="<?php echo $complemento ?>">
        </div>
        <!-- Campo bairro -->
        <div class="col-3">
          <label for="bairro" class="form-label">Bairro</label>
          <input type="text" class="form-control" name="bairro" id="bairro" value="<?php echo $bairro ?>">
        </div>

        <!-- Campo Cidade  -->
        <div class="col-3">
          <label for="cidade" class="form-label">Cidade</label>
          <input type="text" class="form-control" name="cidade" id="cidade" value="<?php echo $cidade ?>">
        </div>
        <!-- Campo Estado  -->
        <div class="col-1">
          <label for="estado" class="form-label">Estado</label>
          <input type="text" class="form-control" name="estado" id="estado" value="<?php echo $estado ?>">
        </div>
        <!-- Campo Cep  -->
        <div class="col-2">
          <label for="cep" class="form-label">Cep</label>
          <input type="text" class="form-control" name="cep" id="cep" value="<?php echo $cep ?>">
        </div>

      </div>

      <div class="row mb-4">
        <!-- Campo Email ocupando 8 colunas -->
        <div class="col-8">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" name="email" id="email" value="<?php echo $email ?>">
        </div>

      <!-- Botões  -->
      </div>
      <div class="container mb-4">
        <button type="submit" class="btn btn-primary">Enviar</button>
        <button type="button" value="Limpar" onclick="resetar()" class="btn btn-light">Limpar</button>
        <a href="lista_clientes.php"><button type="button" class="btn btn-link">Voltar</button></a>
        
      </div>
    </form>
  </div>
</div>

<script>
  function resetar() {
    var form = document.getElementById("formCliente");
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