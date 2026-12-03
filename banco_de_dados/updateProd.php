<?php
session_start();

include_once 'conexao.php';

$id = $_SESSION['id'];
/*
"select a.id,a.descricao as descricao,a.codbar,a.codgrupo, b.descricao as descgrupo,a.descresu
                            ,a.estinicial,a.estatual,a.minimo,a.unidade,a.codfor,c.nome as nomefor
                            ,a.indlucro,a.prevenda1,a.prevenda2,a.prevenda3,a.prevenda4, dtultvenda,dtcadastro
                            ,Ativo,PRD_CFO,PRD_IPI,PRD_CLF,PRD_ICM,Precocusto 
                            from tb_produtos a, tb_grupos b, tb_fornecedores c 
                            where a.id='$id' and a.codgrupo = b.id AND a.codfor = c.id;";

*/
$cpf_cnpj = preg_replace('/\D/', '', filter_input(INPUT_POST, 'cpf_cnpj', FILTER_SANITIZE_SPECIAL_CHARS));

$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS);
$numero = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_SPECIAL_CHARS);
$complemento = filter_input(INPUT_POST, 'complemento', FILTER_SANITIZE_SPECIAL_CHARS);
echo "complemento =" . $complemento;


$bairro = filter_input(INPUT_POST, 'bairro', FILTER_SANITIZE_SPECIAL_CHARS);
$cidade = filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_SPECIAL_CHARS);
$estado = filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_SPECIAL_CHARS);
$cep = filter_input(INPUT_POST, 'cep', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_SPECIAL_CHARS);
$celular = preg_replace('/\D/', '', filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_SPECIAL_CHARS));
$str_sql = "update tb_clientes SET cpf_cnpj = '$cpf_cnpj',nome ='$nome',endereco = '$endereco'
                ,numero = '$numero', complemento = '$complemento',bairro = '$bairro'
                ,cidade= '$cidade',estado = '$estado',cep = '$cep'
                ,email = '$email',celular = '$celular'
                WHERE id = '$id'";

$queryUpdate = $link->query($str_sql);


$affected_rows = mysqli_affected_rows($link);

if ($affected_rows == -1) {
    $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Problemas na atualização" . "</p></h5>";
    header("Location: ../public/editarCli.php?id=$id");
} else {
    if ($affected_rows > 0) {
        $_SESSION['msg'] = "<h5><p class='center green-text'>" . "Alteração efetuada com sucesso" . "</p></h5>";
        header("Location: ../public/editarCli.php?id=$id");
    } else {
        // Nada a alterar 
        echo "<script>
                alert('Nada a alterar!');
                window.location.href = '../public/lista_clientes.php';
              </script>";
    }
}
?>