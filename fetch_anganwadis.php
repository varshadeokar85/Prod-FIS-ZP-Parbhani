<?php
// FILE: fetch_anganwadis.php
header('Content-Type: application/json; charset=utf-8');
include('include/conn.php'); // Make sure this path is correct and conn.php works

$anganwadis_data = [];

if (!$conn) {
    // Log actual error: error_log("fetch_anganwadis.php - DB Connection failed: " . mysqli_connect_error());
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
}

$taluka = isset($_POST['taluka']) ? mysqli_real_escape_string($conn, $_POST['taluka']) : null;
$village = isset($_POST['village']) ? mysqli_real_escape_string($conn, $_POST['village']) : null;
$project_name_from_post = isset($_POST['Project']) ? mysqli_real_escape_string($conn, $_POST['Project']) : null;
$sector_name_from_post = isset($_POST['Sector']) ? mysqli_real_escape_string($conn, $_POST['Sector']) : null;

if ($taluka && $village && $project_name_from_post && $sector_name_from_post) {
    // Select anganwadi_number for the VALUE and anganwadi_name for the TEXT
    $query = "SELECT DISTINCT anganwadi_number, anganwadi_name FROM anganwadi
              WHERE taluka = '$taluka'
              AND village = '$village'
              AND Project = '$project_name_from_post'
              AND Sector = '$sector_name_from_post'
              AND anganwadi_name IS NOT NULL AND TRIM(anganwadi_name) != ''
              AND anganwadi_number IS NOT NULL
              ORDER BY anganwadi_name";

    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $anganwadis_data[] = [
                'value_to_send' => $row['anganwadi_number'], // This will be the <option value="...">
                'text_to_display' => htmlspecialchars($row['anganwadi_name'])  // This will be the <option>TEXT</option>
            ];
        }
    } else {
        error_log("Query failed in fetch_anganwadis.php: " . mysqli_error($conn) . " SQL: " . $query);
        // Return an error in JSON if needed, or just empty data
        // $anganwadis_data = ['error' => 'Query execution failed'];
    }
} else {
    // Log missing parameters
    $missing_params = [];
    if (!$taluka) $missing_params[] = 'taluka';
    if (!$village) $missing_params[] = 'village';
    if (!$project_name_from_post) $missing_params[] = 'Project';
    if (!$sector_name_from_post) $missing_params[] = 'Sector';
    error_log("Missing parameters in fetch_anganwadis.php: " . implode(', ', $missing_params) . ". POST: " . print_r($_POST, true));
    // $anganwadis_data = ['error' => 'Missing required parameters: ' . implode(', ', $missing_params)];
}

echo json_encode($anganwadis_data);

if ($conn) {
    mysqli_close($conn);
}
?>