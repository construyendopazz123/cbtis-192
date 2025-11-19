<?php
// Inicia la sesión para manejar la autenticación del usuario
session_start();

// Verifica si el usuario ha iniciado sesión; si no, redirige al login
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// Carpeta donde se almacenan los archivos de audio (MP3)
$carpeta_audios = "audios/";

// Imagen por defecto que se muestra para los audios
$imagen_default = "audios/imagenes/default.jpg";

// Obtiene todos los archivos MP3 de la carpeta de audios
$audios = glob($carpeta_audios . "*.mp3");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcast - Construyendo Paz</title>
    <!-- Enlace a la hoja de estilos general -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/recursos.css">
</head>
<body>
<header>
    <!-- Título principal con logo y enlace a la página de perfil -->
    <h1 class="titulo-paz">
        <a href="perfil.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación con clase 'active' según la página actual -->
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
    <h2>Podcast</h2>
    <p>Bienvenido/a a la sección de podcasts. Aquí podrás escuchar voces que inspiran 
        la construcción de la paz, el respeto y la colaboración en comunidad. 
        Explora y reproduce el episodio que más conecte contigo. 
        <br> “Escuchar con respeto es un acto de amor.”</p>

    <!-- Sección que lista todos los podcasts disponibles -->
    <section class="lista-podcasts">
        <?php if (count($audios) > 0): ?>
            <?php foreach ($audios as $audio): 
                // Obtiene el nombre del archivo sin la extensión
                $titulo = pathinfo($audio, PATHINFO_FILENAME);
            ?>
                <div class="podcast-item">
                    <!-- Imagen de podcast; al hacer click reproduce el audio -->
                    <img src="<?php echo $imagen_default; ?>" alt="Podcast" class="thumbnail" onclick="reproducir('<?php echo $audio; ?>', this)">
                    <!-- Título del podcast -->
                    <div class="titulo"><?php echo htmlspecialchars($titulo); ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Mensaje si no hay audios disponibles -->
            <p>No hay podcasts disponibles.</p>
        <?php endif; ?>
    </section>

    <!-- Reproductor global oculto; se mostrará cuando se reproduzca un audio -->
    <audio id="player" controls style="display:none;"></audio>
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

<!-- Script para reproducir el audio al hacer click en la imagen -->
<script>
function reproducir(audioSrc, img) {
    const player = document.getElementById('player');
    player.src = audioSrc; // Establece la fuente del audio
    player.style.display = 'block'; // Muestra el reproductor
    player.play(); // Reproduce el audio
    // Inserta el reproductor justo después de la imagen que se clickeó
    img.parentNode.insertBefore(player, img.nextSibling);
}
</script>
</body>
</html>
