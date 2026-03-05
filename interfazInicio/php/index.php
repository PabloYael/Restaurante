<?php
//creacion de la sesión 
session_start();
//creacion de la sesion para que aparezca en la parte del nav 
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>INICIO DE PAGINA</title>
    <!-- links para el diseño de las paginas  -->
    <link rel="stylesheet" href="../Estilo.css">
    <link rel="icon" type="image/x-icon" href="../imagen/DG.jpeg">
</head>
<!-- creacion de la class imagen para que aparezca la imagen -->
<style>
    .imagen {
    background-image: url("../imagen/silllas.jpg");
    background-size: cover;
    color: rgb(255, 255, 255);
    padding: 120px 60px;
    text-align: center;
}
</style>
<body>
    <!-- barra de navegación -->
    <header>
        <h1>Delicias Gourmet</h1>
        <!-- navegación del sistema -->
        <nav>
            <a href="index.php">Inicio</a>
            <a href="menu.php">Menú</a>
            <a href="reservacion.php">Reservación</a>
            <!-- Nombre del usuario de la sesión -->
             <?php echo $_SESSION['usuario']; ?>
            |
        <a href="../index.html" style="color:#00ffcc;">Cerrar sesión</a>
        </nav>
    </header>
    <section id="inicio" class="imagen">
        <h1>DELICIAS GOURMET, DÓNDE CADA PLATILLO</h1>
            <h1>TIENE UNA HISTORIA DELICIOSA</h1>
    </section>
    <section id="menu">
      
        <h2>Sobre Nosotros</h2>
        <div class="parrafo"><div class="texto">
            En Delicias Gourmet, creemos que la gastronomía es una forma de arte que despierta emociones, conecta culturas y crea recuerdos inolvidables. Nuestro restaurante nace de la pasión por la alta cocina y el respeto profundo por los ingredientes, seleccionados cuidadosamente para ofrecer una experiencia culinaria única.

Cada platillo es una expresión de creatividad y técnica, donde fusionamos sabores tradicionales con propuestas contemporáneas. Nuestro equipo de chefs combina innovación, precisión y amor por la cocina, transformando cada visita en un viaje sensorial que va más allá del paladar.

Nos distinguimos por un ambiente elegante y acogedor, un servicio atento y personalizado, y un compromiso constante con la calidad y la excelencia. Más que un restaurante, somos un espacio donde la buena mesa se convierte en un momento para celebrar, compartir y disfrutar.
        </div></div>
    </section>
    <!-- <div class="contenedor"> -->
      <div class="parrafo"><div class="texto">        
        <h3>Ubicación</h3><p>Ubicación <br> Universidad de tecámac <br> 55749 San Martín Azcatepec, Méx. <br>
        
             
          <div class="hora">  Lunes  14:00 - 22:00 </div>
          <div class="hora">      Martes  14:00 - 22:00  </div> 
           <div class="hora"> Miercoles  Cerrado  </div>
           <div class="hora">  Jueves  16:00 - 22:00 </div>
           <div class="hora"> Viernes 16:00 - 22:00    </div>
           <div class="hora">   Sabado  12:00 - 23:00 </div>
           <div class="hora">     Domingo 14:00 - 23:00 </div>
</div>
       <div class="map"> <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3756.237180602336!2d-98.98489862680437!3d19.702523815685865!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1edc239d6ebbb%3A0x49b676c977a0385c!2sEdificio%20C%20-%20Tecnolog%C3%ADas%20de%20la%20Informaci%C3%B3n%20y%20Comunicaci%C3%B3n%20UTTEC!5e0!3m2!1ses-419!2smx!4v1769701601023!5m2!1ses-419!2smx" width="500" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe></div>
       
</div>  


<div class="parrafo"><div class="texto">Este local ubicado en una calle arbolada de La Condesa es el lugar ideal para disfrutar de un
     buen momento: el exterior, con una barra construida alrededor de un árbol, rebosa encanto, 
     mientras que el interior es íntimo y romántico. La chef Flor Camorlinga propone aquí una 
     cocina creativa y contemporánea que reúne la sensibilidad mexicana con la asiática: udon 
     de camarón y queso cheddar con gochujang, tuétano con queso cotija y kimchi… Todo pensado
     para compartir y acompañado con una cuidada selección de vinos naturales. El doradito –una
     finísima tortilla de maíz azul con dorado crudo, suave salsa ahumada y nuez de macadamia–
     destaca por su equilibrio de sabores y texturas, mientras que el tamal de marlín ahumado
     se realza con una intensa salsa de almendras y chile morita.
     Los postres suelen cambiar, pero no te los pierdas.</div>
    <div class="img"><img src="../imagen/silllas.jpg" alt=""></div>
    </div>
    <!-- <div class="img"><img src="imagen/restaurante.jpeg" alt=""></div> -->
<!-- Pie de Paginas -->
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
