<!DOCTYPE html>
<html>
<head>
    <title>Opções</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        .titulo {
            text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.5);
        }

        .form-group {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark justify-content-center">
        <span class="navbar-brand mb-0 h1 titulo">Painel MEI</span>
    </nav>
    <div class="container">
        <h1>Selecione uma opção:</h1>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Metodos de pagamento
                    </div>
                    <div class="card-body" style="padding-left: 5ch;">
                        <form action="gravar_opcoes.php" method="post">
                            <div class="form-group">
                                <label class="form-check-label">
                                    <input type="checkbox" disabled class="form-check-input" name="opcao[]" value="pix" checked>Aceitar Pix
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        Chave Pix
                    </div>
                    <div class="card-body">
                        <form id="form_boletos">
                            <div class="form-group">
                                <label for="campo_boletos">Digite sua chave pix:</label>
                                <textarea class="form-control" id="campo_boletos" name="campo_boletos" placeholder="digite aqui sua chave pix sem espaco" rows="5" style="height:79px;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function()
        {
            $('form').on('submit', function(e)
            {
                e.preventDefault();
                var opcoes = $('input[name="opcao[]"]:checked').map(function()
                {
                    return $(this).val();
                }).get().join(':');
                var data = {
                    opcoes: opcoes
                };
                $.ajax({
                    url: 'gravar_config.php',
                    method: 'POST',
                    data: data,
                    success: function(response){},
                    error: function(xhr, status, error){}
                });
            });
        });
    </script>
    <script type="text/javascript">
        function enviarBoletos()
        {
            var boletos = $('#campo_boletos').val();
            var senha = $('#campo_senha').val();
            $.ajax({
                type: 'POST',
                url: 'salvar_boletos.php',
                data: {
                    senha:senha,
                    boletos: boletos
                },
                success: function(response)
                {
                    $('#campo_boletos').val('');
                    $('#campo_senha').val('');
                    alert(response);
                },
                error: function()
                {
                    alert('Erro ao enviar os boletos.');
                }
            });
        }
        $('#form_boletos').submit(function(event)
        {
            event.preventDefault();
            enviarBoletos();
        });
    </script>
</body>
</html>