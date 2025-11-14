<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Registrar Materia</h2>

<form method="POST" action="">
  <label>Clave de materia:</label><br>
  <input type="number" name="clave_materia" required placeholder="3 digitos"><br><br>

  <label>Nombre de la materia:</label><br>
  <input type="text" name="nombre_materia" required placeholder="Nombre de la materia"><br><br>

  <label>Descripción:</label><br>
  <input type="text" name="descripcion" required placeholder="Descripción"><br><br>

  <label>Horas por semana:</label><br>
  <input type="number" name="horas" required placeholder="Horas"><br><br>

  <label>Créditos:</label><br>
  <input type="text" name="creditos" required placeholder="Créditos"><br><br>

  <input type="submit" name="enviar" value="Guardar">
</form>

<?php
if (isset($_POST['enviar'])) {
    $clave = $_POST['clave_materia'];
    $nombre = $_POST['nombre_materia'];
    $descripcion = $_POST['descripcion'];
    $horas = $_POST['horas'];
    $creditos = $_POST['creditos'];

    $sql = "INSERT INTO materia (clave_materia, nombre_materia, descripcion, horas, creditos)
            VALUES ('$clave', '$nombre', '$descripcion', '$horas', '$creditos')";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Materia registrada correctamente.";
    } else {
        echo "❌ Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_materia.html" class="boton">Regresar al menú</a>