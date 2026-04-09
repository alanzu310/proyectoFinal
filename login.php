<?php
session_start();
include("conexion.php");

$error = "";

if($_POST){
$email = $_POST['email'];
$pass = $_POST['contrasena'];

/* 🔐 BUSCAR SOLO POR EMAIL */
$sql = "SELECT * FROM usuarios WHERE email='$email'";
$r = $conn->query($sql);

if($r->num_rows > 0){
    $user = $r->fetch_assoc();

    /* 🔐 VERIFICAR CONTRASEÑA ENCRIPTADA */
    if(password_verify($pass, $user['contrasena'])){
        $_SESSION['user'] = $user;

        if($user['rol'] == 1){
            header("Location: admin/dashboard.php");
        } else if($user['rol']==2){
            header("Location: cliente/dashboard.php");
        }else if($user['rol']==3){
            header("Location: empleado/dashboard.php");
        }
        exit();
    } else {
        $error = "Contraseña incorrecta";
    }
} else {
    $error = "Usuario no encontrado";
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/estilos.css"> <!-- 👈 CSS agregado -->
</head>
<body>

<div class="container">
    <h2>Ingreso al Sistema</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>

    <?php
    if($error != ""){
        echo "<p style='color:red;'>$error</p>";
    }
    ?>
</div>

</body>
</html>