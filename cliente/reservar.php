<?php
session_start();
include("../conexion.php");

$servicios = $conn->query("SELECT * FROM servicios");
?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>Reservar</h2>

<form method="POST">

<select name="servicio_id" required>
<option value="">-- Seleccione un servicio --</option>

<?php while($s=$servicios->fetch_assoc()){ ?>
<option value="<?=$s['id']?>"><?=$s['nombre']?></option>
<?php } ?>

</select>

<input type="date" name="fecha" required>
<input type="time" name="hora" required>

<button>Reservar</button>
</form>

<?php
if($_POST){
    $uid = $_SESSION['user']['id'];
    $sid = $_POST['servicio_id'];
    $f = $_POST['fecha'];
    $h = $_POST['hora'];

    $conn->query("INSERT INTO reservas(usuario_id,servicio_id,fecha,hora)
    VALUES('$uid','$sid','$f','$h')");

    echo "<p style='color:green;'>Reserva creada correctamente</p>";
}
?>

<!-- 🔙 BOTÓN VOLVER -->
<a href="dashboard.php" class="btn-volver">⬅ Volver</a>

</div>