<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60"><div align="center"><font face="Arial" size="4"><b>Pesquisar por Código, Nome e E-mail de Clientes - Ipil</b></font></div></td>
    </tr>
</table>      
<form method="POST" action="resultadoPesquisarTermosClientes.php">
<div class = "container" style="margin-top: 100px">
    <b>Selecione Código, Nome ou E-mail do Cliente:<br>
    <select name="cliItemPesquisa">
        <option value="cliID"><b>Código</option>    
        <option value="cliNome"><b>Nome</option>
        <option value="cliEmail"><b>E-mail</option>
        </select><br/><br/>
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">keyboard</i>
                <input type="text" name="cliTermoPesquisa" required>
                <label for="cliTermoPesquisa">Digite um Termo Conforme Item Escolhido Acima</label>
            </div>
        <b></br>
        <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="pesqCliente" value="Pesquisar"><i class="material-icons left">assignment_ind</i>Pesquisar Cliente</button>
    </div>
</form>
<?php
    include_once 'includes/rodape.php';
?>
