<?php
include_once 'conexao.php';

//A quantidade de valor a ser exibida
$quantidade = 6;
//a pagina atual
$pagina     = (isset($_GET['pagina'])) ? (int)$_GET['pagina'] : 1;
//Calcula a pagina de qual valor será exibido
$inicio     = ($quantidade * $pagina) - $quantidade;

//SQL para saber o total
$sqlTotal   = "SELECT id FROM tb_unidades";

//Monta o SQL com LIMIT para exibição dos dados  
$strsql = "select id, descricao,e_s from tb_tipomov order by descricao LIMIT $inicio, $quantidade";
$querySelect = $link->query($strsql);

while ($registros = $querySelect->fetch_assoc()):

    $id = $registros['id'];
    $descricao  = $registros['descricao'];
    $e_s = $registros['e_s'];
    
    echo "<tr>";
    echo "<td>$descricao</td>";
    echo "<td >$e_s</td>";
    
    echo "<td style='text-align: right'><a href='editartipomov.php?id=$id'><i class='material-icons'>edit</i></td>";
    
    echo "<td style='text-align: center'><a href='../banco_de_dados/delete.php?id=";
    echo $id."&tabela=tb_tipomov&retorno=lista_tiposmov.php' " ;
    echo ' OnClick="javascript:return confirm(\'Deseja mesmo excluir a tipo de movimentação \n: '.$descricao . ' ?\');">';
    echo "<i class='material-icons'>delete</i>";
   
    // echo " Excluir </a>";

	echo  "</td></tr>";


    echo "</tr>";
endwhile;

$_SESSION = []; // Limpa todas as variáveis da sessão

include_once 'paginacao.php';

 ?>   