<link rel="stylesheet" href="../operaciones.css">
<?php
include("../conexion.php");

$sql = "SELECT * FROM docente_materia";
$resultado = mysqli_query($conexion, $sql);

echo "<h2>Asignaciones Docente-Materia</h2>";

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>DNI Docente</th>
            <th>Clave Materia</th>
            <th>Fecha de Asignación</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['DNI']}</td>
                <td>{$fila['clave_materia']}</td>
                <td>{$fila['fecha_asignacion']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No hay asignaciones registradas.";
}

mysqli_close($conexion);
?>
<a href="menu_docente_materia.html" class="boton">Regresar al menú</a>