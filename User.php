<?php 
class User {
    
    private int $id;
    private string $meno;
    private string $priezvisko;
    private string $email;

    public function __construct($id, $meno, $priezvisko, $email) {
        $this->id = $id;
        $this->meno = $meno;
        $this->priezvisko = $priezvisko;
        $this->email = $email;
    }

    public function getId() {
        return $this->id;
    }

    public function getMeno() {
        return $this->meno;
    }

    public function getPriezvisko() {
        return $this->priezvisko;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setId($id) {
        $this->id = $id;
    }
}
?>