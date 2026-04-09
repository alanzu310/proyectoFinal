<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Peluquería Canina</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">

    <!-- LOGO -->
    <img src="imagenes/logo.png" alt="Logo Peluquería Canina" class="logo">

    <h2>Peluquería Canina</h2> 
    <p>Inicia sesión para gestionar tus reservas</p>

    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>

    <a href="registro.php">¿No tienes cuenta? Regístrate</a>
</div>

</body>
</html>