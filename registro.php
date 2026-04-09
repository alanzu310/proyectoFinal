<?php include("conexion.php"); ?>

<link rel="stylesheet" href="css/estilos.css">

<div class="container">
<h2>Registro</h2>

<form method="POST">
<input name="nombre" placeholder="Nombre" required>
<input name="email" type="email" placeholder="Email" required>
<input name="contrasena" type="password" placeholder="Contraseña" required>
<button>Registrar</button>
</form>

<!-- 🔙 BOTÓN VOLVER -->
<a href="index.php" class="btn-volver">⬅ Volver al login</a>

<?php
if($_POST){
$n = $_POST['nombre'];
$e = $_POST['email'];
$p = $_POST['contrasena'];

$passHash = password_hash($p, PASSWORD_DEFAULT);

$check = $conn->query("SELECT * FROM usuarios WHERE email='$e'");

if($check->num_rows > 0){
    echo "<p style='color:red;'>El correo ya está registrado</p>";
} else {

    $sql = "INSERT INTO usuarios(nombre,email,contrasena,rol)
            VALUES('$n','$e','$passHash',2)";

    if($conn->query($sql)){
        echo "<p style='color:green;'>Usuario registrado correctamente</p>";
    } else {
        echo "<p style='color:red;'>Error al registrar</p>";
    }
}
}
?>
</div>