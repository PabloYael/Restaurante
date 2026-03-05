<?php
if(isset($_GET['error'])){
    if($_GET['error'] == "correo_existe"){
        echo"<script>alert('El correo ya existe')</script>";
    }
    if($_GET['error'] == "usuario_existe"){
        echo"<script>alert('El usuario ya existe')</script>";
    }
    if($_GET['error'] == "correo_invalido"){
        echo"<script>alert('Correo invalido')</script>";
    }
    if($_GET['error'] == "password_incorrecta"){
        echo"<script>alert('La contraseña tiene menos de 8 caracteres, debe contener una mayúscula y un número')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="icon" type="image/x-icon" href="../imagen/DG.jpeg">
    <link rel="stylesheet" href="Estilo.css">
    <link rel="stylesheet" href="estilos/registro.css">
</head>
<body>
    <header>
        <h1>Delicias Gourmet</h1>
        <nav>
            <a href="index.html">Inicio</a>
            <a href="#menu">Menú</a>
            <a href="#reservacion">Reservación</a>
        </nav>
    </header>

        <section class="formulario">
            <h4>Formulario Registro</h4>
            <form action="validacion_registro.php" method="post">
            <input type="text" class="componentes"  name="nombre" id="" placeholder="Ingresa tu nombre">
            <input type="text" class="componentes" name="ap_paterno" id="" placeholder="Ingresa tu apellido paterno">
            <input type="text" class="componentes"name="ap_materno" id="" placeholder="Ingresa tu apellido materno">
            <input type="text" class="componentes" name="correo" id="" placeholder="Correo">
            <input type="text" class="componentes" name="usuario" id="" placeholder="Ingresa nombre de Usuario">
            <input type="password" class="componentes" name="password" id="" placeholder="Contraseña">
          <center>  <input type="submit" class="boton" value="Registrar"></center>
            <p><a href="login.php">Ya tienes cuenta ¡Inicia Sesión!</a></p></form>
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