<?php

include("conexion.php");

$id = $_POST['id'];
$email = $_POST['email'];

$sql = "UPDATE trabajo
        SET email='$email'
        WHERE id='$id'";

if(mysqli_query($link,$sql)){
    echo "Correo actualizado correctamente";
}else{
    echo "Error al actualizar";
}

?>