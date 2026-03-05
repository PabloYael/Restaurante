<!-- Extraccion del nombre de usuario que ingreso al sistema -->
<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: reservacion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservacion</title>
    <link rel="icon" type="image/x-icon" href="../imagen/DG.jpeg">
    <link rel="stylesheet" href="../Estilo.css">
    <link rel="stylesheet" href="../estilos/registro.css">
</head>
<body>
    <header>
        <h1>Delicias Gourmet</h1>
        <!-- Barra de navegación -->
        <nav>
            <a href="index.php">Inicio</a>
            <a href="menu.php">Menú</a>
            <!-- Nombre de usuario que ingreso al sistema -->
            <?php echo $_SESSION['usuario']; ?>
            |
            <!-- Cerrar sesión -->
        <a href="../index.html" style="color:#00ffcc;">Cerrar sesión</a>
        </nav>
    </header>

    <section class="formulario">
        <!-- Formulario de registro de reservacion -->
        <h2>Reservación</h2>
        <form action="validacion_reservacion.php" method="post">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="date" name="fecha" required>
            <input type="time" name="hora" required>
               <input type="submit" class="boton" value="Registrar">
        </form>
        <form method="POST" action="eliminarReservacion.php">
                    <input type="text" name="id" >
                    <button type="submit">Eliminar</button>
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