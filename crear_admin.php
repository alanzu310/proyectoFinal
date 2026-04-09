<?php
include("conexion.php");

$pass = password_hash("1234", PASSWORD_DEFAULT);

$conn->query("INSERT INTO usuarios(nombre,email,contrasena,rol)
VALUES('Admin','admin@test.com','$pass',1)");

echo "Admin creado";
?>