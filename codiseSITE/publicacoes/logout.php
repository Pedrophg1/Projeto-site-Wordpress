 <?php   
 //logout.php 
//inicia a sessao
//destroi a sessao
 session_start();  
 session_destroy();  
 header("location:login.php");  
 ?>  