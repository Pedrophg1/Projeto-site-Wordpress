<?php
try
{
    header('Content-Type: text/html; charset=utf-8');
    include_once('./classes/connection.php');
    $dir =  $_SERVER['DOCUMENT_ROOT'].'/wp-content/uploads/licitacoes/';
    $ata_julgamento = $_FILES['ata_julgamento'];
    $conn = new Connection();
    $db = $conn->openConnection();
    $id_usuario = 1;
    date_default_timezone_set('America/Sao_Paulo');
    $data = date('Y-m-d');
    
    if(!empty($ata_julgamento) && isset($_POST["Enviar"]) && $_POST['descricao'] != null)
    {
     
        $name = $ata_julgamento['name'];
        $tmp_name = $ata_julgamento['tmp_name'];
        $arquivo = $dir . $name;
        $arquivo_aux = 'wp-content/uploads/licitacoes/' . $name;
        $arquivo_link = '<a href="https://codise.se.gov.br/' . $arquivo_aux . '" target="_blank">' . $name . '</a>';
        move_uploaded_file($tmp_name, $dir.$name);
        $stmt = $db->prepare("INSERT INTO atas_julgamento_licitacao (id_licitacao,arquivo ,data_alteracao ,id_usuario, descricao) 
    VALUES (:id_licitacao, :arquivo, :data_alteracao, :id_usuario, :descricao)");
        $stmt->bindParam(':id_licitacao',$_POST['id_licitacao']);
        $stmt->bindParam(':arquivo', $arquivo_link);
        $stmt->bindParam(':data_alteracao', $data);
        $stmt->bindParam(':id_usuario', $id_usuario);
        $stmt->bindParam(':descricao', $_POST['descricao']);
        $stmt->execute();
        echo '<div class="alert alert-sucess"> <strong>Arquivo enviado!</strong>Foi publicado</div>';
        echo"<meta HTTP-EQUIV='refresh' CONTENT='3;URL=dashboard.php'>";    
    }
        
    
     $db = $conn->closeConnection(); 
}
catch (PDOException $e)
{
    echo "Falha ao enviar arquivo!"."<br/>".$e->getMessage();   
}

?>