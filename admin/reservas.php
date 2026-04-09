<?php
include("../conexion.php");

if($_POST){
    $id = $_POST['id'];
    $estado = $_POST['estado'];

    $conn->query("UPDATE reservas SET estado='$estado' WHERE id='$id'");
}

$r = $conn->query("SELECT reservas.*, usuarios.nombre as cliente, servicios.nombre as servicio
FROM reservas
JOIN usuarios ON reservas.usuario_id=usuarios.id
JOIN servicios ON reservas.servicio_id=servicios.id");
?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>Reservas</h2>

<table>
<tr>
<th>Cliente</th>
<th>Servicio</th>
<th>Fecha</th>
<th>Estado</th>
</tr>

<?php while($row=$r->fetch_assoc()){ ?>
<tr>
<td><?=$row['cliente']?></td>
<td><?=$row['servicio']?></td>
<td><?=$row['fecha']?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?=$row['id']?>">

<select name="estado">
<option value="pendiente" <?= $row['estado']=='pendiente'?'selected':'' ?>>pendiente</option>
<option value="confirmado" <?= $row['estado']=='confirmado'?'selected':'' ?>>confirmado</option>
<option value="realizado" <?= $row['estado']=='realizado'?'selected':'' ?>>realizado</option>
</select>

<button type="submit">Actualizar</button>
</form>
</td>

</tr>
<?php } ?>

</table>

<br>

<a href="dashboard.php" class="btn-volver">⬅ Volver</a>

</div>