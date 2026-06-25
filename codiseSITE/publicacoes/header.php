 <?php  
 //login_success.php  
 if(isset($_SESSION["login"]))  
 {     
 	$user =  $_SESSION["login"];
     
    
 }  
 else  
 {  
      header("location:login.php");  
 } 
 ?>  

<!DOCTYPE html>
<html lang="pt-br">
    <head>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
      <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css" />
      <script src="bootstrap/js/bootstrap.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/css/bootstrap-select.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/js/bootstrap-select.min.js"></script>
      <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
      <script type="application/javascript" src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
      <script type="application/javascript" src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
      <script type="application/javascript">
          $(document).ready(function() {
              $('#table_id').DataTable({
															"columnDefs" :[{
																"targets" : [0],
																"visible" : false,
																"searchable" : false
															}],
                  "oLanguage": {
                      "loadingRecords": "Carregando...",
                      "sSearch": "Pesquisar: ",
                      "info": "Exibindo _START_ to _END_ of _TOTAL_ entries",
                      "infoEmpty": "Nenhum registro disponível",
                      "infoFiltered": "(Filtrando _MAX_ total registros)",
																						
                  },
																"order": [[0,"desc"]]
              });
          } );
      </script>
    			<script>
						function btnAlterarSenha(id){
												window.open('alterar_senha.php?id=' + id);
						}
			</script>
    <meta charset="utf-8">
    </head>
    
   <body>

   		<header>
	   		<nav class="navbar navbar-inverse">
			  <div class="container-fluid">
			    <div class="navbar-header">
			      <a class="nav navbar-nav" href="http://www.codise.se.gov.br/" style="float: left;"><img src="http://codise.se.gov.br/wp-content/uploads/2019/04/marca-codise.png" class="img-responsive" width="120px"></a>
			    </div>
			    <ul class="nav navbar-nav">
			      <li><a href="dashboard.php">Início</a></li>
			      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Publicações <span class="caret"></span></a>
			        <ul class="dropdown-menu">

			          <li><a href="licitacao.php"><span class="glyphicon glyphicon-plus success"></span> Cadastrar</a>
			          </li>
												<li><a href="contrato_centralizado.php"><span class="glyphicon glyphicon-plus success"></span> Cadastrar Contrato Centralizado</a>
			          </li>
												<li><a href="carona_atas.php"><span class="glyphicon glyphicon-plus success"></span> Cadastrar Carona a Atas de Registro de Preço</a>
			          </li>
												<li><a href="consulta_carona_dashboard.php"><span class="glyphicon glyphicon-search"></span> Consulta Carona a Atas de Registro de Preço</a>
			          </li>
													<li><a href="consulta_contrato_dashboard.php"><span class="glyphicon glyphicon-search"></span> Consulta Contratos Centralizados</a>
			          </li>
			        </ul>
			      </li>
			    </ul>
			   	<ul class="nav navbar-nav navbar-right">
			        <li><a class="dropdown-toggle" data-toggle="dropdown" href=""><span class="glyphicon glyphicon-user"></span> <?php echo $user; ?> <span class="caret"></span></a>
			        	<ul class="dropdown-menu">
														<li><a onclick="btnAlterarSenha(<?php echo $_SESSION['user_id'] ?>)"><span style="color:red;" class="glyphicon glyphicon-option-vertical"></span> Alterar Senha</a></li>
				          <li><a href="logout.php"><span style="color:red;" class="glyphicon glyphicon-log-out"></span> Sair</a></li>
			        	</ul>
			        </li>
			    </ul> 
			  </div>
			</nav>
   		</header>

   		<main style="margin:15px;">