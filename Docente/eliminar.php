<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Eliminar Docente</h2>

<form method="POST" action="">
  <label>DNI:</label><br>
  <input type="number" name="DNI" required><br><br>
  <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {
    $DNI = $_POST['DNI'];

    $sql = "DELETE FROM docente WHERE DNI='$DNI'";

    if (mysqli_query($conexion, $sql)) {
        echo "🗑️ Docente eliminado correctamente.";
    } else {
        echo "❌ Error al eliminar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_docente.html" class="boton">Regresar al menú</a>