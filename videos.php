<?php
// Inicia sesión para manejar la autenticación
session_start();

// Redirige a login si no hay usuario autenticado
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// Carpeta donde se almacenan los videos
$carpeta_videos = "videos/";

// Carpeta donde se guardan las portadas de los videos
$carpeta_portadas = $carpeta_videos . "portadas/";

// Imagen por defecto si no hay portada específica
$portada_default = $carpeta_portadas . "default.jpg";

// Obtener todos los archivos MP4 de la carpeta de videos
$archivos_videos = glob($carpeta_videos . "*.mp4");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos - Construyendo Paz</title>
    <!-- Hoja de estilos general -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/recursos.css">
</head>
<body>
<header>
    <!-- Título principal con logo y enlace a perfil -->
    <h1 class="titulo-paz">
        <a href="perfil.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación; resalta la página actual -->
    <nav>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'perfil.php' ? 'active' : ''; ?>" href="perfil.php">Inicio</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'diario.php' ? 'active' : ''; ?>" href="diario.php">Diario</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'podcast.php' ? 'active' : ''; ?>" href="podcast.php">Podcast</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'videos.php' ? 'active' : ''; ?>" href="videos.php">Videos</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'libros.php' ? 'active' : ''; ?>" href="libros.php">Libros</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'chat.php' ? 'active' : ''; ?>" href="chat.php">Chat</a>
        <a href="logout.php">Cerrar Sesión</a>
    </nav>
</header>

<main>
    <h2>Videos</h2>
    <p>Bienvenido/a a la sección de videos. Aquí podrás ver contenidos que inspiran 
        la construcción de la paz, el respeto y la colaboración en comunidad. 
        Explora y reproduce el video que más conecte contigo. 
        <br> “Cada acción cuenta. La paz también se construye con tus manos.”</p>

    <section class="lista-videos">
        <!-- Verifica si hay videos disponibles -->
        <?php if (count($archivos_videos) > 0): ?>
            <!-- Itera sobre cada video -->
            <?php foreach ($archivos_videos as $video): 
                // Obtiene el nombre del archivo sin extensión
                $nombre_base = pathinfo($video, PATHINFO_FILENAME);

                // Define la portada asociada al video
                $portada = $carpeta_portadas . $nombre_base . ".png";

                // Si no existe la portada específica, usa la portada por defecto
                if (!file_exists($portada)) {
                    $portada = $portada_default;
                }
            ?>
                <!-- Item individual de video -->
                <div class="video-item">
                    <a href="<?php echo $video; ?>" target="_blank">
                        <img src="<?php echo $portada; ?>" alt="<?php echo htmlspecialchars($nombre_base); ?>" class="portada">
                    </a>
                    <div class="titulo"><?php echo htmlspecialchars($nombre_base); ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Mensaje si no hay videos -->
            <p>No hay videos disponibles.</p>
        <?php endif; ?>
    </section>
</main>

<footer class="pie-pagina">
    <!-- Información institucional -->
    <div class="grupo-pie">
        <img src="img/paloma.jpg" class="imagen-pie" alt="Logo">
        <p class="texto-pie">
            &copy; Construyendo Paz – CBTiS 192, Ixtaczoquitlán, Veracruz <br>
            Unidos por la paz | Fomentando la convivencia y el respeto © 2025
        </p>
    </div>
    <!-- Información de contacto -->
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
