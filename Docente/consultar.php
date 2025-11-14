<link rel="stylesheet" href="../operaciones.css">
<?php
include("../conexion.php");

$sql = "SELECT * FROM docente";
$resultado = mysqli_query($conexion, $sql);

echo "<h2>Lista de docentes</h2>";

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>DNI</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Teléfono</th>
            <th>Fecha de contratación</th>
            <th>Especialidad</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['DNI']}</td>
                <td>{$fila['nombre_docente']}</td>
                <td>{$fila['apellido_docente']}</td>
                <td>{$fila['telefono']}</td>
                <td>{$fila['fecha_cont']}</td>
                <td>{$fila['especialidad']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No hay docentes registrados.";
}

mysqli_close($conexion);
?>
<a href="menu_docente.html" class="boton">Regresar al menú</a>