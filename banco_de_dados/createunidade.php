<?php
session_start();
include_once 'conexao.php';
include_once '../valida.php';

$uni_cod  = filter_input(INPUT_POST, 'uni_cod',  FILTER_SANITIZE_SPECIAL_CHARS);
$uni_desc = filter_input(INPUT_POST, 'uni_desc', FILTER_SANITIZE_SPECIAL_CHARS);
$uni_qtd  = filter_input(INPUT_POST, 'uni_qtd', FILTER_SANITIZE_SPECIAL_CHARS);

$_SESSION['uni_cod'] = $uni_cod;
$_SESSION['uni_desc'] = $uni_desc;
$_SESSION['uni_qtd'] = $uni_qtd;

$str_sql = "insert into tb_unidades (uni_cod,uni_desc,uni_qtd) 
                                 values ( '$uni_cod','$uni_desc',$uni_qtd)";
    
    $queryInsert = $link->query($str_sql);
    $affected_rows = mysqli_affected_rows($link);
    if ($affected_rows > 0) :
        session_unset();
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Cadastro efetuado com sucesso" . "</p></h5>";
        header("Location:../public/novaunidade.php");
        
    endif;

