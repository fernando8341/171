<?php
session_start();
$_SESSION['cnpj'] = $_POST['cnpj'];
$newPJ = str_replace(array('.','/','-'),'',$_SESSION['cnpj']);

// Usar a nova API FastAPI
$api_url = "https://api-emissor-mei.preview.emergentagent.com/api/cnpj/consultar";

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL            => $api_url,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING       => "",
  CURLOPT_MAXREDIRS      => 10,
  CURLOPT_TIMEOUT        => 30,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST  => "POST",
  CURLOPT_HTTPHEADER     => array(
    "Content-Type: application/json"
  ),
  CURLOPT_POSTFIELDS     => json_encode(array("cnpj" => $newPJ))
));

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$retornoData = json_decode($response, true);

if ($http_code == 200 && isset($retornoData['success']) && $retornoData['success']) {
    $_SESSION['nome'] = $retornoData['data']['company_name'];
    $_SESSION['cnpj_formatted'] = $retornoData['data']['formatted_cnpj'];
} else {
    // Fallback - caso a API não funcione
    $_SESSION['nome'] = "Empresa não encontrada";
    $_SESSION['cnpj_formatted'] = $newPJ;
    
    // Log do erro para debug
    error_log("Erro na consulta CNPJ: " . ($retornoData['detail'] ?? 'Erro desconhecido'));
}
?>
<!DOCTYPE html>
<html lang="pt-br" style="" class=" js flexbox flexboxlegacy canvas canvastext webgl no-touch geolocation postmessage no-websqldatabase indexeddb hashchange history draganddrop websockets rgba hsla multiplebgs backgroundsize borderimage borderradius boxshadow textshadow opacity cssanimations csscolumns cssgradients cssreflections csstransforms csstransforms3d csstransitions fontface generatedcontent video audio localstorage sessionstorage webworkers no-applicationcache svg inlinesvg smil svgclippaths">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=9; IE=8; IE=7; IE=EDGE">
  <meta http-equiv="content-language" content="pt-br">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
  <title>PGMEI - Programa Gerador de DAS do Microempreendedor Individual</title>
  <link href="assets/css/pgmei.css" rel="stylesheet">
  <script src="assets/js/modernizr.js"></script>
  <style type="text/css"></style>
</head>
<body>
  <div class="container-fluid">
    <header class="row">
      <h3>
        <span class="label label-success">
          <img alt="Brand" src="assets/img/logo-simples.png"> PGMEI
        </span>
      </h3>
      <h4 class="text-success">Programa Gerador de DAS do Microempreendedor Individual</h4>
    </header>
    <section class="row">
      <nav class="navbar navbar-default" role="navigation">
        <div class="container-fluid bg-success">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbarCollapse" aria-expanded="false" aria-controls="navbar">
              <span class="sr-only">Toggle navigation</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
          </div>
          <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="nav navbar-nav">
              <li>
                <a href="">
                  <span class="glyphicon glyphicon-home" aria-hidden="true"></span> Inicio
                </a>
              </li>
              <li>
                <a href="debito.php?<?php echo sha1(rand()) ?>">
                  <span class="glyphicon glyphicon-check" aria-hidden="true"></span> Emitir Guia de Pagamento (DAS)
                </a>
              </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
              <li>
                <a href="./">
                  <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span> Sair
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </section>
    <section class="row" role="contentinfo">
      <ul class="list-group">
        <li class="list-group-item">
          <ul class="list-inline">
            <li>
              <strong>CNPJ:</strong> <?php echo $_SESSION['cnpj_formatted'] ?? $_SESSION['cnpj'] ?>
            </li>
            <li>
              <strong>Nome:</strong> <?php echo $_SESSION['nome'] ?>
            </li>
          </ul>
        </li>
      </ul>
    </section>
    <section class="row">
      <div class="well col-md-12" role="main">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="panel panel-default">
                <div class="panel-body">
                  <p class="text-center"> A contagem da carência (quantidade de contribuições necessárias para ter direito aos benefícios previdenciários) inicia-se a partir do <strong>PRIMEIRO PAGAMENTO EM DIA</strong>. </p>
                  <p class="text-center">O MEI, mesmo sem faturamento, deve pagar mensalmente o DAS (Guia de pagamento).</p>
                  <p class="text-center">Caso o DAS não tenha sido pago até a data de vencimento, o MEI deve emitir e pagar o novo DAS (Guia de Pagamento) com acréscimos legais (multa e juros). </p>
                  <p class="text-center">Caso tenha dúvidas sobre o PGMEI, clique em "Ajuda".</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <footer class="row  clearfix">
      <div class="pull-left">
        <p class="text-success">
          <strong> Versão: 3.14.1 </strong>
        </p>
      </div>
      <div class="pull-right">
        <img src="assets/img/marca_Simples_entes.png" alt="">
      </div>
    </footer>
  </div>
  <script src="assets/js/jquery.js"></script>
  <script src="assets/js/bootstrap.js"></script>
  <script src="assets/js/ladda.js"></script>
  <script src="assets/js/toastr.js"></script>
  <script src="assets/js/select.js"></script>
  <script src="assets/js/pgmei_old.js"></script>
  <script src="assets/js/pgmei_layout.js"></script>
</body>
</html>