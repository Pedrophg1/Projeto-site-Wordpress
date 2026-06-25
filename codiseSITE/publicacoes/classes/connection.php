<?php

class Connection
{
    private $host;  
    private $database; 
    private $user ;  
    private $password ;  
    private $conn;
    private $options;

    public function __construct()
    {
    	$this->host ="localhost";
        $this->database = "portal_codise";
        $this->user = "root";
        $this->password = "Codise@_.1";
        $this->options  = array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8");
    }

    function openConnection()
    {
         try 
        {   
            if (!$this->conn)
            {
                $this->conn = new PDO("mysql:host=$this->host; dbname=$this->database;charset=utf8", $this->user,$this->password,$this->options);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            }
            return $this->conn;
        }
        
        catch (PDOException $e) 
        {
            echo "Erro ao conectar com o Banco". $e->getMessage();
        }
    } 

    public function closeConnection() 
    {
        $this->conn = null; 
    }


}
?>