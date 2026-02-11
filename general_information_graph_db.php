<?php
header('Content-Type: application/json');

// include your database connection
include('include/conn.php');

// Field mappings: database column => label
$fields = [
    'roads' => 'Approach roads have directions to the sub centre',
    'Citizen' => 'Citizen Charter',
    'Timings' => 'Timings of the Health Facility	',
    'services' => 'List of services available	',
    'Posters' => 'Protocol Posters	',
    'JSSK' => 'JSSK entitlements	',
    'Schedule' => 'Immunization Schedule',
    'entitlements' => 'JSY entitlements	',
    'Other' => 'Other related IEC material'
];

$data = [];

// Loop through each field and get yes/no counts
foreach ($fields as $col => $label) {
    $query = "SELECT 
            SUM(CASE WHEN `$col` = 'yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$col` = 'no' THEN 1 ELSE 0 END) AS no_count
        FROM health_center_inspection
    ";

    $taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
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
            $data[] = [
                $label,
                (int)$row['yes_count'],
                (int)$row['no_count']
            ];
        }
        $stmt->close();
    } else {
        error_log("Database query error for field: $col — " . $conn->error);
    }
}

$conn->close();

// Output as JSON
echo json_encode($data);
?>
