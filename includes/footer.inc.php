<!-- Arquivos Jquery e Materialize -->
<script type="text/javascript" src="../libs/js/jquery-3.5.1.min.js"></script>

<script type="text/javascript" src="../libs/js/jquery.mask.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script type="text/javascript" src="../libs/js/funcoes.js"></script>

<!-- Inicialização Jquery -->
<script type="text/javascript">
  $(document).ready(function() {
    $(".dropdown-trigger").dropdown();
    $('select').formSelect();
    $('.modal').modal();
  });
</script>

<script>
  $("#cnpj").mask("99.999.999/9999-99");
  $("#cpf").mask("000.000.000-00");
  $("#cep").mask("00000-000");
  $("#data").mask("00/00/0000");
  $("#datan").mask("00/00/0000");
  $("#telefone").mask("(00) 0000-0000");
  $("#celular").mask("(00) 00000-0000");
</script>

</body>

</html>