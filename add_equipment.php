<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';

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
    
    // Validation
    if (empty($asset_number)) $errors[] = "Asset number is required.";
    if (empty($serial_number)) $errors[] = "Serial number is required.";
    if (empty($type)) $errors[] = "Type is required.";
    if (empty($manufacturer)) $errors[] = "Manufacturer is required.";
    if (empty($year_model)) $errors[] = "Year model is required.";
    if (empty($branch)) $errors[] = "Branch is required.";
    if (empty($department)) $errors[] = "Department is required.";
    
    if (!validate_year($year_model)) {
        $errors[] = "Year should be numeric and contain 4 digits.";
    }
    
    if (asset_exists($conn, $asset_number)) {
        $errors[] = "Asset number already exists.";
    }
    
    if (serial_exists($conn, $serial_number)) {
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
        $created_by = $_SESSION['username'];
        
        $sql = "INSERT INTO equipment (asset_number, serial_number, type, manufacturer, year_model, description, branch, department, created_by, status)
                VALUES ('$asset_number', '$serial_number', '$type', '$manufacturer', $year_model, '$description', '$branch', '$department', '$created_by', 'WORKING')";
        
        if (mysqli_query($conn, $sql)) {
            $last_id = mysqli_insert_id($conn);
            log_action($conn, $last_id, 'CREATE', $created_by, 'Equipment created');
            header("Location: dashboard.php?success=Equipment added successfully");
            exit();
        } else {
            $errors[] = "Error adding equipment: " . mysqli_error($conn);
        }
    }
}

$branches = ["Branch A", "Branch B", "Branch C"];
$departments = ["College of Engineering", "College of Science", "Office of Admissions", "Office of IT"];
$types = ["Monitor", "CPU", "Keyboard", "Mouse", "AVR", "MAC", "Printer", "Projector"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Equipment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Add New Equipment</h1>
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
                    <input type="text" id="asset_number" name="asset_number" value="<?php echo isset($_POST['asset_number']) ? htmlspecialchars($_POST['asset_number']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="serial_number">Serial Number: *</label>
                    <input type="text" id="serial_number" name="serial_number" value="<?php echo isset($_POST['serial_number']) ? htmlspecialchars($_POST['serial_number']) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="type">Type: *</label>
                    <select id="type" name="type" required>
                        <option value="">-- Select Type --</option>
                        <?php foreach ($types as $t): ?>
                            <option value="<?php echo $t; ?>" <?php echo isset($_POST['type']) && $_POST['type'] == $t ? 'selected' : ''; ?>><?php echo $t; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="manufacturer">Manufacturer: *</label>
                    <input type="text" id="manufacturer" name="manufacturer" value="<?php echo isset($_POST['manufacturer']) ? htmlspecialchars($_POST['manufacturer']) : ''; ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="year_model">Year Model: *</label>
                    <input type="text" id="year_model" name="year_model" placeholder="YYYY" value="<?php echo isset($_POST['year_model']) ? htmlspecialchars($_POST['year_model']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="branch">Branch: *</label>
                    <select id="branch" name="branch" required>
                        <option value="">-- Select Branch --</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?php echo $b; ?>" <?php echo isset($_POST['branch']) && $_POST['branch'] == $b ? 'selected' : ''; ?>><?php echo $b; ?></option>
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
                            <option value="<?php echo $d; ?>" <?php echo isset($_POST['department']) && $_POST['department'] == $d ? 'selected' : ''; ?>><?php echo $d; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">Save Equipment</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
