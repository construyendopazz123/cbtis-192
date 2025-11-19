<?php
session_start(); // Inicia la sesión para manejar la autenticación del usuario
include("conexion.php"); // Conexión a la base de datos

// Verifica si el usuario ha iniciado sesión; si no, lo redirige al login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];
$mensaje_info = ""; // Mensaje informativo para mostrar al usuario

// ---- Crear nuevo mensaje ----
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["mensaje"])) {
    $contenido = trim($_POST["mensaje"]); // Elimina espacios innecesarios
    if (!empty($contenido)) { // Verifica que el mensaje no esté vacío
        
        // Inserta el mensaje en la base de datos usando sentencia preparada
        $stmt = $conn->prepare("INSERT INTO chat (usuario_id, mensaje) VALUES (?, ?)");
        $stmt->bind_param("is", $usuario_id, $contenido);
        $stmt->execute();
        $stmt->close();
        $mensaje_info = "Mensaje enviado."; // Mensaje de confirmación

    } else {
        $mensaje_info = "No puedes enviar un mensaje vacío."; // Mensaje de error
    }
}

// ---- Eliminar mensaje propio ----
if (isset($_GET["eliminar"])) {
    $id_eliminar = intval($_GET["eliminar"]); // ID del mensaje a eliminar

    // Solo elimina si el mensaje pertenece al usuario actual
    $stmt = $conn->prepare("DELETE FROM chat WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id_eliminar, $usuario_id);
    $stmt->execute();
    $stmt->close();
    $mensaje_info = "Mensaje eliminado."; // Mensaje de confirmación
}

// ---- Obtener todos los mensajes ----
// Consulta mensajes con nombre de usuario y fecha, ordenados del más reciente al más antiguo
$query = "
    SELECT chat.id, chat.usuario_id, chat.mensaje, chat.fecha, usuarios.username 
    FROM chat 
    JOIN usuarios ON chat.usuario_id = usuarios.id 
    ORDER BY chat.fecha DESC
";
$resultado = $conn->query($query);

$mensajes = [];
if ($resultado) {
    while ($row = $resultado->fetch_assoc()) {
        $mensajes[] = $row; // Guarda cada mensaje en el arreglo
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chat - Construyendo Paz</title>
    <!-- Archivo de estilos globales -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/chat.css">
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

    <!-- Menú de navegación con clase "active" dependiendo de la página actual -->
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
    <h2>Chat general</h2>
    <h4>Bienvenido/a al foro “Construyendo la paz” Un espacio para compartir ideas, reflexionar y construir juntos un mundo más justo y armonioso.</h4>

    <!-- Muestra mensajes informativos (envío, error, eliminación) -->
    <?php if ($mensaje_info): ?>
        <p><?php echo htmlspecialchars($mensaje_info); ?></p>
    <?php endif; ?>

    <!-- Formulario para enviar mensaje -->
    <form method="post" action="">
        <textarea name="mensaje" rows="3" cols="50" placeholder="Escribe tu mensaje aquí..." required></textarea><br>
        <input type="submit" value="Enviar">
    </form>

    <hr>

    <!-- Sección donde se muestran todos los mensajes -->
    <section id="mensajes">
        <?php if (count($mensajes) > 0): ?>
            <?php foreach ($mensajes as $msg): ?>
                <?php 
                    // Determina si el mensaje es propio o ajeno
                    $clase = ($msg["usuario_id"] == $_SESSION["usuario_id"]) ? "mensaje propio" : "mensaje ajeno"; 
                ?>
                <div class="<?php echo $clase; ?>">
                    <!-- Muestra nombre de usuario y fecha -->
                    <strong><?php echo htmlspecialchars($msg["username"]); ?></strong>
                    <small><?php echo $msg["fecha"]; ?></small>

                    <!-- Muestra el contenido del mensaje con salto de línea -->
                    <p><?php echo nl2br(htmlspecialchars($msg["mensaje"])); ?></p>

                    <!-- Botón para eliminar mensaje SOLO si pertenece al usuario actual -->
                    <?php if ($msg["usuario_id"] == $_SESSION["usuario_id"]): ?>
                        <a href="chat.php?eliminar=<?php echo $msg["id"]; ?>" onclick="return confirm('¿Eliminar este mensaje?');">Eliminar</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Mensaje cuando no hay mensajes disponibles -->
            <p>No hay mensajes aún.</p>
        <?php endif; ?>
    </section>
</main>

<!-- Pie de página con información del proyecto -->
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
