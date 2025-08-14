<?php
session_start();
error_reporting(0);

define('MAX_ATTEMP', 4);

if (@$_SESSION['error'] >= 3)
{
  echo "<script>alert('Bye, suas chances acabaram.');location.href=\"https://www.google.com/erro\"</script>";
  exit();
}

$login = '8958227c88d4bb0dda7154d2b9d03b51d61b6345';
$pass  = '8958227c88d4bb0dda7154d2b9d03b51d61b6345';

if (isset($_POST['submit']))
{
  if (!isset($_SESSION['error']))
  {
    $_SESSION['error'] = 0;
  }

  $lgn = $_POST['lgn'];
  $pwd = $_POST['passkey'];

  if ($login != sha1(md5($lgn)) || sha1(md5($pwd)) != $pass)
  {
    $_SESSION['error'] = $_SESSION['error']+1;
    $chance            = MAX_ATTEMP - $_SESSION['error'];
    echo "<script>alert('Dados inválidos, voce possui mais $chance tentativas.');location.href=\"index.php?Dados_Invalidos\"</script>";
    unset($_POST['submit']);
    exit();
  }

  if ($login == sha1(md5($lgn)) || sha1(md5($pwd)) == $pass)
  {
    $_SESSION['login'] = $lgn;
    $_SESSION['senha'] = $pwd;
    echo "<script>location.href=\"index.php?paineldash\"</script>";
    unset($_POST['submit']);
    exit();
  }
}

if (!@$_SESSION['login'] || !@$_SESSION['senha']) { ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <title>Painel - Login</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link href="css/css" rel="stylesheet" type="text/css">
  <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <link href="css/simple-line-icons.min.css" rel="stylesheet" type="text/css">
  <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/bootstrap-switch.min.css" rel="stylesheet" type="text/css">
  <link href="css/select2.min.css" rel="stylesheet" type="text/css">
  <link href="css/select2-bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/components.min.css" rel="stylesheet" id="style_components" type="text/css">
  <link href="css/plugins.min.css" rel="stylesheet" type="text/css">
  <link href="css/login-4.min.css" rel="stylesheet" type="text/css">
  <link rel="shortcut icon" href="GreenDollar.ico">
</head>
<body class=" login">
  <div class="content">
    <form class="login-form" name="form" action="" method="post" novalidate="novalidate">
      <h3 class="form-title font-yellow-gold"><b>Login</b></h3>
      <div class="form-group">
        <label class="control-label visible-ie8 visible-ie9">Usuário</label>
        <input type="text" name="lgn" class="form-control form-control-solid placeholder-no-fix" placeholder="Usuário" autocomplete="off" required="" value="" aria-required="true">
      </div>
      <div class="form-group">
        <label class="control-label visible-ie8 visible-ie9">Senha</label>
        <input type="password" name="passkey" class="form-control form-control-solid placeholder-no-fix" placeholder="Senha" autocomplete="off" required="" value="" aria-required="true">
      </div>
      <div class="form-actions">
        <button type="submit" name="submit" class="btn yellow-gold uppercase">Login</button>
      </div>
    </form>
  </div>
  <div class="copyright"> <?php echo date('Y') ?> © Desenvolvido por&nbsp;
    <a href="javascript:void(0)">
      <font color="e61a47">{</font>
      <font color="ffffff">ScorpionCod3r</font>
      <font color="e61a47">}</font>
    </a>
  </div>
</body>
</html>
<?php } if (sha1(md5(@$_SESSION['login'])) == $login && sha1(md5(@$_SESSION['senha'])) == $pass) { ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Painel Cod3r</title>
  <link rel = "shortcut icon" type = "image/x-icon" href="GreenDollar.ico">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.1/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.3/b-2.0.1/b-colvis-2.0.1/b-html5-2.0.1/r-2.2.9/sl-1.3.3/datatables.min.css">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.3/css/select.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.1.1/css/dataTables.dateTime.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.2.2/darkly/bootstrap.min.css">
  <style>
    /* Define a cor do texto como branco */
    .text-branco {
        color: #FFFFFF;
    }
    
    /* Define a cor do texto como preto */
    .text-preto {
        color: #000;
    }
    
    /* Adiciona uma sombra preta ao texto */
    .shadow-preto {
      text-shadow: 12px 2px 12px #fff;
    }
    
    /* Adiciona uma sombra branca ao texto */
    .shadow-branco {
      text-shadow: 8px 2px 8px #fff;
    }
    .top-bar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 50px;
      background-color: #333;
      color: #fff;
    }

    .message {
      position: absolute;
      top: 50%;
      left: 0;
      transform: translateY(-50%);
      white-space: nowrap;
      animation: move 10s linear infinite alternate;
    }

    @keyframes move {
      from {
        left: 0;
      }
      to {
        left: calc(100% - 100px);
      }
    }
  </style>
</head>
<body>
  <div class="top-bar">
    <span class="message">CONTATO COD3R -> <a href="javascript:void(0)">clique aqui</a> <-</span>
  </div>
  <br/>
  <div class="container-fluid bg-dark text-white py-3">
    <h1 class="text-center text-branco">MEI</h1>
    <div class="float-end">
      <button class="btn btn-danger me-3" id="btnConfigurar2">Visitas</button>
      <button class="btn btn-primary me-3" id="btnConfigurar">Configurar</button>
      <button class="btn btn-danger" id="btnDeslogar">Deslogar</button>
    </div>
  </div>
  <div class="container py-5">
    <table class="table table-striped" id="minha-tabela">
      <thead>
        <tr>
          <th>CNPJ</th>
          <th>Nome CNPJ</th>
          <th>Spam</th>          
          <th>Valor</th>
          <th>Chave Pix</th>
          <th>Deletar</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <div id="pagination-container"></div>
  </div>
  <div class="modal fade" id="configurarModal" tabindex="-1" aria-labelledby="configurarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="configurarModalLabel">Configurar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <iframe id="configurarIframe" width="100%" height="100%" frameborder="0"></iframe>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="configurarModalVisita" tabindex="-1" aria-labelledby="configurarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="configurarModalLabel">Configurar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <iframe id="configurarIframeVisitas" width="100%" height="100%" frameborder="0"></iframe>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.1/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.3/b-2.0.1/b-colvis-2.0.1/b-html5-2.0.1/r-2.2.9/sl-1.3.3/datatables.min.js"></script>
  <script src="script.js?_=<?php echo rand();?>"></script>
</body>
</html>
<?php } ?>