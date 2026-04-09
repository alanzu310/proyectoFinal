<?php include("../conexion.php"); ?>

<link rel="stylesheet" href="../css/estilos.css">

<div class="container">
<h2>Servicios</h2>

<form method="POST">
<input name="nombre" placeholder="Nombre">
<input name="precio" placeholder="Precio">
<button>Guardar</button>
</form>

<?php
if($_POST){
$conn->query("INSERT INTO servicios(nombre,precio)
VALUES('$_POST[nombre]','$_POST[precio]')");
}

$s=$conn->query("SELECT * FROM servicios");

while($row=$s->fetch_assoc()){
echo $row['nombre']." - $".$row['precio']."<br>";
}
?>
</div>