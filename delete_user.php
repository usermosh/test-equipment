<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = intval($_GET['id']);

// Prevent user from deleting themselves
if ($id == $_SESSION['user_id']) {
    header("Location: manage_users.php?error=You cannot delete your own account");
    exit();
}

$user = get_user_by_id($conn, $id);

if (!$user) {
    header("Location: manage_users.php?error=User not found");
    exit();
}

$sql = "DELETE FROM users WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: manage_users.php?success=User deleted successfully");
    exit();
} else {
    header("Location: manage_users.php?error=Error deleting user");
    exit();
}
?>
