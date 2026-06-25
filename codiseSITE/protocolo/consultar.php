<?php
include_once('conexao.php');

try
		{
				$valor = $_POST['edoc_protocolo'];
				$valor = trim($valor);
				$valor = str_replace(".", "", $valor);
				$valor = str_replace(",", "", $valor);
				$valor = str_replace("-", "", $valor);
				$valor = str_replace("/", "", $valor);
				$tamanhoString = strlen($valor);
				$ano = $processo = $protocolo = 0; 
				$where = " PP.NR_EDOC ='$valor'";
				{
						try
						{
								if($tamanhoString == 15)
								{
											$valor = intval($valor);
											$ano = substr($valor, 0,4);
											$protocolo = intval(substr($valor, 4,-5));
											$processo = intval(substr($valor, -5));
											$where = '  (PP.CD_PROCESSO_PROTOCOLO ='.$protocolo.' AND P.NR_ANO ='.$ano.'  AND P.CD_PROCESSO ='.$processo. ')';	
								}
								
						}
						catch (Exception $e)
						{
							
								echo $e->getMessage();
						}
				}
    $conn = new Connection();
    $db = $conn->openConnection();
    $stmt = $db->prepare("
												SELECT P.CD_PROCESSO,
																					P.CD_USUARIO,
																					P.DT_ABERTURA,
																					P.FL_ABERTO,
																					P.NR_ANO,
																					P.NR_PROCESSO,
																					P.CD_PROCESSO_ASSUNTO,
																					I.CD_INTERESSADO,
																					A.CD_PROCESSO_ASSUNTO,
																					A.DS_ASSUNTO,
																					TI.CD_TIPO_INTERESSADO,
																					TI.NM_TIPO_INTERESSADO,
																					PP.NR_EDOC,
																					TODOS.NOME
														FROM SGPC.TB_PROCESSO P
																			INNER JOIN SGPC.TB_INTERESSADO I ON I.CD_INTERESSADO = P.CD_INTERESSADO
																			INNER JOIN SGPC.TB_PROCESSO_PROTOCOLO PP ON P.CD_PROCESSO = PP.CD_PROCESSO
																			INNER JOIN SGPC.TB_PROCESSO_ASSUNTO A ON A.CD_PROCESSO_ASSUNTO = P.CD_PROCESSO_ASSUNTO
																			INNER JOIN SGPC.TB_TIPO_INTERESSADO TI ON TI.CD_TIPO_INTERESSADO = I.CD_TIPO_INTERESSADO 
																			INNER JOIN 
																			(
																					SELECT ID_EMPRESA AS CD_INTERESSADO, 
																												NM_RAZAOSOCIAL AS NOME
																					FROM PSDI.TB_EMPRESA       
																					UNION
																					SELECT CD_EMPRESA_PRIVADA AS CD_INTERESSADO, 
																												NM_RAZAO_SOCIAL AS NOME
																					FROM SGPC.TB_EMPRESA_PRIVADA       
																					UNION
																					SELECT CD_EMPRESA_PUBLICA AS CD_INTERESSADO, 
																												NM_RAZAO_SOCIAL AS NOME
																					FROM SGPC.TB_EMPRESA_PUBLICA       
																					UNION
																					SELECT CD_PESSOA AS CD_INTERESSADO, 
																												NM_PESSOA AS NOME
																					FROM SGPC.TB_PESSOA_FISICA       
																					UNION
																					SELECT CD_FUNCIONARIO AS CD_INTERESSADO, 
																												NM_FUNCIONARIO AS NOME
																					FROM COMUM.TB_FUNCIONARIO     
																				) AS TODOS ON TODOS.CD_INTERESSADO = I.CD_INTERESSADO  
													WHERE ".$where);
	//.$_GET['id']
    $stmt->execute();
    $result = $stmt->fetchAll();
				//var_dump($result);exit;
				$db = $conn->closeConnection();
				
	
    
}
catch (PDOException $e)
{	
    echo "Erro ao listar registros!".$e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<script type="text/javascript" src="js/jquery-2.2.3.js" ></script>
	<script type="text/javascript" src="js/bootstrap.min.js"></script>
	<meta name="viewport" content="width=device-width">
	<title>Ver Processo <?=$_POST['edoc_protocolo']?></title>
	<link href="bootstrap/css/VisualizarProcesso.css" rel="stylesheet">
	<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
</head>
	<style>
		h6{
			font-size: 12px;	
		}
	</style>
<body class="container-fluid">
	<!--CORPO-->
	

	<?php foreach($result as $value):?>
	<div class="container">
		<!-- daniel ate aqui-->
		<div class="">
			<div class="row " >
				<div class="col-12 text-center">
					<h1><b>Processo Interno</b></h1>
					<h2>
						<b>
							<?= $value['NOME'] ?>
						</b>
					</h2>
				</div>
				<!-- Processo Interno-->
				<!-- Marcar Usuário-->
				<!-- Escolher Acompanhantes-->
				<!-- Seção Acompanhantes -->
			</div>
			<div class="row" >
				<div class="col-9 col-9 col-9 ">
					<div class="col-1" style="text-align: center;">
						<div><b>Processo</b></div>
						<span class="badge badge-secondary" style="font-size: 32px !important;"><?=  str_pad($value['NR_PROCESSO'], 5 , 0,STR_PAD_LEFT);  echo "/".$value["NR_ANO"]; ?></span>
					</div>
					<div class="col-2" style="text-align: left;">
						<div><b>E-doc</b></div>
						<span class="badge badge-secondary" style="font-size: 32px !important;"><?= $value['NR_EDOC'];  ?></span>
					</div>
				</div>
				<!--Seção Dados Processo-->
				<div class="col-3 col-3 col-3  text-center">
					<div>
						<div class="alert alert-success" style="margin-bottom: 0px;" role="alert">
							<strong><strong>Situação :</strong> </strong>
							<hr>
							<h4>
											<?php 
															$conn = new Connection();
    											$db = $conn->openConnection();
															$sql = "SELECT TOP 1 S.NM_STATUS,PT.DS_TRAMITACAO  
																							FROM SGPC.TB_PROCESSO_TRAMITACAO PT
																								INNER JOIN  SGPC.TB_TRAMITACAO_STATUS S ON S.CD_TRAMITACAO_STATUS = PT.CD_TRAMITACAO_STATUS
																							WHERE PT.CD_PROCESSO =".$processo."
																							ORDER BY PT.CD_PROCESSO_TRAMITACAO DESC"; 
																$stmt = $db->prepare($sql);
																$stmt->execute();
																$situacao = $stmt->fetchAll();
																$db = $conn->closeConnection();
																echo $situacao[0]["NM_STATUS"];
													?>
							</h4>
						</div>
						.
					</div>
				</div>
				<!--Transito Processo-->
				<div class="row shop-tracking-status">

				</div>
				<!-- Seção Semáforo -->
			</div>

			<div class="row" style="margin-bottom:0px;">
				<div class="col-12">
					<p style="font-size:30px;">
						<b>Assunto :</b> <?= $value['DS_ASSUNTO'];?> 
					</p>
					<p style="font-size:30px;">
						<b>Data de abertura do processo : <?php echo date("d/m/Y h:i:s",strtotime($value['DT_ABERTURA']));?></b>
					</p>
				</div>
			</div>
		</div>
		<!-- daniel ate aqui-->
		
		<div class="row">
			<div class="col-12 ">
				<b>Protocolo(s) :</b>
			</div>
		</div>
		<?php 
															$conn = new Connection();
    											$db = $conn->openConnection();
															$sql = "SELECT
																								CD_PROCESSO_PROTOCOLO
																										,CD_PROCESSO
																										,DT_PROTOCOLO
																										,NR_EDOC
																										,DS_PROTOCOLO
																										,DT_INICO_TRAMITACAO
																						FROM SGPC.TB_PROCESSO_PROTOCOLO
																						WHERE CD_PROCESSO =".$value['CD_PROCESSO']; 
																$stmt = $db->prepare($sql);
																$stmt->execute();
																$protocolos = $stmt->fetchAll();
																$db = $conn->closeConnection();
													?>
		<?php foreach ($protocolos as $value_p): ?>
		<div class="row jumbotron" style="
    padding-bottom: 24px;
    padding-top: 24px;
    padding-left: 52px;
    padding-right: 52px;
">
			<div class="row "></div>	
				<!-- |Protocolos -->
				<div class="col-4 ">
					<div class="row ">
						<div class="col-12 ">
							Número : <?php echo $value["NR_ANO"]; echo str_pad($value_p['CD_PROCESSO_PROTOCOLO'], 6 , 0,STR_PAD_LEFT); echo str_pad($value_p['CD_PROCESSO'], 5 , 0,STR_PAD_LEFT); ?>
						</div>
						<div class="col-12 ">
							Data de Protocolamento : <?php echo date("d/m/Y h:i:s",strtotime($value_p['DT_PROTOCOLO']));?>
						</div>
					</div>
				</div>
				<div class="col-8 text-right">
					<!-- Cards Anexos-->
		<?php 
															$conn = new Connection();
    											$db = $conn->openConnection();
															$sql = " SELECT 
																									CD_PROCESSO_PROTOCOLO,
																									CD_DOCUMENTO,
																									NR_HASH,
																									DS_ENDERECO_SALVO,
																									NM_DOCUMENTO,
																									TP_DOCUMENTO,
																									DT_CRIACAO
																							FROM 
																									SGPC.TB_PROTOCOLO_DOCUMENTO D
																									WHERE D.CD_PROCESSO_PROTOCOLO =".$value_p['CD_PROCESSO_PROTOCOLO']; 
																$stmt = $db->prepare($sql);
																$stmt->execute();
																$documentos = $stmt->fetchAll();
																$db = $conn->closeConnection();
													?>
		<?php foreach ($documentos as $value_d): ?>
					<?php
							$classe ='';
							switch ($value_d['TP_DOCUMENTO']) 
							{
									 case ".jpg": case ".png":
														$classe = "fa-file-image";
														break;
										case ".pdf":
														$classe = "fa-file-pdf";
														break;
										case ".doc": case ".docx":
														$classe = "fa-file-word";
														break;

										case ".xls": case ".xlsx":
														$classe = "fa-file-excel";
														break;
										case ".odt":
														$classe = "fa-file-alt";
														break;

										default:
														$classe = "fa-file";
														break;
							}
					?>
					<a href="http://sgp.codise.gov-se<?= $value_d['DS_ENDERECO_SALVO']?>" target="_blank">
						<div class="card text-center">
							<i class="fa <?=$classe?>" style="font-size: 48px;"></i>
							<div class="card-body" id="card" style="padding: 5px; ">
								<h6 class="card-title"><?= $value_d['NM_DOCUMENTO'];?></h6>
							</div>
						</div>
					</a>
		<?php endforeach; ?>		
					<!--
					<a href="/Content/Uploads/Documentos/2019/P000012019/P1/extrato-segunda-via-publica-visualizacao.pdf" target="_blank">
						<div class="card text-center">
							<i class="fa fa-file-pdf" style="font-size: 48px;"></i>
							<div class="card-body" id="card" style="     padding: 5px; ">
								<h6 class="card-title">extrato-segunda-via-publica-vi</h6>
							</div>
						</div>
					</a>
					<a href="/Content/Uploads/Documentos/2019/P000012019/P1/peixes-D_NP_14691-MLB3255917792_102012-Q.jpg" target="_blank">
						<div class="card text-center">
							<i class="fa fa-file-image" style="font-size: 48px;"></i>
							<div class="card-body" id="card" style="     padding: 5px; ">
								<h6 class="card-title">peixes-D_NP_14691-MLB325591779</h6>
							</div>
						</div>
					</a>
					<a href="/Content/Uploads/Documentos/2019/P000012019/P1/s-l300.jpg" target="_blank">
						<div class="card text-center">
							<i class="fa fa-file-image" style="font-size: 48px;"></i>
							<div class="card-body" id="card" style="     padding: 5px; ">
								<h6 class="card-title">s-l300</h6>
							</div>
						</div>
					</a>-->
				</div>
				<div class="col-12 ">
					<label>Descrição</label>
					<p class="text-justify"><?= $value_p['DS_PROTOCOLO'];?></p>
				</div>
		
		</div>
		<?php endforeach; ?>
					
	
		<style>
			.test {
				border: 0px !important;
				-webkit-box-shadow: 0px !important;
				box-shadow: 0px !important;
			}

			a {
				color: inherit;
			}


			.card {
				float: right;
				margin-left: 6px;
				margin-bottom: 6px;
				height: 120px;
				background-color: #FFFFFF;
				padding: 12px;
				-webkit-border-radius: 4px;
				-moz-border-radius: 4px;
				border-radius: 4px;
				width: 20%;
				box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.14);
			}

			.fa {
				text-decoration-color: inherit;
			}

			.i {
				text-decoration-color: inherit;
			}

			.card:hover {
				box-shadow: 0 2px 3px 2px rgba(0, 0, 0, 0.14);
				color: white;
				transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
				background-color: #4dabf7;
			}



			address {
				margin-bottom: 0px;
			}

			#author a {
				color: #fff;
				text-decoration: none;
			}
		</style>

	</div>
	<?php endforeach ?>
	<!--RODAPE-->
	<div class="row">
		<div class="col-4  text-left">
			<p>
				PROTOCOLO v-1.0.0 - Ambiente de PRODUÇÃO,
			</p>
			<p>
				Atualizado em 25 de outrubro de 2017
			</p>
		</div>
		<div class="col-4  text-center">
			<p>
				Av. Heráclito G Rollemberg. s/n, Distrito Industrial
			</p>
			<p>
				Aracaju-SE
			</p>
		</div>
		<div class="col-4  text-right">
			<p>
				Fone :
				<icon class="glyphicon glyphicon-earphone">(79)3218-1000
				</icon>
			</p>
			<p>
				FAX :
				<icon class="glyphicon glyphicon-earphone">(79)3218-1015
				</icon>
			</p>
		</div>
	</div>


</body>

</html>