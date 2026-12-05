<?php

include("../includes/funciones.php");

verificar_rol("docente");

encabezado("Mis incidencias registradas");

?>

<table>

    <tr>
        <th>Fecha</th>
        <th>Estudiante</th>
        <th>Grupo</th>
        <th>Tipo</th>
        <th>Descripción</th>
        <th>Estado</th>
    </tr>

    <?php

    $docente = $_SESSION["id"];

    $sql = "SELECT
            i.fecha,
            e.nombre,
            e.apellidos,
            e.grupo,
            c.nombre AS tipo,
            i.descripcion,
            i.estado

            FROM incidencias i

            INNER JOIN estudiantes e
            ON i.estudiante_id = e.id

            INNER JOIN catalogo_incidencias c
            ON i.tipo_id = c.id

            WHERE i.docente_id = ?

            ORDER BY i.fecha DESC";

    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $consulta,
        "i",
        $docente
    );

    mysqli_stmt_execute($consulta);

    $resultado = mysqli_stmt_get_result($consulta);

    while ($fila = mysqli_fetch_assoc($resultado)) {

    ?>

    <tr>

        <td><?php echo htmlspecialchars($fila["fecha"]); ?></td>

        <td>
            <?php
            echo htmlspecialchars(
                $fila["nombre"] . " " . $fila["apellidos"]
            );
            ?>
        </td>

        <td><?php echo htmlspecialchars($fila["grupo"]); ?></td>

        <td><?php echo htmlspecialchars($fila["tipo"]); ?></td>

        <td><?php echo htmlspecialchars($fila["descripcion"]); ?></td>

        <td><?php echo htmlspecialchars($fila["estado"]); ?></td>

    </tr>

    <?php } ?>

</table>

<?php

pie();

?>