<?php
session_start();
include_once 'conexao.php';

$id = $_SESSION['id'];

$descricao  = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
$e_s  = filter_input(INPUT_POST, 'e_s', FILTER_SANITIZE_SPECIAL_CHARS);

$str_sql = "update tb_tipomov SET descricao = '$descricao' ,e_s ='$e_s' WHERE id = '$id'";

$queryUpdate = $link->query($str_sql);
$affected_rows = mysqli_affected_rows($link);

if ($affected_rows == -1) {
    $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Problemas na atualização" . "</p></h5>";
    header("Location: ../public/editartipomov.php?id=$id");
} else {
    if ($affected_rows > 0) {
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Alteração efetuada com sucesso" . "</p></h5>";
        header("Location: ../public/editartipomov.php?id=$id");
    } else {
        // Nada a alterar 
        echo "<script>
                alert('Nada a alterar!');
                window.location.href = '../public/lista_tiposmov.php';
              </script>";
    }
}

?>

