<?php
 echo 'SI LLEGO';
$conexion = mysqli_connect("localhost", "root", "", "basededatos");



if($_POST){
$o = $_POST['no'];
$p = $_POST['ape'];
$m = $_POST['ema'];

mysqli_query($conexion, " INSERT INTO basedatos(nombre, apellido, emai) VALUES ( '$o', '$p', '$m')") or die (mysql_error);
    echo 'Informacion Guardada';

  }
?>