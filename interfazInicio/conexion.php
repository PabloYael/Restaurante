<?php
//asignacion de la base de datos a utilizar
$servername = "localhost";
$database = "usuario";
$username = "root";
$password = "";
//variable conexion para verificar que se realizo correctamente 
$conn = mysqli_connect($servername, $username, $password, $database);
//si no hay conexion 
if (!$conn){
    //mensaje de error
    die("Conexion fallida: ".mysqli_connect_error());
}
//si hay conexion mensaje de confirmacion
//echo "conectado";

?>