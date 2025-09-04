<?php

class Usuario{
    public $nombre;
    public $apellidos;
    public $email;
    public $password;


    function getNombre(){
        return $this->nombre;
        return $this->apellidos;
        return $this->email;
        return $this->password;
    }

    function getApellido(){
        return $this->apellidos;
    }

    function getEmail(){
        return $this->email;
    }

    function getPassword(){
        return $this->password;
    }

    function setNombre($nombre){
        $this->nombre = $nombre;
    }

    function setApellido($apellidos){
        $this->apellidos = $apellidos;
    }

    function setEmail($email){
        $this->email = $email;
    }

    function setPassword($password){
        $this->password = $password;
    }



}



?>