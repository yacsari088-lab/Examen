<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Eliminar alumno</h2>

<form method="POST" action="">
  <label>Número de control:</label><br>
  <input type="number" name="num_control" required><br><br>
  <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {
    $num_control = $_POST['num_control'];

    $sql = "DELETE FROM alumno WHERE num_control='$num_control'";

    if (mysqli_query($conexion, $sql)) {
        echo "🗑️ Alumno eliminado correctamente.";
    } else {
        echo "❌ Error al eliminar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_alumno.html" class="boton">Regresar al menú</a>