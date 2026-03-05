<?php

    session_start();
    //llamado al archivo de conexion a la bd 
    require "../conexion.php";

    //asignacion de los atributos a variables 
   $nombreUsuario=$_POST['usuario'];
   $correo=$_POST['correo'];
   $fecha=$_POST['fecha'];
   $hora=$_POST['hora'];

    //sentencia para validar la fecha y hora no esten registradas 
    $sql = "SELECT * FROM reservaciones WHERE fecha = ? AND hora = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $fecha, $hora);
    $stmt->execute();
    $resultado = $stmt->get_result();

    //si la fecha y hora estan registradas se manda un mensaje de error 
    if($resultado->num_rows>0){
        echo"<script>alert('La hora ya esta reservada')
        window.location.href='reservacion.php'</script>";
    }else{
        //si no esta registrada se hace la reservacion 
    $insert="INSERT INTO reservaciones(usuario, correo, fecha, hora) values (?,?,?,?)";
    $stmt=$conn->prepare($insert);
    $stmt->bind_param("ssss", $nombreUsuario, $correo, $fecha, $hora);
    $stmt->execute();
    echo"<script>alert('Reservación realizada')
    window.location.href='reservacion.php'</script>";
    }
   
    $stmt->close();
    $conn->close();



?>