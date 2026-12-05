<?php
session_start();
include("config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios
            WHERE usuario = ?
            AND activo = 1";

    $consulta = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($consulta, "s", $usuario);
    mysqli_stmt_execute($consulta);

    $resultado = mysqli_stmt_get_result($consulta);

    if ($fila = mysqli_fetch_assoc($resultado)) {

        if (password_verify($password, $fila["password"])) {

            session_regenerate_id(true);

            $_SESSION["id"] = $fila["id"];
            $_SESSION["nombre"] = $fila["nombre"];
            $_SESSION["rol"] = $fila["rol"];

            if ($fila["rol"] == "administrador") {
                header("Location: administrador/index.php");
            } elseif ($fila["rol"] == "docente") {
                header("Location: docente/index.php");
            } elseif ($fila["rol"] == "orientador") {
                header("Location: orientador/index.php");
            } elseif ($fila["rol"] == "directivo") {
                header("Location: directivo/index.php");
            }

            exit();

        } else {
            $mensaje = "Contraseña incorrecta.";
        }

    } else {
        $mensaje = "El usuario no existe o está inactivo.";
    }
}
?>
<div class="login">
    <h1>SIRILA</h1>
    <img src="logo.jpeg" alt="Logo SIRILA" class="logo-sirila">
    <h2>Inicio de sesion</h2>
    
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso SIRILA</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

<div class="login">

    <h1>SIRILA</h1>
    <h2>Inicio de sesión</h2>

    <form method="POST">

        <label>Usuario:</label>
        <input type="text" name="usuario" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Ingresar</button>

    </form>

    <p class="error">
        <?php echo htmlspecialchars($mensaje); ?>
    </p>

</div>

</body>
</html>