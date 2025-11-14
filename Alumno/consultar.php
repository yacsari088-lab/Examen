<link rel="stylesheet" href="../operaciones.css">
<?php
include("../conexion.php");

$sql = "SELECT * FROM alumno";
$resultado = mysqli_query($conexion, $sql);

echo "<h2>Lista de alumnos</h2>";

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>Número de control</th>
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
                <td>{$fila['num_control']}</td>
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
    echo "No hay alumnos registrados.";
}

mysqli_close($conexion);
?>
<a href="menu_alumno.html" class="boton">Regresar al menú</a>