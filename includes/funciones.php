<?php

session_start();

include_once __DIR__ . "/../config/conexion.php";

// Verificar sesión
function verificar_sesion() {

    if (!isset($_SESSION["id"])) {

        header("Location: ../index.php");
        exit();

    }

}

// Verificar rol
function verificar_rol($rol) {

    verificar_sesion();

    if ($_SESSION["rol"] != $rol) {

        echo "No tienes permiso para ingresar a esta página.";
        exit();

    }

}

// Mostrar encabezado
function encabezado($titulo) {

    echo '
    <!DOCTYPE html>
    <html lang="es">

    <head>

        <meta charset="UTF-8">
        <title>' . htmlspecialchars($titulo) . '</title>

        <link rel="stylesheet"
        href="../assets/css/estilos.css">

    </head>

    <body>

    <header>

        <h1>SIRILA</h1>

        <p>Sistema de Registro y Seguimiento
        de Incidencias</p>

    </header>

    <main class="contenedor">

        <h2>' . htmlspecialchars($titulo) . '</h2>

        <p>Usuario:
        ' . htmlspecialchars($_SESSION["nombre"]) . '
        </p>

        <a href="../logout.php">Cerrar sesión</a>

        <hr>

    ';

}

// Mostrar pie de página
function pie() {

    echo '

    </main>

    <footer>

        <p>SIRILA - Sistema de seguimiento escolar</p>

    </footer>

    </body>
    </html>

    ';

}

?>