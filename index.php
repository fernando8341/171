<?php

ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);

session_start();
date_default_timezone_set('America/Sao_Paulo');
function getBrowser()
{
  $user_agent = $_SERVER['HTTP_USER_AGENT'];
  if (strpos($user_agent, 'Opera') || strpos($user_agent, 'OPR/')) return 'Opera';
  if (strpos($user_agent, 'Edge')) return 'Edge';
  if (strpos($user_agent, 'Chrome')) return 'Chrome';
  if (strpos($user_agent, 'Safari')) return 'Safari';
  if (strpos($user_agent, 'Firefox')) return 'Firefox';
  if (strpos($user_agent, 'MSIE') || strpos($user_agent, 'Trident/7')) return 'Internet Explorer';
  return 'Other';
}
function getDevice()
{
  $user_agent = $_SERVER['HTTP_USER_AGENT'];
  if (strpos($user_agent, 'Mobile')) return 'Mobile';
  return 'Desktop';
}
function getIP()
{
  if (!empty($_SERVER['HTTP_CLIENT_IP']))
  {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
  }
  else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
  {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }
  else
  {
    $ip = $_SERVER['REMOTE_ADDR'];
  }
  return $ip;
}
function saveData()
{
  if (!isset($_SESSION['CONTAGEM_VISITANTE']))
  {
    $_SESSION['CONTAGEM_VISITANTE'] = getIP().'|'.getBrowser().'|'.getDevice()."\n";
    $file                           = fopen('cod3r_dados.txt', 'a');
    fwrite($file, $_SESSION['CONTAGEM_VISITANTE']);
    fclose($file);
  }
}
saveData();
$_SESSION['SPAM'] = $_GET['e'];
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
          <img alt="Brand" src="assets/img/logo-simples.png"> PGMEI </span>
        </h3>
        <h4 class="text-success">Programa Gerador de DAS do Microempreendedor Individual</h4>
      </header>
      <section class="row">
        <div class="well col-md-12" role="main">
          <div class="container">
            <div class="row">
              <div class="col-md-offset-3 col-md-5">
                <div class="panel panel-default">
                  <div class="panel-heading">
                    <h4 class="panel-title">Informe o numero completo do CNPJ</h4>
                  </div>
                  <div class="panel-body">
                    <script src="assets/js/api.js" async="" defer=""></script>
                    <script type="text/javascript">
                      function onSubmit(token)
                      {
                        document.getElementById('identificacao').submit();
                      }
                      function validate(event)
                      {
                        event.preventDefault();
                        hcaptcha.execute();
                      }
                    </script>
                    <form id="identificacao" method="post" action="emitir.php?<?php echo sha1(rand()) ?>" role="form">
                      <div class="form-group">
                        <div class="col-md-offset-1 col-md-8">
                          <div class="form-group">
                            <label for="cnpj" class="control-label">CNPJ completo:</label>
                            <input type="text" id="cnpj" class="form-control" name="cnpj" autocomplete="off" title="Deve ser informado CNPJ completo, inclusive com o digito verificador, sem separadores de numeros, pontos ou tracos.">
                            <br>
                            <div style="color: rgb(85, 85, 85); font-weight: 500; font-size: 8px; cursor: pointer; text-decoration: none; display: inline-block; line-height: 8px;">
                              <br>
                              <strong> Protegido por hCaptcha </strong>
                              <br>
                              <a class="link" tabindex="0" href="https://hcaptcha.com/privacy"> Privacidade</a> e <a class="link" tabindex="0" aria-label="Termos e Condicoes do hCaptcha" href="https://hcaptcha.com/terms"> Termos e condições.</a>.
                            </div>
                          </div>
                        </div>
                        <div class="col-md-offset-1 col-md-11">
                          <div class="form-group">
                            <button id="continuar" type="submit" class="btn btn-success ladda-button" data-style="slide-left">
                              <span class="ladda-label">Continuar</span>
                              <span class="ladda-spinner"></span>
                            </button>
                          </div>
                        </div>
                      </div>
                    </form>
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
    <script src="assets/js/hcaptchapgmei.js"></script>
    <form id="frmPagarOnline" target="_top" name="frmPagarOnline" method="post"></form>
  </body>
  </html>