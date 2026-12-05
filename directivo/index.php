<?php

include("../includes/funciones.php");

verificar_rol("directivo");

encabezado("Panel directivo");

?>

<div class="tarjeta">

    <h3>Reportes generales</h3>

    <p>Consultar estadísticas de las incidencias registradas.</p>

    <a href="reportes.php">
        Consultar reportes
    </a>

</div>

<?php

pie();

?>