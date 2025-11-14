<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Registrar asignación Docente-Materia</h2>

<form method="POST" action="">
  <label>DNI del docente:</label><br>
  <input type="number" name="DNI" required placeholder="3 digitos"><br><br>

  <label>Clave de la materia:</label><br>
  <input type="number" name="clave_materia" required placeholder="3 digitos"><br><br>

  <label>Fecha de asignación:</label><br>
  <input type="date" name="fecha_asignacion" required><br><br>

  <input type="submit" name="enviar" value="Guardar">
</form>

<?php
if (isset($_POST['enviar'])) {
    $DNI = $_POST['DNI'];
    $clave_materia = $_POST['clave_materia'];
    $fecha = $_POST['fecha_asignacion'];

    $sql = "INSERT INTO docente_materia (DNI, clave_materia, fecha_asignacion)
            VALUES ('$DNI', '$clave_materia', '$fecha')";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Asignación registrada correctamente.";
    } else {
        echo "❌ Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_docente_materia.html" class="boton">Regresar al menú</a>