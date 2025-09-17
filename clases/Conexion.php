<?php

    class Conexion{
        public function conectar(){
            /* Datos necesarios para conexion de bade de datos minimo 4 */
            $host ="localhost";
            $usuario = "root";
            $password = "";
            $base = "agenda";

            #conexion a la base de datos 
            $conexion = mysqli_connect($host, $usuario, $password, $base);

            return $conexion;
            
        }

           
    } 
    /* $obj = new Conexion();
    if($obj->conectar()){
        echo "funciona";
    }else{
        echo "no funciona";
    } */
    //print_r($obj->conectar());
