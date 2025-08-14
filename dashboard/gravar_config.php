<?php
$opcoes = isset($_POST['opcoes']) ? $_POST['opcoes'] : '';

if (!empty($opcoes))
{
    $file = 'config.txt';
    $data = $opcoes . PHP_EOL;
    file_put_contents($file, $data, false);
    echo 'Dados gravados com sucesso!';
}
else
{
    echo 'Erro ao gravar os dados.';
}
?>
