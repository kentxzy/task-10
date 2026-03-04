<?php
require'config.php';

if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];

    //delete the user
    $stmt = $PDO->prepare('DELETE FROM users WHERE user_id = ?');
    $stm->execute([$user_id]);
}
?>
