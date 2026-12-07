<?php
session_start();
include_once 'conexao.php';

$id = $_SESSION['id'];

$uni_cod  = filter_input(INPUT_POST, 'uni_cod', FILTER_SANITIZE_SPECIAL_CHARS);
$uni_desc  = filter_input(INPUT_POST, 'uni_desc', FILTER_SANITIZE_SPECIAL_CHARS);
$uni_qtd    = filter_input(INPUT_POST, 'uni_qtd', FILTER_SANITIZE_SPECIAL_CHARS);

$str_sql = "update tb_unidades SET uni_cod = '$uni_cod' ,uni_desc ='$uni_desc',uni_qtd = '$uni_qtd' WHERE id = '$id'";

$queryUpdate = $link->query($str_sql);
$affected_rows = mysqli_affected_rows($link);

if ($affected_rows == -1) {
    $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Problemas na atualização" . "</p></h5>";
    header("Location: ../public/editarunidade.php?id=$id");
} else {
    if ($affected_rows > 0) {
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Alteração efetuada com sucesso" . "</p></h5>";
        header("Location: ../public/editarunidade.php?id=$id");
    } else {
        // Nada a alterar 
        echo "<script>
                alert('Nada a alterar!');
                window.location.href = '../public/lista_unidades.php';
              </script>";
    }
}

?>

