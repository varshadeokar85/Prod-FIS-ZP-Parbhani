<?php
header('Content-Type: application/json; charset=utf-8'); // Ensure UTF-8 encoding
include('include/conn.php');
// Set character set for connection (important for Marathi)
$conn->set_charset("utf8mb4");

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];


// --- Fetch Taluka Filter from GET Request ---
$talukaFilter = isset($_GET['taluka']) ? trim($_GET['taluka']) : '';
$useTalukaFilter = !empty($talukaFilter);

// Define the fields to query and their corresponding display names (from the new image)
$fields = [
    // DB Column Name                       => Display Name (Marathi)
        'healthFacility'          => 'Health facility easily accessible from nearestroad head',
        'Functioning'          => 'Functioning in Govt building',
        'Builiding'     => 'Building in good conditionStaff',
        'Staff'     => 'Staff Quarters for MOs available',
        'Quarters'     => 'Staff Quarters for SNs available',
        'categories'     => 'Staff Quarters for other categories',
        'Electricity'   => 'Electricity with power back up',
        'Running'            => 'Running 24*7 water supply',
        'Clean'            => 'Clean Toilets separate for Male/Female',
        

        'labour' => 'Functional and clean labour Room',
        'labourroom' => 'Functional and clean toilet attached to labourroom	',
                'wards' => 'Clean wards',
                'Separate' => 'Separate Male and Female wards (at least byPartitions)',

                'box' => 'Availability of complaint/suggestion box',
                'mechanisms'=>'Availability of mechanisms for wastemanagement',


];

$tableName = 'health_center_inspection'; // Your table name

foreach ($fields as $dbColumn => $displayName) {
    // Basic check to prevent SQL injection via column names
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
         $errorMessages[] = "Invalid column name detected: " . htmlspecialchars($dbColumn);
         continue;
    }

    // Query to count 'Yes' and 'No' for the current column
    // Assumes DB stores 'Yes'/'No' (case-sensitive comparison might depend on DB collation)
    $sql = "SELECT
                SUM(CASE WHEN `$dbColumn` = 'Yes' THEN 1 ELSE 0 END) as yes_count,
                SUM(CASE WHEN `$dbColumn` = 'No'  THEN 1 ELSE 0 END) as no_count
            FROM `$tableName`"; // Use backticks

if ($useTalukaFilter) {
    $sql .= " WHERE `taluka` = ?";
}

$stmt = $conn->prepare($sql);

if ($stmt) {
    if ($useTalukaFilter) {
        $stmt->bind_param("s", $talukaFilter);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $outputData[] = [
            $displayName,
            (int)$row['yes_count'],
            (int)$row['no_count']
        ];
    } else {
        $outputData[] = [$displayName, 0, 0];
    }

    $stmt->close();
} else {
    $errorMessages[] = "Query error for '$displayName'. " . $conn->error;
    $outputData[] = [$displayName, 0, 0];
}
}

// --- Output JSON ---
if (!empty($errorMessages) && !empty($outputData)) {
echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
} elseif (!empty($errorMessages)) {
echo json_encode(["error" => "Errors occurred during data retrieval.", "details" => $errorMessages]);
} elseif (empty($outputData) && empty($errorMessages)) {
echo json_encode([], JSON_UNESCAPED_UNICODE);
} else {
echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
}
?>