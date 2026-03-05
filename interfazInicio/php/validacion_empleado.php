
<!-- Esta es para el inicio de sesion -->
 
<?php
session_start();
//trae la conexion de la base de datos del otro archivo 
require "../conexion.php";
//trae lo que tenga dentro de las cajas de texto y las asigna a una variable
$usuario= $_POST['usuario'];
$password= $_POST['password'];
//sentencia sql para verificar que el usuario ingresado sea igual
$sql = "SELECT * FROM empleados WHERE usuario = ?";
//trae el resultado de la consulta 
$stmt = $conn->prepare($sql);
//verifica el usuario
$stmt -> bind_param("s", $usuario);
$stmt -> execute();
//resultados de las consultas realizadas 
$resultado = $stmt->get_result();
$user = $resultado->fetch_assoc();
//si el usuario y contraseña es correcta 
if($user && $password === $user['password']){
    //inicia sesion y lo redirecciona al index
    $_SESSION['usuario']=$user['usuario'];
    header("Location: ../MenuCocinero.php");
}else{
    //si no es correcto lanza un mensaje 
     header("Location: login.php?error=datosIncorrectos");
}
?>