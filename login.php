<?php
include("conexion.php");

session_start();

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";

    $resultado = $conn->query($sql);

    if($resultado->num_rows > 0){

        $fila = $resultado->fetch_assoc();

        if(password_verify($password, $fila['password'])){

            $_SESSION['id'] = $fila['id'];
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['correo'] = $fila['correo'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Contraseña incorrecta";
        }

    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-box">
    <h2>Panel Admin Andres</h2>

    <?php
    if($error != ""){
        echo "<p style='color:red;'>$error</p>";
    }
    ?>

    <form method="POST">

        <input
            type="email"
            name="correo"
            placeholder="Correo"
            required>

        <input
            type="password"
            name="password"
            placeholder="Contraseña"
            required>

        <button type="submit">Entrar</button>

    </form>

    <br><br>

    <a href="registro.php">
        ¿No tienes cuenta? Regístrate
    </a>

</div>

</body>
</html>
