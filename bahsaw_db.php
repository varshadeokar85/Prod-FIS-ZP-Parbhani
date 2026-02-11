<?php
header('Content-Type: application/json; charset=utf-8');
include('include/conn.php');

// Set character set for Marathi
$conn->set_charset("utf8mb4");

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];

// Column => Label in Marathi
$fields = [
    'antargat_swachhata_available'      => 'अंतर्गत स्वच्छता',
    'parisar_swachhata_available'       => 'परिसर स्वच्छता',
    'prasuti_grih_swachhata_available'  => 'प्रसुती गृहाची दैनंदिन स्वच्छता',
    'swachhata_sadhane_available'       => 'स्वच्छता राखण्यासाठी आवश्यक साधनाची उपलब्धता'
];

$tableName = 'health_subcenter_inspection';
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

foreach ($fields as $dbColumn => $displayLabel) {
    // Prevent SQL injection via column name
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
        $errorMessages[] = "Invalid column name: " . htmlspecialchars($dbColumn);
        continue;
    }

    // Build SQL with optional taluka filter
    $query = "
        SELECT
            SUM(CASE WHEN `$dbColumn` = 'Yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$dbColumn` = 'No'  THEN 1 ELSE 0 END) AS no_count
        FROM `$tableName`
    ";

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
                $displayLabel,
                (int)$row['yes_count'],
                (int)$row['no_count']
            ];
        }
        $stmt->close();
    } else {
        $errorMessages[] = "Query error for field '$displayLabel': " . $conn->error;
    }
}

// Close DB
$conn->close();

// Output result
if (!empty($errorMessages) && !empty($outputData)) {
    echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
} elseif (!empty($errorMessages)) {
    echo json_encode(["error" => "Errors occurred during data retrieval.", "details" => $errorMessages]);
} else {
    echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
}
?>
