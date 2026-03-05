<?php

    include("conexion.php");
    $sql="select * from inventario";
    $resultado2=$conn->query($sql);
    $sql2="select * from orden";
    $resultado=$conn->query($sql2);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Cocinero</title>
<link rel="icon" type="image/x-icon" href="../imagen/DG.jpeg">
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

<!-- MENU-->
<header class="topbar">
    <h2><i class="fa-solid fa-utensils"></i> DELICIAS GOURMET</h2>
    <nav>
        <a href="MenuMesero.html">Pedidos</a>
        <a href="#inventario">Inventario</a>
        <a href="admin.php">Administrador</a>
        <a href="php/login2.php">Cerrar sesión</a>
    </nav>
</header>

<div class="container">
    <section class="cards">
        <div class="card">
            <h3>Pedidos Pendientes</h3>
            <p>1</p>
        </div>

        <div class="card">
            <h3>En Preparación</h3>
            <p>1</p>
        </div>

        <div class="card">
            <h3>Órdenes Listas</h3>
            <p>1</p>
        </div>
    </section>

    <!-- PEDIDOS -->
    <section>
        <h2> Pedidos Recibidos</h2>

        <div class="pedido">
            <h3>Mesa 5</h3>
           
            <span class="estado pendiente">Pendiente</span>
            <div class="botones">
                <button onclick="cambiarEstado(this,'preparacion')" class="btn prep">En preparación</button>
                <button onclick="cambiarEstado(this,'lista')" class="btn listo">Orden lista</button>
            </div>
        </div>

        <div class="pedido">
            <h3>Mesa 2</h3>
            <p><br></p>
            <span class="estado pendiente">Pendiente</span>
            <div class="botones">
                <button onclick="cambiarEstado(this,'preparacion')" class="btn prep">En preparación</button>
                <button onclick="cambiarEstado(this,'lista')" class="btn listo">Orden lista</button>
            </div>
        </div>
    </section>
  <center>  <h2>Ordenes</h2></center>
  <div class="pedido">
    <table class="tabla">
        <tr>
            <td>Id_orden</td>
            <td>pollo_horno_papas</td>
            <td>filete_mignon</td>
            <td>curry_indio</td>
            <td>paella_española</td>
            <td>baguette_frances</td>
            <td>martini	</td>
            <td>mojito</td>
            <td>negroni</td>
            <td>daiquiri</td>
            <td>margarita</td>
            <td>Estado</td>
        </tr>
        <?php
     
    if ($resultado->num_rows>0){
        while($fila=$resultado->fetch_assoc()){
            echo"<tr>";
            echo"<td>".$fila["id_orden"]."</td>";
            echo"<td>".$fila["pollo_horno_papas"]."</td>";
            echo"<td>".$fila["filete_mignon"]."</td>";
            echo"<td>".$fila["curry_indio"]."</td>";
            echo"<td>".$fila["paella_española"]."</td>";
            echo"<td>".$fila["baguette_frances"]."</td>";
            echo"<td>".$fila["martini"]."</td>";
            echo"<td>".$fila["mojito"]."</td>";
            echo"<td>".$fila["negroni"]."</td>";
            echo"<td>".$fila["daiquiri"]."</td>";
            echo"<td>".$fila["margarita"]."</td>";
            echo"<td>".$fila["Estado"]."<span class='estado pendiente'>Pendiente</span>","</td>";
             echo "</tr>";
        }
    }else{
        echo"<tr><td colspan='3'>No hay registros</td></tr>";
    }
        ?>
    

    </table>    <center><div class="botones">
                <button onclick="cambiarEstado(this,'preparacion')" class="btn prep">En preparación</button>
                <button onclick="cambiarEstado(this,'lista')" class="btn listo">Orden lista</button>
</center></div></div>
    <!-- INVENTARIO -->
      <center>  <h2 id="inventario">Inventario</h2></center>
    <div class="container">
        <section class="cards"> 
                <div class="card">
    <table class="tabla">
        <tr>
            <td>Id</td>
            <td>Verdura</td>
            <td>Fruta</td>
            <td>carnes</td>
            <td>semillas</td>
            <td>materiales</td>
        </tr>
        <?php
     
    if ($resultado2->num_rows>0){
        while($fila2=$resultado2->fetch_assoc()){
            echo"<tr>";
            echo"<td>".$fila2["id"]."</td>";
            echo"<td>".$fila2["verdura"]."</td>";
            echo"<td>".$fila2["fruta"]."</td>";
            echo"<td>".$fila2["carnes"]."</td>";
            echo"<td>".$fila2["semillas"]."</td>";
            echo"<td>".$fila2["materiales"]."</td>";
             echo "</tr>";
        }
    }else{
        echo"<tr><td colspan='3'>No hay registros</td></tr>";
    }
        ?>
    </table>
</div>
    <div class="card">
    <form action="php/validacion_inventario.php" method="post">
        <label for="">Verdura</label>
        <input type="text" name="verdura" id="">
        <label for="">Fruta</label>
        <input type="text" name="fruta" id="">
        <label for="">Carnes</label>
        <input type="text" name="carnes" id="">
        <label for="">Semillas</label>
        <input type="text" name="semillas" id="">
        <label for="">Materiales</label>
        <input type="text" name="materiales" id="">
    <button type="submit" name="agregar">Ingresar producto al inventario</button></form>
    <td>
                <form method="POST" action="php/eliminar.php">
                    <input type="text" name="id" >
                    <button type="submit">Eliminar</button>
                </form>
            </td></div>
    </section>
</div>
</div>

<script>
function cambiarEstado(boton, estado){
    const pedido = boton.closest(".pedido");
    const etiqueta = pedido.querySelector(".estado");

    if(estado === "preparacion"){
        etiqueta.textContent = "En preparación";
        etiqueta.className = "estado preparacion";
    }

    if(estado === "lista"){
        etiqueta.textContent = "Orden lista";
        etiqueta.className = "estado lista";
    }
}
</script>

</body>
</html>