<?php

include("../includes/funciones.php");

verificar_rol("docente");

encabezado("Panel del docente");

?>

<div class="tarjeta">

    <h3>Registrar incidencia</h3>

    <p>Registrar una situación relacionada con un estudiante.</p>

    <a href="registrar.php">
        Registrar incidencia
    </a>

</div>

<div class="tarjeta">

    <h3>Consultar incidencias</h3>

    <p>Consultar los registros realizados por el docente.</p>

    <a href="consultar.php">
        Consultar incidencias
    </a>

</div>

<?php

pie();

?> 