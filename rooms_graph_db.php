<?php
header('Content-Type: application/json');

// Include your database connection
include('include/conn.php');

// Field list with Marathi labels
$fields = [
    'testing'           => 'Pregnancy testing Kits',
    'albumin'    => 'Urine albumin and sugar testing kit',
    'OCPs'                => 'OCPs',
    'pills' => 'EC pills',
    'IUCDs'         => 'IUCDs',
        'napkins'         => 'Sanitary napkins',

];

$data = [];
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

// Loop through each field and get yes/no counts
foreach ($fields as $col => $label) {
    $query = "
        SELECT 
            SUM(CASE WHEN `$col` = 'yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$col` = 'no' THEN 1 ELSE 0 END) AS no_count
        FROM health_center_inspection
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

// Output as JSON (array of arrays)
echo json_encode($data);
?>
