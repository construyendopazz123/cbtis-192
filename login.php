<?php
// Inicia la sesión para manejar variables de sesión
session_start();

// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// Verifica si el formulario fue enviado mediante POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene y limpia los datos enviados por el formulario
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Prepara la consulta SQL para obtener id y contraseña del usuario
    $stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username); // Vincula el parámetro de la consulta
    $stmt->execute(); // Ejecuta la consulta
    $stmt->store_result(); // Almacena el resultado para poder verificar filas

    // Comprueba si se encontró el usuario
    if ($stmt->num_rows > 0) {
        // Vincula los resultados a variables
        $stmt->bind_result($id, $hash);
        $stmt->fetch(); // Obtiene los datos

        // Verifica si la contraseña ingresada coincide con el hash almacenado
        if (password_verify($password, $hash)) {
            // Crea variables de sesión para el usuario
            $_SESSION["usuario_id"] = $id;
            $_SESSION["usuario"] = $username;

            // Redirige al usuario a su perfil
            header("Location: perfil.php");
            exit;
        } else {
            // Mensaje de error si la contraseña es incorrecta
            $error = "Contraseña incorrecta.";
        }
    } else {
        // Mensaje de error si el usuario no existe
        $error = "Usuario no encontrado.";
    }

    // Cierra la sentencia preparada
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Mi Web</title>
    <!-- Enlace a hoja de estilos CSS -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<header>
    <!-- Título principal con logo -->
    <h1 class="titulo-paz">
        <a href="index.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación -->
    <nav>
        <!-- La clase 'active' se aplica según la página actual -->
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Inicio</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'registro.php' ? 'active' : ''; ?>" href="registro.php">Registrarse</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">Iniciar Sesión</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : ''; ?>" href="contacto.php"> Contacto/Buzón</a>
    </nav>
</header>

<main>
    <h2>Iniciar Sesión</h2>
    <!-- Muestra mensaje de error si existe -->
    <?php if (isset($error)) echo "<p>$error</p>"; ?>

    <!-- Formulario de inicio de sesión -->
    <form method="post" action="">
        <label>Usuario:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Entrar">
    </form>
</main>

<footer class="pie-pagina">
    <!-- Información del pie de página y contactos -->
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
