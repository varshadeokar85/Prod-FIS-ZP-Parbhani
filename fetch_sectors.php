<?php
header('Content-Type: application/json; charset=utf-8');
include('include/conn.php'); // Your database connection file

$sectors = [];

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

// --- CORRECTION POINT ---
// Your JavaScript (from previous full code) sends the project key as 'Project' (Capital P).
// So, we need to check for $_POST['Project'] here.
if (isset($_POST['taluka']) && !empty($_POST['taluka']) &&
    isset($_POST['village']) && !empty($_POST['village']) &&
    isset($_POST['Project']) && !empty($_POST['Project'])) { // Expect 'Project' (Capital P) from JS

    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    // Get the project name using the key 'Project' (Capital P) as sent by JS
    $project_name_from_post = mysqli_real_escape_string($conn, $_POST['Project']);

    // Construct the query:
    // - Filter by the 'Project' column in the database using $project_name_from_post.
    // - Select the 'Sector' column from the database.
    $query = "SELECT DISTINCT Sector FROM anganwadi
              WHERE taluka = '$taluka'
              AND village = '$village'
              AND Project = '$project_name_from_post'  
              AND Sector IS NOT NULL AND Sector != ''   
              ORDER BY Sector";                         

    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Fetch from the 'Sector' column (Capital S) as selected in the query
            $sectors[] = $row['Sector'];
        }
    } else {
        // For debugging server-side
        error_log("Sector query failed in fetch_sectors.php: " . mysqli_error($conn) . " SQL: " . $query . " POST Data: " . print_r($_POST, true));
        // Optionally, for client-side debugging during development:
        // echo json_encode(['error' => 'Sector query failed: ' . mysqli_error($conn), 'sql' => $query, 'post' => $_POST]);
        // exit;
    }
} else {
    // Log which parameters are missing if the main 'if' condition fails
    $missing_params = [];
    if (!isset($_POST['taluka']) || empty($_POST['taluka'])) $missing_params[] = 'taluka';
    if (!isset($_POST['village']) || empty($_POST['village'])) $missing_params[] = 'village';
    if (!isset($_POST['Project']) || empty($_POST['Project'])) $missing_params[] = 'Project (POST key)'; // Note: checking for 'Project'
    error_log("Missing parameters in fetch_sectors.php: " . implode(', ', $missing_params) . ". POST data: " . print_r($_POST, true));
    // Optionally, for client-side debugging during development:
    // echo json_encode(['error' => 'Missing parameters', 'expected' => ['taluka', 'village', 'Project (key)'], 'received_post' => $_POST]);
    // exit;
}

echo json_encode($sectors);

if ($conn) {
    mysqli_close($conn);
}
?>