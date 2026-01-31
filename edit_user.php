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
$user = get_user_by_id($conn, $id);

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    
    if ($username != $user['username'] && username_exists($conn, $username, $id)) {
        $errors[] = "Username already exists.";
    }
    
    // Password validation only if password is being changed
    if (!empty($password)) {
        if (empty($confirm_password)) {
            $errors[] = "Please confirm your password.";
        }
        if ($password != $confirm_password) {
            $errors[] = "Passwords do not match.";
        }
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters long.";
        }
    }
    
    if (count($errors) == 0) {
        $username = mysqli_real_escape_string($conn, $username);
        
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = '$username', password = '$hashed_password' WHERE id = $id";
        } else {
            $sql = "UPDATE users SET username = '$username' WHERE id = $id";
        }
        
        if (mysqli_query($conn, $sql)) {
            $success = true;
            // Update user info if they're editing themselves
            if ($id == $_SESSION['user_id']) {
                $_SESSION['username'] = $username;
            }
            $user['username'] = $username;
        } else {
            $errors[] = "Error updating user: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit User</h1>
        </div>
        
        <?php if ($success): ?>
            <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                User updated successfully!
            </div>
        <?php endif; ?>
        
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
            <div class="form-group">
                <label for="username">Username: *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <h3 style="margin-bottom: 15px; color: #333;">Change Password (Optional)</h3>
                
                <div class="form-group">
                    <label for="password">New Password:</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">
                    <small style="color: #666; margin-top: 5px; display: block;">Minimum 6 characters (only if you want to change)</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Leave blank to keep current password">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">Update User</button>
                <a href="manage_users.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
