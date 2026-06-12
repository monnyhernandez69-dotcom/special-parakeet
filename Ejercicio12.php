<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];

$sql = "INSERT INTO trabajo(nombre,email)
        VALUES('$nombre','$email')";

if(mysqli_query($link,$sql)){
    echo "Usuario guardado correctamente";
}else{
    echo "Error al guardar usuario";
}

?>
