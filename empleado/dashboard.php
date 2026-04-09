<?php
session_start();
include("../conexion.php");

$id = $_SESSION['user']['id'];

$r = $conn->query("SELECT reservas.*, servicios.nombre 
FROM reservas
JOIN servicios ON reservas.servicio_id=servicios.id
WHERE empleado_id='$id'");
?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>👨‍🔧 Mis Servicios</h2>

<table>
<tr><th>Servicio</th><th>Fecha</th><th>Estado</th></tr>

<?php while($row=$r->fetch_assoc()){ ?>
<tr>
<td><?=$row['nombre']?></td>
<td><?=$row['fecha']?></td>
<td><?=$row['estado']?></td>
</tr>
<?php } ?>

</table>

<a href="../logout.php">Salir</a>
</div>