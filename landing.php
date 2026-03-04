<?php

require 'insert.php';

require 'update.php';

require 'delete.php';

require 'select.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Simple PDO CRUD</title>
    <style>
        body { font-family: sans-serif; margin: 40px; line-height: 1.6; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #eee; }
        .form-container { background: #fff; padding: 20px; border: 1px solid #ddd; display: inline-block; }
        button { cursor: pointer; padding: 5px 15px; }
    </style>
</head>
<body>

    <h2>Simple PDO CRUD</h2>

    <?php 
  // DISPLAY THE DELETE MESSAGE IF IT EXISTS
  if(isset($_GET['msg'])): ?>
       <div class="success-msg">
           <?php echo $_GET['msg']; ?>
       </div>
  <?php endif; ?>

    <?php
    $editUser = null;

    if (isset($_GET['edit'])) {
        $users_id = $_GET['edit'];
        $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
        $stmt->execute([$users_id]);
        $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    ?>

    <div class="form-container">
        <h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>

        <form method="POST">

            <?php if (!empty($editUser)): ?>
                <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
            <?php endif; ?>

            <label>Name:</label><br>
            <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required>
            
            <br><br>

            <label>Email:</label><br>
            <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required>

            <br><br>

            <label>Product:</label><br>
            <input type="text" name="product" placeholder="Product Name" required>

            <br><br>

            <label>Amount:</label><br>
            <input type="number" step="0.01" name="amount" placeholder="0.00" required>

            <br><br>

            <?php if (!empty($editUser)): ?>
                <button type="submit" name="update" style="background: #ffc107;">Update Record</button>
                <a href="landing.php" style="margin-left:10px; color: #666;">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add" style="background: #28a745; color: white; border:none; padding: 10px;">Add New User</button>
            <?php endif; ?>

        </form>
    </div>

    <br><br>
    <hr>

    <h3>User List</h3>

    <table>
        <thead>
            <tr>
                <th>users_id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['users_id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td>
                    <a href="?edit=<?= $user['users_id'] ?>" style="color: blue;">Edit</a> 
                    | 
                    <a href="?delete=<?= $user['users_id'] ?>" style="color: red;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>