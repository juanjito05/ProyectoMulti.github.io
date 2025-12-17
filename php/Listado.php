<?php

include 'ConexBD.php';

class Listado {

    private $conex;

    public function __construct() {

        $this->conex = new Conexbd();
    }
    public function obtenerListado($tabla){

// Esta linea valida que el nombre de la tabla escrito por parámetro exista en la base de datos
       $tabla = $this->conex->getConexion()->real_escape_string($tabla);

    $sql = "SELECT * FROM $tabla";
    $result = $this->conex->getConexion()->query($sql);

    $listado=[];
    while ($row=$result->fetch_assoc()){
        $listado[]=$row;
    }
        return $listado;
    }


}


?>