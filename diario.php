<?php
session_start(); // Inicia la sesión para identificar al usuario
include("conexion.php"); // Conecta con la base de datos

// Si el usuario no ha iniciado sesión, se envía al login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"]; // ID del usuario actual
$mensaje = ""; // Variable para mostrar mensajes de estado

// ---- Crear una nueva entrada ----
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "crear") {
    // Se obtiene el título y contenido enviados por el usuario
    $titulo = trim($_POST["titulo"]);
    $contenido = trim($_POST["contenido"]);

    // Validación de campos
    if (!empty($titulo) && !empty($contenido)) {

        // Inserta la nueva entrada en el diario usando prepared statements
        $stmt = $conn->prepare("INSERT INTO diario (usuario_id, titulo, contenido) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $usuario_id, $titulo, $contenido);
        $stmt->execute();
        $stmt->close();

        $mensaje = "Entrada creada exitosamente."; // Confirmación

    } else {
        $mensaje = "Por favor completa todos los campos."; // Error si hay campos vacíos
    }
}

// ---- Eliminar una entrada ----
if (isset($_GET["eliminar"])) {
    $id_eliminar = intval($_GET["eliminar"]); // ID de la entrada a eliminar

    // Borra solo si la entrada pertenece al usuario actual
    $stmt = $conn->prepare("DELETE FROM diario WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id_eliminar, $usuario_id);
    $stmt->execute();
    $stmt->close();

    $mensaje = "Entrada eliminada."; // Mensaje de confirmación
}

// ---- Obtener todas las entradas del usuario ----
// Recupera entradas ordenadas por fecha, de la más reciente a la más antigua
$stmt = $conn->prepare("SELECT id, titulo, contenido, fecha FROM diario WHERE usuario_id = ? ORDER BY fecha DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$entradas = $resultado->fetch_all(MYSQLI_ASSOC); // Convierte el resultado en arreglo asociativo
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Diario - Construyendo Paz</title>
    <!-- Hoja de estilos general -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/diario.css">
</head>
<body>
<header>
    <!-- Título principal que redirige al Dashboard -->
    <h1 class="titulo-paz">
        <a href="perfil.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación con activación automática según la página actual -->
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
    <h2>Mi Diario Personal</h2>

    <!-- Muestra mensajes como éxito o error -->
    <?php if ($mensaje): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <!-- Formulario para crear una nueva entrada -->
    <section id="nueva-entrada">
        <h3>Escribir nueva entrada</h3>
        <form method="post" action="">
            <!-- Campo oculto para indicar acción -->
            <input type="hidden" name="accion" value="crear">

            <label>Título:</label><br>
            <input type="text" name="titulo" required><br><br>

            <label>Contenido:</label><br>
            <textarea name="contenido" rows="6" cols="50" required></textarea><br><br>

            <input type="submit" value="Guardar entrada">
        </form>
    </section>

    <hr>

    <!-- Listado de entradas ya creadas -->
    <section id="mis-entradas">
        <h3>Mis entradas anteriores</h3>

        <?php if (count($entradas) > 0): ?>
            <?php foreach ($entradas as $entrada): ?>
                <article>
                    <!-- Título de la entrada -->
                    <h4><?php echo htmlspecialchars($entrada["titulo"]); ?></h4>

                    <!-- Fecha en que fue creada -->
                    <small><?php echo $entrada["fecha"]; ?></small>

                    <!-- Contenido formateado respetando saltos de línea -->
                    <p><?php echo nl2br(htmlspecialchars($entrada["contenido"])); ?></p>

                    <!-- Botón para eliminar esta entrada -->
                    <a href="diario.php?eliminar=<?php echo $entrada["id"]; ?>" onclick="return confirm('¿Eliminar esta entrada?');">Eliminar</a>
                </article>
                <hr>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- Si aún no hay entradas -->
            <p>No tienes entradas en tu diario todavía.</p>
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
