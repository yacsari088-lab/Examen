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

    // Consulta principal con SUBCONSULTAS (sin JOIN)
    $sql = "SELECT 
                c.clave_calificacion,
                c.num_calificacion,

                -- Nombre de la materia
                (SELECT nombre_materia 
                 FROM materia 
                 WHERE materia.clave_materia = c.clave_materia)
                 AS nombre_materia,

                -- Nombre del docente
                (SELECT CONCAT(nombre_docente, ' ', apellido_docente)
                 FROM docente 
                 WHERE docente.DNI = c.DNI)
                 AS nombre_docente

            FROM calificacion c
            WHERE c.num_control = '$num_control'";

    $resultado = mysqli_query($conexion, $sql);

    echo "<h3>Resultados para el alumno con número de control: $num_control</h3>";

    if (mysqli_num_rows($resultado) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Clave calificación</th>
                <th>Calificación</th>
                <th>Materia</th>
                <th>Docente</th>
              </tr>";

        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>{$fila['clave_calificacion']}</td>
                    <td>{$fila['num_calificacion']}</td>
                    <td>{$fila['nombre_materia']}</td>
                    <td>{$fila['nombre_docente']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "❌ No hay calificaciones registradas para ese número de control.";
    }
}

mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>
