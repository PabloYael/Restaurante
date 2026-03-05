<?php

    include("conexion.php");
    $sql="select * from clientes";
    $resultado2=$conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link rel="stylesheet" href="menucocina.css">
    <link rel="stylesheet" href="Estilo.css">
</head>
<style>
    table {
    margin: 20px auto;
    border-collapse: collapse;
    width: 70%;
    background: #a06c3f;
}

table th, td {
    padding: 10px;
    border: 1px solid #000000;
    color: white;
}

th {
    background-color: #3dbb41;
    color: white;
}

tr:nth-child(even) {
    background-color: #cca17b;
}

tr:hover {
    background-color: #c5c5c5;
}
</style>
<body>
    <header class="topbar">
    <h2><i class="fa-solid fa-utensils"></i> DELICIAS GOURMET</h2>
    <nav>
        <a href="MenuMesero.html">Pedidos</a>
        <a href="#inventario">Inventario</a>
        <a href="admin.php">Administrador</a>
        <a href="php/login2.php">Cerrar sesión</a>
    </nav>
</header>
<center><h2>Visualizar Usuarios Registrados</h2></center>
    <div class="container">
        <section class="cards"> 
                <div class="card">
    <table class="tabla">
        <tr>
            <td>Id</td>
            <td>Nombre</td>
            <td>Apellido Paterno</td>
            <td>Apellido Materno</td>
            <td>Correo</td>
            <td>Usuario</td>
            <td>Contraseña</td>
        </tr>
        <?php
     
    if ($resultado2->num_rows>0){
        while($fila2=$resultado2->fetch_assoc()){
            echo"<tr>";
            echo"<td>".$fila2["id"]."</td>";
            echo"<td>".$fila2["nombre"]."</td>";
            echo"<td>".$fila2["ap_paterno"]."</td>";
            echo"<td>".$fila2["ap_materno"]."</td>";
            echo"<td>".$fila2["correo"]."</td>";
            echo"<td>".$fila2["usuario"]."</td>";
            echo"<td>".$fila2["password"]."</td>";
             echo "</tr>";
        }
    }else{
        echo"<tr><td colspan='3'>No hay registros</td></tr>";
    }
        ?>
    </table>

    <form action="validacion_admin.php" method="post">
        <label for="">Id</label>
        <input type="text" name="id" id="">
        <label for="">nombre</label>
        <input type="text" name="nombre" id="">
        <label for="">ap_paterno</label>
        <input type="text" name="ap_paterno" id="">
        <label for="">ap_materno</label>
        <input type="text" name="ap_materno" id="">
        <label for="">correo</label>
        <input type="text" name="correo" id="">
        <label for="">usuario</label>
        <input type="text" name="usuario" id="">
        <label for="">password</label>
        <input type="text" name="password" id="">
    <button type="submit" name="agregar">Actualizar Registro</button></form>
    <td>
                <form method="POST" action="admin_eliminar.php">
                    <input type="text" name="id" >
                    <button type="submit">Eliminar</button>
                </form>
            </td></div>
    </section>
</div>
</body>
</html>