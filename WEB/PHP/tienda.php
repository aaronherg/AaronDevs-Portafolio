<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="../funciones/css/estilo_tienda_fin.css">
     <meta name="description" content="Sitio Web Oficial" />
    <meta property="og:title" content="Tienda Online">
    <meta property="og:image" content="https://aarondeveloper.000.pe/funciones/imagenes/logos/logolink.png">
    <meta property="og:url" content="https://aarondeveloper.000.pe/PHP/tienda.php">
   
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link id='favicon' rel="shortcut icon" href="../funciones/imagenes/logos/logotipo.png" type="image/x-png">
    <title>Tienda Online</title>
</head>
<body oncontextmenu="return false">





<!-- navbar starts -->
<header>
<div class="logo-container" style="display: flex; align-items: center; justify-content: center;">
  <a href="/" class="logo" style="display: flex; align-items: center;">
    <img src="../funciones/imagenes/logos/sitio-web.png" style="margin-right: 10px;" />
    <span style="font-size: 16px; font-weight: bold;">Aaron Developer</span>
  </a>
</div>


        <div id="menu" class="fas fa-bars"></div>
        <nav class="navbar">
            <ul>
           <li><a href="/">Inicio</a></li>
            <li><a href="/#sobremi">Sobre mi</a></li>
            <li><a class="active" href="../PHP/tienda.php" id="tienda">Tienda</a></li>
            <li><a href="/#herramientas">Herramientas</a></li>
            <li><a href="/#educacion">Educacion</a></li>
            <li><a href="/#proyectos">Proyectos</a></li>
            <li><a href="/#experiencia">Experiencia</a></li>
            <li><a href="/#contacto">Contactos</a></li>
            </ul>
        </nav>
        
        


</header>
<!-- navbar ends -->

<!-- work project section starts -->
<section class="work" id="work">

  <h2 class="heading"><i class="fa fa-shopping-cart"></i> Tienda <span>Online</span></h2>

<div class="search-container">
  <form>
    <input type="text" id="busqueda" placeholder="Buscar">
    <button type="submit" id="busqueda-btn">
      <img src="../funciones/imagenes/iconos/search-512.png" alt="Buscar">
    </button>
  </form>
</div>


  
  
  
  
<?php
require_once "../PHP/conexion.php";

// consulta a la base de datos
$sql = "SELECT nombre, descripcion, precio, imagen FROM tienda";
  
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  // construcción del HTML
  $projectsHTML = "";
  while($row = $result->fetch_assoc()) {
    $projectsHTML .= '
      <div class="grid-item">
        <div class="box tilt" style="width: 380px; margin: 1rem">
          <img draggable="false" src="/funciones/imagenes/tienda/' . $row["imagen"] . '" alt="Articulo" />
          <div class="content">
            <div class="tag">
              <h3>' . $row["nombre"] . '</h3>
            </div>
            <div class="desc">
              <p>' . $row["descripcion"] . '</p>
              <div class="precio">
                <h5>' . $row["precio"] . '</h5>
                <div class="btns">
                  <a href="#" class="btn"><i class="fas fa-money-bill-alt"></i> Comprar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    ';
  }
  $result->free();

  // mostrar el HTML generado
  echo '<div class="work box-container">' . $projectsHTML . '</div>';
}
$conn->close();
?>
  
  

 
  <div class="backbtn">
    <a href="/" class="btn">
        <i class="fas fa-arrow-left"></i>
        <span>Regresar al Inicio</span>
  </a>
  </div>

</section>
<!-- work project section ends -->

<!-- scroll top btn -->
<a href="#work" class="fas fa-angle-up" id="scroll-top"></a>
<!-- scroll back to top -->


<section class="footer">

  <div class="box-container">

      <div class="box">
          <h3>Informacion</h3>
          <p>Gracias por visitar mi sitio web, trabajamos de forma virtual 24/7. Conéctate conmigo a través de las redes sociales. <br/> <br/> Facilidad 🚀. Usa el Chat y habla conmigo!</p>
      </div>

      <div class="box">
          <h3>Acceso Rapido</h3>
          <a href="/#inicio"><i class="fas fa-chevron-circle-right"></i> Inicio</a>
          <a href="/#sobremi"><i class="fas fa-chevron-circle-right"></i> Sobre Mi</a>
          <a href="../PHP/tienda.php"><i class="fas fa-chevron-circle-right"></i>Tienda</a> 
          <a href="/#herramientas"><i class="fas fa-chevron-circle-right"></i> Herramientas</a>
          <a href="/#educacion"><i class="fas fa-chevron-circle-right"></i> Educacion</a>
          <a href="/#proyectos"><i class="fas fa-chevron-circle-right"></i> Proyectos</a>
          <a href="/#experiencia"><i class="fas fa-chevron-circle-right"></i> Experiencia</a>
      </div>

      <div class="box">
          <h3>Contactos</h3>
          <p> <i class="fas fa-phone"></i>+1 809 - 613 - 5721</p>
          <p> <i class="fas fa-envelope"></i>atminifg655@gmail.com</p>
          <p> <i class="fas fa-map-marked-alt"></i>Republica Dominicana</p>
          <div class="share">

              <a href="https://wa.me/+18096135721" class="fab fa-whatsapp" aria-label="WhatsApp" target="_blank"></a>
              <a href="https://github.com/aaron-developer25" class="fab fa-github" aria-label="GitHub" target="_blank"></a>
              <a href="mailto:atminifg655@gmail.com" class="fas fa-envelope" aria-label="Gmail" target="_blank"></a>
              <a href="https://twitter.com/AaronHernadez25" class="fab fa-twitter" aria-label="Twitter" target="_blank"></a>
              <a href="https://t.me/Aaron_Garcia" class="fab fa-telegram-plane" aria-label="Telegram" target="_blank"></a>
          </div>
      </div>
  </div>

  <h1 class="credit">Diseñado <i class="fa fa-heart pulse"></i> por <a href=""> Aaron Hernandez</a></h1>

</section>



<!-- ==== ALL MAJOR JAVASCRIPT CDNS STARTS ==== -->
<!-- jquery cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- vanilla tilt.js links -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js" integrity="sha512-SttpKhJqONuBVxbRcuH0wezjuX+BoFoli0yPsnrAADcHsQMW8rkR84ItFHGIkPvhnlRnE2FaifDOUw+EltbuHg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- scroll reveal anim -->
<script src="https://unpkg.com/scrollreveal"></script>

<!-- isotope filter plugin cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js" integrity="sha512-Zq2BOxyhvnRFXu0+WE6ojpZLOU2jdnqbrM1hmVdGzyeCa1DgM3X5Q4A/Is9xA1IkbUeDd7755dNNI/PzSf2Pew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- ==== ALL MAJOR JAVASCRIPT CDNS ENDS ==== -->

<script src="../funciones/js/script_tienda.js"></script>

</body>
</html>