<?php
session_start();
include_once 'conexao.php';
include_once '../valida.php';

$descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
$codbar = filter_input(INPUT_POST, 'codbar', FILTER_SANITIZE_SPECIAL_CHARS);
$codgrupo = filter_input(INPUT_POST, 'codgrupo', FILTER_SANITIZE_SPECIAL_CHARS);
$estinicial = str_replace(',', '.', filter_input(INPUT_POST, 'estinicial', FILTER_SANITIZE_SPECIAL_CHARS));
$estatual = str_replace(',', '.', filter_input(INPUT_POST, 'estatual', FILTER_SANITIZE_SPECIAL_CHARS));
$minimo = str_replace(',', '.', filter_input(INPUT_POST, 'minimo', FILTER_SANITIZE_SPECIAL_CHARS));
$unidade = filter_input(INPUT_POST, 'unidade', FILTER_SANITIZE_SPECIAL_CHARS);
$precocusto =  str_replace(',', '.', filter_input(INPUT_POST, 'precocusto', FILTER_SANITIZE_SPECIAL_CHARS));
$indlucro = str_replace(',', '.', filter_input(INPUT_POST, 'indlucro', FILTER_SANITIZE_SPECIAL_CHARS));
$prevenda1 =  str_replace(',', '.', filter_input(INPUT_POST, 'prevenda1', FILTER_SANITIZE_SPECIAL_CHARS));
$prevenda2 =  str_replace(',', '.', filter_input(INPUT_POST, 'prevenda2', FILTER_SANITIZE_SPECIAL_CHARS));
$prevenda3 = str_replace(',', '.', filter_input(INPUT_POST, 'prevenda3', FILTER_SANITIZE_SPECIAL_CHARS));
$prevenda4 = str_replace(',', '.', filter_input(INPUT_POST, 'prevenda4', FILTER_SANITIZE_SPECIAL_CHARS));
$dtultvenda = date("Y-m-d",strtotime(str_replace('/','-',filter_input(INPUT_POST, 'dtultvenda', FILTER_SANITIZE_SPECIAL_CHARS))));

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
if ($descricao == "") {
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Favor entrar com uma descrição." . "</p></h5>";
    header("Location: ../public/novoprod.php");
    //exit;
}

if (filter_var($email, FILTER_VALIDATE_EMAIL) == false) {
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "e-mail é inválido." . "</p></h5>";
    header("Location: ../´public/novofor.php");
 //   exit;
}
/*
if(validaCelular($celular) == false) :
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Número de telefone inválido" . "</p></h5>";
    header("Location: ../novocli.php");
    exit;
endif;
*/

$querySelect = $link->query("SELECT codbar from tb_produtos where codbar = '$codbar'");

$affected_rows = mysqli_affected_rows($link);

if ($affected_rows > 0 ):
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Fornecedor já cadastrado com esse CPF/CNPJ" . "</p></h5>";
    header("Location: ../novofor.php");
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
