<!DOCTYPE html>
<html lang="es">
<head>  
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="keywords" content="Desarrollo de mi centro de trabajo" />
    <meta name="description" content="Sitio Web Oficial" />
    <meta property="og:title" content="Aaron Developer">
    <meta property="og:image" content="https://aarondeveloper.000.pe/funciones/imagenes/logos/logolink.png">
    <meta property="og:url" content="https://aarondeveloper.000.pe">
  	
    <!-- Estilo CSS -->
    <link rel="stylesheet" href="./funciones/css/estilo_principal.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Logitipo -->
    <link id='favicon' rel="shortcut icon" href="./funciones/imagenes/logos/logotipo.png" type="image/x-png">
    <title>Aaron Developer</title>
   
</head>

<body oncontextmenu="return false" >


<!-- Animacion con Git Cargando -->
<div class="loader-container">
  <img draggable="false" src="./funciones/imagenes/fotos/cargando.gif" alt="">
</div>




<!-- Barra del Menus -->
<header>
<div class="logo-container" style="display: flex; align-items: center; justify-content: center;">
  <a href="/" class="logo" style="display: flex; align-items: center;">
    <img src="./funciones/imagenes/logos/sitio-web.png" style="margin-right: 10px;" />
    <span style="font-size: 16px; font-weight: bold;">Aaron Developer</span>
  </a>
</div>

        <div id="menu" class="fas fa-bars"></div>
        <nav class="navbar">
            <ul>
            <li><a class="active" href="#inicio">Inicio</a></li>
            <li><a href="#sobremi">Sobre mi</a></li>
            <li><a href="../PHP/tienda.php">Tienda</a></li>
            <li><a href="#herramientas">Herramientas</a></li>
            <li><a href="#educacion">Educacion</a></li>
            <li><a href="#proyectos">Proyectos</a></li>
            <li><a href="#experiencia">Experiencia</a></li>
            <li><a href="#contacto">Contactos</a></li>
           	<!--<a href="https://www.aarondeveloper.000.pe/foro"> <button class="login-btn" >Foro</button> </a> -->
            </ul>
        </nav>
</header>


<!-- Fin Barra del Menu -->


<!-- hero section starts -->
<section class="home" id="inicio">
    <div id="particles-js"></div>

    <div class="content">
    <h2>Saludos!<br/> soy Aaron <span>Hernandez</span></h2>
    <p>Estoy como <span class="typing-text"></span></p>


    <a href="../PHP/tienda.php" class="btn" ><span>Tienda Online</span>
      <i class="fas fa-store"></i>
    </a>

    <a href="https://www.aarondeveloper.000.pe/foro" class="btn2"><span>Foro</span>
      <i class="fas fa-comments"></i>
    </a>
    
    <a href="../HTML/blog.html" class="btn3"><span>Blog</span>
      <i class="fas fa-book"></i>
    </a>



    <div class="socials" style="margin-top: 16rem;">
        <ul class="social-icons">
          <li><a class="whatsapp" aria-label="WhatsApp" href="https://wa.me/+18096135721" ><i class="fab fa-whatsapp"></i></a></li> 
          <li><a class="github" aria-label="GitHub" href="https://github.com/aaron-developer25" target="_blank"><i class="fab fa-github"></i></a></li>
          <li><a class="twitter" aria-label="Twitter" href="https://twitter.com/AaronHernadez25" target="_blank"><i class="fab fa-twitter"></i></a></li>
          <li><a class="telegram" aria-label="Telegram" href="https://t.me/Aaron_Garcia" target="_blank"><i class="fab fa-telegram-plane"></i></a></li>
          <li><a class="instagram" aria-label="Instagram" href="https://www.instagram.com/aaron_herg"><i class="fab fa-instagram" target="_blank"></i></a></li>
        </ul>
      </div>
    </div>
<div class="image">
    <img draggable="false" class="tilt" src="./funciones/imagenes/fotos/avata.png" alt="">
</div>
</section>
<!-- hero section ends -->


<!-- about section starts -->
<section class="about" id="sobremi">
    <h2 class="heading"><i class="fas fa-user-alt"></i> Acerca de <span>Mi</span></h2>
    
    <div class="row">

    <div class="image">
        <img draggable="false" class="tilt" src="./funciones/imagenes/perfil.jpg" alt="">
    </div>
    <div class="content">
        <h3>Aaron Hernandez</h3>
        <span class="tag">Ingeniero en Sistemas y Computacion</span>
        
        <p>Soy un apasionado por la programación con habilidades excepcionales en el desarrollo de software. He demostrado ser un programador altamente competente y un activo valioso para cualquier proyecto de software. Entre mis habilidades se destacan la capacidad de diseñar y desarrollar aplicaciones de software desde cero, implementar algoritmos y estructuras de datos eficientes, resolver problemas complejos y encontrar soluciones creativas para desafíos técnicos logrando la optimizacion total de mis clientes.</p>
        
        <div class="box-container">
            <div class="box">
              <p><span> Edad: </span> 19</p>
              <p><span> Telefono : </span> +1 809-613-5721</p>
              <p><span> Experiencia: </span> 3 años.</p>
            </div>
            <div class="box">
              <p><span> Email : </span> atminifg655@gmail.com</p>
              <p><span> Pais : </span> Republica Dominicana</p>
            </div>
        </div>
        
    <!--    <div class="resumebtn">
            <a href="#" class="btn"><span>Resume</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div> -->

    </div>
    </div>
</section>
<!-- about section ends -->

<!-- skills section starts -->
<section class="skills" id="herramientas">

    <h2 class="heading"><i class="fas fa-laptop-code"></i> Dominio de <span>Herramientas</span></h2>

    <div class="container">
          <div class="row" id="skillsContainer"> </div>
  </div>
</section>
<!-- skills section ends -->


<!-- education section starts -->
<section class="education" id="educacion">

  <h1 class="heading"><i class="fas fa-graduation-cap"></i> Mi <span>Educacion</span></h1>

    <p class="qoute">Aqui te muestro el historial completo de mis cursos completados</p>

    <div class="box-container">

    <div class="box">
        <div class="image">
        <img draggable="false" src="./funciones/imagenes/educacion/universidad.jpg" alt="">
        </div>
        <div class="content">
        <h3>Ingenieria en Sistemas y Computos</h3>
        <p>Universidad Catolica Nordestana | UCNE</p>
        <h4>2022-20.. | En Proceso...</h4>
        </div>
    </div>

    <div class="box">
      <div class="image">
      <img draggable="false" src="./funciones/imagenes/educacion/liceo.jpg" alt="">
      </div>
      <div class="content">
      <h3>Tecnico en Redes de Datos</h3>
      <p>Liceo Tecnico Manuel Salome Taveras | L.T.M.S.T</p>
      <h4>2017-2021 | Completado</h4>
      </div>
    </div>

</div>
</section>
<!-- education section ends -->


<!-- work project section starts -->
<section class="work" id="proyectos">

  <h2 class="heading"><i class="fas fa-laptop-code"></i> Proyectos <span>Completados</span></h2>
  
  

  
  
  
  
  
  
  
  
  
  
 <div class="box-container">  </div>
  
  
<div class="viewall">
  <a href="../PHP/proyectos.php" class="btn"><span>Ver Mas</span>
    <i class="fas fa-arrow-right"></i>
</a>
</div>

</section>
<!-- work project section ends -->

<!-- experience section starts -->
<section class="experience" id="experiencia">

  <h2 class="heading"><i class="fas fa-briefcase"></i> Experiencia</h2>

<div class="timeline">

    <div class="container left">
      <div class="content">
        <div class="tag">
          <h2>Experto en Ciberseguridad</h2>
        </div>
        <div class="desc">
            <h3>Jovenes Programadores, Peru</h3>
            <p>Nov 2020 - Virtual</p>
        </div>
      </div>
    </div>

    <div class="container right">
        <div class="content">
          <div class="tag">
            <h2>Curso Programacion Basica</h2>
          </div>
          <div class="desc">
              <h3>Platzi</h3>
              <p>Dic 2020 - Virtual</p>
          </div>
        </div>
      </div>

      <div class="container left">
        <div class="content">
          <div class="tag">
            <h2>Curso del Lenguaje C++</h2>
          </div>
          <div class="desc">
              <h3>SoloLearn</h3>
              <p>May 2021 - Virtual</p>
          </div>
        </div>
      </div>

    <div class="container right">
      <div class="content">
        <div class="tag">
          <h2>Curso del Lenguaje Java</h2>
        </div>
        <div class="desc">
            <h3>SoloLearn</h3>
            <p>Freb 2021 - Virtual</p>
        </div>
      </div>
    </div>

    <div class="container left">
      <div class="content">
        <div class="tag">
          <h2>Experto en Centrales Telefonicas VoIP</h2>
        </div>
        <div class="desc">
            <h3>Liceo Tecnico Manuel Salome Taveras</h3>
            <p>2019 / 2020 - Presencial</p>
        </div>
      </div>
    </div>

    <div class="container right">
      <div class="content">
        <div class="tag">
          <h2>Experto en Redes de Datos Cisco</h2>
        </div>
        <div class="desc">
            <h3>Liceo Tecnico Manuel Salome Taveras</h3>
            <p>2019 / 2020 - Presencial</p>
        </div>
      </div>
    </div>

  <div class="morebtn">
    <a href="../HTML/experiencia.html" class="btn"><span>Ver Mas</span>
      <i class="fas fa-arrow-right"></i>
  </a>
  </div>

</div>

</section>
<!-- experience section ends -->

<!-- contact section starts -->
<section class="contact" id="contacto">
  
  <h2 class="heading"><i class="fas fa-headset"></i> Envia un <span>Comentario</span></h2>

  <div class="container">
    <div class="content">
      <div class="image-box">
        <img draggable="false" src="./funciones/imagenes/fotos/contacto.png" alt="">
      </div>
    <form id="contact-form">
      
      <div class="form-group">
        <div class="field">
          <input type="text" name="name" placeholder="Nombre" required>
          <i class='fas fa-user'></i>
        </div>
        <div class="field">
          <input type="text" name="email" placeholder="Email" required>
          <i class='fas fa-envelope'></i>
        </div>
        <div class="field">
          <input type="text" name="phone" placeholder="Telefono">
          <i class='fas fa-phone-alt'></i>
        </div>
        <div class="message">
        <textarea placeholder="Mensaje" name="Message" required></textarea>
        <i class="fas fa-comment-dots"></i>
        </div>
        </div>
      <div class="button-area">
        <button type="submit">
          Enviar <i class="fa fa-paper-plane"></i></button>
      </div>
    </form>
  </div>
  </div>
</section>
<!-- contact section ends -->


<!-- footer section starts -->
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
          <p> <i class="fas fa-phone"></i>+1 809-613-5721</p>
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
<!-- footer section ends -->


<!-- scroll top btn -->
<a href="#home" aria-label="ScrollTop" class="fas fa-angle-up" id="scroll-top"></a>
<!-- scroll back to top -->


<!-- ==== ALL MAJOR JAVASCRIPT CDNS STARTS ==== -->
<!-- jquery cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- typed.js cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.5/typed.min.js" integrity="sha512-1KbKusm/hAtkX5FScVR5G36wodIMnVd/aP04af06iyQTkD17szAMGNmxfNH+tEuFp3Og/P5G32L1qEC47CZbUQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- particle.js links -->
<script src="./funciones/js/particles.min.js"></script>
<script src="./funciones/js/app.js"></script>

<!-- vanilla tilt.js links -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js" integrity="sha512-SttpKhJqONuBVxbRcuH0wezjuX+BoFoli0yPsnrAADcHsQMW8rkR84ItFHGIkPvhnlRnE2FaifDOUw+EltbuHg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- scroll reveal anim -->
<script src="https://unpkg.com/scrollreveal"></script>

<script
      type="text/javascript"
      src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"
    ></script>

<!-- ==== ALL MAJOR JAVASCRIPT CDNS ENDS ==== -->

<script src="./funciones/js/script_principal.js"></script>

</body>
</html>
