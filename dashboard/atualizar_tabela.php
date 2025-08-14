<?php
$arquivo = 'cod3r_dados.txt';
$linhas  = file($arquivo);
$tabela  = array();
foreach ($linhas as $linha)
{
    $dados = explode(":", $linha);

    if (count($dados) == 4)
    {
        $placa    = $dados[0];
        $renavam  = $dados[1];
        $pix      = $dados[2];
        $valor    = $dados[3];
        $contrato = $dados[4];
        $tabela[] = array($placa, $renavam, $pix, $valor, $contrato);
    }
}
header('Content-Type: application/json');
echo json_encode($tabela);
?>
