<?php
    include 'Crud.php';
    $id = $_GET['id'];
    $crud = new crud();
    if($crud->Eliminar($id)){
        header('location: index.php');
    }else{
        echo"No se pudo eliminar";
    }
?>