<?php
require_once "config/db.php";
require_once "model/Data.php";
class StudentController{
    
    public function __construct(){
        $db = new Database();
        $conn = $db->connection();
        $user = new Data();

    }
    function create(){
        if(isset[$_POST])
    }
}
?>