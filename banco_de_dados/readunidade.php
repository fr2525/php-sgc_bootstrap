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
$strsql = "select id, uni_cod,uni_desc ,uni_qtd from tb_unidades order by uni_cod LIMIT $inicio, $quantidade";
$querySelect = $link->query($strsql);

while ($registros = $querySelect->fetch_assoc()):

    $id = $registros['id'];
    $uni_cod  = $registros['uni_cod'];
    $uni_desc = $registros['uni_desc'];
    $uni_qtd  = $registros['uni_qtd'];
    
    echo "<tr>";
    echo "<td>$uni_cod</td>";
    echo "<td >$uni_desc</td>";
    echo "<td style='text-align: right'>$uni_qtd</td>";

    echo "<td style='text-align: right'><a href='editarUnidade.php?id=$id'><i class='material-icons'>edit</i></td>";
    
    echo "<td style='text-align: center'><a href='../banco_de_dados/deleteunidade.php?id=";
    echo $id."&tabela=tb_grupos&retorno=lista_unidades.php' " ;
    echo ' OnClick="javascript:return confirm(\'Deseja mesmo excluir a unidade \n: '.$uni_desc . ' ?\');">';
    echo "<i class='material-icons'>delete</i>";
   
    // echo " Excluir </a>";

	echo  "</td></tr>";


    echo "</tr>";
endwhile;

$_SESSION = []; // Limpa todas as variáveis da sessão

include_once 'paginacao.php';

 ?>   