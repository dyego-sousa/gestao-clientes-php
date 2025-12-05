<?php
    //Fará a conexão com o nosso banco de dados imaginaria
    require_once("includes/conectarBD.php");
    define('fpdf186/FPDF_FONTPATH', 'font/');
    require('fpdf186/fpdf.php');
    //Irá instanciar a classe. P=Retrato, mm =tipo de medida utilizada, no caso milímetros, tipo de folha = A4
    $pdfCliente = new FPDF("P","mm","A4");
    $pdfCliente->AddPage();
    //Aqui, estamos definindo a fonte a ser utilizada
    $pdfCliente->SetFont('Arial', 'B', 10);
    //Aqui, estamos definindo o cabeçalho do nosso relatório
    //SetY: Move a abscissa atual de volta para margem esquerda e define a ordenada.
    //Se o valor passado for negativo, ele será relativo à margem inferior da página. sintaxe: SetY(float y)
    $pdfCliente->SetY("13");
    $pdfCliente->Cell(0,5,utf8_decode('Imaginária Produtos de Informática Ltda - IPIL'),0,1,'R');
    $pdfCliente->Cell(0,0,'',1,1,'L');
    //Ln: Faz uma quebra de linha. A abscissa corrente volta para a margem 
    //esquerda e a ordenada é somada ao valor passado como parâmetro.
    //sintaxe: Ln([float h])
    $pdfCliente->Ln(8);
    //Aqui, estamos definindo os Labels de Título do formulário
    $pdfCliente->Cell(20, 5, 'ID');
    $pdfCliente->SetX(30);
    $pdfCliente->Cell(20, 5, 'Nome');
    $pdfCliente->SetX(85);
    $pdfCliente->Cell(20, 5, 'E-mail');
    $pdfCliente->SetX(125);
    // Busca os dados no banco de dados
    $busca = mysqli_query($conexao, "SELECT cliID, cliNome, cliEmail FROM clientes");
    while ($resultado = mysqli_fetch_array($busca))
    {
        $pdfCliente->ln(8);
        $pdfCliente->Cell(20, 5, $resultado['cliID']);
        $pdfCliente->SetX(30);
        $pdfCliente->Cell(20, 5, utf8_decode($resultado['cliNome']));
        $pdfCliente->SetX(85);
        $pdfCliente->Cell(20, 5, $resultado['cliEmail']);
        $pdfCliente->SetX(125);
    }
    // Aqui, estamos definindo o rodapé posicionado verticalmente com 270 mm 
    //e seus respectivos largura, altura e alinhamento
    $pdfCliente->SetY("270");
    //Aqui, buscaremos a data atual do sistema
    $data = date("d/m/Y");
    $rodape = "impresso em: ".$data;
    $logo = utf8_decode("Imaginária N1");
    $pdfCliente->Cell(0,0,'',1,1,'L');
    $pdfCliente->Cell(0,5, $logo ,0,0,'L');
    $pdfCliente->Cell(0,5, $rodape ,0,1,'R');
    //Aqui, é a saída do arquivo PDF
    $pdfCliente->Output( );
?>
