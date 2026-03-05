<?php
//llamado al archivo de conexion a la bd 
include("../conexion.php");

//cuando se encuentre el id
if(isset($_POST['id'])){
    //asignacion del id a una variable
    $id = $_POST['id'];
    //sentencia para eliminar el inventario segun el id almacenado 
    $sql = "DELETE FROM inventario WHERE id = ?";
    //preparacion de la consulta 
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    //si la preparacion de la sentencia no tiene execute 
    if($stmt->execute()){
        //se manda un mensaje de confirmacion 
       echo "<script>
            alert('Inventario Eliminado');
            window.location.href='MenuCocinero.php';
          </script>";
          //sale de la sesion
        exit();
    } else {
        //si es no se puede validar manda un mensaje
        echo "Error al eliminar";
    }
    //se cierra la sentencia
    $stmt->close();
}
?>