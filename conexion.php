<?php
$host = "localhost";
$user = "dev_user";
$pass = "2005";
$db = "tonydiecisiete";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
