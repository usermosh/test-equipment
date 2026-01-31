<?php
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_year($year) {
    if (!is_numeric($year)) {
        return false;
    }
    if (strlen($year) != 4) {
        return false;
    }
    return true;
}

function asset_exists($conn, $asset_number, $exclude_id = null) {
    $asset_number = mysqli_real_escape_string($conn, $asset_number);
    $sql = "SELECT id FROM equipment WHERE asset_number = '$asset_number'";
    if ($exclude_id) {
        $sql .= " AND id != $exclude_id";
    }
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result) > 0;
}

function serial_exists($conn, $serial_number, $exclude_id = null) {
    $serial_number = mysqli_real_escape_string($conn, $serial_number);
    $sql = "SELECT id FROM equipment WHERE serial_number = '$serial_number'";
    if ($exclude_id) {
        $sql .= " AND id != $exclude_id";
    }
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result) > 0;
}

function log_action($conn, $equipment_id, $action, $user, $details) {
    $equipment_id = intval($equipment_id);
    $action = mysqli_real_escape_string($conn, $action);
    $user = mysqli_real_escape_string($conn, $user);
    $details = mysqli_real_escape_string($conn, $details);
    
    $sql = "INSERT INTO audit_logs (equipment_id, action, changed_by, details) 
            VALUES ($equipment_id, '$action', '$user', '$details')";
    mysqli_query($conn, $sql);
}

function get_equipment_by_id($conn, $id) {
    $id = intval($id);
    $sql = "SELECT * FROM equipment WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function search_equipment($conn, $search_term) {
    $search_term = mysqli_real_escape_string($conn, $search_term);
    $sql = "SELECT * FROM equipment WHERE 
            asset_number LIKE '%$search_term%' OR 
            serial_number LIKE '%$search_term%' OR 
            type LIKE '%$search_term%' OR 
            department LIKE '%$search_term%'
            ORDER BY date_created DESC";
    return mysqli_query($conn, $sql);
}

function get_all_equipment($conn) {
    $sql = "SELECT * FROM equipment ORDER BY date_created DESC";
    return mysqli_query($conn, $sql);
}

function get_all_users($conn) {
    $sql = "SELECT id, username, created_at FROM users ORDER BY created_at DESC";
    return mysqli_query($conn, $sql);
}

function get_user_by_id($conn, $id) {
    $id = intval($id);
    $sql = "SELECT id, username FROM users WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function username_exists($conn, $username, $exclude_id = null) {
    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT id FROM users WHERE username = '$username'";
    if ($exclude_id) {
        $sql .= " AND id != " . intval($exclude_id);
    }
    $result = mysqli_query($conn, $sql);
    return mysqli_num_rows($result) > 0;
}
?>
