<?php

class ConexBd {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "centimetromalaga";
    private $conex;

    public function __construct() {
        try {
            $this->conex = new mysqli($this->host, $this->user, $this->pass, $this->db);
        } catch (mysqli_sql_exception $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
    // Método para obtener la conexión
    public function getConexion() {
        return $this->conex;
    }
}

?>
