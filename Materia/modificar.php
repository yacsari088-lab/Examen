<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Modificar datos de Materia</h2>

<form method="POST" action="">
  <label>Clave de materia (existente):</label><br>
  <input type="number" name="clave_materia" required placeholder="3 digitos"><br><br>

  <label>Nuevo nombre:</label><br>
  <input type="text" name="nombre_materia" required placeholder="Nombre"><br><br>

  <label>Nueva descripción:</label><br>
  <input type="text" name="descripcion" required placeholder="Descripción"><br><br>

  <label>Nuevas horas:</label><br>
  <input type="number" name="horas" required placeholder="Horas"><br><br>

  <label>Nuevos créditos:</label><br>
  <input type="text" name="creditos" required placeholder="Créditos"><br><br>

  <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $clave = $_POST['clave_materia'];
    $nombre = $_POST['nombre_materia'];
    $descripcion = $_POST['descripcion'];
    $horas = $_POST['horas'];
    $creditos = $_POST['creditos'];

    $sql = "UPDATE materia 
            SET nombre_materia='$nombre',
                descripcion='$descripcion',
                horas='$horas',
                creditos='$creditos'
            WHERE clave_materia='$clave'";

    if (mysqli_query($conexion, $sql)) {
        echo "✅ Datos actualizados correctamente.";
    } else {
        echo "❌ Error al actualizar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>
<a href="menu_materia.html" class="boton">Regresar al menú</a>