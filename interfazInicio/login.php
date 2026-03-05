<?php
if(isset($_GET['error'])){
    if($_GET['error'] == "datosIncorrectos"){
        echo"<script>alert('usuario o contraseña incorrecto')</script>";
    }}
    ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio Sesión</title>
    <link rel="icon" type="image/x-icon" href="../imagen/DG.jpeg">
    <link rel="stylesheet" href="Estilo.css"> 
    <link rel="stylesheet" href="estilos/inicioSesion.css"> 
    <link rel="stylesheet" href="estilos/registro.css">
</head>
<body>
    <header>
        <h1>Delicias Gourmet</h1>
        <nav>
            <a href="index.html">Inicio</a>
            <a href="php/menu.php">Menú</a>
            <a href="#reservacion">Reservación</a>
        </nav>
    </header>
    <section class="formulario">
    
        <form action="validacion.php" method="post">
            <label for="">Usuario</label>
            <input type="text" name="usuario" id="" required>
            <label for="">Contraseña</label>
            <input type="password" name="password" id="" required>
            <center><input type="submit" class="boton" value="Iniciar Sesión">
           </center>
            <label for=""><a href="registro.php">No tienes cuenta, ¡REGISTRATE!</a></label><br>
             <label for=""><a href="php/login2.php">Iniciar Sesión como Empleado</a></label><br>
        </form>
       
    </section>
  <footer class="footer">
    <div class="footer-container">
      
        <div class="footer-column">
            <h3>Delicias Gourmet</h3>
            <p>restaurante de alta cocina, ampliamente reconocida nacional y internacionalmente </p>
            <div class="social-links">
                <a href="#">FB</a>
                <a href="#">IG</a>
                <a href="#">X</a>
            </div>
        </div>

   
        <div class="footer-column">
            <h4>Enlaces</h4>
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="#">Proyectos</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </div>

    
        <div class="footer-column">
            <h4>Soporte</h4>
            <ul>
                <li><a href="#">Privacidad</a></li>
                <li><a href="#">Términos</a></li>
                <li><a href="#">Cookies</a></li>
            </ul>
        </div>

      
        <div class="footer-column">
            <h4>Formulario</h4>
            <form class="newsletter-form">
                <input type="email" placeholder="Tu email" required>
                <button type="submit">responder</button>
            </form>
        </div>
    </div>

  
</footer>
</body>
</html>