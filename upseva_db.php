<?php
include('include/conn.php');

// Set character set for connection (important for Marathi)
$conn->set_charset("utf8mb4");

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];

// Define the fields to query and their corresponding display names
$fields = [
    'bahya_rugna_vibhag_available'    => 'बाह्य रुग्ण विभाग',
    'prasuti_24x7_available'          => 'प्रसुती २४x७',
    'mofat_arogya_seva_available'     => 'मोफत आरोग्य सेवा'
];

$tableName = 'health_subcenter_inspection';
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

foreach ($fields as $dbColumn => $displayName) {
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
        $errorMessages[] = "Invalid column name detected: " . htmlspecialchars($dbColumn);
        continue;
    }

    // Base SQL
    $sql = "
        SELECT
            SUM(CASE WHEN `$dbColumn` = 'Yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$dbColumn` = 'No'  THEN 1 ELSE 0 END) AS no_count
        FROM `$tableName`
    ";

    // Prepare statement
    if (!empty($taluka)) {
        $sql .= " WHERE taluka = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $taluka);
        }
    } else {
        $stmt = $conn->prepare($sql);
    }

    // Execute and fetch
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $outputData[] = [
                $displayName,
                (int)$row['yes_count'],
                (int)$row['no_count']
            ];
        } else {
            $errorMessages[] = "No data found for field: " . $displayName;
        }
        $stmt->close();
    } else {
        $errorMessages[] = "Query error for field: $displayName — " . $conn->error;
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
