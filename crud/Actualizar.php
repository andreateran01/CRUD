<?php
include "Crud.php";
$crud = new crud();
$id = $_GET['id'];

$conexion = $crud->conectar();
$sql = "SELECT * FROM t_nombres WHERE id='$id'";
$resultado = mysqli_query($conexion, $sql);
$datos = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Actualizar</h2>
    
    <form action="procesarActualizar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">
        <input type="text" name="nombre" value="<?php echo $datos['nombre']; ?>">
        <br>
        <button>Actualizar</button>
    </form>

</body>
</html>