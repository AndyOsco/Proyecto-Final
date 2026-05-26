<?php
include("conexion.php");

$error = "";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = $_POST['nombre'];
    $usuario  = $_POST['usuario'];
    $correo   = $_POST['correo'];
    $password = $_POST['password'];

    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Verificar si existe correo o usuario
    $verificar = $conn->query("
        SELECT * FROM usuarios
        WHERE correo='$correo' OR usuario='$usuario'
    ");

    if ($verificar->num_rows > 0) {
        $error = "Ese correo o usuario ya existe";
    } else {

        $sql = "INSERT INTO usuarios
                (nombre, correo, usuario, password)
                VALUES
                ('$nombre','$correo','$usuario','$passwordHash')";

        if ($conn->query($sql)) {
            $mensaje = "Usuario registrado correctamente";
        } else {
            $error = "Error al registrar usuario";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-box">
    <h2>Registrarse</h2>

    <?php
    if($error != ""){
        echo "<p style='color:red;'>$error</p>";
    }

    if($mensaje != ""){
        echo "<p style='color:green;'>$mensaje</p>";
    }
    ?>

    <form method="POST">

        <input type="text"
               name="nombre"
               placeholder="Nombre completo"
               required>

        <input type="text"
               name="usuario"
               placeholder="Usuario"
               required>

        <input type="email"
               name="correo"
               placeholder="Correo"
               required>

        <input type="password"
               name="password"
               placeholder="Contraseña"
               required>

        <button type="submit">Registrarse</button>

    </form>

    <a href="login.php">Ya tengo cuenta</a>

</div>

</body>
</html>
