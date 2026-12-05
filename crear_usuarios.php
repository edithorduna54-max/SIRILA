<?php

include("config/conexion.php");

$usuarios = [

    [
        "Administrador",
        "admin",
        "Admin123!",
        "administrador"
    ],

    [
        "Docente de prueba",
        "docente",
        "Docente123!",
        "docente"
    ],

    [
        "Orientador de prueba",
        "orientador",
        "Orienta123!",
        "orientador"
    ],

    [
        "Directivo de prueba",
        "directivo",
        "Directivo123!",
        "directivo"
    ]

];

foreach ($usuarios as $u) {

    $nombre = $u[0];
    $usuario = $u[1];

    $password = password_hash(
        $u[2],
        PASSWORD_DEFAULT
    );

    $rol = $u[3];

    $sql = "INSERT INTO usuarios
            (nombre, usuario, password, rol)
            VALUES (?, ?, ?, ?)";

    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $consulta,
        "ssss",
        $nombre,
        $usuario,
        $password,
        $rol
    );

    mysqli_stmt_execute($consulta);

}

echo "Usuarios creados correctamente.";

?>