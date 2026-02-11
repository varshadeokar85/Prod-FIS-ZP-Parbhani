<?php
header('Content-Type: application/json'); // Set header for JSON output
include('include/conn.php'); // Include your database connection

$selectedTaluka = isset($_GET['taluka']) ? $conn->real_escape_string($_GET['taluka']) : '';

// Initialize counts for all expected building types
$buildingCounts = [
    'own' => 0, // Own
    'rented' => 0, // Rented
    'other' => 0, 
    'unknown'=>0    // Other
];

// Base SQL Query - We need to join anganwadi_inspection with a table that has taluka info.
// ASSUMPTION: 'anganwadi_list' table links 'anganwadi_id' to 'taluka'. Adjust if your schema is different.
$sql = "SELECT
            ai.building_type,
            COUNT(ai.id) as count
        FROM
            anganwadi_inspection ai
        JOIN
            anganwadi al ON ai.angwandi_number = al.anganwadi_number -- Adjust JOIN condition if needed
        WHERE 1=1"; // Start WHERE clause

// Add Taluka filter if a specific taluka is selected
if (!empty($selectedTaluka)) {
    $sql .= " AND al.taluka = '$selectedTaluka'";
}

$sql .= " GROUP BY ai.building_type"; // Group by building type to get counts

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $type = trim($row['building_type']); // Trim whitespace
        if (array_key_exists($type, $buildingCounts)) {
            $buildingCounts[$type] = (int)$row['count'];
        } else {
            // If a type exists in DB but not in our initial array, count it under 'Other' or 'Unknown'
            // For simplicity, let's add to 'Other' if it's not empty, otherwise 'Unknown'
           
                 $buildingCounts['unknown'] += (int)$row['count']; // Count records with empty/null type
        }
    }
    $result->free();
} else {
    // Log error if query fails
    error_log("Error fetching Anganwadi building type data: " . $conn->error);
    // Optionally, you could modify $buildingCounts to indicate an error state
    // For now, it will just return zeros or partial data if query failed mid-way
}

$conn->close();

// Output the data as JSON
echo json_encode($buildingCounts);
exit; // Stop script execution
?>