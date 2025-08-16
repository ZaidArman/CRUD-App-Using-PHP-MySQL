<?php
session_start();
require 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // prevent SQL injection

    if ($conn->query("DELETE FROM users WHERE id=$id")) {
        $_SESSION['message'] = "User deleted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Failed to delete user!";
        $_SESSION['msg_type'] = "danger";
    }
}

header("Location: index.php");
exit();
