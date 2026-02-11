<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow requests from any origin
include('include/conn.php');
// Check Connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Get taluka from GET request (if provided)
$selectedTaluka = isset($_GET['taluka']) ? $conn->real_escape_string($_GET['taluka']) : '';

// SQL Query - Fetch Male and Female Count for Taluka
if (!empty($selectedTaluka)) {
    $stmt = $conn->prepare("SELECT SUM(maleCount) AS male, SUM(femaleCount) AS female FROM school_visit WHERE taluka = ?");
    $stmt->bind_param("s", $selectedTaluka);
} else {
    $stmt = $conn->prepare("SELECT SUM(maleCount) AS male, SUM(femaleCount) AS female FROM school_visit");
}

$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Return Data as JSON
echo json_encode([
    "male" => (int)$data["male"],
    "female" => (int)$data["female"]
]);

// Close Connections
$stmt->close();
$conn->close();
?>