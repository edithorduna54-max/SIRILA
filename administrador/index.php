<?php

include("../includes/funciones.php");

verificar_rol("administrador");

encabezado("Panel del administrador");

?>


<div class="login">
    <h1>SIRILA</h1>
    <img src="logo.jpeg" alt="Logo SIRILA" class="logo-sirila">
    <h2>Inicio de sesion</h2>
    
   







<div class="tarjeta">

    <h3>Administración de usuarios</h3>

    <p>Crear y consultar las cuentas del sistema.</p>

    <a href="usuarios.php">
        Administrar usuarios
    </a>

</div>

<div class="tarjeta">

    <h3>Catálogo de incidencias</h3>

    <p>Administrar los tipos de incidencias.</p>

    <a href="catalogos.php">
        Administrar catálogo
    </a>

</div>

<?php

pie();

?>