<?php
session_start();
include_once '../includes/header.inc.php';
include_once '../includes/menu.inc.php';
include_once('../banco_de_dados/conexao.php');
include_once '../funcoes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$_SESSION['id'] = $id;
$str_sql = "select a.id,a.descricao as descricao,a.codbar,a.codgrupo, b.descricao as descgrupo,a.descresu
                            ,a.estinicial,a.estatual,a.minimo,a.unidade,a.codfor
                            ,a.indlucro,a.prevenda1,a.prevenda2,a.prevenda3,a.prevenda4, dtultvenda,dtcadastro
                            ,Ativo,PRD_CFO,PRD_IPI,PRD_CLF,PRD_ICM,Precocusto 
                            from tb_produtos a, tb_grupos b 
                            where a.id='$id' and a.codgrupo = b.id;";

//echo "str_sql " . $str_sql;
//exit();

$querySelect = $link->query($str_sql);

if ($querySelect->num_rows == 0) {
    echo "<script>alert('Problema no cadastro de produtos, não encontrou algum registro relacionado')</script>";
    echo "<script>location.href='lista_produtos.php'</script>";
    exit();
}
;

while ($registros = $querySelect->fetch_assoc()):
    $id = $registros['id'];
    $descricao = $registros['descricao'];
    $prevenda1 = $registros['prevenda1'];
    $prevenda2 = $registros['prevenda2'];
    $prevenda3 = $registros['prevenda3'];
    $prevenda4 = $registros['prevenda4'];
    $codbar = $registros['codbar'];
    $codgrupo = $registros['codgrupo'];
    $descresu = $registros['descresu'];
    $estinicial = $registros['estinicial'];
    $estatual = $registros['estatual'];
    $minimo = $registros['minimo'];
    $unidade = $registros['unidade'];
    $codfor = $registros['codfor'];
    $indlucro = $registros['indlucro'];
    $dtultvenda = $registros['dtultvenda'];
    $dtcadastro = $registros['dtcadastro'];
    //$Ativo = ($registros['Ativo'] = 1) ? 'Sim' : 'Não';
    $Ativo = $registros['Ativo'];
    $Precocusto = $registros['Precocusto'];
endwhile;

?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center bg-light p-3 mb-4">
        <!-- Conteúdo do lado esquerdo (um texto, por exemplo) -->
        <div>
            <span class="fw-bold">Edição de Produto</span>
            <?php
            if (isset($_SESSION['msg'])):
                echo $_SESSION['msg'];
                session_unset();
            endif;
            ?>
        </div>
    </div>
    <div class="container border" style="background-color: #e0d9c0;">
        <form action="../banco_de_dados/updateProd.php" id="formEditarprod" method="post" class="col-12">
            <div class="row mb-4">
                <!-- Campo descricao -->
                <div class="input-field col-8">
                    <label for="descricao">Descricao</label>
                    <input type="text" class="form-control" name="descricao" id="descricao"
                        value="<?php echo $descricao ?>" maxlength="60" required autofocus>
                </div>
                <div class="input-field col-2">
                    <label for="codbar">Cod. Barra</label>
                    <input type="text" class="form-control" name="codbar" id="codbar" value="<?php echo $codbar ?>"
                        maxlength="13" required>
                </div>
                <!-- Unidade -->
                <div class="input-field col-2">
                    <label for="unidade">Unidade</label>
                    <select name="uni_cod[]" id="unidade" class="form-select">
                        <!-- <option disabled> Clique para escolher </option>  -->
                        <?php
                        $querySelect = $link->query("select uni_cod, uni_desc from tb_uni ");
                        while ($registros = $querySelect->fetch_assoc()):
                            $id = $registros['uni_cod'];
                            $desc = $registros['uni_desc'];
                            if ($id == $unidade) {
                                echo '<option selected="seleted" value=' . $id . '>' . $desc . '</option>';
                            } else {
                                echo '<option value=' . $id . '>' . $desc . '</option>';
                            }
                        endwhile;
                        echo '</select>';

                        ?>
                </div>
            </div>
            <!-- seleção do grupo para ver o codigo pela descricao  -->
            <div class="row mb-4">
                <div class="input-field col-4">
                    <label for="codgrupo">Grupo do produto</label>
                    <select name="codgrupo[]" id="codgrupo" class="form-select">
                        <!-- <option disabled>Clique para escolher </option>  -->
                        <?php
                        $querySelect = $link->query("select id, descricao as grupo from tb_grupos ");
                        while ($registros = $querySelect->fetch_assoc()):
                            $id = $registros['id'];
                            $grupo = $registros['grupo'];
                            if ($id == $codgrupo) {
                                echo '<option selected="seleted" value=' . $id . '>' . $grupo . '</option>';
                            } else {
                                echo '<option value=' . $id . '>' . $grupo . '</option>';
                            }
                        endwhile;
                        echo '</select>';

                        ?>
                </div>
                <!-- Campo Ativo/Inativo -->
                
                <div class="input-field col-6 mt-5 d-flex justify-content-end">
                  <?php if ($Ativo ==1) {
                  ?>    
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="btnativo" id="btnativo" checked>
                        <label class="form-check-label" for="btnativo">
                            Ativo
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="btnativo" id="btnInativo">
                        <label class="form-check-label" for="btnativo">
                            Inativo
                        </label>
                    </div>
                  
                <?php } 
                    else {
                        ?>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="btnativo" id="btnativo" >
                        <label class="form-check-label" for="btnativo">
                            Ativo
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="btnativo" id="btnInativo" checked>
                        <label class="form-check-label" for="btnativo">
                            Inativo
                        </label>
                    </div>
                <?PHP
                  }       
                    
                  ?>

</div>
  
            </div>
            <div class="row mb-4">
                <!-- Quero um card aqui - inicio-->
                <!-- Campo precocusto -->
                <div class="input-field col-1">
                    <label for="Precocusto">R$ Custo</label>
                    <input type="text" class="form-control" name="Precocusto" id="Precocusto"
                        value="<?php echo number_format($Precocusto, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>

                <!-- Campo indice de lucro -->
                <div class="input-field col-1">
                    <label for="indlucro">% Lucro</label>
                    <input type="text" class="form-control" name="indlucro" id="indlucro"
                        value="<?php echo number_format($indlucro, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>
     
                <!-- Campo prevenda1 -->
                <div class="input-field col-1">
                    <label for="prevenda1">Preço 1</label>
                    <input type="text" class="form-control" name="prevenda1" id="prevenda1"
                        value="<?php echo number_format($prevenda1, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>

                <!-- Campo prevenda2 -->
                <div class="input-field col-1">
                    <label for="prevenda2">Preço 2</label>
                    <input type="text" class="form-control" name="prevenda2" id="prevenda2"
                        value="<?php echo number_format($prevenda2, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>
                <!-- Campo prevenda3 -->
                <div class="input-field col-1">
                    <label for="prevenda3">Preço 3</label>
                    <input type="text" class="form-control" name="prevenda3" id="prevenda3"
                        value="<?php echo number_format($prevenda3, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>
                <!-- Campo prevenda4 -->
                <div class="input-field col-1">
                    <label for="prevenda4">Preço 4</label>
                    <input type="text" class="form-control" name="prevenda4" id="prevenda4"
                        value="<?php echo number_format($prevenda4, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>
                <!-- Quero um card aqui - Fim-->
   <!--         </div>
            <div class="row mb-4">  -->

                <!-- Quero outro card aqui - inicio-->
                <!-- Estoque  Inicial -->
                <div class="input-field col-1">
                    <label for="estinicial">Est.inicial</label>
                    <input type="text" class="form-control" name="estinicial" id="estinicial"
                        value="<?php echo number_format($estinicial, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>

                <!-- Estoque  Atual -->
                <div class="input-field col-1">
                    <label for="estatual">Est.atual</label>
                    <input type="text" class="form-control" name="estatual" id="estatual"
                        value="<?php echo number_format($estatual, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>

                <!-- Campo Estoque Minimo -->
                <div class="input-field col-1">
                    <label for="minimo">Est. minimo</label>
                    <input type="text" class="form-control" name="minimo" id="minimo"
                        value="<?php echo number_format($minimo, 2, ',', '.'); ?>"
                        onblur="javascript:this.value=formataValor(this.value);">

                </div>

                <!-- Ultima venda -->
                <div class="input-field col-2 campo-menor">
                    <label for="dtultvenda">Ult.venda</label>
                    <input type="text" class="form-control" name="dtultvenda" id="dtultvenda"
                        value="<?php echo date('d/m/Y', strtotime($dtultvenda)); ?>" maxlength="10">

                </div>
                <!-- dtcadastro -->
                <div class="input-field col-2 campo-menor">
                    <label for="dtcadastro">Dta.cadastro</label>
                    <input type="text" class="form-control" disabled name="dtcadastro" id="dtcadastro"
                        value="<?php echo date('d/m/Y', strtotime($dtcadastro)); ?>" maxlength="10">

                </div>
                <!-- Quero outro card aqui - Fim -->

            </div>

            <!-- Outros campos -->
            <div class="row mb-4">

                <!-- Fornecedor -->
                <div class="input-field col-12">
                    <label for="codfor">Fornecedor</label>
                    <select name="codfor[]" id="codfor" class="form-select">
                        <!-- <option disabled>Clique para escolher </option>  -->
                        <?php
                        $querySelect = $link->query("select id, nome from tb_fornecedores ");
                        while ($registros = $querySelect->fetch_assoc()):
                            $id = $registros['id'];
                            $nome = $registros['nome'];
                            if ($id == $codfor) {
                                echo '<option selected="seleted" value=' . $id . '>' . $nome . '</option>';
                            } else {
                                echo '<option value=' . $id . '>' . $nome . '</option>';
                            }
                        endwhile;
                        echo '</select>';

                        ?>
                </div>

            </div>

            <!-- Outros campos -->
            <div class="row">

            </div>

            <!--
   dtultvenda , 
   dtcadastro , 
   Ativo      ,
   PRD_CFO    ,
   PRD_IPI    , 
   PRD_SIT    ,
   PRD_CLF    ,
   PRD_QTU    , 
   PRD_DCA    , 
   PRD_VLA    , 
   PRD_DCM    , 
   PRD_ICM    , 
   PRD_DCP    , 
   PRD_TPP    ,
        -->

            <!-- Botões -->
            <div class="container mb-4 mt-4">
                <button type="submit" class="btn btn-primary">Alterar</button>
                <a href="lista_produtos.php"><button type="button" class="btn btn-link">Voltar</button></a>
            </div>
        </form>
    </div>
</div>

<?php include_once('../includes/footer.inc.php') ?>