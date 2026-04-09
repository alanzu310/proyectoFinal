<?php
include("../conexion.php");

$totalReservas = $conn->query("SELECT COUNT(*) as total FROM reservas")->fetch_assoc()['total'];
$pendientes = $conn->query("SELECT COUNT(*) as total FROM reservas WHERE estado='Pendiente'")->fetch_assoc()['total'];
$finalizadas = $conn->query("SELECT COUNT(*) as total FROM reservas WHERE estado='Finalizado'")->fetch_assoc()['total'];
?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>📊 Panel Admin</h2>

<p>Total Reservas: <?= $totalReservas ?></p>
<p>Pendientes: <?= $pendientes ?></p>
<p>Finalizadas: <?= $finalizadas ?></p>

<a href="servicios.php">Servicios</a><br>
<a href="reservas.php">Reservas</a><br>
<a href="../logout.php">Salir</a>
</div>