<?php

include("../includes/funciones.php");

verificar_rol("orientador");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $incidencia = intval($_POST["incidencia"]);
    $fecha = $_POST["fecha"];
    $accion = trim($_POST["accion"]);
    $observaciones = trim($_POST["observaciones"]);
    $estado = $_POST["estado"];

    $estados_validos = [
        "Pendiente",
        "En seguimiento",
        "Cerrada"
    ];

    if (!in_array($estado, $estados_validos)) {

        $mensaje = "Estado no válido.";

    } else {

        mysqli_begin_transaction($conexion);

        try {

            // Registrar seguimiento
            $sql = "INSERT INTO seguimientos
                    (incidencia_id, orientador_id,
                     fecha, accion, observaciones)
                    VALUES (?, ?, ?, ?, ?)";

            $consulta = mysqli_prepare($conexion, $sql);

            $orientador = $_SESSION["id"];

            mysqli_stmt_bind_param(
                $consulta,
                "iisss",
                $incidencia,
                $orientador,
                $fecha,
                $accion,
                $observaciones
            );

            if (!mysqli_stmt_execute($consulta)) {

                throw new Exception("Error al registrar seguimiento.");

            }

            // Actualizar estado de la incidencia
            $sql2 = "UPDATE incidencias
                     SET estado = ?
                     WHERE id = ?";

            $consulta2 = mysqli_prepare($conexion, $sql2);

            mysqli_stmt_bind_param(
                $consulta2,
                "si",
                $estado,
                $incidencia
            );

            if (!mysqli_stmt_execute($consulta2)) {

                throw new Exception("Error al actualizar el estado.");

            }

            // Confirmar operaciones
            mysqli_commit($conexion);

            $mensaje = "Seguimiento registrado correctamente.";

        } catch (Exception $e) {

            // Deshacer operaciones
            mysqli_rollback($conexion);

            $mensaje = "No fue posible guardar el seguimiento.";

        }

    }

}

encabezado("Registrar seguimiento");

?>

<form method="POST">

    <label>Seleccionar incidencia:</label>

    <select name="incidencia" required>

        <option value="">Seleccionar</option>

        <?php

        $resultado = mysqli_query(
            $conexion,
            "SELECT i.id, e.nombre, e.apellidos, i.fecha
             FROM incidencias i
             INNER JOIN estudiantes e
             ON i.estudiante_id = e.id
             ORDER BY i.id DESC"
        );

        while ($fila = mysqli_fetch_assoc($resultado)) {

        ?>

        <option value="<?php echo $fila["id"]; ?>">

            <?php

            echo htmlspecialchars(
                "Incidencia #" . $fila["id"] .
                " - " . $fila["nombre"] .
                " " . $fila["apellidos"] .
                " - " . $fila["fecha"]
            );

            ?>

        </option>

        <?php } ?>

    </select>

    <label>Fecha del seguimiento:</label>

    <input type="date"
    name="fecha"
    required>

    <label>Acción realizada:</label>

    <textarea name="accion"
    required></textarea>

    <label>Observaciones:</label>

    <textarea name="observaciones"></textarea>

    <label>Estado de la incidencia:</label>

    <select name="estado" required>

        <option value="Pendiente">
            Pendiente
        </option>

        <option value="En seguimiento">
            En seguimiento
        </option>

        <option value="Cerrada">
            Cerrada
        </option>

    </select>

    <button type="submit">
        Guardar seguimiento
    </button>

</form>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<?php

pie();

?>