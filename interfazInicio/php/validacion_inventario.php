<?php
    //Llamado al archivo de conexion
    include("../conexion.php");
    //sentencia para visualizar los registros del inventario 
    $sql="select * from inventario";
    $resultado2=$conn->query($sql);
    //Asignacion de los atributos registrados a las variables que se almacenaran en la base de datos 
    $verdura=$_POST['verdura'];
    $fruta=$_POST['fruta'];
    $carnes=$_POST['carnes'];
    $semillas=$_POST['semillas'];
    $materiales=$_POST['materiales'];

    //sentencia para ingresar los registros a la base de datos 
        $sql1= "INSERT INTO inventario (verdura, fruta, carnes, semillas, materiales) VALUES (?,?,?,?,?)";
        $stmt = $conn->prepare($sql1);
        //registro de las variables a los atributos de las tablas
        $stmt->bind_param("sssss", $verdura, $fruta, $carnes, $semillas, $materiales);

        if($stmt->execute()){
            //mensaje de registro de inventario existoso 
            echo "<script>
            alert('Registro exitoso');
            window.location.href='../MenuCocinero.php';
          </script>";
        } else {
            echo "Error al insertar";
        }

        $stmt->close();
?>