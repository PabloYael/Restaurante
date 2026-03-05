<?php
  require("conexion.php");
    $sql="select * from orden";
    $resultado=$conn->query($sql);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<style>
    table {
    margin: 20px auto;
    border-collapse: collapse;
    width: 70%;
    background: rgb(255, 255, 255);
}

table th, td {
    padding: 10px;
    border: 1px solid #1f1e4e;
}

th {
    background-color: #3dbb41;
    color: white;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #a3a3a3;
}
</style>
<body>
    <center>  <h2>Ordenes</h2></center>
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
             echo "</tr>";
        }
    }else{
        echo"<tr><td colspan='3'>No hay registros</td></tr>";
    }
        ?>
    </table>
</body>
</html>