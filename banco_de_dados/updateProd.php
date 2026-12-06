<?php
session_start();

include_once 'conexao.php';

$id = $_SESSION['id'];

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
$celular = preg_replace('/\D/', '', filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_SPECIAL_CHARS));

$str_sql = "update tb_produtos SET descricao = '$descricao',codbar ='$codbar'
                ,estinicial = '$estinicial', estatual = '$estatual',minimo = '$minimo'
                ,unidade = '$unidade',precocusto = '$precocusto',indlucro = '$indlucro'
                ,prevenda1 = '$prevenda1',prevenda2 = '$prevenda2',prevenda3 = '$prevenda3'
                ,prevenda4 = '$prevenda4',dtUltvenda = '$dtultvenda'
                WHERE id = '$id'";

$queryUpdate = $link->query($str_sql);                

$affected_rows = mysqli_affected_rows($link);

if ($affected_rows == -1) {
    $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Problemas na atualização" . "</p></h5>";
    header("Location: ../public/editarProd.php?id=$id");
} else {
    if ($affected_rows > 0) {
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Alteração efetuada com sucesso" . "</p></h5>";
        header("Location: ../public/editarProd.php?id=$id");
    } else {
        // Nada a alterar 
        echo "<script>
                alert('Nada a alterar!');
                window.location.href = '../public/lista_clientes.php';
              </script>";
    }
}
?>