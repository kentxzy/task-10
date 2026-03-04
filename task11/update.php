<?php
require 'conifg.php';

if (isset($_POST['update'])) {
    $user_id = $_POST['users_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Update the user
    $stmt = $pdo->prepare("UPDATE users SET name = ?,
    email = ? WHERE users = ?");
    $stmt->execute([$name, $email, $user_id]);

}
?>