<?php
  require("conexion.php");

    $id=$_POST['id'];
    $nombre=$_POST['nombre'];
    $ap_paterno=$_POST['ap_paterno'];
    $ap_materno=$_POST['ap_materno'];
    $correo=$_POST['correo'];
    $password=$_POST['password'];
    
  $sql="UPDATE clientes SET nombre=?, ap_paterno=?, ap_materno=?, correo=?, password=? where id=?";

    $stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ssssss", $nombre, $ap_paterno, $ap_materno, $correo, $password, $id);
     if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            echo "<script>
            alert('Usuario Actualizado Correctamente');
            window.location.href='admin.php';
          </script>";
        } else {
            echo "<script>
            alert('Id de usuario no encontrado');
            window.location.href='admin.php';
          </script>";
        }
}
}

?>