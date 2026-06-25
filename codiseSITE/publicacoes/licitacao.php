 <?php  
 //login_success.php  
//inicia uma nova sessão
 session_start();  

 if(isset($_SESSION["login"]))  
 {  
     include_once("header.php");
     $url = $_SERVER["REQUEST_URI"];
 }  
 else  
 {  
      header("location:login.php");  
 } 
 ?>  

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
		<option value="Dispensa">Dispensa</option>
		<option value="Licitação Pública">Licitação Pública</option>
		<option value="Concorrência">Concorrêcia</option>
		<option value="Inexigibilidade">Inexigibilidade</option>
	
	       </select>
                    <br />
                    <br/>
                    <label>Informe o número da Licitação:</label>
                    <br/>
                    <input class="form-control"type="text" name="nr_preg" id="nr_preg" maxlength="100" required>
                    <br/>
                    <input type="file" name="file_up" id="file_up" accept="application/pdf">
                    <br/>
                    <label>Situação</label>
                    <br/>
                    <select name="situacao" class="selectpicker form-control" id="situacao" size="150">
                	<option value="selecione">Selecione uma Situação</option>
                	<option value="Em Andamento">Em andamento</option>
                	<option value="Concluído">Em conclusão</option>
                	<option value="Publicado">Publicado</option>
																	<option value="Fracassado">Fracassado</option>
																	<option value="Revogado">Revogado</option>


                   </select>
                    <br/> 
                    <br/>
                    <label>Objeto</label>
                    <textarea class="form-control"  id="objeto" name="objeto" maxlength="250" required></textarea>
	                <br/>
                    <br>
                    <label>Data</label>&nbsp;
                    <input class="form-control" type="date" id="data" name="data">
                    <br />
                    <br/>
                    <input type="submit" name="publicar" class="btn btn-primary btn-md form-control" value="Publicar" />
                </form>
            </div>
        </div>
        <br />
 <?php include_once("footer.php")?>