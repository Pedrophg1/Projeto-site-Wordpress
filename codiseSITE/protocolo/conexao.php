<?php


class Connection
{
    private $host = "172.22.32.2\mssqlserver";  
    private $user = "protocoloconsulta";  
    private $password = "protocoloconsulta2019";  
    private $database = "codise_db_desenv";  
    private $conn;
    private $options = array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8");

    function openConnection()
    {
        try 
        {
            $this->conn =  //new PDO('odbc:Driver=FreeTDS; Server=172.22.32.2; Port=6000; Database=db_sge; TDS_Version=7.4; ClientCharset=UTF-8', 'zdoc', 'zdoc');
												new PDO("sqlsrv:Server=$this->host,7000; Database=$this->database", $this->user,$this->password);
            
            return $this->conn;
        }
        
        catch (PDOException $e) {

            echo $e->getMessage();
        }
    } 

     public function closeConnection() 
     {
        $this->conn = null; 
     }
}
 
?>