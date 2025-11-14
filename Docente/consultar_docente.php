<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Consultar calificaciones de un alumno</h2>

<form method="POST" action="">
  <label>Ingresa el DNI del docente:</label><br>
  <input type="number" name="DNI" required ><br><br>
  <input type="submit" name="buscar" value="Buscar">
</form>

<?php
if (isset($_POST['buscar'])) {
    $DNI = $_POST['DNI'];
    $sql = "SELECT * FROM docente WHERE DNI='$DNI'";
    $resultado = mysqli_query($conexion, $sql);

    echo "<h3>Resultados para el docente con el DNI: $DNI</h3>";

    if (mysqli_num_rows($resultado) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Fecha contratación</th>
                <th>Especialidad</th>
              </tr>";

        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>{$fila['nombre_docente']}</td>
                    <td>{$fila['apellido_docente']}</td>
                    <td>{$fila['telefono']}</td>
                    <td>{$fila['fecha_cont']}</td>
                    <td>{$fila['especialidad']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No hay calificaciones registradas para ese número de control.";
    }
}
mysqli_close($conexion);
?>
<a href="menu_docente.html" class="boton">Regresar al menú</a>