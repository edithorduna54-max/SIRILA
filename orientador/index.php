<?php

include("../includes/funciones.php");

verificar_rol("orientador");

encabezado("Panel del orientador");

?>

<div class="tarjeta">

    <h3>Consultar incidencias</h3>

    <p>Revisar las situaciones registradas por los docentes.</p>

    <a href="incidencias.php">
        Consultar incidencias
    </a>

</div>

<div class="tarjeta">

    <h3>Registrar seguimiento</h3>

    <p>Documentar las acciones realizadas para atender los casos.</p>

    <a href="seguimiento.php">
        Dar seguimiento
    </a>

</div>

<?php

pie();

?>