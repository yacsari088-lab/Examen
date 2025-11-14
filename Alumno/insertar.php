<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Registrar Alumno</h2>

<form method="POST" action="">
  <label>Número de control:</label><br>
  <input type="number" name="num_control" required placeholder="Número de control"><br><br>

  <label>Nombre:</label><br>
  <input type="text" name="nombre_alumno" required placeholder="Nombre"><br><br>

  <label>Apellido:</label><br>
  <input type="text" name="apellido_alumno" required placeholder="Primer Apellido"><br><br>

  <label>Fecha de nacimiento:</label><br>
  <input type="date" name="fecha"><br><br>

  <label>Dirección:</label><br>
  <input type="text" name="direcion" required placeholder="Dirección"><br><br>

  <label>Teléfono:</label><br>
  <input type="text" name="telefono" required placeholder="7291073119"><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" required placeholder="Email"><br><br>

  <label>Sexo:</label><br>
  <input type="text" name="sexo" required placeholder="H o M"><br><br>

  <input type="submit" name="enviar" value="Guardar">
</form>

<?php
if (isset($_POST['enviar'])) {
    $num_control = $_POST['num_control'];
    $nombre = $_POST['nombre_alumno'];
    $apellido = $_POST['apellido_alumno'];
    $fecha = $_POST['fecha'];
    $direcion = $_POST['direcion'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $sexo = $_POST['sexo'];

    $sql = "INSERT INTO alumno (num_control, nombre_alumno, apellido_alumno, fecha, direcion, telefono, email, sexo)
            VALUES ('$num_control','$nombre','$apellido','$fecha','$direcion','$telefono','$email','$sexo')";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Alumno registrado correctamente.";
    } else {
        echo "❌ Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_alumno.html" class="boton">Regresar al menú</a>