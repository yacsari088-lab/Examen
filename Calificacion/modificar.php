<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Modificar Calificación</h2>

<form method="POST" action="">
  <label>Clave de calificación (existente):</label><br>
  <input type="number" name="clave_calificacion" required placeholder="3 digitos"><br><br>

  <label>Nueva calificación:</label><br>
  <input type="number" step="0.01" name="num_calificacion" required placeholder="Número con decimal"><br><br>

  <label>Nuevo número de control:</label><br>
  <input type="number" name="num_control" required placeholder="5 digitos"><br><br>

  <label>Nueva clave de materia:</label><br>
  <input type="number" name="clave_materia" required placeholder="3 digitos"><br><br>

  <label>Nuevo DNI del docente:</label><br>
  <input type="number" name="DNI" required placeholder="3 digitos"><br><br>

  <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $clave = $_POST['clave_calificacion'];
    $calificacion = $_POST['num_calificacion'];
    $num_control = $_POST['num_control'];
    $materia = $_POST['clave_materia'];
    $DNI = $_POST['DNI'];

    $sql = "UPDATE calificacion 
            SET num_calificacion='$calificacion',
                num_control='$num_control',
                clave_materia='$materia',
                DNI='$DNI'
            WHERE clave_calificacion='$clave'";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Calificación actualizada correctamente.";
    } else {
        echo "❌ Error al actualizar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>