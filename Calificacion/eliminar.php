<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Eliminar Calificación</h2>

<form method="POST" action="">
  <label>Clave de calificación:</label><br>
  <input type="number" name="clave_calificacion" required><br><br>
  <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {
    $clave = $_POST['clave_calificacion'];

    $sql = "DELETE FROM calificacion WHERE clave_calificacion='$clave'";

    if (mysqli_query($conexion, $sql)) {
        echo "🗑️ Calificación eliminada correctamente.";
    } else {
        echo "❌ Error al eliminar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>