<?php  
 include_once('./classes/connection.php');
 include_once('carregar.php');
$conn = new Connection();
$db = $conn->openConnection();
?>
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
    			
    <meta charset="utf-8">
    </head>
    
    <div class="table-responsive">
      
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
              </tr>
          <?php endforeach; ?>
          <?php endif; ?>
      </tbody>
    </table>
</div>
        
    