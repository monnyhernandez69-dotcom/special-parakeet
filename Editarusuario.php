<?php
$servidor='localhost:3307';
$usuario='root';
$bd='Proyecto';
$password='';
$link = mysqli_connect($servidor, $usuario, $password,$bd);
if (!$link) {
    die('No se pudo conectar: ' . mysqli_error());
}
echo 'Conexion Exitosa';
//mysqli_close($link);
?>