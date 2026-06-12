
<?php
include('conexion.php');
$id=$_POST['id'];    
$sql="SELECT * FROM trabajo WHERE id='$id'";
$result=mysqli_query($link,$sql);
if(mysqli_num_rows($result)>0){
    $row=mysqli_fetch_assoc($result);
    $nombre=$row['nombre'];
    $email=$row['email'];
 ?>
 