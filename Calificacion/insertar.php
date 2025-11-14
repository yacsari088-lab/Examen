<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Registrar Calificación</h2>

<form method="POST" action="">
  <label>Clave de calificación:</label><br>
  <input type="number" name="clave_calificacion" required placeholder="3 digitos"><br><br>

  <label>Calificación numérica:</label><br>
  <input type="number" step="0.01" name="num_calificacion" required placeholder="Número con punto decimal"><br><br>

  <label>Número de control del alumno:</label><br>
  <input type="number" name="num_control" required placeholder="5 digitos"><br><br>

  <label>Clave de materia:</label><br>
  <input type="number" name="clave_materia" required placeholder="3 digitos"><br><br>

  <label>DNI del docente:</label><br>
  <input type="number" name="DNI" required placeholder="3 digitos"><br><br>

  <input type="submit" name="enviar" value="Guardar">
</form>

<?php
if (isset($_POST['enviar'])) {
    $clave = $_POST['clave_calificacion'];
    $calificacion = $_POST['num_calificacion'];
    $num_control = $_POST['num_control'];
    $materia = $_POST['clave_materia'];
    $DNI = $_POST['DNI'];

    $sql = "INSERT INTO calificacion (clave_calificacion, num_calificacion, num_control, clave_materia, DNI)
            VALUES ('$clave', '$calificacion', '$num_control', '$materia', '$DNI')";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Calificación registrada correctamente.";
    } else {
        echo "❌ Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>