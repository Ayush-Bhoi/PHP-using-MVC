<?php

class Database{
    private $host = "localhost";
    private $db = "test";
    private $user = "root";
    private $pwd = "";
    function connection(){
        try{
            $conn = new PDO(mysql:"host=$this->host;dbname=$this->db",$this->user,$this->pwd)
            $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $conn;
        }
        catch(PDOException $error)
        {
            echo $error
        }
    }
}
?>