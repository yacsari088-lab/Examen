<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Modificar datos de Docente</h2>

<form method="POST" action="">
  <label>DNI (existente):</label><br>
  <input type="number" name="DNI" required required placeholder="3 digitos"><br><br>

  <label>Nuevo nombre:</label><br>
  <input type="text" name="nombre_docente" required placeholder="Nombre"><br><br>

  <label>Nuevo apellido:</label><br>
  <input type="text" name="apellido_docente"required placeholder="Primer apellido"><br><br>

  <label>Nuevo teléfono:</label><br>
  <input type="text" name="telefono" required placeholder="7291073119"><br><br>

  <label>Nueva fecha de contratación:</label><br>
  <input type="date" name="fecha_cont"><br><br>

  <label>Nueva especialidad:</label><br>
  <input type="text" name="especialidad" required placeholder="Especialidad"><br><br>

  <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $DNI = $_POST['DNI'];
    $nombre = $_POST['nombre_docente'];
    $apellido = $_POST['apellido_docente'];
    $telefono = $_POST['telefono'];
    $fecha = $_POST['fecha_cont'];
    $especialidad = $_POST['especialidad'];

    $sql = "UPDATE docente 
            SET nombre_docente='$nombre',
                apellido_docente='$apellido',
                telefono='$telefono',
                fecha_cont='$fecha',
                especialidad='$especialidad'
            WHERE DNI='$DNI'";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Datos actualizados correctamente.";
    } else {
        echo "❌ Error al actualizar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_docente.html" class="boton">Regresar al menú</a>