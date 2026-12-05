<?php
$databaseUrl = getenv("DATABASE_URL");
if ($databaseUrl) {
// CONEXIÓN EN INTERNET
$datos = parse_url($databaseUrl);
$servidor = $datos["host"];
$usuario = rawurldecode($datos["user"]);
$contrasena = rawurldecode($datos["pass"]);
$base_datos = ltrim($datos["path"], "/");
$puerto = $datos["port"] ?? 3306;
$conexion = mysqli_init();
if (!mysqli_real_connect(
$conexion,
$servidor,
$usuario,
$contrasena,
$base_datos,
$puerto
)) {
die("Error de conexión con MySQL.");
}
} else {
// CONEXIÓN EN XAMPP
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "sirila";
$conexion = mysqli_connect(
$servidor,
$usuario,
$contrasena,
$base_datos
);
if (!$conexion) {
die("Error de conexión local.");
}
}
?>
mysqli_set_charset($conexion, "utf8mb4");