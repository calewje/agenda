<?php
    require_once "header.php";
    require_once "clases/Crud.php";
    $crud = new Crud();
    $contactos = $crud->show($_GET["id"]);
    
?>

<body style="background-color: darkslategray; color:mediumseagreen; font-family: monospace;font-size: 20px;">
    <div class="container md-5 ">
        <div class="row justify-content-center">
            <div class="col-6 mt-4 text-center">
                <h1>Actualizar contacto</h1>
                <hr>
            </div>

        </div>
        <div class="row justify-content-center ">
            <div class="col-5 mt-3 text-center">
                
                <form action="servidor/update.php" method="post">
                    <div class="card justify-content-center"
                        style="width: 33rem; background-color: rgba(82, 224, 182, 0.5);">
                        
                        <!--    guarda en un input la variable --- id  el cual se olcultara    y  lo atrapara en el servidor para actualizarlo     -->
                        <input type="text" name="id" value="<?php echo $contactos['id']; ?>" hidden>


                        <div class="card-body mt-2 row justify-content-center">
                            <label for="paterno" class="form-label">Apellido paterno</label>
                            <input type="text" name="paterno" id="paterno" class="form-control" value="<?php echo $contactos['paterno']; ?>">

                            <label for="materno" class="form-label">Apellido materno</label>
                            <input type="text" name="materno" id="materno" class="form-control" value="<?php echo $contactos['materno']; ?>">

                            <label for="nombre" class="form-label">Apellido nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo $contactos['nombre']; ?>">
                            
                            <label for="telefono" class="form-label">Telefono</label>
                            <input type="text" name="telefono" id="telefono" class="form-control" value="<?php echo $contactos['telefono']; ?>">

                            <label for="correo" class="form-label"> correo</label>
                            <input type="text" name="correo" id="paterno" class="form-control" value="<?php echo $contactos['correo']; ?>">

                            <label for="descripcion" class="form-label">Descripcion</label>
                            <input type="text" name="descripcion" id="descripcion" class="form-control" value="<?php echo $contactos['descripcion']; ?>">

                            <label for="" class="form-label"> Agenda una foto</label>
                            <div class="card justify-content-center"
                                style="width: 25rem; background-color: rgba(255, 255, 255, 0.5);">
                                <img src="..." class="card-img-top" alt="..." height="95" width="125px">
                                <div class="card-body row justify-content-center">


                                    <input type="file" name="foto" id="foto" height="95" width="125px">
                                </div>
                            </div>
                            <p></p>
                            <button type="submit" class="btn btn-warning ">Actualizar</button>
                            
                        </div>
                    </div>




                    <!-- <button type="submit" class="btn btn-primary">Submit</button> -->

                </form>
            </div>
        </div>
    </div>
</body>