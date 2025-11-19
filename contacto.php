<?php
session_start(); // Inicia la sesión (aunque aquí no se usa directamente para validación)
include("conexion.php"); // Incluye la conexión a la base de datos

// Verifica si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene los datos enviados desde el formulario y elimina espacios innecesarios
    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $mensaje = trim($_POST["mensaje"]);

    // Prepara la consulta para insertar el mensaje en la base de datos
    $stmt = $conn->prepare("INSERT INTO mensaje (nombre, telefono, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $telefono, $mensaje);

    // Ejecuta la consulta y verifica si fue exitosa
    if ($stmt->execute()) {
        $exito = "Mensaje enviado correctamente."; // Mensaje de confirmación
    } else {
        $error = "Error al enviar el mensaje."; // Mensaje de error
    }

    $stmt->close(); // Cierra la sentencia preparada
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacto / Buzón</title>
  <!-- Estilos generales y estilos específicos de la página de contacto -->
  <link rel="stylesheet" href="css/general.css">
  <link rel="stylesheet" href="css/contacto.css">
</head>
<body>
<header>
    <!-- Título principal con redirección al inicio -->
    <h1 class="titulo-paz">
        <a href="index.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación con activación dinámica de la sección actual -->
    <nav>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Inicio</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'registro.php' ? 'active' : ''; ?>" href="registro.php">Registrarse</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">Iniciar Sesión</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : ''; ?>" href="contacto.php"> Contacto/Buzón</a>
    </nav>
</header>

<section class="clase1">
  <div class="contenido-texto">
    <h1>Bienvenido/a</h1>
    <h3>Si tienes alguna pregunta o comentarios, escríbenos</h3>

    <!-- Muestra mensaje de éxito o error al enviar el formulario -->
    <?php
    if (isset($exito)) echo "<p style='color:green;'>$exito</p>";
    if (isset($error)) echo "<p style='color:red;'>$error</p>";
    ?>
  </div>

  <!-- Botón que abre el modal con el formulario -->
  <button class="boton" onclick="abrirModal('enviar-mensaje')">
    <span>Enviar mensaje</span>
  </button>
</section>

<!-- Modal pantalla flotante para enviar el mensaje -->
<div id="enviar-mensaje" class="modal">
  <div class="modal-contenido">
    <!-- Botón para cerrar el modal -->
    <span class="cerrar" onclick="cerrarModal('enviar-mensaje')">&times;</span>

    <h2>Envíanos tu mensaje</h2>

    <!-- Formulario que envía datos a esta misma página -->
    <form method="post" action="">
      <label for="nombre">Nombre:</label>
      <input type="text" id="nombre" name="nombre" required>

      <label for="telefono">Teléfono:</label>
      <input type="text" id="telefono" name="telefono" required>

      <label for="mensaje">Mensaje:</label>
      <textarea id="mensaje" name="mensaje" rows="4" required></textarea>

      <button type="submit">Enviar</button>
    </form>
  </div>
</div>

<!-- Información de contacto fija -->
<section class="contacto-info">
  <div class="recuadro-contacto">
    <p class="dato-contacto">📞 272-412-87-61</p>
    <p class="dato-contacto">📧 construyendopaz188@gmail.com</p>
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

<script>
  // Abre el modal estableciendo display:block
  function abrirModal(id) {
    document.getElementById(id).style.display = 'block';
  }

  // Cierra el modal estableciendo display:none
  function cerrarModal(id) {
    document.getElementById(id).style.display = 'none';
  }

  // Cierra el modal haciendo clic fuera del contenido
  window.onclick = function(event) {
    const modal = document.getElementById('enviar-mensaje');
    if (event.target === modal) { // Si se hace clic en el fondo del modal
      modal.style.display = 'none';
    }
  }
</script>
</body>
</html>
