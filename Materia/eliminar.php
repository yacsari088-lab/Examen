<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Eliminar Materia</h2>

<form method="POST" action="">
  <label>Clave de materia:</label><br>
  <input type="number" name="clave_materia" required><br><br>
  <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {
    $clave = $_POST['clave_materia'];

    $sql = "DELETE FROM materia WHERE clave_materia='$clave'";

    if (mysqli_query($conexion, $sql)) {
        echo "🗑️ Materia eliminada correctamente.";
    } else {
        echo "❌ Error al eliminar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_materia.html" class="boton">Regresar al menú</a>