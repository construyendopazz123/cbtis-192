<?php
// Inicia la sesión para manejar la autenticación y registro del usuario
session_start();

// Incluye la conexión a la base de datos
include("conexion.php");

// Inicializa la variable de error como vacía
$error = "";

// Comprueba si el formulario fue enviado mediante POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtiene y limpia los datos del formulario
    $username = trim($_POST["username"]);
    $password_plain = trim($_POST["password"]);

    // Verifica que ambos campos no estén vacíos
    if (!empty($username) && !empty($password_plain)) {
        // Preparar consulta para verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Si el usuario ya existe, se asigna mensaje de error
            $error = "El nombre de usuario '$username' ya está registrado.";
        } else {
            // Usuario no existe, se procede a registrar
            $stmt->close();

            // Crea un hash seguro de la contraseña
            $password = password_hash($password_plain, PASSWORD_DEFAULT);

            // Preparar consulta de inserción
            $stmt = $conn->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $password);

            if ($stmt->execute()) {
                // Obtiene el ID del nuevo usuario insertado
                $nuevo_id = $stmt->insert_id;

                // Crear sesión automáticamente para el usuario registrado
                $_SESSION["usuario_id"] = $nuevo_id;
                $_SESSION["usuario"] = $username;

                // Redirige al dashboard/perfil
                header("Location: perfil.php");
                exit;
            } else {
                // Mensaje de error si la inserción falla
                $error = "Ocurrió un error al registrar el usuario. Intenta nuevamente.";
            }
        }

        // Cierra la sentencia preparada
        $stmt->close();
    } else {
        // Mensaje de error si faltan campos por completar
        $error = "Por favor completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - Mi Web</title>
    <!-- Enlace a hoja de estilos general -->
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<header>
    <!-- Título principal con logo y enlace a página de inicio -->
    <h1 class="titulo-paz">
        <a href="index.php">
            <img src="img/paloma.jpg" class="logo-paz" alt="Logo">
            Construyendo Paz ... CBTIS 192
        </a>
    </h1>

    <!-- Menú de navegación; resalta la página actual -->
    <nav>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Inicio</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'registro.php' ? 'active' : ''; ?>" href="registro.php">Registrarse</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">Iniciar Sesión</a>
        <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : ''; ?>" href="contacto.php"> Contacto/Buzón</a>
    </nav>
</header>

<main>
    <h2>Registro de usuario</h2>

    <!-- Mostrar mensaje de error si existe -->
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <!-- Formulario de registro -->
    <form method="post" action="">
        <label>Usuario:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Registrarse">
    </form>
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
