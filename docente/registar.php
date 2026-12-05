<?php

include("../includes/funciones.php");

verificar_rol("docente");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $estudiante = intval($_POST["estudiante"]);
    $tipo = intval($_POST["tipo"]);
    $fecha = $_POST["fecha"];
    $lugar = trim($_POST["lugar"]);
    $descripcion = trim($_POST["descripcion"]);

    $docente = $_SESSION["id"];

    $sql = "INSERT INTO incidencias
            (estudiante_id, tipo_id, docente_id,
             fecha, lugar, descripcion)
            VALUES (?, ?, ?, ?, ?, ?)";

    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $consulta,
        "iiisss",
        $estudiante,
        $tipo,
        $docente,
        $fecha,
        $lugar,
        $descripcion
    );

    if (mysqli_stmt_execute($consulta)) {

        $mensaje = "Incidencia registrada correctamente.";

    } else {

        $mensaje = "Error al registrar la incidencia.";

    }

}

encabezado("Registrar incidencia");

?>

<form method="POST">

    <label>Estudiante:</label>

    <select name="estudiante" required>

        <option value="">Seleccionar estudiante</option>

        <?php

        $resultado = mysqli_query(
            $conexion,
            "SELECT * FROM estudiantes
             WHERE activo = 1
             ORDER BY apellidos"
        );

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <option value="<?php echo $fila["id"]; ?>">

            <?php
            echo htmlspecialchars(
                $fila["matricula"] . " - " .
                $fila["nombre"] . " " .
                $fila["apellidos"] . " (" .
                $fila["grupo"] . ")"
            );
            ?>

        </option>

        <?php } ?>

    </select>

    <label>Tipo de incidencia:</label>

    <select name="tipo" required>

        <option value="">Seleccionar tipo</option>

        <?php

        $resultado = mysqli_query(
            $conexion,
            "SELECT * FROM catalogo_incidencias"
        );

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <option value="<?php echo $fila["id"]; ?>">

            <?php echo htmlspecialchars($fila["nombre"]); ?>

        </option>

        <?php } ?>

    </select>

    <label>Fecha:</label>

    <input type="date"
    name="fecha"
    required>

    <label>Lugar:</label>

    <input type="text"
    name="lugar"
    required>

    <label>Descripción de la incidencia:</label>

    <textarea name="descripcion"
    required></textarea>

    <button type="submit">
        Guardar incidencia
    </button>

</form>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<?php

pie();

?>