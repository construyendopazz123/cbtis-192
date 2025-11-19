<?php
session_start(); // Inicia la sesión

// Si no hay un usuario autenticado, redirige al login
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// Carpetas donde están los libros y sus portadas
$carpeta_libros = "libros/";
$carpeta_portadas = "libros/portadas/";
$portada_default = $carpeta_portadas . "default.jpg"; // Imagen por defecto para libros sin portada

// Obtener todos los archivos PDF de la carpeta (excluye la carpeta portadas)
$archivos_pdf = glob($carpeta_libros . "*.pdf");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros - Construyendo Paz</title>
    <!-- Estilos generales -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/recursos.css">
</head>
<body>
<header>
    <!-- Título principal con logo que redirige al perfil -->
    <h1 class="titulo-paz">
        <a href="perfil.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Barra de navegación con clase "active" según la página actual -->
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
    <section>
    <h2>Libros</h2>
    <p>Bienvenido/a a la sección de libros. Aquí encontrarás lecturas inspiradoras sobre la 
      construcción de la paz y el cuidado de la vida en comunidad, ademas del cuidado de la salud mental. 
      Explora y haz clic en el libro que más despierte tu interés. 
      <br>¡Tu camino hacia la paz comienza con una página!</p>
    </section>

    <section class="lista-libros">
        <!-- Si hay archivos PDF, se muestran -->
        <?php if (count($archivos_pdf) > 0): ?>

            <?php foreach ($archivos_pdf as $pdf): 
                // Obtiene el nombre del archivo sin extensión
                $nombre_base = pathinfo($pdf, PATHINFO_FILENAME);

                // Intenta cargar la portada con el mismo nombre que el PDF
                $portada = $carpeta_portadas . $nombre_base . ".jpg";

                // Si no existe la portada, se usa la imagen por defecto
                if (!file_exists($portada)) {
                    $portada = $portada_default;
                }
            ?>
                <!-- Cada libro se muestra con su portada y título -->
                <div class="libro-item">
                    <!-- Abre el PDF en una nueva pestaña -->
                    <a href="<?php echo $pdf; ?>" target="_blank">
                        <img src="<?php echo $portada; ?>" alt="<?php echo htmlspecialchars($nombre_base); ?>" class="portada">
                    </a>

                    <!-- Nombre del libro (basado en el nombre del archivo) -->
                    <div class="titulo"><?php echo htmlspecialchars($nombre_base); ?></div>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- Si no hay libros en la carpeta -->
            <p>No hay libros disponibles.</p>
        <?php endif; ?>
    </section>
</main>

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
