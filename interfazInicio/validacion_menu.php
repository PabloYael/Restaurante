<?php
    require("conexion.php");
    $sql="select * from orden";
    $resultado=$conn->query($sql);

    $pollo=$_POST['pollo'] ;
    $filete=$_POST['filete'] ;
    $curry=$_POST['curry'] ;
    $paella=$_POST['paella'] ;
    $baguette=$_POST['baguette'] ;
    $martini=$_POST['martini'] ;
    $mojito=$_POST['mojito'] ;
    $negroni=$_POST['negroni'] ;
    $daiquiri=$_POST['daiquiri'] ;
    $margarita=$_POST['margarita'] ;

    $sql1="INSERT INTO orden (pollo_horno_papas, filete_mignon, curry_indio, paella_española, baguette_frances, martini, mojito, negroni, daiquiri, margarita) VALUES (?,?,?,?,?,?,?,?,?,?)";
    $stmt=$conn->prepare($sql1);
    $stmt ->bind_param("ssssssssss", $pollo, $filete, $curry, $paella, $baguette, $martini, $mojito, $negroni, $daiquiri, $margarita);
     if($stmt->execute()){
            echo "<script>
            alert('Nueva Orden');
            window.location.href='MenuCocinero.php';
          </script>";
        } else {
            echo "Error al insertar";
        }

        $stmt->close();
    
    ?>