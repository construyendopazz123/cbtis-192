<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construyendo Paz ... CBTIS 192</title>
    <link rel="stylesheet" href="css/general.css">
        <link rel="stylesheet" href="css/index.css">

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
            <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Inicio</a>
            <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'registro.php' ? 'active' : ''; ?>" href="registro.php">Registrarse</a>
            <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">Iniciar Sesión</a>
            <a class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : ''; ?>" href="contacto.php">Contacto/Buzón</a>
        </nav>
        </nav>
    </header>

    <main>
        <h1>Bienvenido a "Construyendo Paz ... CBTIS 192"</h1>
        <h2>Unidos por la paz, construyendo futuro Sé parte de esta comunidad.</h2>
        <p><strong>Regístrate o inicia sesión para conocer nuestra plataforma Construyendo Paz ... CBTIS 192.</strong></p>
        <img src="img/inicio.jpg" alt="Imagen de inicio">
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