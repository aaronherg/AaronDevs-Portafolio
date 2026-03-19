<!DOCTYPE html>
<html lang="es">
<head>
<!-- Estilo Login -->
<link rel="stylesheet" href="../funciones/css/estilo_registrar.css">

   <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="Sitio Web Oficial" />
    <meta property="og:title" content="Registrarse">
    <meta property="og:image" content="https://aarondeveloper.000.pe/funciones/imagenes/logos/logolink.png">
    <meta property="og:url" content="https://aarondeveloper.000.pe/PHP/registrar.php">
  
  
	<title>Registrarse</title>
		
	
	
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
	
	
	<section action="" class="home">
		<div class="image">
			<img draggable="false" class="tilt" src="../funciones/imagenes/fotos/avata.png" alt="">
		</div>
		
		<div id="particles-js"></div>
	</section>
  
  
<div action=""  class="box">
  <form method="POST">
    
    <h2>Registrese</h2>
    <div class="inputBox">
      <input type="text" name="nombre" required="required">
      <span>Nombre</span>
      <i></i>
    </div>

    <div class="inputBox2">
      <input type="text" name="apellido" required="required">
      <span>Apellido</span>
      <i></i>
    </div>

    <div class="inputBox">
      <input type="text" name="usuario" required="required">
      <span>Usuario</span>
      <i></i>
    </div>

    <div class="inputBox2">
      <input type="text" name="correo" required="required">
      <span>Correo Electronico</span>
      <i></i>
    </div>

    <div class="inputBox">
      <input type="text" name="telefono" required="required">
      <span>Telefono</span>
      <i></i>
    </div>

<div class="inputBox3">
<span id="texto_rol">Rol</span>
  <div  class="inputBox3__select">
    <select id="rol" class="rol" name="rol" required>
      <option value="" disabled selected>Seleccione</option>
      <option value="cliente">Cliente</option>
      <option value="estudiante">Estudiante</option>
      <option value="profesor">Profesor</option>
      <option value="desarrollador">Desarrollador</option>
    </select>
  </div>
</div>
    



    <div class="inputBox">
      <input type="password" name="contrasena" required="required">
      <span>Contraseña</span>
      <i></i>
    </div>

    <div class="inputBox2">
      <input type="password" name="rep_contrasena" required="required">
      <span>Repite Contraseña</span>
      <i></i>
    </div>
        <input type="submit" name="submit" value="Registrar">

    
        
    <!-- Registrarse en la Base de Datos -->
<?php
if(isset($_POST['submit'])) {
  // Conexion a Base de datos
  require_once "../PHP/conexion.php";

  // Obtener los datos que van a ser enviados del formulario
  $nombre = $_POST["nombre"];
  $apellido = $_POST["apellido"];
  $usuario = $_POST["usuario"];
  $correo = $_POST["correo"];
  $telefono = $_POST["telefono"];
  $rol = $_POST["rol"];
  $contrasena = $_POST["contrasena"];
  $rep_contrasena = $_POST["rep_contrasena"];
  $redirecionar_login = "../PHP/login.php";

  
    // Verificar si el usuario ya existe
  $consulta_usuario = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
  $resultado_usuario = mysqli_query($conn, $consulta_usuario);
  if(mysqli_num_rows($resultado_usuario) > 0){
     echo "<div class='exito-contenedor-invalido'><div class='mensaje-contenedor'>Usuario ya Existe</div></div>";
    echo "<audio id='audio' src='../funciones/audios/usuario_exite.mp3' autoplay></audio>";
    echo "<script>setTimeout(function(){window.location.href='../PHP/registrar.php';}, 5000);</script>";
    exit;
  }
  
    // Verificar si es un correo válido
  if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    echo "<div class='exito-contenedor-invalido'><div class='mensaje-contenedor'>Correo Invalido</div></div>";
    echo "<audio id='audio' src='../funciones/audios/correo_invalido.mp3' autoplay></audio>";
    echo "<script>setTimeout(function(){window.location.href='../PHP/registrar.php';}, 5000);</script>";
    exit;
  }
  
  
  // Verificar si ambas contraseñas son iguales
  if($contrasena != $rep_contrasena){
    echo "<div class='exito-contenedor-invalido'><div class='mensaje-contenedor'>Contraseñas no Coinciden</div></div>";
    echo "<audio id='audio' src='../funciones/audios/contrasena_nocoinciden.mp3' autoplay></audio>";
    echo "<script>setTimeout(function(){window.location.href='../PHP/registrar.php';}, 5000);</script>";
    exit;
  }

  // Insertamos los datos a la tabla usuarios
  $consulta = "INSERT INTO usuarios (nombre, apellido, usuario, correo, telefono, contrasena, rep_contrasena, rol) VALUES ('$nombre', '$apellido', '$usuario', '$correo', '$telefono', '$contrasena', '$rep_contrasena', '$rol')";
  $resultado = mysqli_query($conn, $consulta);  

  if($resultado){
  echo "<div class='exito-contenedor-valido'><div class='mensaje-contenedor'>Registro Exitoso!</div></div>";
     echo "<audio id='audio' src='../funciones/audios/registro_exitoso.mp3' autoplay></audio>";
 	echo "<script>setTimeout(function(){window.location.href='$redirecionar_login';}, 5000);</script>";
  }
  else{
  echo "<div class='exito-contenedor-invalido'><div class='mensaje-contenedor'>Error en Base de Datos</div></div>";
     echo "<audio id='audio' src='../funciones/audios/error_db.mp3' autoplay></audio>";
    echo "<script>setTimeout(function(){window.location.href='../PHP/registrar.php';}, 5000);</script>";
    exit;
  }

  mysqli_close($conexion);
}
?>
    
    
      </form>
</div>
   

  
  
  
 <!-- Librerias o Freeware -->
<!-- jquery.js Libreria -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Vanilla.js Libreria -->
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.0/dist/vanilla-tilt.min.js"></script>



<!-- particle.js links -->
<script src="../funciones/js/particles.min.js"></script>
<script src="../funciones/js/app.js"></script>



<!-- Script Principal -->
<script src="../funciones/js/script_registrar.js"></script>
</body>
</html>







