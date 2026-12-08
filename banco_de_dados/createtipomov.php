<?php
session_start();
include_once 'conexao.php';
include_once '../valida.php';

$descricao  = filter_input(INPUT_POST, 'descricao',  FILTER_SANITIZE_SPECIAL_CHARS);
$e_s = filter_input(INPUT_POST, 'e_s', FILTER_SANITIZE_SPECIAL_CHARS);

$_SESSION['descricao'] = $descricao;
$_SESSION['e_s'] = $e_s;

$str_sql = "insert into tb_tipomov (descricao,e_s) 
                                 values ( '$descricao','$e_s')";
    
    $queryInsert = $link->query($str_sql);
    $affected_rows = mysqli_affected_rows($link);
    if ($affected_rows > 0) :
        session_unset();
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Cadastro efetuado com sucesso" . "</p></h5>";
        header("Location:../public/novotipomov.php");
        
    endif;

