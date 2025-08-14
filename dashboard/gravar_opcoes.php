<?php
if (isset($_POST['opcao']))
{
	$arquivo = fopen("opcoes.txt", "w") or die("Não foi possível abrir o arquivo!");

	foreach($_POST['opcao'] as $opcao)
	{
		fwrite($arquivo, $opcao . "\n");
	}
	fclose($arquivo);
	header("Location: recebe.php");
	exit();
}
?>
