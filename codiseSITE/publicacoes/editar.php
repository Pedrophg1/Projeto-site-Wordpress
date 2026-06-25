<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
include_once('./classes/connection.php');

try 
{		
		
    // Diretório que vai receber o arquivo.
    $dir      =  $_SERVER['DOCUMENT_ROOT'].'/wp-content/uploads/licitacoes/';
    // Recebe o nome do arquivo.
    $name     = $_FILES['file_up']['name'];
    //nome temporário
    $tmp_name = $_FILES['file_up']['tmp_name'];
    $modalidade   = $_POST["modalidade"];
    $situacao     = $_POST["situacao"];
    $arquivo      = $dir . $name;
    $data         = $_POST["data"];
    $arquivo_aux  = 'wp-content/uploads/licitacoes/' . $name;
    $arquivo_link = '<a href="https://codise.se.gov.br/' . $arquivo_aux . '" target="_blank">' . $name . '</a>';
    $objeto = $_POST['objeto'];
					//$_POST["objeto"];
    $nr_pregao = $_POST["nr_preg"];
    move_uploaded_file($tmp_name, $dir.$name);     
    $conn = new Connection();
    $db = $conn->openConnection();
				
    if(!empty($name))
    {
        $stmt = $db->prepare("UPDATE wp_licitacoes set modalidade = :modalidade , numero_pregao = :numero_pregao ,objeto = :objeto, data = :data,arquivo = :arquivo ,situacao = :situacao WHERE id =".$_SESSION["id"]);
        
        $stmt->bindParam(':arquivo', $arquivo_link);
    }
    else
    {
      $stmt = $db->prepare("UPDATE wp_licitacoes set modalidade = :modalidade , numero_pregao = :numero_pregao ,objeto = :objeto, data = :data ,situacao = :situacao WHERE id =".$_SESSION["id"]);
    }   
    
    $stmt->bindParam(':modalidade', $modalidade);
    $stmt->bindParam(':numero_pregao', $nr_pregao);
    $stmt->bindParam(':objeto', $objeto);
    $stmt->bindParam(':data', $data);
    
    $stmt->bindParam(':situacao', $situacao);
    $stmt->execute();

    echo '<div class="alert alert-sucess"> <strong>Arquivo enviado!</strong>Foi publicado</div>';
    echo"<meta HTTP-EQUIV='refresh' CONTENT='3;URL=dashboard.php'>";
    $db = $conn->closeConnection(); 
}       
catch (Exception $e) 
{
    echo 'Exceção capturada: ',  $e->getMessage(), "\n";
}
?>