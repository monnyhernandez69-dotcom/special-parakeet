<?php

include("conexion.php");

$id = $_POST['id'];

$sql = "DELETE FROM trabajo
        WHERE id='$id'";

if(mysqli_query($link,$sql)){
    echo "Registro eliminado correctamente";
}else{
    echo "Error al eliminar";
}

?>