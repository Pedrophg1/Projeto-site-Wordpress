<?php  
 session_start();   
 include_once('./classes/connection.php');
 $message = "";  
 
 try 
 {
    $conn = new Connection();
    $db = $conn->openConnection();
    $message ='';
    if(isset($_POST["enviar"]))  
    {  
        //testa se o usuario ou senha são vazios
       if(empty($_POST["login"]) || empty($_POST["senha"]))
       {  
            $message = '<label>Todos os campos são obrigatórios</label>';  
            
       }  
       else  
       {  
          $query = "SELECT * FROM usuarios WHERE login = :login AND senha = :senha";  
          $statement = $db->prepare($query);  
          $statement->execute(  
               array(  
                    'login'     =>     $_POST["login"],  
                    'senha'     =>     md5($_POST["senha"])  
               )  //executa comando sql.
          );  
										$results = $statement->fetchAll();
										foreach ($results as $value)
										{
											$_SESSION["user_id"] = $value["id"];
										}
          $count = $statement->rowCount();  
          if($count > 0 && $results > 0)  //conta se existe registro maior que 0 na tabela
          {  
             $_SESSION["login"] = $_POST["login"];  //sessão de usuario - recebe o valor de usuario passado via post. 
             header("location: dashboard.php");  
          }  
          else  
          {  
            $message = '<label >Dados Inválidos</label>'; 
          }  
       }  
    }  
} 
 catch(PDOException $error)  
 {  
      $message = $error->getMessage();  
 }  
 ?>


<!DOCTYPE html>
<html>
<head>
    <title>Cadastro de Licitações</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <meta charset=”UTF-8”>
</head>
<body>
    <div class="container ">
      <div class="row">
      	<div class="col-lg-6">
      	<img src="http://codise.se.gov.br/wp-content/uploads/2019/04/marca-codise.png"style="
        width: 303px; />
      	</div>
      	<div class="col-lg-6"></div>
      </div>
      <div class="row">
          <div class="col-lg-3"></div>
          <div class="col-lg-6">
              <h1 align="center">Cadastro de Licitações</h1>
              <br />
                  <div class="well">
                      <h3 align="center">Login</h3><br />
                      <form method="post">
                          <label>Usuário</label>
                          <input type="text" name="login" class="form-control" />
                          <label style="color:red;"><?php echo $message;?></label>
                          <br>
                          <label>Senha</label>
                          <input type="password" name="senha" class="form-control" />
                          <br />
                          <div align="center"><input type="submit" name="enviar" class="btn btn-primary btn-md" value="enviar"/></div>
                      </form>
                  </div>
          </div>
          <div class="col-lg-3"></div>
      </div>
    </div>
</body>
</html>
