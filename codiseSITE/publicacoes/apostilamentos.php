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
            <h1 align="center">Cadastrar Apostilamentos</h1>
            <div class="form-group">
                <form method="post" action="cadastrar_apostilamentos.php" enctype="multipart/form-data" accept-charset="UTF-8">
                    <label>Descrição</label>
                    <textarea class="form-control"  id="descricao" name="descricao" maxlength="250" required></textarea>
                    <br/>
                    <input type="hidden" id="id_licitacao" name="id_licitacao" value="<?php echo $_GET['id'];?>">
                    <input type="file" name="apostilamentos" id="apostilamentos" accept="application/pdf">
                    <br/>
                    <input type="submit" name="Enviar" class="btn btn-primary btn-md form-control" value="enviar" />
                </form>
            </div>
        </div>
        <br />
 <?php include_once("footer.php")?>