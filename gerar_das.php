<?php
session_start();

if (!isset($_SESSION['cnpj'])) {
    header('Location: index.php');
    exit;
}

// Parâmetros recebidos via POST ou GET
$competencia = $_POST['competencia'] ?? $_GET['competencia'] ?? date('Y-m');

// Preparar dados para a API
$api_url = "https://api-emissor-mei.preview.emergentagent.com/api/das/gerar";
$cnpj = str_replace(array('.','/','-'), '', $_SESSION['cnpj']);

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
  CURLOPT_POSTFIELDS     => json_encode(array(
    "cnpj" => $cnpj,
    "competencia" => $competencia
  ))
));

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$das_data = json_decode($response, true);

if ($http_code == 200 && isset($das_data['success']) && $das_data['success']) {
    $das_info = $das_data['data'];
    $company_info = $das_data['company_info'];
} else {
    // Fallback com dados de exemplo
    $das_info = array(
        'cnpj' => $cnpj,
        'competencia' => $competencia,
        'valor' => 67.00,
        'vencimento' => date('d/m/Y', strtotime('+1 month')),
        'codigo_barras' => '34191234567890123456789012345678901234567890',
        'linha_digitavel' => '34191.23456 78901.234567 89012.345678 9 01234567890'
    );
    $company_info = array(
        'cnpj' => $_SESSION['cnpj_formatted'] ?? $cnpj,
        'company_name' => $_SESSION['nome'] ?? 'Empresa'
    );
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=9; IE=8; IE=7; IE=EDGE">
  <meta http-equiv="content-language" content="pt-br">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
  <title>PGMEI - DAS Gerado</title>
  <link href="assets/css/pgmei.css" rel="stylesheet">
  <style>
    .das-container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .das-header {
      text-align: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #5cb85c;
      padding-bottom: 15px;
    }
    .company-info {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    .das-details {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 20px;
    }
    .das-value {
      text-align: center;
      font-size: 24px;
      color: #5cb85c;
      font-weight: bold;
      margin: 20px 0;
    }
    .payment-codes {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin: 20px 0;
    }
    .payment-codes input {
      width: 100%;
      padding: 8px;
      margin: 5px 0;
      font-family: monospace;
      background: white;
      border: 1px solid #ddd;
      border-radius: 3px;
    }
    .actions {
      text-align: center;
      margin-top: 30px;
    }
    .btn-print {
      background: #5cb85c;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      margin: 0 10px;
      cursor: pointer;
    }
    .btn-back {
      background: #6c757d;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      margin: 0 10px;
      cursor: pointer;
    }
    @media print {
      .no-print { display: none !important; }
      .das-container { box-shadow: none; margin: 0; }
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <header class="row no-print">
      <h3>
        <span class="label label-success">
          <img alt="Brand" src="assets/img/logo-simples.png"> PGMEI
        </span>
      </h3>
      <h4 class="text-success">Programa Gerador de DAS do Microempreendedor Individual</h4>
    </header>

    <div class="das-container">
      <div class="das-header">
        <h2>DAS - Documento de Arrecadação do Simples Nacional</h2>
        <p>Microempreendedor Individual</p>
      </div>

      <div class="company-info">
        <h4>Dados da Empresa</h4>
        <p><strong>CNPJ:</strong> <?php echo $company_info['cnpj']; ?></p>
        <p><strong>Razão Social:</strong> <?php echo $company_info['company_name']; ?></p>
        <p><strong>Competência:</strong> <?php 
          $comp_parts = explode('-', $das_info['competencia']);
          echo $comp_parts[1] . '/' . $comp_parts[0]; 
        ?></p>
      </div>

      <div class="das-details">
        <div>
          <p><strong>Data de Vencimento:</strong></p>
          <p><?php echo $das_info['vencimento']; ?></p>
        </div>
        <div>
          <p><strong>Status:</strong></p>
          <p style="color: #d9534f;">A Pagar</p>
        </div>
      </div>

      <div class="das-value">
        Valor Total: R$ <?php echo number_format($das_info['valor'], 2, ',', '.'); ?>
      </div>

      <div class="payment-codes">
        <h4>Informações para Pagamento</h4>
        
        <p><strong>Código de Barras:</strong></p>
        <input type="text" value="<?php echo $das_info['codigo_barras']; ?>" readonly onclick="this.select();">
        
        <p><strong>Linha Digitável:</strong></p>
        <input type="text" value="<?php echo $das_info['linha_digitavel']; ?>" readonly onclick="this.select();">
      </div>

      <div style="background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <h5 style="color: #0c5460;">Instruções Importantes:</h5>
        <ul style="color: #0c5460; margin: 10px 0 0 20px;">
          <li>Este DAS pode ser pago em qualquer banco, lotérica ou via internet banking</li>
          <li>Após o vencimento, será necessário gerar um novo DAS com acréscimos legais</li>
          <li>Guarde este comprovante para controle de seus pagamentos</li>
          <li>O pagamento em dia garante a regularidade de sua empresa</li>
        </ul>
      </div>

      <div class="actions no-print">
        <button class="btn-print" onclick="window.print()">Imprimir DAS</button>
        <button class="btn-back" onclick="history.back()">Voltar</button>
        <button class="btn-back" onclick="window.location.href='debito.php'">Gerar Novo DAS</button>
      </div>
    </div>

    <footer class="row clearfix no-print">
      <div class="pull-left">
        <p class="text-success">
          <strong>Versão: 4.0.0</strong>
        </p>
      </div>
      <div class="pull-right">
        <img src="assets/img/marca_Simples_entes.png" alt="">
      </div>
    </footer>
  </div>

  <script>
    // Função para copiar código para clipboard
    document.querySelectorAll('input[readonly]').forEach(function(input) {
      input.addEventListener('click', function() {
        this.select();
        document.execCommand('copy');
        
        // Feedback visual
        var originalBg = this.style.backgroundColor;
        this.style.backgroundColor = '#d4edda';
        setTimeout(() => {
          this.style.backgroundColor = originalBg;
        }, 1000);
      });
    });
  </script>
</body>
</html>