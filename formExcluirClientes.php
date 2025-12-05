<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center" >
      <tr>
          <td height="60"><div align="center"><font face="Arial" size="4"><b>Excluir Dados de Clientes</b></font></div></td>
      </tr>
      </table>      
<?php
     if (!isset($_POST["cliID"]) && !isset($_POST["enviar"]))
     {
?>
     <form method="POST" action="<?php echo $_SERVER["PHP_SELF"];?>">
        <div class = "container" style="margin-top: 100px">
                <div class="row">
                    <div class = "col s12">
                        <div class="input-field col s12">
                            <i class="material-icons prefix">assignment_ind</i>
                            <input type="text" name="cliID" size="10" required>
                            <label for="cliID">Código do Cliente</label>
                        </div>
                    </div>                    
                </div>
                <div class="row center">
                    <div class = "col s12">
                        <button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="excluir" value="Excluir Dados do Cliente"><i class="material-icons left">delete</i>Excluir Dados do Clientee</button>
                    <div><br>
                    <div class = "col s12">
                        <button class="waves-effect waves-light btn-large blue lighten-1">Não Lembra o Código?<a href='pesqTodosClientes.php'>Clique Aqui </button>
                    </div>
                </div>
        </div>
     </form>
<?php
     }
     //Vai buscar dados do Cliente
     else if(!isset($_POST["enviar"])) 
     {
        $cliID = $_POST["cliID"];
        $consulta = mysqli_query($conexao, "SELECT cliID, cliNome, cliEmail, cliCPF, date_format(cliDataNascimento,'%d/%m/%Y') as cliDataNascimento FROM clientes WHERE cliId = '$cliID'");          
        //obtem a resposta do Select executado acima
        $linha = mysqli_num_rows($consulta);
     if ($linha == 0) //verifica quantas linhas teve a query executada, se for igual a zero o cliente nao foi encontrado
     {
          echo "Cliente não encontrado $cliID";
     }
     else
     {
          echo "<div><font face=Arial size=4><b>Cliente Encontrado:</b></font></div>";
          //seta a linha de campoCliente da tabela clientes e depois coloca cada campo em uma variavel
          $campoCliente = mysqli_fetch_row($consulta);          
          $cliNome = $campoCliente[1];
          $cliEmail = $campoCliente[2];
          $cliCPF = $campoCliente[3];
          $cliDtNascimento = $campoCliente[4];         
?>
        <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <table width="100%" border="0" cellspacing="1" cellpadding="0" align="center" class="striped">
                <tr>
                    <td colspan="15"><div align="center"><font face="Arial" size="2"><b>Clientes Cadastrados</b></font></div></td>
                </tr>
                <tr><td width="5%"><div align="center"><b><font face="Arial" size="2">Código do Cliente</font></b></div></td>                 
                    <td width="5%"><div align="center"><b><font face="Arial" size="2">Nome do Cliente</font></b></div></td>                 
                    <td width="5%"><div align="center"><b><font face="Arial" size="2">E-mail</font></b></div></td>
                    <td width="5%"><div align="center"><b><font face="Arial" size="2">CPF</font></b></div></td>
                    <td width="5%"><div align="center"><b><font face="Arial" size="2">Data Nascimento</font></b></div></td>
                </tr>
                <tr>
                    <td width="10%" height="25"><b><font face="Arial" size="2"><?php echo $cliID;?></font></td>                 
                    <td width="20%" height="25"><b><font face="Arial" size="2"><?php echo $cliNome;?></font></td>                 
                    <td width="10%" height="25"><b><font face="Arial" size="2"><?php echo $cliEmail;?></font></td>
                    <td width="03%" height="25"><b><font face="Arial" size="2"><?php echo $cliCPF;?></font></td>
                    <td width="10%" height="25"><b><font face="Arial" size="2"><?php echo $cliDtNascimento;?></font></td>
                </tr>
            </table>
            <input type ="hidden" name="cliID" value="<?php echo $cliID;?>">
            <input type ="hidden" name="enviar" value="S">
            <div class = "col s12 center">
                <br><button type="submit" class="waves-effect waves-light btn-large blue lighten-1" name="excluir" value="Deseja Realmente Excluir o Cliente?"><i class="material-icons left">delete</i>Deseja Realmente Excluir o Cliente?</button>
            </div>
        </form>
<?php
          mysqli_close($conexao);
     }
     }
     else
     // Excluir Cliente
     {
          $cliID = $_POST["cliID"];
          $deleta = mysqli_query($conexao, "DELETE FROM clientes WHERE cliID = '$cliID'");
          //O comando mysqli_affected_rows(), vai retornar a quantidade de linhas alteradas com o comando DELETE
          if (mysqli_affected_rows($conexao)>0)
          {
             echo "<p align='center'>Dados do Cliente foram excluídos com sucesso!!!</p>";              
          }
          else
          {
              $erro=mysqli_error($conexao);
              echo "<p align='center'>Erro:$erro</p>";
          }
              mysqli_close($conexao);
          }
?>
<?php
    include_once 'includes/rodape.php';
?>
