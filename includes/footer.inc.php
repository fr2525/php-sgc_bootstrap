<!-- Arquivos Jquery e Materialize -->
<script type="text/javascript" src="../libs/js/jquery-3.5.1.min.js"></script>

<script type="text/javascript" src="../libs/js/jquery.mask.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script type="text/javascript" src="../libs/js/funcoes.js"></script>

<!-- Inicialização Jquery - Inicio -->
<script type="text/javascript">
  $(document).ready(function() {
    $(".dropdown-trigger").dropdown();
    $('select').formSelect();
    $('.modal').modal();
  });
</script>
<!-- Inicialização Jquery - Fim -->

<!-- ENTER no lugar do TAB - Inicio --> 
<script>
document.addEventListener('keydown', function (event) {
  if (event.key === 'Enter') {
    const target = event.target;
    const isField = target.matches('input, select, textarea');
    const isSubmitOrTextarea =
      target.type === 'submit' ||
      target.type === 'button' ||
      target.tagName === 'TEXTAREA';

    if (!isField || isSubmitOrTextarea) return;

    event.preventDefault();

    const focusable = Array.from(
      document.querySelectorAll('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled])')
    ).filter(el => el.offsetParent !== null);

    const index = focusable.indexOf(target);
    if (index > -1 && index < focusable.length - 1) {
      focusable[index + 1].focus();
    }
  }
});
</script>
<!-- ENTER no lugar do TAB - Fim --> 

<!-- Mascara nos campos - Inicio --> 
<script>
  $("#cnpj").mask("99.999.999/9999-99");
  $("#cpf").mask("000.000.000-00");
  $("#cep").mask("00000-000");
  $("#data").mask("00/00/0000");
  $("#datan").mask("00/00/0000");
  $("#telefone").mask("(00) 0000-0000");
  $("#celular").mask("(00) 00000-0000");
</script>
<!-- Mascara nos campos - Fim --> 
<script>
.tabela-centralizada {
  width: 80%; /* precisa ser menor que 100% para sobrar espaço */
  margin: 0 auto;
}
</script>

</body>

</html>