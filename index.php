<?php
session_start();   // ✅ Must be first line
require 'db.php';

// Create
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "INSERT INTO users (name, email, description) VALUES ('$name', '$email', '$description')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "User added successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: index.php");
    exit();
}

// Read
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD App using PHP and MySQL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">

    <!-- Left Content -->
    <div class="left-panel">
        <div class="container">
            <div class="logo">
                <img src="../crud_app/static/img/app.png" alt="App Logo">
                <h2> Users Management</h2>
            </div>

            <!-- ✅ Flash Messages INSIDE container -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert success">
                    <?= $_SESSION['message']; ?>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert error">
                    <?= $_SESSION['error']; ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Add User Form -->
            <div class="form-container">
                <form method="POST">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" placeholder="Enter Name" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Enter Email" required>

                    <label for="description">Description / Task:</label>
                    <textarea id="description" name="description" placeholder="Enter Description" required></textarea>

                    <button type="submit">➕ Add User</button>
                </form>
            </div>

            <!-- Users Table -->
            <div class="table-scroll-container">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th><th>Name</th><th>Email</th><th>Description</th><th>Created</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td>
                                    <a class="action-btn edit-btn" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                                    <a class="action-btn delete-btn" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Right Image -->
    <div class="right-panel"></div>

</div>
</body>
</html>