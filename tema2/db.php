<?php
$host = 'localhost';
$db   = 'tema2';
$user = 'root';
$pass = ''; // la WAMP parola e goala

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexiune esuata: " . $conn->connect_error);
}
?>
