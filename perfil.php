<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Construyendo Paz</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/perfil.css">
</head>
<body>
<header>
    <!-- Título principal con logo -->
    <h1 class="titulo-paz">
        <a href="perfil.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación -->
    <nav>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'perfil.php' ? 'active' : ''; ?>" href="perfil.php">Inicio</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'dario.php' ? 'active' : ''; ?>" href="diario.php">Diario</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'podcast.php' ? 'active' : ''; ?>" href="podcast.php">Podcast</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'videos.php' ? 'active' : ''; ?>" href="videos.php">Videos</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'libros.php' ? 'active' : ''; ?>" href="libros.php">Libros</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'chat.php' ? 'active' : ''; ?>" href="chat.php">Chat</a>
        <a href="logout.php">Cerrar Sesión</a>
    </nav>
</header>

<!-- Una sección con  un mensaje inspirador -->
  <section class="mensaje-paz">
    <div class="mensaje"> <!--Se divide la seccion, mas que nada para ayudar con los estilos-->
      <h2>La paz no se encuentra afuera, se construye dentro de cada uno</h2> <!-- Frase motivacional -->
    </div>
  </section>

  <!-- Sección de bienvenida -->
  <section class="bienvenida">
    <h2>Bienvenido/a <?php echo htmlspecialchars($_SESSION["usuario"]); ?></h2> <!--Un subtitulo especial para esta seccion-->
    <p>Has iniciado sesión correctamente.
        <br><br>Este sitio tiene como objetivo promover la paz a través del entendimiento mutuo</p> <!--Frase motivadora-->
    <img src="img/foto1.jpg" width="150" height="120"> <!-- Imagen decorativa -->
    <p>Selecciona una de las secciones del menú para continuar.</p>
  </section>

  <!-- Sección de accesos rápidos -->
  <section class="acceso-rapido">
    <h2>Acceso rápido</h2> <!--Un tercer subtitulo para la parte de accesos rapidos-->
    <div class="opciones">
      <!-- Cada div representa una opción con imagen y texto, definiendo tamaños de las imagenes -->
      <div class="biblioteca">
        <a href="libros.php">
        <img src="img/libro.jpg" width="120" height="66.046"><br>
        Libros
        </a>
      </div>

      <div class="foro">
        <a href="chat.php">
        <img src="img/foro.jpg" width="100" height="83.28"><br>
        Chat
        </a>
      </div>

      <div class="actividades">
        <a href="videos.php">
        <img src="img/actividades.jpg" width="100" height="66"><br>
        Videos
        </a>
      </div>

      <div class="diario">
        <a href="diario.php">
        <img src="img/diario.jpg" width="80" height="104.5"><br>
        Diario
        </a>
      </div>
    </div>
  </section>

<footer class="pie-pagina">
    <div class="grupo-pie">
        <img src="img/paloma.jpg" class="imagen-pie" alt="Logo">
        <p class="texto-pie">
            &copy; Construyendo Paz – CBTiS 192, Ixtaczoquitlán, Veracruz <br>
            Unidos por la paz | Fomentando la convivencia y el respeto © 2025
        </p>
    </div>
    <div class="grupo-pie">
        <img src="img/paloma.jpg" class="imagen-pie" alt="Logo">
        <p class="texto-pie">
            Número de vida: 800 911 2000 <br>
            lalineadelavida@salud.gob.mx
        </p>
    </div>
</footer>
</body>
</html>
