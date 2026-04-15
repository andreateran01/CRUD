<?php
    include 'Crud.php';
    $nombre = $_POST ["nombre"];
    $id = $_POST["id"];
    $crud = new crud();
    if($crud->Actualizar($id, $nombre)){
        header('location: index.php');
    }else{
        echo"No se pudo actualizar";
    }
?>