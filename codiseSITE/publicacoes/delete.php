<?php
session_start();
include_once('./classes/connection.php');
try
{
    $conn = new Connection();
    $db = $conn->openConnection();
    $sql = 'DELETE FROM wp_licitacoes where id='.$_GET["id"];
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $db = $conn->closeConnection(); 
    header("location:dashboard.php"); 
}

catch (PDOException $e) 
{
    echo "Erro ao deletar licitação!". $e->getMessage();
}
?>