 <?php  
 //login_success.php  
//inicia uma nova sessão
 session_start();  
 if(isset($_SESSION["login"]))  
 {  
      echo '<div class="container"><div class="row"><div class="col-lg-6"><a href="http://www.codise.se.gov.br"><img src="img/logo.jpg"style="width: 303px" /></a></div>
	    <div class="col-lg-6 text-right"><h3>Bem vindo - '.$_SESSION["login"].'</h3></div></div>';
       
      echo '<br /><br /><a href="logout.php"><h4>Logout</h4></a>';  
 }  
 else  
 {  
      header("location:login.php");  
 } 
 ?>  

 <!DOCTYPE html>
<html>

<head>
    <title>Cadastrar Edital</title>
   
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/css/bootstrap-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/js/bootstrap-select.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/js/i18n/defaults-*.min.js"></script>

<meta charset=”UTF-8”>
</head>

<body>
    
	
        <br />
        <div class="container">
            <h1 align="center">Nova Licitação</h1>
            <div class="form-group">
                <form method="post" action="upload.php" enctype="multipart/form-data" accept-charset="UTF-8">
                    <label>Modalidade</label>
                    <br/>
                    <select class="selectpicker form-control" name="modalidade" id="modalidade" size="150">
									<option value="selecione">Selecione uma Modalidade</option>
									<option value="Pregão Presencial">Pegão Presencial</option>
									<option value="Pregão Eletrônico">Pregão Eletrônico</option>
									<option value="Tomada de Preço">Tomada de Preço</option>
									<option value="Leilão">Leilão</option>
									<option value="Dispensa">Dispensa</option>
									<option value="Concurso">Concurso</option>
									<option value="Concorrência">Concorrêcia</option>
									<option value="Convite">Convite</option>
									<option value="Inexigibilidade">Inexigibilidade</option>
								</select>
                    <br />
                    <br/>
                    <label>Selecione o Arquivo em PDF</label>
                    <input type="file" name="file_up" id="file_up" accept="application/pdf">
                    <br/>
                    <label>Situação</label>
                    <br/>
                    <select name="situacao" class="selectpicker form-control" id="situacao" size="150">
										<option value="selecione">Selecione uma Situação</option>
										<option value="Em Andamento">Em andamento</option>
										<option value="Concluído">Em conclusão</option>
										<option value="Publicado">Publicado</option>
								</select>
                    <br/> 
                    <br/>
		    <label>Objeto</label>
                    <textarea class="form-control"  id="objeto" name="objeto" maxlength="250" required></textarea>
		    <br/>
                    <label>Data</label>&nbsp;
                    <input class="form-control" type="date" id="data" name="data">
                    <br />
                    <br/>
                    <input type="submit" name="publicar" class="btn btn-primary btn-md form-control" value="Publicar" />
                </form>
            </div>
        </div>
        <br />
    </div>
</body>

</html>