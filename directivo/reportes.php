<?php

include("../includes/funciones.php");

verificar_rol("directivo");

encabezado("Reportes generales");

?>

<h3>Resumen de incidencias</h3>

<?php

// Total de incidencias

$sql = "SELECT COUNT(*) AS total
FROM incidencias";

$resultado = mysqli_query($conexion, $sql);

$total = mysqli_fetch_assoc($resultado);

// Incidencias pendientes

$sql = "SELECT COUNT(*) AS total
FROM incidencias
WHERE estado = 'Pendiente'";

$resultado = mysqli_query($conexion, $sql);

$pendientes = mysqli_fetch_assoc($resultado);

// Incidencias en seguimiento

$sql = "SELECT COUNT(*) AS total
FROM incidencias
WHERE estado = 'En seguimiento'";

$resultado = mysqli_query($conexion, $sql);

$seguimiento = mysqli_fetch_assoc($resultado);

// Incidencias cerradas

$sql = "SELECT COUNT(*) AS total
FROM incidencias
WHERE estado = 'Cerrada'";

$resultado = mysqli_query($conexion, $sql);

$cerradas = mysqli_fetch_assoc($resultado);

?>

<div class="tarjeta">

    <h3>Total de incidencias</h3>

    <h2>
        <?php echo $total["total"]; ?>
    </h2>

</div>

<div class="tarjeta">

    <h3>Pendientes</h3>

    <h2>
        <?php echo $pendientes["total"]; ?>
    </h2>

</div>

<div class="tarjeta">

    <h3>En seguimiento</h3>

    <h2>
        <?php echo $seguimiento["total"]; ?>
    </h2>

</div>

<div class="tarjeta">

    <h3>Cerradas</h3>

    <h2>
        <?php echo $cerradas["total"]; ?>
    </h2>

</div>

<hr>

<h3>Incidencias por tipo</h3>

<table>

    <tr>
        <th>Tipo de incidencia</th>
        <th>Cantidad</th>
    </tr>

    <?php

    $sql = "SELECT
        c.nombre,
        COUNT(i.id) AS cantidad

        FROM catalogo_incidencias c

        LEFT JOIN incidencias i
        ON c.id = i.tipo_id

        GROUP BY c.id, c.nombre";

    $resultado = mysqli_query($conexion, $sql);

    while ($fila = mysqli_fetch_assoc($resultado)) {

    ?>

    <tr>

        <td>
            <?php echo htmlspecialchars($fila["nombre"]); ?>
        </td>

        <td>
            <?php echo $fila["cantidad"]; ?>
        </td>

    </tr>

    <?php } ?>

</table>

<?php

pie();

?>