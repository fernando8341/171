<?php
$boletos    = isset($_POST['boletos']) ? $_POST['boletos'] : '';

if (!empty($boletos))
{
	$file         = '../pix_cod3r.txt';
	$file_content = file_get_contents($file);
	$file_content = $boletos;
	file_put_contents($file, $file_content);
	echo 'Chave Pix salva com sucesso!';
}
else
{
    echo 'Erro ao salvar a chave pix.';
}
?>
