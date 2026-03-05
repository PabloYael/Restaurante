<?php
//llamando al archivo de la conexion 
include("../conexion.php");
//si se encuentra el id
if(isset($_POST['id'])){
    //se asigna el id a una variable 
    $id = $_POST['id'];
    //sentencia para eliminar la reservacion 
    $sql = "DELETE FROM reservaciones WHERE id = ?";
    //preparacion de la sentencia 
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    //si no se encuentra execute 
    if($stmt->execute()){
        //se manda un mensaje de confirmacion 
       echo "<script>
            alert('Reservacion eliminada');
            window.location.href='reservacion.php';
          </script>";
          //sale de la sesion
        exit();
    } else {
        //si no se puede eliminar manda un mensaje de error
        echo "Error al eliminar";
    }
    //cierra la sesion 
    $stmt->close();
}
?>