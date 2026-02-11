<?php
include('include/conn.php'); // Include your DB connection

$upakendras = [];
$taluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
$phc_name = isset($_POST['phc_name']) ? trim($_POST['phc_name']) : '';

// *** CHANGE THE TABLE NAME HERE ***
$sql = "SELECT DISTINCT sub_center_name FROM health_department_info WHERE sub_center_name IS NOT NULL AND sub_center_name != ''";
$whereClauses = [];
$params = [];
$types = "";

if (!empty($taluka)) {
    $whereClauses[] = "taluka = ?"; // Assumes taluka column exists
    $params[] = $taluka;
    $types .= "s";
}
if (!empty($phc_name)) {
     $whereClauses[] = "health_center_name = ?"; // Assumes phc_name column exists
     $params[] = $phc_name;
     $types .= "s";
}

if (!empty($whereClauses)) {
    $sql .= " AND " . implode(' AND ', $whereClauses);
}
$sql .= " ORDER BY sub_center_name ASC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $upakendras[] = $row['sub_center_name'];
        }
        $result->free();
    } else {
         error_log("Execute failed fetching Upakendras (AJAX): " . $stmt->error);
    }
    $stmt->close();
} else {
     error_log("Prepare failed fetching Upakendras (AJAX): " . $conn->error);
}

$conn->close();
header('Content-Type: application/json');
echo json_encode($upakendras);
?>