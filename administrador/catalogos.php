<?php

include("../includes/funciones.php");

verificar_rol("administrador");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);

    $sql = "INSERT INTO catalogo_incidencias
            (nombre, descripcion)
            VALUES (?, ?)";

    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $consulta,
        "ss",
        $nombre,
        $descripcion
    );

    if (mysqli_stmt_execute($consulta)) {

        $mensaje = "Tipo de incidencia agregado.";

    } else {

        $mensaje = "Error al registrar.";

    }

}

encabezado("Catálogo de incidencias");

?>

<h3>Agregar tipo de incidencia</h3>

<form method="POST">

    <label>Nombre:</label>

    <input type="text"
    name="nombre"
    required>

    <label>Descripción:</label>

    <textarea name="descripcion"></textarea>

    <button type="submit">
        Guardar
    </button>

</form>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<hr>

<h3>Tipos registrados</h3>

<table>

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
    </tr>

    <?php

    $resultado = mysqli_query(
        $conexion,
        "SELECT * FROM catalogo_incidencias ORDER BY id"
    );

    while ($fila = mysqli_fetch_assoc($resultado)) {

    ?>

    <tr>

        <td><?php echo $fila["id"]; ?></td>

        <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>

        <td><?php echo htmlspecialchars($fila["descripcion"]); ?></td>

    </tr>

    <?php } ?>

</table>

<?php

pie();

?>