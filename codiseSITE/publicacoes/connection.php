<?php


class Connection
{
    private $host = "localhost";  
    private $user = "root";  
    private $password = "";  
    private $database = "publicacoes";  
    private $conn;
    private $options = array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8");

    function openConnection()
    {
        try 
        {
            $this->conn = new PDO("mysql:host=$this->host; dbname=$this->database", $this->user,$this->password,$this->options);
            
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