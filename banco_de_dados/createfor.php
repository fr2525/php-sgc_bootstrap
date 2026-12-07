<?php
session_start();
include_once 'conexao.php';
include_once '../valida.php';

$cpf_cnpj  = preg_replace('/\D/', '', filter_input(INPUT_POST, 'cpf_cnpj',  FILTER_SANITIZE_SPECIAL_CHARS));
$nome    = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$endereco    = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS);
$bairro    = filter_input(INPUT_POST, 'bairro', FILTER_SANITIZE_SPECIAL_CHARS);
$cidade   = filter_input(INPUT_POST, 'cidade', FILTER_VALIDATE_EMAIL);
$estado  = filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_SPECIAL_CHARS);
$cep    = filter_input(INPUT_POST, 'cep', FILTER_SANITIZE_SPECIAL_CHARS);
$email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$telefone  = preg_replace('/\D/', '',filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS));
$celular  = preg_replace('/\D/', '', filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_SPECIAL_CHARS));

$_SESSION['cpf_cnpj'] = $cpf_cnpj;

$_SESSION['nome'] = $nome;
$_SESSION['endereco'] = $email;
$_SESSION['bairro'] = $bairro;
$_SESSION['cidade'] = $cidade;
$_SESSION['estado'] = $estado;
$_SESSION['cep'] = $cep;
$_SESSION['email'] = $email;
$_SESSION['telefone'] = $telefone;
$_SESSION['celular'] = $celular;
/*
if(validaCPF($cpf) == false) :
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "CPF inválido" . "</p></h5>";
    header("Location: ../novocli.php");
    exit;
endif;
*/
if ($nome == "") {
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Favor entrar com um nome." . "</p></h5>";
    header("Location: ../public/novofor.php");
    //exit;
}

if (filter_var($email, FILTER_VALIDATE_EMAIL) == false) {
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "e-mail é inválido." . "</p></h5>";
    header("Location: ../public/novofor.php");
 //   exit;
}
/*
if(validaCelular($celular) == false) :
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Número de telefone inválido" . "</p></h5>";
    header("Location: ../novocli.php");
    exit;
endif;
*/
$querySelect = $link->query("SELECT cpf_cnpj from tb_fornecedores where cpf_cnpj = '$cpf_cnpj'");

$affected_rows = mysqli_affected_rows($link);

if ($affected_rows > 0 ):
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Fornecedor já cadastrado com esse CPF/CNPJ" . "</p></h5>";
    header("Location: ../public/novofor.php");
else :
    //$affected_rows = 0;
    $str_sql = "insert into tb_fornecedores (cpf_cnpj,nome,endereco,bairro,cidade,estado,cep,email,telefone,celular) 
                                 values ( '$cpf_cnpj','$nome','$endereco','$bairro','$cidade','$estado','$cep','$email','$telefone','$celular')";
    
    $queryInsert = $link->query($str_sql);
    $affected_rows = mysqli_affected_rows($link);
    if ($affected_rows > 0) :
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Cadastro efetuado com sucesso" . "</p></h5>";
        header("Location:../public/lista_fornece.php");
        session_unset();
    endif;
endif;
