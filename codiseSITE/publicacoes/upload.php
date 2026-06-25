<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
include_once('./classes/connection.php');

// Verificando se existe o envio de arquivos.
if ($_FILES)
 {
    // Verifica se o campo não está vazio.
    if (!empty($_FILES['file_up']['name']) && isset($_POST["publicar"]) && !empty($_POST["data"]) && !empty($_POST["objeto"]) && ($_POST["situacao"] != "selecione") && ($_POST["modalidade"] != "selecione") && $_FILES["file_up"]["type"] == "application/pdf" && !empty($_POST["nr_preg"])) 
    {
        
        // Diretório que vai receber o arquivo.
        $dir      =  $_SERVER['DOCUMENT_ROOT'].'/wp-content/uploads/licitacoes/';
        // Recebe o nome do arquivo.
        $name     = $_FILES['file_up']['name'];
        //nome temporário
        $tmp_name = $_FILES['file_up']['tmp_name'];
       
        if (move_uploaded_file($tmp_name, $dir.$name)) 
        {
             
            $modalidade   = $_POST["modalidade"];
            $situacao     = $_POST["situacao"];
            $arquivo      = $dir . $name;
            $data         = $_POST["data"];
            $arquivo_aux  = 'wp-content/uploads/licitacoes/' . $name;
            $arquivo_link = '<a href="https://codise.se.gov.br/' . $arquivo_aux . '" target="_blank">' . $name . '</a>';
            $objeto = $_POST["objeto"];
            $nr_pregao = $_POST["nr_preg"];
          
        
            try 
            {
                $conn = new Connection();
                $db = $conn->openConnection();
                $stmt = $db->prepare("INSERT INTO wp_licitacoes (modalidade,numero_pregao ,objeto, data,arquivo,situacao) 
                VALUES (:modalidade, :numero_pregao, :objeto, :data, :arquivo, :situacao)");
                $stmt->bindParam(':modalidade', $modalidade);
                $stmt->bindParam(':numero_pregao', $nr_pregao);
                $stmt->bindParam(':objeto', $objeto);
                $stmt->bindParam(':data', $data);
                $stmt->bindParam(':arquivo', $arquivo_link);
                $stmt->bindParam(':situacao', $situacao);
                $stmt->execute();

                echo '<div class="alert alert-sucess"> <strong>Arquivo enviado!</strong>Foi publicado</div>';
                echo"<meta HTTP-EQUIV='refresh' CONTENT='3;URL=dashboard.php'>";
            }       
            
            catch (PDOException $e) 
            {
                echo "Falha ao enviar arquivo!"."<br/>".$e->getMessage();
            }
            
            $db = $conn->closeConnection();
        }
    } 
    
    else 
    {
        header("location:licitacao.php");
    }
}

?>