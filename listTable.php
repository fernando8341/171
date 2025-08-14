<?php
session_start();
$chavepixtop  = file_get_contents('pix_cod3r.txt');
$valor_padrao = '81.90';
$valor_multa  = '0.00';
$juros        = '0.00';
$valor_total  = $valor_padrao + $valor_multa + $juros;
echo '
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Janeiro/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="pago situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Liquidado</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">-</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">-</td>
  <td class="vencimento updatable text-center">-</td>
  <td class="acolhimento updatable text-center">-</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Fevereiro/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/03/2025</td>
  <td class="acolhimento updatable text-center">20/03/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Março/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">22/04/2025</td>
  <td class="acolhimento updatable text-center">22/04/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Abril/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/05/2025</td>
  <td class="acolhimento updatable text-center">20/05/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Maio/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/06/2025</td>
  <td class="acolhimento updatable text-center">20/06/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Junho/2025</td>
  <td class="text-center">SIM</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">21/07/2025</td>
  <td class="acolhimento updatable text-center">21/07/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_total.'" data-total="'.$valor_total.'">
  </td>
  <td>Julho/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="devedor situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">Devedor</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/08/2025</td>
  <td class="acolhimento updatable text-center">20/08/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_total.'" data-total="'.$valor_total.'">
  </td>
  <td>Agosto/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">A vencer</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">23/09/2025</td>
  <td class="acolhimento updatable text-center">23/09/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Setembro/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">A Vencer</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/10/2025</td>
  <td class="acolhimento updatable text-center">20/10/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Outubro/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">A Vencer</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">21/11/2025</td>
  <td class="acolhimento updatable text-center">21/11/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Novembro/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">A Vencer</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">22/12/2025</td>
  <td class="acolhimento updatable text-center">22/12/2025</td>
</tr>
<tr class="pa">
  <td class="selecionar text-center">
    <input type="checkbox" class="paSelecionado" name="pa" value="'.$valor_padrao.'" data-total="'.$valor_padrao.'">
  </td>
  <td>Dezembro/2025</td>
  <td class="text-center">NÃO</td>
  <td class="text-center" data-toggle="popover" data-original-title="" title="">-</td>
  <td class="situacaoPa text-center" data-toggle="popover" data-content="" data-original-title="" title="">A Vencer</td>
  <td class="principal updatable text-center" data-toggle="popover" data-content="" data-original-title="" title="">R$ 81,90</td>
  <td class="multa updatable text-center">-</td>
  <td class="juros updatable text-center">-</td>
  <td class="total updatable text-center">R$ '.number_format($valor_padrao,2,',','.').'</td>
  <td class="vencimento updatable text-center">20/01/2026</td>
  <td class="acolhimento updatable text-center">20/01/2026</td>
</tr>
<script type="text/javascript">
function formatCurrency(value)
{
  return new Intl.NumberFormat("pt-BR", {style: "currency", currency: "BRL"}).format(value);
}
function gerarQRCodeDinamico(chavePix, nome, cidade, valor)
{
  var urlAPI = "https://gerarqrcodepix.com.br/api/v1?";
  urlAPI += "nome=" + encodeURIComponent(nome);
  urlAPI += "&cidade=" + encodeURIComponent(cidade);
  urlAPI += "&valor=" + encodeURIComponent(valor);
  urlAPI += "&saida=qr";
  urlAPI += "&txid=PGMEI";
  urlAPI += "&chave=" + encodeURIComponent(chavePix);
  $("#qrcode").attr("src", urlAPI);
}
$(document).ready(function()
{
  var totalVal = 0;
  $(":checkbox").click(function()
  {
    var valorVal = parseFloat($(this).val());

    if ($(this).is(":checked"))
    {
      totalVal += valorVal;
    }
    else
    {
      totalVal -= valorVal;
    }
    var valorExibir = formatCurrency(totalVal);
    $("#valor").val(valorExibir);
    });
    $("#btnEmitirDas").on("click", function(e)
    {
      $("#btnEmitirDas").addClass("ladda-button");
      $("#btnEmitirDas").attr("data-loading","");
      $("#btnEmitirDas").attr("disabled","");
      e.preventDefault();
      Notificacao.Show("error", "Apurar/Gerar DAS temporariamente desativada. Por favor, utilize a opção \"Pagar Online\".");
      $("#btnEmitirDas").removeClass("ladda-button");
      $("#btnEmitirDas").removeAttr("data-loading","");
      $("#btnEmitirDas").removeAttr("disabled","");
      return;
    });
    $("#btnPagarOnline").on("click", function(e)
    {
      $("#btnPagarOnline").addClass("ladda-button");
      $("#btnPagarOnline").attr("data-loading","");
      $("#btnPagarOnline").attr("disabled","");
      e.preventDefault();
      var valor = parseFloat(totalVal).toFixed(2);

      if (valor === "0.00")
      {
        $("#btnPagarOnline").removeClass("ladda-button");
        $("#btnPagarOnline").removeAttr("data-loading","");
        $("#btnPagarOnline").removeAttr("disabled","");
        Notificacao.Show("error", "Você não possui débitos a pagar. Por favor, selecione os débitos.");        
        return;
      }
      gerarQRCodeDinamico("'.$chavepixtop.'", "PAGAMENTOS", "SAOPAULO", valor);
      pix = new Pix("'.$chavepixtop.'", "PGMEI", "PAGAMENTO", "SAOPAULO", "PGMEI", valor);

      if (pix.getPayload() != null)
      {
        document.getElementById("copiacola").value = pix.getPayload();
      }
      console.log("Enviando valor:", valor);
      $.post("gerar_pix.php", {
        cnpj: "'.$_SESSION['cnpj'].'",
        nomecnpj: "'.$_SESSION['nome'].'",
        valor: valor
      }, function(data)
      {
        if (data === "success")
        {
          $("#valorDisplay").text(formatCurrency(valor));
          $("#main").removeClass("hidden");
          $("#pix").removeClass("hidden");
          $("#btnPagarOnline").removeClass("ladda-button");
          $("#btnPagarOnline").removeAttr("data-loading","");
          $("#btnPagarOnline").removeAttr("disabled","");
        }
        else
        {
          alert("Erro ao gerar o PIX.");
          $("#btnPagarOnline").removeClass("ladda-button");
          $("#btnPagarOnline").removeAttr("data-loading","");
          $("#btnPagarOnline").removeAttr("disabled","");
        }
      });
    });
  });
</script>';
?>