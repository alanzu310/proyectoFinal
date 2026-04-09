<?php
session_start();
include("../conexion.php");

$id = $_SESSION['user']['id'];

$sql = "SELECT reservas.*, servicios.nombre 
FROM reservas
JOIN servicios ON reservas.servicio_id=servicios.id
WHERE usuario_id='$id'";

$r = $conn->query($sql);
?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>Mis Reservas</h2>

<table>
<tr><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Estado</th></tr>

<?php while($row=$r->fetch_assoc()){ ?>
<tr>
<td><?=$row['nombre']?></td>
<td><?=$row['fecha']?></td>
<td><?=$row['hora']?></td>
<td><?=$row['estado']?></td>
</tr>
<?php } ?>

</table>

<br>

<a href="dashboard.php" class="btn-volver">⬅ Volver</a>

</div>