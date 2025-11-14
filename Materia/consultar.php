<link rel="stylesheet" href="../operaciones.css">
<?php
include("../conexion.php");

$sql = "SELECT * FROM materia";
$resultado = mysqli_query($conexion, $sql);

echo "<h2>Lista de materias</h2>";

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>Clave</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Horas</th>
            <th>Créditos</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['clave_materia']}</td>
                <td>{$fila['nombre_materia']}</td>
                <td>{$fila['descripcion']}</td>
                <td>{$fila['horas']}</td>
                <td>{$fila['creditos']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No hay materias registradas.";
}

mysqli_close($conexion);
?>
<a href="menu_materia.html" class="boton">Regresar al menú</a>