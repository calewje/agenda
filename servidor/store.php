<?php

    include "../clases/Crud.php";

    $crud = new Crud();

    //Sirve para ver que obtiene un OBJETO (VARIABLE)
    // nos muestra arreglo asociativo
    //      nombre 
    //var_dum --> imprime todo el arreglo
    // etiqueta "<pre></prev" ---> imprime mas bonito los arreglos
    echo "<pre>";
    var_dump($_POST);
    echo "</prev>";

    $datos = [
        // Guardamos todo en un arreglo
        // nombre de input        valor
        "paterno"=> $_POST["paterno"],
        "materno"=> $_POST["materno"],
        "nombre"=> $_POST["nombre"],
        "telefono"=> $_POST["telefono"],
        "correo"=> $_POST["correo"],
        "descripcion"=> $_POST["descripcion"]
    ];

    /* $datos_file = [
        "nombre" => $_FILES["foto"]["name"],
        "origen"=> $_FILES["foto"]["tmp_name"],
        "destino"=> "../public/upload/" . $_FILES["foto"]["name"],
    ]; */
    $nombre_foto = $crud->generar_nombre_foto($_FILES["foto"]["name"]);
    $datos_file = [
        "nombre" => $nombre_foto,
        "origen" => $_FILES["foto"]["tmp_name"],
        "destino" => "../public/upload/" . $nombre_foto,
    ];
    $id_contacto = $crud->store(datos: $datos);


    if ($id_contacto > 0) {

        if($crud->store_path($id_contacto, 
        $datos_file["nombre"], 
        $datos_file["destino"])){
           
            if(!move_uploaded_file($datos_file["origen"],
                                    $datos_file["destino"]))
            {
                echo "Fallo al mover";
            } else {
                header("location:../index.php");
            }
        } else {
            echo "Fallo al agregar la ruta";
        }
        
    } else {
        echo "Fallo al agregar";
    }


    /* if($id_contacto = $crud->store($datos)>0){

        // if ---> si esto se lleva a cabo o no 
                                //Asignamos parametos   id de contacto
        if($crud->store_path($id_contacto,$datos_file["nombre"],$datos_file["destino"])){
                            // nos pide un origen y un destino
                            // retornara un booleano  Falso o right
                            // mueve un arvhivo ---> FUncion
                            if(move_uploaded_file($datos_file["origen"],$datos_file['destino'])){
                                header("location:../index.php");
                            } else{
                                echo "Fallo al mover";
                            }
                            

        }else{
            echo "Fallo al ingresar";
        }
    }else{
        echo "Fallo al agregar";
    }  */
    
    
    
    // var_dump --> imprimira cualquier objeto que le mandemos siempre y tenga
    //          ---> que informacion contenga
    // $_FILES --> ARREGLO asociativo
    /* echo "<pre>";
    var_dump($_FILES);
    echo "</pre>";
 */



?>