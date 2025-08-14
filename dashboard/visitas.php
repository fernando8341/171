<!DOCTYPE html>
<html>
<head>
	<title>Visitas</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<style>
		body {
			background-color: #343a40;
			color: #fff;
		}
		table {
			background-color: #fff;
			color: #343a40;
		}
		th {
			background-color: #343a40;
			color: #fff;
		}
		.btn-clear {
			background-color: #fff;
			color: #343a40;
			border-color: #fff;
		}
	</style>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function()
		{
			var arquivo = "../cod3r_dados.txt?"+Date.now();
			function atualizarTabela()
			{
				$.get(arquivo, function(data)
				{
					var linhas = data.split(/\r?\n/);
					var tabela = "<table class='table table-striped table-dark'>";
					tabela += "<thead><tr><th>IP</th><th>Navegador</th><th>Dispositivo</th></tr></thead>";
					tabela += "<tbody>";

					for (var i = 0; i < linhas.length; i++)
					{
						var colunas = linhas[i].split("|");
						tabela += "<tr>";

						for (var j = 0; j < colunas.length; j++)
						{
							tabela += "<td>" + colunas[j] + "</td>";
						}
						tabela += "</tr>";
					}
					tabela += "</tbody></table>";
					$("#tabela-dados").html(tabela);
				});
			}
			setInterval(function()
			{
				arquivo = "../cod3r_dados.txt?"+Date.now();
				atualizarTabela();
			}, 3000);
			$("#limpar-dados").click(function()
			{
				if (confirm("Tem certeza que deseja limpar os dados?"))
				{
					$.post("../limpar_dados.php", function()
					{
						$("#tabela-dados").html("");
					});
				}
			});
		});
	</script>
</head>
<body>
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1>Visitantes</h1>
				<div>
					<button class="btn btn-clear" onclick="limparTabela()" id="limpar-dados">Limpar Tabela</button>
				</div>
				<table class="table table-striped">
					<thead>
						<tr>
							<th></th>
							<th></th>
							<th></th>
						</tr>
					</thead>
					<tbody id="tabela-dados"></tbody>
				</table>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		function limparTabela()
		{
			$.post("../limpar_dados.php", function()
			{
				$("#tabela-dados").html("");
			});
		}
	</script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>