<?php

include("../includes/funciones.php");

verificar_rol("administrador");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];
    $rol = $_POST["rol"];

    $roles_validos = [
        "administrador",
        "docente",
        "orientador",
        "directivo"
    ];

    if (
        strlen($password) < 8 ||
        !in_array($rol, $roles_validos)
    ){

        $mensaje = "Verifica la contraseña y el rol.";

    } else {

        $password_hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO usuarios
                (nombre, usuario, password, rol)
                VALUES (?, ?, ?, ?)";

        $consulta = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $consulta,
            "ssss",
            $nombre,
            $usuario,
            $password_hash,
            $rol
        );

        if (mysqli_stmt_execute($consulta)) {

            $mensaje = "Usuario registrado correctamente.";

        } else {

            $mensaje = "No se pudo registrar. Verifica que el usuario no exista.";

        }

    }

}

encabezado("Administración de usuarios");

?>

<h3>Registrar nuevo usuario</h3>

<form method="POST">

    <label>Nombre completo:</label>

    <input type="text"
    name="nombre"
    required>

    <label>Nombre de usuario:</label>

    <input type="text"
    name="usuario"
    required>

    <label>Contraseña (mínimo 8 caracteres):</label>

    <input type="password"
    name="password"
    minlength="8"
    required>

    <label>Rol:</label>

    <select name="rol" required>

        <option value="docente">Docente</option>

        <option value="orientador">Orientador</option>

        <option value="directivo">Directivo</option>

        <option value="administrador">Administrador</option>

    </select>

    <button type="submit">
        Registrar usuario
    </button>

</form>

<p><?php echo htmlspecialchars($mensaje); ?></p>

<hr>

<h3>Usuarios registrados</h3>

<table>

    <tr>
        <th>Nombre</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Estado</th>
    </tr>

    <?php

    $sql = "SELECT nombre, usuario, rol, activo
            FROM usuarios
            ORDER BY nombre";

    $resultado = mysqli_query($conexion, $sql);

    while ($fila = mysqli_fetch_assoc($resultado)) {

    ?>

    <tr>

        <td>
            <?php echo htmlspecialchars($fila["nombre"]); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($fila["usuario"]); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($fila["rol"]); ?>
        </td>

        <td>
            <?php
            echo $fila["activo"] == 1 ? "Activo" : "Inactivo";
            ?>
        </td>

    </tr>

    <?php } ?>

</table>

<?php

pie();

?>