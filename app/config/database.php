<?php
class Database{

    private $host = "localhost";
    private $port = "5432";
    private $db_name = "crud_prueba";
    private $username = "postgres";
    private $password = "postgres";

    public $db;

    public function getConnection(){
    
        $this->db = null;

        try {
           $this->db = new PDO("pgsql:host=". $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password); 
           $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
           echo "Error en la conexion:". $e->getMessage();
        }





    return $this->db;
    }






}


?>