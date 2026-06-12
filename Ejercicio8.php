<?php

include("conexion.php");

$sql = "SELECT * FROM productos";
$resultado = mysqli_query($link,$sql);

echo "<table class='table table-bordered'>";
echo "<tr>";
echo "<th>ID</th>";
echo "<th>Nombre</th>";
echo "<th>Precio</th>";
echo "</tr>";

while($fila = mysqli_fetch_assoc($resultado))
{
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['nombre']."</td>";
    echo "<td>".$fila['precio']."</td>";
    echo "</tr>";
}

echo "</table>";

?>
