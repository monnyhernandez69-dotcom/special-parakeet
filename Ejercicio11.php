<?php
include ('conexion.php');
$nombre=$_POST['nombre'];
$correo=$_POST['email'];

$sql="INSERT INTO trabajo (nombre, email)VALUES('$nombre', '$correo')";

if (mysqli_query($link, $sql)){
    echo "Registro guardado correctamente";
}
else {
    echo "Error: " . $sql . "<br>" . mysqli_error($link);
}

?>