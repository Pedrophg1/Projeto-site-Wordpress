<?php  
 session_start();   
 include_once('./classes/connection.php');
 include_once('carregar.php');
 include_once('header.php');
$conn = new Connection();
$db = $conn->openConnection();
?>
<link rel="stylesheet" href="toastr.css">
<style>
	td>hr{
		
    margin-top: 0px;
    margin-bottom: 0px;

	}
</style>
<script type="text/javascript" src="toastr.js"></script>
  <div>
      <h2>Licitações</h2>
      <a href="licitacao.php?cadastrar" class="btn btn-info">Nova Licitação &nbsp;<span class="glyphicon glyphicon-plus"></span></a>
      <br/>
      <br/>

    <table id="table_id" class="table table-striped table-bordered" style="width:100%">
      <thead>
        <tr>
												<th>#</th>
            <th>Modalidade</th>
            <th>Nr° da Licitação</th>
            <th style="width:150px;">Objeto</th>
            <th>Data</th>
            <th>Arquivo</th>
            <th>Situação</th>
            <th>Vencedor</th>
            <th>Valor Licitado(R$)</th>
												<th>Aditivos</th>
												<th>Apostilamentos</th>
            <th style="width:100px;">Anexos</th>
            <th style="width:1px;">Ações</th>
        </tr>
      </thead>
      <tbody>
          <?php if (count($results)):?>
          <?php foreach ($results as $value): ?>
              <tr>
																		<td><?php echo $value['id'] ?></td>
                  <td><?php echo $value['modalidade'] ?></td>
                  <td><?php echo $value['numero_pregao']?></td>
                  <td><?php echo $value['objeto'] ?>
                  <br/>
																			
																			 <?php 
                    $sql = 'SELECT * FROM projetos_base_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $projetos_base = $stmt1->fetchAll(); ?>
                    <?php if (count($projetos_base)):?>
                    <?php foreach ($projetos_base as $e): ?>
                    <?php echo "<br><p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-file' style='color:red'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>
																			
																			 <?php 
                    $sql = 'SELECT * FROM regulamentos_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $regulamentos = $stmt1->fetchAll(); ?>
                    <?php if (count($regulamentos)):?>
                    <?php foreach ($regulamentos as $e): ?>
                    <?php echo "<br><p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-list-alt' style='color:orange'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>
																			
																				 <?php 
                    $sql = 'SELECT * FROM outros_documentos_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $outros_documentos = $stmt1->fetchAll(); ?>
                    <?php if (count($outros_documentos)):?>
                    <?php foreach ($outros_documentos as $e): ?>
                    <?php echo "<br><p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-paperclip' style='color:black'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>
																			
                    <?php 
                    $sql = 'SELECT * FROM erratas_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $erratas = $stmt1->fetchAll(); ?>
                    <?php if (count($erratas)):?>
                    <?php foreach ($erratas as $e): ?>
                    <?php echo "<br><p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-tags' style='color:blue'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>


                    <?php 
                    $sql = 'SELECT * FROM atas_julgamento_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $atas_julgamento = $stmt1->fetchAll(); ?>
                    <?php if (count($atas_julgamento)):?>
                    <?php foreach ($atas_julgamento as $e): ?>
                    <?php echo "<p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-thumbs-up' style='color:green'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <?php 
                    $sql = 'SELECT * FROM contratos_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $contratos = $stmt1->fetchAll(); ?>
                    <?php if (count($contratos)):?>
                    <?php foreach ($contratos as $e): ?>
                    <?php echo"<p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-book' style='color:orange'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>   
                  </td>
                  <td>
																			<?php 
																								$fuso = new DateTimeZone('America/New_York');
																								$data = new DateTime($value["data"]);
																								$data->setTimezone($fuso);
																								echo $data->format('d/m/Y'); 
																			?>
																		</td>
                  <td><?php echo $value['arquivo'] ?></td>
                  <td><?php echo $value['situacao'] ?></td>
																		
																			<td>
																					<?php 
                    $sql = 'SELECT vencedor FROM vencedores_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $vencedores = $stmt1->fetchAll(); ?>
																				<?php echo "<div style='height:70px'>".$value['vencedor']."</div><hr><br>";?>
                    <?php if (count($vencedores)):?>
                    <?php foreach ($vencedores as $e): ?>
                   <?php echo "<div style='height:70px'>".$e['vencedor']."</div><hr><br>";?>
                    <?php endforeach; ?>
                    <?php endif; ?>  
																		</td>
															
                  <td>
																			
																					<?php 
																			
                    $sql = 'SELECT valor FROM vencedores_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $vencedores = $stmt1->fetchAll(); ?>
																				<?php echo "<div style='height:70px'>".$value['valor']."</div><hr><br>";?>
                    <?php if (count($vencedores)):?>
                    <?php foreach ($vencedores as $e): ?>
                    <?php echo "<div style='height:70px'>".$e['valor']."</div><hr><br>";?>
                    <?php endforeach; ?>
                    <?php endif; ?>  
																			
																		</td>
																	
																		<td>
																			<?php 
                    $sql = 'SELECT * FROM aditivos_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $aditivos = $stmt1->fetchAll(); ?>
                    <?php if (count($aditivos)):?>
                    <?php foreach ($aditivos as $e): ?>
                    <?php echo"<p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-check' style='color:blue'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
                    <?php endforeach; ?>
                    <?php endif; ?>  
																		</td>
																		<td>
																			<?php 
                    $sql = 'SELECT * FROM apostilamentos_licitacao where id_licitacao='.$value['id'];
                    $stmt1 = $db->prepare($sql);
                    $stmt1->execute();
                    $apostilamentos = $stmt1->fetchAll(); ?>
                    <?php if (count($apostilamentos)):?>
                    <?php foreach ($apostilamentos as $e): ?>
                    <?php echo"<p><a style='text-decoration:none' title='Descrição: ".$e['descricao']." - Publicada em: ".$e['data_alteracao']."'><span class='glyphicon glyphicon-duplicate' style='color:grey'></span>&nbsp;".$e['arquivo']."</a> </p>" ;?>
																			 <?php endforeach; ?>
                    <?php endif; ?>  
																		</td>
                  <td>
                    <p>
                     <a title="Cadastrar Errata" onclick="btnCadErrata(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-tags" style="color:blue"></span>   Erratas</a> 
                    </p>
																				<hr>
                    <p>
                       <a title="Cadastrar Atas de Julgamento" onclick="btnCadAtasJugamento(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-thumbs-up" style="color:green"></span> Atas de Julgamento</a>
                    </p>
																			<hr>
                    <p>
                      <a title="Cadastrar Contratos" onclick="btnCadContrato(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-book" style="color:orange"></span>  Contrato </a>
                    </p>
																			<hr>
																				<p>
                     <a title="Cadastrar Projeto Base" onclick="btnCadProjetoBase(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-file" style="color:red"></span>   Projeto Base</a> 
                    </p>
																			<hr>
																				<p>
                     <a title="Cadastrar Regulamento" onclick="btnCadRegulamento(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-list-alt" style="color:orange"></span> Regulamento</a> 
                    </p>
																			<hr>	
																			<p>
																					
                     <a title="Cadastrar Outros Documentos" onclick="btnCadOutrosDocumentos(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-paperclip" style="color:black"></span> Outros Documentos</a> 
                    </p>
																			<hr>
																				<p>
                     <a title="Cadastrar Aditivos" onclick="btnCadAditivos(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-check" style="color:blue"></span> Aditivos</a> 
                    </p>
																			<hr>
																			<p>
                     <a title="Cadastrar Apostilamentos" onclick="btnCadApostilamentos(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-duplicate" style="color:grey"></span> Apostilamentos</a> 
                    </p>
																			
                  </td>
                  <td class="text-center">
																						<p  >
                        <a style="width:140px" class="btn btn-info btn-sm" title="Inserir novo Vencedor" onclick="btnCadVencedor(<?php echo $value['id'] ?>)"> Vencedor da Licitação</a>
                      </p>
                      <p >
                        <a style="width:140px" class="btn btn-success btn-sm"  title="Editar a licitação" href="editar_licitacao.php?editar=<?php echo $value["id"];?>"><span class="glyphicon glyphicon-pencil" style="color:white"></span> Editar Licitação</a> 
                      </p>
                      <p >
                        <a style="width:140px" class=" btn btn-danger btn-sm" title="Deletar a Licitação" onclick="btnApagar(<?php echo $value['id'] ?>)"><span class="glyphicon glyphicon-trash" style="color:white"></span> Deletar Licitação</a>
                      </p>
																						
                  </td>
                  
              </tr>
          <?php endforeach; ?>
          <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php include_once("footer.php") ?>

<script type="text/javascript">
$( document ).ready(function() {
toastr.options = {
  "closeButton": false,
  "debug": false,
  "newestOnTop": false,
  "progressBar": false,
  "positionClass": "toast-top-right",
  "preventDuplicates": false,
  "onclick": null,
  "showDuration": "300",
  "hideDuration": "1000",
  "timeOut": 0,
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
}
});
function btnApagar(id) {
    var titulo = "Deletar ";
    var corpo = "<div><p>Tem certeza que deseja excluir?</p><input class='btn btn-default' type='button' value='cancelar' ><input class='btn btn-danger' type='button' value='excluir' onclick='btnConfirmApagar(" + id + ")'></div>";
   
    toastr["warning"](corpo, titulo);
}
    
function btnConfirmApagar(id){
    window.open('delete.php?id=' + id);

}

 function btnCadErrata(id){
     window.open('errata.php?id=' + id);
 }
	
	function btnCadProjetoBase(id){
 			window.open('projeto_base.php?id=' + id);
 }
	
	function btnCadOutrosDocumentos(id){
 			window.open('outros_documentos.php?id=' + id);
 }
	function btnCadRegulamento(id){
 			window.open('regulamento.php?id=' + id);
 }
 
 function btnCadAtasJugamento(id){
     window.open('ata_julgamento.php?id=' + id);
 }
 
 function btnCadContrato(id){
     window.open('contrato.php?id=' + id);
 }
	function btnCadAditivos(id){
 			window.open('aditivos.php?id=' + id);
 }
	
function btnCadApostilamentos(id){
 			window.open('apostilamentos.php?id=' + id);
 }
	
	function btnCadVencedor(id){
 			window.open('vencedores.php?id=' + id);
 }
</script>