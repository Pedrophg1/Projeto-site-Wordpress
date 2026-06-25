 <?php  
 //login_success.php  
//continua a sessão se existir uma
 session_start();  

 if(isset($_SESSION["login"]))  
 {  
    include_once('./classes/connection.php');
    include_once("header.php");
    $url = $_SERVER["QUERY_STRING"];
    $query = array();
    parse_str($_SERVER["QUERY_STRING"],$query);
    $conn = new Connection();
    $db = $conn->openConnection();
    $_SESSION["id"] =  $query["editar"];
    $stmt = $db->prepare('SELECT * FROM wp_licitacoes WHERE id ='. $query["editar"]);
    $stmt->execute();
    $results = $stmt->fetchAll();
    $situacao = array("Em Andamento","Concluído","Publicado","Revogado","Fracassado");
    $modalidade = array("Pregão Presencial","Pregão Eletrônico","Dispensa","Concorrência","Licitação Pública","Inexigibilidade");
 }  
 else  
 {  
    header("location:login.php");  
 } 
     
 
 ?>  
<br />
<div class="container">
    <h1 align="center">Editar Licitação</h1>
    <div class="form-group">
        <?php foreach ($results as $key => $value): ?>
        <form method="post" action="editar.php" enctype="multipart/form-data" accept-charset="UTF-8" id="editarForm">
            <label>Modalidade</label>
            <br/>
            <select class="selectpicker form-control" name="modalidade" id="modalidade" size="150">
               <?php foreach ($modalidade as $key => $item):?>
                <?php  if($value["modalidade"] == $item):?>
                <option selected><?php echo $item;?></option>
            <?php else: ?>
                <option ><?php echo $item;?></option>
            <?php endif; ?>
            <?php endforeach; ?>
           </select>
            <br />
            <br/>
            <label>Informe o número da Licitação:</label>
            <br/>
            <input class="form-control"type="text" name="nr_preg" id="nr_preg" maxlength="100" value="<?php echo 
            $value['numero_pregao']; ?>">
            <br/>
            <input type="file" name="file_up" id="file_up" accept="application/pdf">
            <label><?php echo $value['arquivo'];?></label>
            <br/>
            <label>Situação</label>
            <br/>
            <select name="situacao" class="selectpicker form-control" id="situacao" size="150">
        	<?php foreach ($situacao as $key => $item):?>
                <?php  if($value["situacao"] == $item):?>
                <option selected><?php echo $item;?></option>
            <?php else: ?>
                <option ><?php echo $item;?></option>
            <?php endif; ?>
            <?php endforeach; ?>
           </select>
            <br/> 
            <br/>
            <label>Objeto</label>
            <textarea class="form-control"  id="objeto" name="objeto" form="editarForm" rows="4" cols="90" maxlength="500"><?php echo htmlspecialchars($value['objeto'],ENT_NOQUOTES ,"UTF-8"); ?></textarea>
            <br/>
        
            <label>Data</label>&nbsp;
            <input class="form-control" type="date" id="data" name="data" value="<?php echo 
            $value['data']; ?>">
            <br />
            <br/>
            <input type="submit" name="publicar" class="btn btn-primary btn-md form-control" value="Publicar" />
        </form>
        <?php endforeach; ?>
    </div>
</div>
<br />
<?php include_once("footer.php")?>