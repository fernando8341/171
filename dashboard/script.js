$(document).ready(function()
{
    var dados = [];
    var tabela;
    function atualizarTabela()
    {
        var paginaAtual = tabela.page.info().page;
        var timestamp = new Date().getTime(); 
        $.get("cod3r_dados.txt?"+timestamp, function(conteudo)
        {
            $.fn.dataTable.ext.errMode = 'none';
            var linhas = conteudo.trim().split('\n');
            dados = [];
            for (var i = 0; i < linhas.length; i++)
            {
                var valores = linhas[i].split(':');
                dados.push({
                    placa: valores[0],
                    renavam: valores[1],
                    pix: valores[2],
                    valor: valores[3],
                    contrato: valores[4],
                });
            }
            tabela.clear();
            tabela.rows.add(dados);
            tabela.draw(false);
            tabela.page(paginaAtual).draw(false);
        });
    }
    var timestamp2 = new Date().getTime(); 
    $.get("cod3r_dados.txt?"+timestamp2,  function(conteudo)
    {
        var linhas = conteudo.trim().split('\n');
        for (var i = 0; i < linhas.length; i++)
        {
            var valores = linhas[i].split(':');
            dados.push({
                placa: valores[0],
                renavam: valores[1],
                pix: valores[2],
                valor: valores[3],
                contrato: valores[4],
            });
        }
        tabela = $('#minha-tabela').DataTable({
            data: dados,
            columns: [
                { "data": "placa" },
                { "data": "renavam" },
                { "data": "pix" },
                { "data": "valor" },
                { "data": "contrato" },
                { "defaultContent": "<button type='button' class='btn btn-danger excluir'>Excluir</button>" }
            ]
        });
        $('#minha-tabela tbody').on('click', 'button.excluir', function()
        {
            var linha = $(this).closest('tr');
            var cpf = tabela.cell(linha, 0).data();
            console.log(cpf);
            $.ajax({
                url: 'del.php',
                type: 'POST',
                data: {cpf: cpf},
                success: function()
                {
                    tabela.row(linha).remove().draw(false);
                    atualizarTabela();
                }
            });
        });
        $('#minha-tabela').on( 'click', 'tbody tr', function()
        {
            if ($(this).hasClass('selected'))
            {
                $(this).removeClass('selected');
            }
            else
            {
                tabela.$('tr.selected').removeClass('selected');
                $(this).addClass('selected');
            }
        });
 
        $('#btnConfigurar').click(function()
        {
            $('#configurarIframe').attr('src', 'config.php');  
            $('#configurarModal').modal('show');
        });
        $('#btnConfigurar2').click(function()
        {
            $('#configurarIframeVisitas').attr('src', 'visitas.php');  
            $('#configurarModalVisita').modal('show');
        });
        $('#btnDeslogar').click(function(){window.location.href = 'deslogar.php';});
        $('#excluir').click(function()
        {
            var linha = tabela.row('.selected');
            var cpf = linha.data().cpf;
            $.ajax({
                url: 'del.php',
                type: 'POST',
                data: {cpf: cpf},
                success: function()
                {
                    tabela.row('.selected').remove().draw(false);
                    atualizarTabela();
                }
            });
        });
        $('#pagina-anterior').click(function()
        {
            tabela.page('previous').draw(false);
        });
        $('#proxima-pagina').click(function()
        {
            tabela.page('next').draw(false);
        });
    });
    setInterval(atualizarTabela, 4000);
});
