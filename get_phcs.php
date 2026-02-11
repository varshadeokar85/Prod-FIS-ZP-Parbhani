<?php
include('include/conn.php'); // Include your DB connection

$phcs = [];
$taluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';

// *** CHANGE THE TABLE NAME HERE ***
$sql = "SELECT DISTINCT health_center_name FROM health_department_info WHERE health_center_name IS NOT NULL AND health_center_name != ''";
$params = [];
$types = "";

if (!empty($taluka)) {
    $sql .= " AND taluka = ?"; // Assumes taluka column exists
    $params[] = $taluka;
    $types .= "s";
}
$sql .= " ORDER BY health_center_name ASC";

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $phcs[] = $row['health_center_name'];
        }
        $result->free();
    } else {
         error_log("Execute failed fetching PHCs (AJAX): " . $stmt->error);
    }
    $stmt->close();
} else {
     error_log("Prepare failed fetching PHCs (AJAX): " . $conn->error);
}

$conn->close();
header('Content-Type: application/json');
echo json_encode($phcs);
?>