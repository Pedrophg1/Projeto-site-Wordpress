<?php  
 include_once('./classes/connection.php');
 include_once('carregar_inexigibilidades.php');
$conn = new Connection();
$db = $conn->openConnection();
?>
 <head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/css/bootstrap-select.min.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/js/bootstrap-select.min.js"></script>
      <link rel="stylesheet" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
      <script type="application/javascript" src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
      <script type="application/javascript" src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
      <script type="application/javascript">
          $(document).ready(function() {
             var table = $('#table_id').DataTable( {
               "language": {
                    "lengthMenu": "Exibindo _MENU_ registro por página",
                    "zeroRecords": "Nada encontrado",
                    "info": "Mostrando páginas _PAGE_ de _PAGES_",
                    "infoEmpty": "Nenhum registro disponível",
                    "infoFiltered": "(filtrando de _MAX_ total records)",
                    "sSearch":        "Pesquisar:",
                    "sLoadingRecords": "Carregando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":    "Próximo",
                        "sNext":    "Seguinte",
                        "sPrevious": "Anterior"
                    },
                },
              pageLength : 4,
              lengthMenu: [[4, 8, 12, -1], [4, 8, 12, 'Todos']]
            })
          } );
      </script>
    <meta charset="utf-8">
  </head>
    <?php if (!empty($results)){?>    
    <div class="table-responsive">
      <table id="table_id" class="table table-striped table-bordered" style="width:100%;">
        <thead>
          <tr>
              <th>Modalidade</th>
              <th>Nr°  da Licitação</th>
              <th>Objeto</th>
              <th>Data</th>
              <th>Arquivo</th>
              <th>Situação</th>
              <th>Valor em R$</th>
              <th>Vencedor</th>
														<th>Aditivos</th>
														<th>Apostilamentos</th>
          </tr>
        </thead>
        <tbody>
            <?php if (count($results)):?>
            <?php foreach ($results as $value): ?>
                <tr>
                    <td><?php echo $value['modalidade'] ?></td>
                    <td><?php echo $value['numero_pregao']?></td>
                    <td><?php echo $value['objeto'] ?>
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
                    <td><?php echo date('d/m/Y',strtotime($value['data'])); ?></td>
                    <td><?php echo $value['arquivo']; ?></td>
                    <td><?php echo $value['situacao']; ?></td>
                    <td><?php if($value['valor'] != 0.000  ){echo "R$: ".$value['valor'];}?></td>
                    <td><?php echo $value['vencedor']; ?>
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
<?php }?>
<?php echo"<br><h4><p style='text-align:justify'> Não existe inexibilidades cadastradas na CODISE até o presente momento.</p></h4>";?>

       
    