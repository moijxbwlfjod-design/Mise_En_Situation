<?php

$host = 'localhost';
$username = 'root';
$password = 'moha_med2007';
$database = 'shop_db';
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}


