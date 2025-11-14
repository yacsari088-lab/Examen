<link rel="stylesheet" href="../operaciones.css">
<?php
include("../conexion.php");


$sql = "SELECT 
            c.clave_calificacion,
            c.num_calificacion,
            c.num_control,
            
            -- Subconsulta para obtener el nombre del alumno
            (SELECT CONCAT(nombre_alumno, ' ', apellido_alumno)
             FROM alumno 
             WHERE alumno.num_control = c.num_control) AS nombre_alumno,
             
            -- Subconsulta para obtener el nombre del docente
            (SELECT CONCAT(nombre_docente, ' ', apellido_docente)
             FROM docente 
             WHERE docente.DNI = c.DNI) AS nombre_docente,
             
            -- Subconsulta para obtener la materia
            (SELECT nombre_materia 
             FROM materia 
             WHERE materia.clave_materia = c.clave_materia) AS nombre_materia
             
        FROM calificacion c";

$resultado = mysqli_query($conexion, $sql);

echo "<h2>Lista de Calificaciones</h2>";

if (mysqli_num_rows($resultado) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr>
            <th>Clave</th>
            <th>Calificación</th>
            <th>Alumno</th>
            <th>Materia</th>
            <th>Docente</th>
          </tr>";

    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['clave_calificacion']}</td>
                <td>{$fila['num_calificacion']}</td>
                <td>{$fila['nombre_alumno']}</td>
                <td>{$fila['nombre_materia']}</td>
                <td>{$fila['nombre_docente']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No hay calificaciones registradas.";
}

mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>