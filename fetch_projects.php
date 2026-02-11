<?php
header('Content-Type: application/json; charset=utf-8');
include('include/conn.php'); // Your database connection file

$projects = [];

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

// Ensure the POST variables are set and not empty
if (isset($_POST['taluka']) && !empty($_POST['taluka']) &&
    isset($_POST['village']) && !empty($_POST['village'])) {

    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);

    // ***** VERY IMPORTANT: Use "Project" (capital P) as per your table structure *****
    $query = "SELECT DISTINCT Project FROM anganwadi
              WHERE taluka = '$taluka'
              AND village = '$village'
              AND Project IS NOT NULL AND Project != ''
              ORDER BY Project";

    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $projects[] = $row['Project']; // ***** Ensure you are fetching $row['Project'] *****
        }
    } else {
        // For debugging, you might want to see the error
        // echo json_encode(['error' => 'Project query failed: ' . mysqli_error($conn), 'sql' => $query]);
        // exit;
        // In production, log this error instead of echoing it to the client
        error_log("Project query failed in fetch_projects.php: " . mysqli_error($conn) . " SQL: " . $query);
    }
} else {
    // For debugging if expected POST variables are missing
    // echo json_encode(['error' => 'Missing taluka or village parameter.']);
    // exit;
    error_log("Missing taluka or village in fetch_projects.php. POST data: " . print_r($_POST, true));
}

echo json_encode($projects);

if ($conn) {
    mysqli_close($conn);
}
?>