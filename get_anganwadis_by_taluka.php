<?php
// get_anganwadis_by_taluka.php

// It's good practice to start session if you might need session variables,
// but for this specific task of fetching data based on a GET parameter,
// it might not be strictly necessary unless there's an authentication check.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Ensure you have a way to connect to the database
// Assuming conn.php is in an 'include' subdirectory relative to this file
// Adjust the path if your file structure is different.
// If this script is in the root, and conn.php is in 'include/', then 'include/conn.php' is correct.
// If this script is in an 'ajax' folder, and 'include' is parallel, then '../include/conn.php'.
include(__DIR__ . '/include/conn.php'); // Using __DIR__ for robustness

header('Content-Type: application/json');

$taluka = isset($_GET['taluka']) ? trim($_GET['taluka']) : '';
$anganwadis = [];

if ($conn->connect_error) {
    // Log error and return an empty array or error message
    error_log("Database Connection failed in get_anganwadis_by_taluka.php: " . $conn->connect_error);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (!empty($taluka)) {
    // Fetch Anganwadis for the specific Taluka
    $stmt = $conn->prepare("SELECT anganwadi_name, anganwadi_number FROM anganwadi WHERE taluka = ? AND anganwadi_name IS NOT NULL AND anganwadi_name != '' ORDER BY anganwadi_name ASC");
    if ($stmt) {
        $stmt->bind_param("s", $taluka);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $anganwadis[] = $row;
        }
        $stmt->close();
    } else {
        error_log("Failed to prepare statement for fetching anganwadis by taluka: " . $conn->error);
        // Optionally, return an error in JSON
        // echo json_encode(['error' => 'Query preparation failed']);
        // exit;
    }
} else {
    // If no Taluka is selected (e.g., "All Talukas"), fetch all Anganwadis
    // This ensures the Anganwadi dropdown is populated when "All Talukas" is chosen
    $result = $conn->query("SELECT anganwadi_name, anganwadi_number FROM anganwadi WHERE anganwadi_name IS NOT NULL AND anganwadi_name != '' ORDER BY anganwadi_name ASC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $anganwadis[] = $row;
        }
    } else {
        error_log("Failed to fetch all anganwadis: " . $conn->error);
    }
}

$conn->close();
echo json_encode($anganwadis);
?>