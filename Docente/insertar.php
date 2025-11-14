<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Registrar Docente</h2>

<form method="POST" action="">
  <label>DNI:</label><br>
  <input type="number" name="DNI" required placeholder="3 digitos"><br><br>

  <label>Nombre:</label><br>
  <input type="text" name="nombre_docente" required placeholder="Nombre"><br><br>

  <label>Apellido:</label><br>
  <input type="text" name="apellido_docente" required placeholder="Primer apellido"><br><br>

  <label>Teléfono:</label><br>
  <input type="text" name="telefono" required placeholder="7291073119"><br><br>

  <label>Fecha de contratación:</label><br>
  <input type="date" name="fecha_cont"><br><br>

  <label>Especialidad:</label><br>
  <input type="text" name="especialidad" required placeholder="Especialidad"><br><br>

  <input type="submit" name="enviar" value="Guardar">
</form>

<?php
if (isset($_POST['enviar'])) {
    $DNI = $_POST['DNI'];
    $nombre = $_POST['nombre_docente'];
    $apellido = $_POST['apellido_docente'];
    $telefono = $_POST['telefono'];
    $fecha = $_POST['fecha_cont'];
    $especialidad = $_POST['especialidad'];

    $sql = "INSERT INTO docente (DNI, nombre_docente, apellido_docente, telefono, fecha_cont, especialidad)
            VALUES ('$DNI', '$nombre', '$apellido', '$telefono', '$fecha', '$especialidad')";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Docente registrado correctamente.";
    } else {
        echo "❌ Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_docente.html" class="boton">Regresar al menú</a>