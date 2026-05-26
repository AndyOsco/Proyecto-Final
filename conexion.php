<?php
$host = "localhost";
$user = "dev_user";
$pass = "1234";
$db = "Tony17";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
