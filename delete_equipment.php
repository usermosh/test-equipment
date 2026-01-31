<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$equipment = get_equipment_by_id($conn, $id);

if (!$equipment) {
    header("Location: dashboard.php");
    exit();
}

$asset_number = $equipment['asset_number'];
$sql = "DELETE FROM equipment WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    log_action($conn, $id, 'DELETE', $_SESSION['username'], "Equipment deleted: $asset_number");
    header("Location: dashboard.php?success=Equipment deleted successfully");
    exit();
} else {
    header("Location: dashboard.php?error=Error deleting equipment");
    exit();
}
?>
