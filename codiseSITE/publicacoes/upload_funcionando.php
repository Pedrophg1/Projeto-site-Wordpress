<?php
$host     = "172.28.64.30";
$username = "codisenovo";
$password = "nyDNezws3aYRAdYN";
$database = "codisenovo"; 
 
  // Verificando se existe o envio de arquivos.
  
        if($_FILES){ 
            // Verifica se o campo não está vazio.
            if(!empty($_FILES['file_up']['name']) && isset($_POST["publicar"]) && !empty($_POST["data"]) &&($_POST["situacao"] != "selecione") && ($_POST["modalidade"] != "selecione") && $_FILES["file_up"]["type"] == "application/pdf")
	 { 	

                // Diretório que vai receber o arquivo.
                $dir = '/var/www/codisenovo/wp-content/uploads/licitacoes/'; 
                // Recebe o nome do arquivo.
                $name = $_FILES['file_up']['name'];
                //nome temporário
                $tmp_name = $_FILES['file_up']['tmp_name'];		
              
                if(move_uploaded_file($tmp_name,  $dir.$name)) { 
                    $modalidade = $_POST["modalidade"];
                    $situacao = $_POST["situacao"];
                    $arquivo = $dir.$name;
                    $data = $_POST["data"];
                    $arquivo_link = '<a href="'.$arquivo.'" target="_blank">'.$name.'</a>';  	
            
                }
	
                try {
                        
                        $connect = new PDO("mysql:host=$host; dbname=$database", $username, $password, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));  
                        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //ERRMODE reportação de erro / ERRMODE_EXCEPTION - excecoes 
                        $sql ="INSERT INTO wp_licitacoes (modalidade,arquivo,situacao,data)
                            VALUES ('".$modalidade."','".$arquivo_link."','".$situacao."','".$data."')";
                        $connect->exec($sql);
			echo '<div class="alert alert-sucess">
				<strong>Arquivo enviado!</strong>Foi publicado</div>';
			
                    }


                catch(PDOException $e)
		{

                   echo $e->getMessage();
			
                }
		$sql = null;	
                $connect = null;
		
          
            }
              else{
                 
		header("location:login_success.php"); 
                       
            }
        }
	
?>
