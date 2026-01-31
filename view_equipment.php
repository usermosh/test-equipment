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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Equipment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Equipment Details</h1>
        </div>
        
        <div class="view-section">
            <div class="detail-row">
                <label>Asset Number:</label>
                <span><?php echo htmlspecialchars($equipment['asset_number']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Serial Number:</label>
                <span><?php echo htmlspecialchars($equipment['serial_number']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Type:</label>
                <span><?php echo htmlspecialchars($equipment['type']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Manufacturer:</label>
                <span><?php echo htmlspecialchars($equipment['manufacturer']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Year Model:</label>
                <span><?php echo $equipment['year_model']; ?></span>
            </div>
            
            <div class="detail-row">
                <label>Branch:</label>
                <span><?php echo htmlspecialchars($equipment['branch']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Department:</label>
                <span><?php echo htmlspecialchars($equipment['department']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Status:</label>
                <span class="status-badge status-<?php echo strtolower($equipment['status']); ?>"><?php echo $equipment['status']; ?></span>
            </div>
            
            <div class="detail-row">
                <label>Description:</label>
                <span><?php echo nl2br(htmlspecialchars($equipment['description'])); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Created By:</label>
                <span><?php echo htmlspecialchars($equipment['created_by']); ?></span>
            </div>
            
            <div class="detail-row">
                <label>Date Created:</label>
                <span><?php echo $equipment['date_created']; ?></span>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="edit_equipment.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a>
            <a href="dashboard.php" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</body>
</html>
