<?php

require 'config.php';

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $amount = $_POST['amount'];


    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email)
        VALUES (?, ?)");
        $stmt->execute([$name, $email]);

        // get the last inserted id 
        $user_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, product, amount)
        VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $product, $amount]);

        echo "User and order added succesfully";

    }
}
?>