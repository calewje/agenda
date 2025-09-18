<?php
    include "header.php";
    include "clases/Crud.php";
    $crud = new Crud();
    $contactos = $crud->show_all();

?>

<body class="p-3 mb-2" style="background-color: rgba(44, 100, 64, 1); color: azure; font-family: fantasy;">
    <div class="container md-4">
        <div class="row mt-3 justify-content-around">
            <div class="col-8 text-center">
                <h1>Lista de contactos</h1>
                <hr>
                <a href="create.php" style="color: white;"> Crear contacto</a>
            </div>
        </div>

        <div class="row justify-content-around">
            <div class="col-10 text-center">

                <p> </p>

                <table class="table table-success table-striped-columns table-hover">
                    <thead>
                        <th>Apelllido paterno</th>
                        <th>Apellido materno</th>
                        <th>Nombre</th>
                        <th>Telefono</th>
                        <th>Correo</th>
                        <th>Descripcion</th>
                        <th>Foto</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </thead>

                    <tbody>
                        <?php 
                        foreach($contactos as $contacto):
                            $id = $contacto["id"];
                    ?>
                        <tr>
                            <td><?php echo $contacto["paterno"]?></td>
                            <td><?php echo $contacto["materno"]?></td>
                            <td><?php echo $contacto["nombre"]?></td>
                            <td><?php echo $contacto["telefono"]?></td>
                            <td><?php echo $contacto["correo"]?></td>
                            <td><?php echo $contacto["descripcion"]?></td>
                            <td><img src="<?php echo "public/upload/".$contacto["foto"] ?>" alt="" width="20%"></td>
                            <td><a href="edit.php?id=<?php echo $id?>" style="color:goldenrod">Editar</a></td>
                            <td> <a href="servidor/destroy.php?id=<?php echo $id;?>" style="color:brown">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>


</html>

<?php
    include "footer.php";
?>