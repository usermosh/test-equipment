<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';

$search_term = "";
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['search'])) {
    $search_term = sanitize_input($_GET['search']);
    $result = search_equipment($conn, $search_term);
} else {
    $result = get_all_equipment($conn);
}

$equipment_list = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $equipment_list[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Management - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Equipment Management</h1>
            <div class="user-info">
                Welcome, <strong><?php echo $_SESSION['username']; ?></strong>
                <a href="manage_users.php" class="btn btn-primary">👥 Manage Users</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
        
        <div class="search-section">
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search by Asset Number, Serial Number, Type, or Department" value="<?php echo $search_term; ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="dashboard.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>
        
        <div class="action-buttons">
            <a href="add_equipment.php" class="btn btn-success">+ Add Equipment</a>
        </div>
        
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>Asset Number</th>
                    <th>Serial Number</th>
                    <th>Type</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($equipment_list) > 0): ?>
                    <?php foreach ($equipment_list as $equipment): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($equipment['asset_number']); ?></td>
                            <td><?php echo htmlspecialchars($equipment['serial_number']); ?></td>
                            <td><?php echo htmlspecialchars($equipment['type']); ?></td>
                            <td><?php echo htmlspecialchars($equipment['branch']); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower($equipment['status']); ?>"><?php echo $equipment['status']; ?></span></td>
                            <td><?php echo htmlspecialchars($equipment['created_by']); ?></td>
                            <td>
                                <a href="view_equipment.php?id=<?php echo $equipment['id']; ?>" class="btn btn-small">View</a>
                                <a href="edit_equipment.php?id=<?php echo $equipment['id']; ?>" class="btn btn-small">Edit</a>
                                <a href="delete_equipment.php?id=<?php echo $equipment['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this equipment?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="no-data">No equipment found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
