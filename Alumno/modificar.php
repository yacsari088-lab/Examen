<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Modificar datos de alumno</h2>
<form method="POST" action="">
  <label>Número de control (existente):</label><br>
  <input type="number" name="num_control" required placeholder="Número de control"><br><br>

  <label>Nuevo nombre:</label><br>
  <input type="text" name="nombre_alumno" required placeholder="Nombre"><br><br>

  <label>Nuevo apellido:</label><br>
  <input type="text" name="apellido_alumno" required placeholder="Primer apellido"><br><br>

  <label>Nueva fecha:</label><br>
  <input type="date" name="fecha"><br><br>

  <label>Nueva dirección:</label><br>
  <input type="text" name="direcion" required placeholder="Dirección"><br><br>

  <label>Nuevo teléfono:</label><br>
  <input type="text" name="telefono" required placeholder="7291073119"><br><br>

  <label>Nuevo email:</label><br>
  <input type="email" name="email" required placeholder="Email"><br><br>

  <label>Nuevo sexo:</label><br>
  <input type="text" name="sexo" required placeholder="H o M"><br><br>

  <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $num_control = $_POST['num_control'];
    $nombre = $_POST['nombre_alumno'];
    $apellido = $_POST['apellido_alumno'];
    $fecha = $_POST['fecha'];
    $direcion = $_POST['direcion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $sexo = $_POST['sexo'];

    $sql = "UPDATE alumno 
            SET nombre_alumno='$nombre',
                apellido_alumno='$apellido',
                fecha='$fecha',
                direcion='$direcion',
                telefono='$telefono',
                email='$email',
                sexo='$sexo'
            WHERE num_control='$num_control'";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Datos actualizados correctamente.";
    } else {
        echo "❌ Error al actualizar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_alumno.html" class="boton">Regresar al menú</a>