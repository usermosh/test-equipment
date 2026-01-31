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

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $asset_number = sanitize_input($_POST['asset_number']);
    $serial_number = sanitize_input($_POST['serial_number']);
    $type = sanitize_input($_POST['type']);
    $manufacturer = sanitize_input($_POST['manufacturer']);
    $year_model = sanitize_input($_POST['year_model']);
    $description = sanitize_input($_POST['description']);
    $branch = sanitize_input($_POST['branch']);
    $department = sanitize_input($_POST['department']);
    $status = sanitize_input($_POST['status']);
    
    // Validation
    if (empty($asset_number)) $errors[] = "Asset number is required.";
    if (empty($serial_number)) $errors[] = "Serial number is required.";
    if (empty($type)) $errors[] = "Type is required.";
    if (empty($manufacturer)) $errors[] = "Manufacturer is required.";
    if (empty($year_model)) $errors[] = "Year model is required.";
    if (empty($branch)) $errors[] = "Branch is required.";
    if (empty($department)) $errors[] = "Department is required.";
    if (empty($status)) $errors[] = "Status is required.";
    
    if (!validate_year($year_model)) {
        $errors[] = "Year should be numeric and contain 4 digits.";
    }
    
    if ($asset_number != $equipment['asset_number'] && asset_exists($conn, $asset_number, $id)) {
        $errors[] = "Asset number already exists.";
    }
    
    if ($serial_number != $equipment['serial_number'] && serial_exists($conn, $serial_number, $id)) {
        $errors[] = "Serial number already exists.";
    }
    
    if (count($errors) == 0) {
        $asset_number = mysqli_real_escape_string($conn, $asset_number);
        $serial_number = mysqli_real_escape_string($conn, $serial_number);
        $type = mysqli_real_escape_string($conn, $type);
        $manufacturer = mysqli_real_escape_string($conn, $manufacturer);
        $year_model = intval($year_model);
        $description = mysqli_real_escape_string($conn, $description);
        $branch = mysqli_real_escape_string($conn, $branch);
        $department = mysqli_real_escape_string($conn, $department);
        $status = mysqli_real_escape_string($conn, $status);
        
        // Build details for log
        $changes = [];
        if ($asset_number != $equipment['asset_number']) $changes[] = "Asset: {$equipment['asset_number']} -> $asset_number";
        if ($serial_number != $equipment['serial_number']) $changes[] = "Serial: {$equipment['serial_number']} -> $serial_number";
        if ($type != $equipment['type']) $changes[] = "Type: {$equipment['type']} -> $type";
        if ($status != $equipment['status']) $changes[] = "Status: {$equipment['status']} -> $status";
        
        $sql = "UPDATE equipment SET 
                asset_number = '$asset_number',
                serial_number = '$serial_number',
                type = '$type',
                manufacturer = '$manufacturer',
                year_model = $year_model,
                description = '$description',
                branch = '$branch',
                department = '$department',
                status = '$status'
                WHERE id = $id";
        
        if (mysqli_query($conn, $sql)) {
            $details = count($changes) > 0 ? implode("; ", $changes) : "No changes";
            log_action($conn, $id, 'UPDATE', $_SESSION['username'], $details);
            header("Location: dashboard.php?success=Equipment updated successfully");
            exit();
        } else {
            $errors[] = "Error updating equipment: " . mysqli_error($conn);
        }
    }
}

$branches = ["Branch A", "Branch B", "Branch C"];
$departments = ["College of Engineering", "College of Science", "Office of Admissions", "Office of IT"];
$types = ["Monitor", "CPU", "Keyboard", "Mouse", "AVR", "MAC", "Printer", "Projector"];
$statuses = ["WORKING", "On-repair", "Retired"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Equipment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Equipment</h1>
            <p class="asset-label">Asset: <?php echo htmlspecialchars($equipment['asset_number']); ?></p>
        </div>
        
        <?php if (count($errors) > 0): ?>
            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="equipment-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="asset_number">Asset Number: *</label>
                    <input type="text" id="asset_number" name="asset_number" value="<?php echo htmlspecialchars($equipment['asset_number']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="serial_number">Serial Number: *</label>
                    <input type="text" id="serial_number" name="serial_number" value="<?php echo htmlspecialchars($equipment['serial_number']); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="type">Type: *</label>
                    <select id="type" name="type" required>
                        <option value="">-- Select Type --</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?php echo $t; ?>" <?php echo $t == $equipment['type'] ? 'selected' : ''; ?>><?php echo $t; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="manufacturer">Manufacturer: *</label>
                    <input type="text" id="manufacturer" name="manufacturer" value="<?php echo htmlspecialchars($equipment['manufacturer']); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="year_model">Year Model: *</label>
                    <input type="text" id="year_model" name="year_model" placeholder="YYYY" value="<?php echo $equipment['year_model']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="branch">Branch: *</label>
                    <select id="branch" name="branch" required>
                        <option value="">-- Select Branch --</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?php echo $b; ?>" <?php echo $b == $equipment['branch'] ? 'selected' : ''; ?>><?php echo $b; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="department">Department: *</label>
                    <select id="department" name="department" required>
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?php echo $d; ?>" <?php echo $d == $equipment['department'] ? 'selected' : ''; ?>><?php echo $d; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($equipment['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Status: *</label>
                <div class="radio-group">
                    <?php foreach ($statuses as $s): ?>
                        <label class="radio-label">
                            <input type="radio" name="status" value="<?php echo $s; ?>" <?php echo $s == $equipment['status'] ? 'checked' : ''; ?> required>
                            <?php echo $s; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">Save Changes</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
