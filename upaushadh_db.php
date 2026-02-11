<?php
// Set header FIRST
header('Content-Type: application/json; charset=utf-8');

// Include the database connection file.
// Assumes 'include/conn.php' creates a mysqli connection object $conn and sets charset.
include('include/conn.php');

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];

// Check if the connection variable exists and is valid
if (!isset($conn) || !$conn instanceof mysqli) {
    echo json_encode(["error" => "Database connection failed. Check include/conn.php."]);
    exit();
}

// Check connection status
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection error reported: " . $conn->connect_error]);
    exit();
}


// --- Fetch Taluka Filter from GET Request ---
$talukaFilter = isset($_GET['taluka']) ? trim($_GET['taluka']) : '';
$useTalukaFilter = !empty($talukaFilter);
// Define the fields to query and their corresponding display names (from the new image)
$fields = [
    // DB Column Name                   => Display Name (Marathi)
    'aushadh_mandani_status'          => 'औषधांची मांडणी',
    'aushadh_nond_vahi_available'     => 'साठा/उपलब्ध औषधांची नोंद वही',
    'aefi_kit_available'              => 'एईएफआय किट',
    'mudat_bahya_nond_available'      => 'मुदत बाह्य साठा नोंद',
    'mudatbahya_aushadhi_found'       => 'तपासणी दरम्यान मुदतबाह्य औषधी आढळून आली काय' // Yes = Found, No = Not Found
];

$tableName = 'health_subcenter_inspection'; // Your table name

foreach ($fields as $dbColumn => $displayName) {
    // Basic check to prevent SQL injection via column names
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
         $errorMessages[] = "Invalid column name detected: " . htmlspecialchars($dbColumn);
         continue; // Skip this field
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