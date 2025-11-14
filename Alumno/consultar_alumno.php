<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Consultar calificaciones de un alumno</h2>

<form method="POST" action="">
  <label>Ingresa el número de control del alumno:</label><br>
  <input type="number" name="num_control" required><br><br>
  <input type="submit" name="buscar" value="Buscar">
</form>

<?php
if (isset($_POST['buscar'])) {
    $num_control = $_POST['num_control'];
    $sql = "SELECT * FROM alumno WHERE num_control='$num_control'";
    $resultado = mysqli_query($conexion, $sql);

    echo "<h3>Resultados para el alumno con número de control: $num_control</h3>";

    if (mysqli_num_rows($resultado) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Sexo</th>
              </tr>";

        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>{$fila['nombre_alumno']}</td>
                    <td>{$fila['apellido_alumno']}</td>
                    <td>{$fila['fecha']}</td>
                    <td>{$fila['direcion']}</td>
                    <td>{$fila['telefono']}</td>
                    <td>{$fila['email']}</td>
                    <td>{$fila['sexo']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No hay calificaciones registradas para ese número de control.";
    }
}
mysqli_close($conexion);
?>
<a href="menu_alumno.html" class="boton">Regresar al menú</a>