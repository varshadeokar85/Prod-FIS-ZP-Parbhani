<?php
header('Content-Type: application/json; charset=utf-8'); // Ensure UTF-8 encoding

// --- Database Connection ---
include('include/conn.php');

// Set character set for connection (important for Marathi)
$conn->set_charset("utf8mb4");

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];

$fields = [
    'sanrakshit_bhint_available'         => 'संरक्षीत भिंत',
    'lokhandi_darwaja_available'         => 'लोखंडी दरवाजा',
    'kamaan_namphalak_available'         => 'कमान व नामफलक',
    'dishadarshak_phalak_available'      => 'दिशादर्शक फलक',
    'imarati_plaster_rangoti_available'  => 'इमारतीचे प्लास्टर/रंगरंगोटी'
];

$tableName = 'health_subcenter_inspection';
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

foreach ($fields as $dbColumn => $label) {
    // Validate column name
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
        $errorMessages[] = "Invalid column name detected: " . htmlspecialchars($dbColumn);
        continue;
    }

    // Base query
    $query = "
        SELECT
            SUM(CASE WHEN `$dbColumn` = 'Yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$dbColumn` = 'No'  THEN 1 ELSE 0 END) AS no_count
        FROM `$tableName`
    ";

    // Add filter for taluka if provided
    if (!empty($taluka)) {
        $query .= " WHERE taluka = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $taluka);
    } else {
        $stmt = $conn->prepare($query);
    }

    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $outputData[] = [
                $label,
                (int)$row['yes_count'],
                (int)$row['no_count']
            ];
        }
        $stmt->close();
    } else {
        $errorMessages[] = "Query failed for field: $label — " . $conn->error;
    }
}

// --- Close Connection ---
$conn->close();

// --- Output JSON ---
if (!empty($errorMessages) && !empty($outputData)) {
    echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
} elseif (!empty($errorMessages)) {
    echo json_encode(["error" => "Errors occurred during data retrieval.", "details" => $errorMessages]);
} else {
    echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
}
?>
