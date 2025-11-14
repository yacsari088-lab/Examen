<link rel="stylesheet" href="../operaciones.css">
<?php include("../conexion.php"); ?>

<h2>Consultar promedio general por alumno</h2>

<form method="POST" action="">
  <label>Ingresa el número de control del alumno:</label><br>
  <input type="number" name="num_control" required><br><br>
  <input type="submit" name="promedio" value="Calcular promedio">
</form>

<?php
if (isset($_POST['promedio'])) {
    $num_control = $_POST['num_control'];

    $sql = "SELECT AVG(num_calificacion) AS promedio FROM calificacion WHERE num_control='$num_control'";
    $resultado = mysqli_query($conexion, $sql);
    $fila = mysqli_fetch_assoc($resultado);

    if ($fila && $fila['promedio'] !== NULL) {
        echo "<h3>El promedio general del alumno ($num_control) es: " . round($fila['promedio'], 2) . "</h3>";
    } else {
        echo "❌ No se encontraron calificaciones para ese alumno.";
    }
}
mysqli_close($conexion);
?>
<a href="menu_calificacion.html" class="boton">Regresar al menú</a>