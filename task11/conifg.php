<?php
$host = "localhost";
$dbname = "foodie_resto";
$username = "root";
$password = "";


try {
    $foodie_resto = new PDO("mysql:host=$host;dbname=$dbname",
    $username, $password);
    $foodie_resto->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed". $e->getMessage());
}

?>