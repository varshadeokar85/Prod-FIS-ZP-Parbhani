<?php
session_start();
include('include/conn.php'); // Ensure this path is correct

// Basic security: check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please login.']);
    exit;
}

header('Content-Type: application/json'); // Important for AJAX response

$project = isset($_POST['project']) ? mysqli_real_escape_string($conn, $_POST['project']) : '';
$beat = isset($_POST['beat']) ? mysqli_real_escape_string($conn, $_POST['beat']) : ''; // Assuming beat is village
$sector = isset($_POST['sector']) ? mysqli_real_escape_string($conn, $_POST['sector']) : '';

$sql = "SELECT id, anganwadi_name, anganwadi_number, Project, village, Sector, Latitude, Longitude FROM anganwadi WHERE 1=1";

if (!empty($project)) {
    $sql .= " AND Project = '$project'";
}
if (!empty($beat)) {
    $sql .= " AND village = '$beat'"; // Filter by village for Beat
}
if (!empty($sector)) {
    $sql .= " AND Sector = '$sector'";
}
$sql .= " ORDER BY Project, village, Sector, anganwadi_name";

$result = mysqli_query($conn, $sql);
$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    error_log("SQL Error in ajax_fetch_anganwadi_locations.php: " . mysqli_error($conn) . " | SQL: " . $sql);
    echo json_encode(['status' => 'error', 'message' => 'माहिती लोड करताना त्रुटी आली.']);
}

mysqli_close($conn);
?>