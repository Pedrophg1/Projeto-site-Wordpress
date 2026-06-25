<?php   
 session_start();  

 if(isset($_SESSION["login"]))  
 {  
     include_once("header.php");
 }  
 else  
 {  
      header("location:login.php");  
 } 
 ?>  

        <br />
        <div class="container">
            <h1 align="center">Alterar Senha</h1>
            <div class="form-group">
                <form method="post" action="form_alterar_senha.php" enctype="multipart/form-data" accept-charset="UTF-8">
                    <br/>
                    <input type="hidden" id="id_licitacao" name="id_licitacao" value="<?php echo $_GET['id'];?>">
																	   <input class="form-control" type="password" name="senha" id="senha" placeholder="senha">
																					<br>	
                    <input  class="form-control" type="password" name="senha1" id="senha1" placeholder="senha">
                    <br/>
                    <input type="submit" name="Enviar" class="btn btn-primary btn-md form-control" value="enviar" />
                </form>
            </div>
        </div>
        <br />
 <?php include_once("footer.php")?>