<?php
include('include/conn.php'); // Your database connection

$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];
$searchValue = $_POST['search']['value']; // Global search value

// --- Filtering ---
$talukaFilter = $_POST['taluka'] ?? '';
$anganwadiFilter = $_POST['anganwadi'] ?? '';

$whereClause = "";
$filterConditions = [];

if (!empty($talukaFilter)) {
    $filterConditions[] = "ai.taluka = '" . $conn->real_escape_string($talukaFilter) . "'";
}
if (!empty($anganwadiFilter)) {
    $filterConditions[] = "ai.angwandi_number = '" . $conn->real_escape_string($anganwadiFilter) . "'";
}
if (!empty($searchValue)) {
    $filterConditions[] = "(ai.angwandi_number LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR ai.taluka LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR a.anganwadi_name LIKE '%" . $conn->real_escape_string($searchValue) . "%' OR ai.inspection_date LIKE '%" . $conn->real_escape_string($searchValue) . "%')";
}

if (!empty($filterConditions)) {
    $whereClause = "WHERE " . implode(" AND ", $filterConditions);
}


// --- Main Query ---
$sql = "SELECT 
            ai.id, 
            ai.angwandi_number, 
            ai.taluka, 
            ai.village, 
            a.anganwadi_name, 
            ai.inspection_date
        FROM 
            anganwadi_inspection ai
        JOIN 
            anganwadi a ON ai.angwandi_number = a.anganwadi_number
        $whereClause";  // Add the WHERE clause


// --- Total Count (without filtering) ---
$totalCountQuery = "SELECT COUNT(*) as total FROM anganwadi_inspection";
$totalCountResult = $conn->query($totalCountQuery);
$totalCount = $totalCountResult->fetch_assoc()['total'];


// --- Filtered Count (with filtering) ---
$filteredCountQuery = "SELECT COUNT(*) as filtered_total FROM anganwadi_inspection ai
JOIN 
    anganwadi a ON ai.angwandi_number = a.anganwadi_number
 $whereClause"; // Important: Add WHERE clause here too!
$filteredCountResult = $conn->query($filteredCountQuery);
$filteredCount = $filteredCountResult->fetch_assoc()['filtered_total'];

// --- Ordering ---
$orderColumnIndex = $_POST['order'][0]['column'] ?? 0; // Default to 0 if not set
$orderDirection = $_POST['order'][0]['dir'] ?? 'asc'; // Default to 'asc' if not set

$orderColumnNames = [
    'ai.id',  // Assuming serial number is based on the ID, adjust if needed
    'ai.angwandi_number',
    'ai.taluka',
    'a.anganwadi_name',
    'ai.inspection_date',
    '' //No order by for action column
];

$orderBy = "";
if (isset($orderColumnNames[$orderColumnIndex])) {  // Check if the column index is valid
     $orderBy = "ORDER BY " . $orderColumnNames[$orderColumnIndex] . " " . $conn->real_escape_string($orderDirection);
}


// --- Limit for Pagination ---
$limit = "LIMIT $start, $length";

// --- Final Query with Ordering and Limit ---
$finalQuery = "$sql $orderBy $limit";
$result = $conn->query($finalQuery);



$data = [];
$serial_number = $start + 1; // Calculate starting serial number

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $date = DateTime::createFromFormat('Y-m-d', $row['inspection_date']);
        $formattedDate = $date ? $date->format('d-m-Y') : '';

        $data[] = [
            "serial_number" => $serial_number++,
            "angwandi_number" => htmlspecialchars($row['angwandi_number']),
            "taluka" => htmlspecialchars($row['taluka']),
            "anganwadi_name" => htmlspecialchars($row['anganwadi_name']),
            "inspection_date" => $formattedDate,
            "id" => $row['id']
        ];
    }
}

// --- Prepare Response ---
$response = [
    "draw" => intval($draw),
    "recordsTotal" => $totalCount,
    "recordsFiltered" => $filteredCount,
    "data" => $data
];

echo json_encode($response);

$conn->close();
?>