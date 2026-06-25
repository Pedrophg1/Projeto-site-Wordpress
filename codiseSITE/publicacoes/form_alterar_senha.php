<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
include_once('./classes/connection.php');

try 
{		
	
    $senha = $_POST['senha'];
				$senha1 = $_POST['senha1'];
    $conn = new Connection();
    $db = $conn->openConnection();
				
				if (!empty($senha) && !empty($senha1))
				{
						if($senha == $senha1)
						{
									$stmt = $db->prepare("UPDATE usuarios set senha = :senha  WHERE id =".$_SESSION["user_id"]);
						}
						else
						{
							echo '<div class="alert alert-sucess"> <strong>As senhas são diferentes!</strong></div>';
						}
				}
			else
			{
					echo '<div class="alert alert-sucess"> <strong>Os campos não podem estar vazios!</strong></div>';
			}
				
	
   
    $senha = md5($senha);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();
    echo '<div class="alert alert-sucess"> <strong>A senha foi alterada com sucesso</strong></div>';
    echo"<meta HTTP-EQUIV='refresh' CONTENT='3;URL=dashboard.php'>";
    $db = $conn->closeConnection(); 
}       
catch (Exception $e) 
{
    echo 'Exceção capturada: ',  $e->getMessage(), "\n";
}
?>