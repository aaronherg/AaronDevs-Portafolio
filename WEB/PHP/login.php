<!DOCTYPE html>
<html lang="es">
<head>
<!-- Estilo Login -->
<link rel="stylesheet" href="../funciones/css/estilo_login.css">

   <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="Sitio Web Oficial" />
    <meta property="og:title" content="Iniciar Sesion">
    <meta property="og:image" content="https://aarondeveloper.000.pe/funciones/imagenes/logos/logolink.png">
    <meta property="og:url" content="https://aarondeveloper.000.pe/PHP/login.php">
	<title>Iniciar Sesion</title>
		
	
	
	    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link id='favicon' rel="shortcut icon" href="../funciones/imagenes/logos/logotipo.png" type="image/x-png">
</head>
<body>


<!-- Barra del Menus -->
<header>
	<div class="logo-container" style="display: flex; align-items: center; justify-content: center;">
	  <a href="/" class="logo" style="display: flex; align-items: center;">
		<img src="../funciones/imagenes/logos/sitio-web.png" alt="" style="margin-right: 10px;" />
		<span style="font-size: 16px; font-weight: bold;">Aaron Developer</span>
	  </a>
	</div>
	
			<div id="menu" class="fas fa-bars"></div>
			<nav class="navbar">
				<ul>
				<li><a href="/">Inicio</a></li>
				<li><a href="/#sobremi">Sobre mi</a></li>
				<li><a href="../PHP/tienda.php" id="tienda">Tienda</a></li>
				<li><a href="/#herramientas">Herramientas</a></li>
				<li><a href="/#educacion">Educacion</a></li>
				<li><a href="/#proyectos">Proyectos</a></li>
				<li><a href="/#experiencia">Experiencia</a></li>
				<li><a href="/#contacto">Contactos</a></li>
	
				</ul>
			</nav>
	</header>
	
	
	<!-- Fin Barra del Menu -->
	<section class="home">
		<div class="image">
			<img draggable="false" class="tilt" src="../funciones/imagenes/fotos/avata.png" alt="">
		</div>
		
		<div id="particles-js"></div>
	</section>

	
		<div class="box">
			<form method="POST" autocomplete="off">
				<h2>Iniciar Sesion</h2>
				<div class="inputBox">
					<input type="text" id="usuario" name="usuario" required="required">
					<span>Usuario</span>
					<i></i>
				</div>
				<div class="inputBox">
					<input type="password" id="contraseña" name="contrasena" required="required">
					<span>Contraseña</span>
					<i></i>
				</div>
				<div class="links">
					<a href="" id="cambiarcontrasena">Cambiar Contraseña ?</a>
					<a href="../PHP/registrar.php" id="registrar">Registrarse</a>
				</div>
				<input type="submit" name="submit" value="Entrar">
              
<?php
if(isset($_POST['submit'])) {
  // Conectar a la base de datos
  require_once "../PHP/conexion.php";
  
  $usuario = mysqli_real_escape_string($conn, $_POST["usuario"]); 
  $contrasena = mysqli_real_escape_string($conn, $_POST["contrasena"]); 
  $redirecionar_login = "../HTML/aviso.html";
  
  // Consulta SQL para verificar el usuario y la contraseña
  $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
  
  // Ejecutar la consulta y obtener los resultados
  $result = mysqli_query($conn, $sql);
  
  // Verificar si se encontró un registro coincidente
  if (mysqli_num_rows($result) == 1) {
  echo "<div class='exito-contenedor-valido'><div class='mensaje-contenedor' >Entrando...</div></div>";
  echo "<audio id='audio' src='../funciones/audios/entrando.mp3' autoplay></audio>";
  echo "<script>setTimeout(function(){window.location.href='$redirecionar_login';}, 5000);</script>";
  } else {
  echo "<div class='exito-contenedor-invalido'><div class='mensaje-contenedor'>Usuario o Contraseña Incorrecta</div></div>";
      echo "<audio id='audio' src='../funciones/audios/usuario_contrasena_incorrecto.mp3' autoplay></audio>";
  }
}

?>
  	
         </form>
		</div>





<!-- jquery.js Libreria -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Vanilla.js Libreria -->
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.0/dist/vanilla-tilt.min.js"></script>



<!-- particle.js links -->
<script src="../funciones/js/particles.min.js"></script>
<script src="../funciones/js/app.js"></script>



<!-- Script Principal -->
<script src="../funciones/js/script_login.js"></script>



</body>
</html>



