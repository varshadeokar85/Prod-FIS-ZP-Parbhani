<?php
// get_talukas.php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // Allow requests from any origin
include('include/conn.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT DISTINCT taluka FROM school_visit ORDER BY taluka"; // Fetch distinct talukas
$result = $conn->query($sql);

$talukas = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $talukas[] = $row['taluka'];
    }
}

echo json_encode($talukas);

$conn->close();
?>