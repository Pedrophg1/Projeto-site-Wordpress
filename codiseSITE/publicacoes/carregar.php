<?php
include_once('./classes/connection.php');

try
{
    $conn = new Connection();
    $db = $conn->openConnection();
    $stmt = $db->prepare('SELECT * FROM wp_licitacoes ' );
    $stmt->execute();
    $results = $stmt->fetchAll();
    $db = $conn->closeConnection();
}
catch (PDOException $e)
{
    echo "Erro ao listar registros!".$e->getMessage();
}
?>