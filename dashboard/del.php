<?php
if (isset($_POST['cpf']))
{
    $cpf    = $_POST['cpf'];
    $linhas = file('cod3r_dados.txt');

    foreach ($linhas as $indice => $linha)
    {
        $info = explode(':', $linha);

        if ($info[0] == $cpf)
        {
            unset($linhas[$indice]);
            $salvou = file_put_contents('cod3r_dados.txt', implode('', $linhas));

            if ($salvou === false)
            {
                echo 'Erro ao salvar arquivo';
            }
            break;
        }
    }
}
?>
