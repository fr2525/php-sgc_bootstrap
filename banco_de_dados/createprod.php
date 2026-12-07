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

$_SESSION['descricao'] = $descricao;
$_SESSION['codbar'] = $codbar;
$_SESSION['codgrupo'] = $codgrupo;
$_SESSION['estinicial'] = $estinicial;
$_SESSION['estatual'] = $estatual;
$_SESSION['minimo'] = $minimo;
$_SESSION['unidade'] = $unidade;
$_SESSION['precocusto'] = $precocusto;
$_SESSION['indlucro'] = $indlucro;
$_SESSION['prevenda1'] = $prevenda1;
$_SESSION['prevenda2'] = $prevenda2;
$_SESSION['prevenda3'] = $prevenda3;
$_SESSION['prevenda4'] = $prevenda4;
$_SESSION['dtultvenda'] = $dtultvenda;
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
$querySelect = $link->query("SELECT codbar from tb_produtos where codbar = '$codbar'");

$affected_rows = mysqli_affected_rows($link);

if ($affected_rows > 0 ):
    $_SESSION['msg'] = "<h5><p class='center red-text'>" . "Produto já existente com esse código de barras" . "</p></h5>";
    header("Location: ../novoprod.php");
else :
    //$affected_rows = 0;
    $str_sql = "insert into tb_produtos (descricao,codbar,estinicial,estatual
                                ,minimo,unidade,precocusto,indlucro 
                                ,prevenda1,prevenda2,prevenda3,prevenda4
                                ,dtUltvenda) 
                                 values ('$descricao','$codbar',$estinicial,$estatual
                                 ,$minimo,'$unidade',$precocusto,$indlucro
                                 ,$prevenda1,$prevenda2,$prevenda3,$prevenda4
                                 ,'$dtultvenda')";
    
echo "sql = " . $str_sql;
exit();

    $queryInsert = $link->query($str_sql);
    $affected_rows = mysqli_affected_rows($link);
    if ($affected_rows > 0) :
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Cadastro efetuado com sucesso" . "</p></h5>";
        header("Location:../public/lista_produtos.php");
        session_unset();
    endif;
endif;
