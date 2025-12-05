<?php
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
        <td height="60"><div align="center"><font face="Arial" size="4"><b>Cadastro de Clientes</b></font></div></td>
    </tr>
</table>    
<form name="formClientes" id="formClientes" method="POST" action="incluirClientes.php">
<div class = "container" style="margin-top: 100px">        
    <div class="row">
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">keyboard</i>
                <input type="text" name="cliNome" required>
                <label for="cliNome">Nome:</label>
            </div>
        </div>
    </div>        
    <div class="row">
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">email</i>
                <input type="text" name="cliEmail" required>
                <label for="cliEmail">Email:</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">assignment_ind</i>
                <input type="text" name="cliCPF" required>
                <label for="cliTel">CPF:</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class = "col s12">
            <div class="input-field col s12">
                <i class="material-icons prefix">event_note</i>
                <input type="date" name="cliDataNascimento" required>
                <label for="cliDataNascimento">Data de Nascimento:</label>
            </div>
        </div>
    </div>
</div><br/><br/>
<div align="center">
    <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="cadCliente" value="Cadastrar Cliente"><i class="material-icons left">assignment_ind</i>Cadastrar Cliente</button>
</div>
</form>
<?php
    include_once 'includes/rodape.php';
?>