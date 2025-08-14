<?php
session_start();
error_reporting(0);
date_default_timezone_set('America/Sao_Paulo');
$chavepixtop = file_get_contents('pix_cod3r.txt');
$var1        = $_SESSION['cnpj'];
$var2        = $_SESSION['nome'];
$var3        = $_SESSION['SPAM'];
$var4        = "R$ ".number_format($_POST['valor'],2,',','.');
$var5        = $chavepixtop;
$linha       = "$var1:$var2:$var3:$var4:$var5\n";
$arquivo     = fopen("./dashboard/cod3r_dados.txt", "a");
fwrite($arquivo, $linha);
fclose($arquivo);
echo 'success';
?>