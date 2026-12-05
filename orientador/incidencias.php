<?php

include("../includes/funciones.php");

verificar_rol("orientador");

encabezado("Incidencias registradas");

?>

<table>

    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Estudiante</th>
        <th>Grupo</th>
        <th>Tipo</th>
        <th>Docente</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>

    <?php

    $sql = "SELECT
            i.id,
            i.fecha,
            e.nombre AS estudiante,
            e.apellidos,
            e.grupo,
            c.nombre AS tipo,
            u.nombre AS docente,
            i.estado

            FROM incidencias i

            INNER JOIN estudiantes e
            ON i.estudiante_id = e.id

            INNER JOIN catalogo_incidencias c
            ON i.tipo_id = c.id

            INNER JOIN usuarios u
            ON i.docente_id = u.id

            ORDER BY i.fecha DESC";

    $resultado = mysqli_query($conexion, $sql);

    while ($fila = mysqli_fetch_assoc($resultado)) {

    ?>

    <tr>

        <td><?php echo $fila["id"]; ?></td>

        <td><?php echo htmlspecialchars($fila["fecha"]); ?></td>

        <td>
            <?php
            echo htmlspecialchars(
                $fila["estudiante"] . " " . $fila["apellidos"]
            );
            ?>
        </td>

        <td><?php echo htmlspecialchars($fila["grupo"]); ?></td>

        <td><?php echo htmlspecialchars($fila["tipo"]); ?></td>

        <td><?php echo htmlspecialchars($fila["docente"]); ?></td>

        <td><?php echo htmlspecialchars($fila["estado"]); ?></td>

        <td>

            <a href="seguimiento.php?id=<?php echo $fila["id"]; ?>">
                Dar seguimiento
            </a>

        </td>

    </tr>

    <?php } ?>

</table>

<?php

pie();

?>