<?php
    include "Crud.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>CRUD</h2>
    <form action="Guardar.php" method="post">
        <input type="text" placeholder="Escribe tu nombre" name="nombre">
        <br>
        <a href="Agregar.php">Nuevo registro</a>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
            <?php
                $crud = new crud();
                $datos = $crud->Mostrar();
                foreach($datos as $dato):
                $id=$dato['id'];

            ?>

            <tr>
                <td><?php echo $dato['nombre']; ?></td>
                <td> <a href="Actualizar.php?id=<?php echo $id; ?>">Actualizar</a> </td>
                <td> <a href="Eliminar.php? id='<?php echo$id; ?>id'">Eliminar</a> </td>

            </tr>
            <?php
                endforeach;
            ?>
        </table>
        <button>Enviar</button>
    </form>

</body>
</html>