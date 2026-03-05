<!-- REGISTRO DE USUARIO -->
<?php
session_start();
//llamado de la conexion de el otro archivo 
require "conexion.php";
//asignacion de las cajas de texto en las variables locales 
$nombre= $_POST['nombre'];
$ap_paterno= $_POST['ap_paterno'];
$ap_materno= $_POST['ap_materno'];
$correo= $_POST['correo'];
$usuario= $_POST['usuario'];
$password= $_POST['password'];

if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    header("Location: registro.php?error=correo_invalido");
    exit();
}

// Verificar si el correo ya existe
$sql = "SELECT id FROM clientes WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
    header("Location: registro.php?error=correo_existe");
    exit();
}
$stmt->close();

$sql = "SELECT id FROM clientes WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
    header("Location: registro.php?error=usuario_existe");
    exit();
}
$stmt->close();

if(strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || 
   !preg_match('/[0-9]/', $password)){
    header("Location: registro.php?error=password_incorrecta");
    // Encriptar contraseña
    $password_encriptado = password_hash($password, PASSWORD_DEFAULT);
    exit();
}


//sentencia sql para que ingrese a la tabla 
$sql="INSERT INTO clientes (nombre, ap_paterno, ap_materno, correo, usuario, password) VALUES (?,?,?,?,?,?)";
//preparacion de la respuesta sql
$stmt=$conn->prepare($sql);
//ingreso de las variables (las 's' son la cantidad de atributos a ingresar )
$stmt->bind_param("ssssss", $nombre, $ap_paterno, $ap_materno, $correo, $usuario, $password);
if($stmt->execute()){
    //mensaje de confirmacion
     echo "<script>
            alert('Registro exitoso');
            window.location.href='login.php';
          </script>";
          
}else{
    //mensaje de error
    echo "error al registrarse";
}
//cierre de las sentencias sql 
$stmt->close();
$conn->close();

?>