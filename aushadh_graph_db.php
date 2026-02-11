<?php
header('Content-Type: application/json');

// Include your database connection
include('include/conn.php');

// Field list with Marathi labels

$fields = [
    'availability'  => 'Essential Drugs availability',
    'IFA' => ' IFA tablets',
    'blue'    => 'IFA tablets (blue) .',
    'syrup'   => 'IFA syrup with dispenser',
    'Vit'   => 'Vit A syrup .',
    'ORS' => 'ORS packets',
    'Sulphate' => 'Inj Magnesium Sulphate',
    'Oxytocin'=> 'Inj Oxytocin',
    'antibiotics' => 'Availability of antibiotics',
    'Diabetes' => 'Drugs for hypertension, Diabetes,common ailments e.g PCM,metronidazole, anti-allergic drugs etc',
    'Vaccine' => 'Adequate Vaccine Stock available.',
    'testingkit' => 'Pregnancy testing kits',
    'sugar' => 'Urine albumin and sugar testing kit',
    'ocps1' => 'OCPs',
    'pills1' => 'EC pills',
    'IUCDs1' => 'IUCDs',
    'napkins1' => 'Napkins'
];

$data = [];
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

// Loop through each field and get yes/no counts
foreach ($fields as $col => $label) {
    $query = " SELECT 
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
