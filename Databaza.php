<?php 
class Database
{
    private string $host = "localhost";
    private string $db_name = "users";
    private string $username = "root";
    private string $password = "";

    public $conn = null;

    public function pripojenie(){

        try {
           $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name};",$this->username,$this->password);
        } 
        catch (\PDOException $e) {
           echo  $e->getMessage();
        }
        return $this->conn;
    }
}
?>