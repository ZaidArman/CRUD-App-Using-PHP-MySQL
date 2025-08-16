<?php
session_start();
require 'db.php';

// 1) Validate id from GET on first load
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!$id) {
        $_SESSION['error'] = "Invalid user id.";
        header("Location: index.php");
        exit();
    }
    // Fetch user for the form
    $stmt = $conn->prepare("SELECT id, name, email, description FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        $_SESSION['error'] = "User not found.";
        header("Location: index.php");
        exit();
    }
} else {
    // 2) Handle POST (update)
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$id || $name === '' || $email === '' || $description === '') {
        $_SESSION['error'] = "All fields are required.";
        header("Location: edit.php?id=" . ($id ?: ''));
        exit();
    }

    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, description = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $description, $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "User updated successfully!";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to update user.";
        header("Location: edit.php?id=".$id);
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
  <div class="left-panel">
    <div class="container">
      <div class="logo">
        <img src="../crud_app/static/img/app.png" alt="App Logo">
        <h2>Edit User</h2>
      </div>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert error"><?= $_SESSION['error']; ?></div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>

      <form method="POST" action="edit.php?id=<?= htmlspecialchars($user['id']) ?>">
        <!-- Hidden id so POST has the id -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Description: </label>
        <textarea name="description" required><?= htmlspecialchars($user['description']) ?></textarea>

        <button type="submit">Update</button>
        <a class="action-btn edit-btn" href="index.php" style="margin-left:8px;">Back</a>
      </form>
    </div>
  </div>
  <div class="right-panel"></div>
</div>
</body>
</html>
