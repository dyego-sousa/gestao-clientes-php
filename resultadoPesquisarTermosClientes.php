<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    echo "Data/Hora Atual: ";
    require 'includes/data.inc';
    include_once 'includes/barraNavegacaoSuperior.php';
?>
<table width="60%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr>
          <td height="60"><div align="center"><font face="Arial" size="4"><b>Pesquisar Clientes por Termos de Pesquisa - Ipil</b></font></div></td>
      </tr>
      </table><br>
<?php
     //Recebe os dados digitados no formulário de cadastro de clientes via método POST
      $cliItemPesquisa = $_POST["cliItemPesquisa"];
      $cliTermoPesquisa = $_POST["cliTermoPesquisa"];
      
      //Elimina os espaços em branco digitados pelo usuário através do comando trim
      $cliItemPesquisa = trim($cliItemPesquisa);
      
      $sqlCliente = mysqli_query($conexao,"SELECT * FROM clientes WHERE ".$cliItemPesquisa." LIKE '%".$cliTermoPesquisa."%'"
      //Ordena pelo número do código do cliente
      ." ORDER BY cliID") or die ("Não foi possível realizar a consulta !!!!");
      
?>
<?php
     //Se encontrar algum registro na tabela
     if(mysqli_num_rows($sqlCliente) > 0)
     {
?>
        <table class="striped">
        <tr>
            <td colspan="15"><div align="center"><font face="Arial" size="2"><b>Clientes Pesquisados</font></b></font></div>
            </td>
        <tr>
            <td><b><font face="Arial" size="2">Código do Cliente</font></b></div></td>
            <td><b><font face="Arial" size="2">Nome do Cliente</font></b></div></td>
            <td><b><font face="Arial" size="2">E-mail</font></b></div></td>
            <td><b><font face="Arial" size="2">CPF</font></b></div></td>
            <td><b><font face="Arial" size="2">Dt Nascimento</font></b></div></td>
        </tr>
<?php
        //Lista os dados da tabela enquanto existir
        while($arrayCliente = mysqli_fetch_array($sqlCliente))
        {
?>
        <tr>
            <td><b><font face="Arial" size="2"><?php echo $arrayCliente['cliID'];?></font></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayCliente['cliNome'];?></font></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayCliente['cliEmail'];?></font></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayCliente['cliCPF'];?></font></td>
            <td><b><font face="Arial" size="2"><?php echo $arrayCliente['cliDataNascimento'];?></font></td>
        </tr>
<?php
        //Fecha a execução do comando mysqli_fetch_array 
        }
?>
        </table>
<?php
     }//Fecha a execução do comando mysqli_num_rows > 0
     else
     {
         echo "<br><br><div align=center><font face=Arial size=2>Desculpe, mais não foram encontrados nenhum cliente !!!!<br><br></font></div>";
     }
?>
<?php
    include_once 'includes/rodape.php';
?>