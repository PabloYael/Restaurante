<?php
include("conexion.php");

if(isset($_POST['id'])){

    $id = $_POST['id'];

    $sql = "DELETE FROM clientes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
       echo "<script>
            alert('Cliente Eliminado');
            window.location.href='admin.php';
          </script>";
        exit();
    } else {
        echo "<script>
            alert('Id de usuario no encontrado');
            window.location.href='admin.php';
          </script>";
    }

    $stmt->close();
}
?>