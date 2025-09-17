<?php

    include "../clases/Crud.php";

    $crud = new Crud();
    // guardamos el id
    $id = $_POST["id"];

    //Sirve para ver que obtiene un OBJETO (VARIABLE)
    // nos muestra arreglo asociativo
    //      nombre 
    //var_dum --> imprime todo el arreglo
    // etiqueta "<pre></prev" ---> imprime mas bonito los arreglos
    /* echo "<pre>";
    var_dump($_POST);
    echo "</prev>"; */

    $datos = [
        // Guardamos todo en un arreglo
    // nombre de input        valor
        "paterno"=> $_POST["paterno"],
        "materno"=> $_POST["materno"],
        "nombre"=> $_POST["nombre"],
        "telefono"=> $_POST["telefono"],
        "correo"=> $_POST["correo"],
        "descripcion"=> $_POST["descripcion"],
    ];

    if($crud->update($id,$datos)){
        header("location:../index.php");
    }else{
        echo "Fallo al agregar";
    }




?>