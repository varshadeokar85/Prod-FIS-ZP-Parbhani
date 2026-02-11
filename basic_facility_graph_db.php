

<?php
header('Content-Type: application/json');

// Include your database connection
include('include/conn.php');

// Field list with Marathi labels
$fields = [
    'drinking_water'        => 'ओ.पी.डी आणि वॉर्डमध्ये पिण्याच्या पाण्याची व्यवस्था आहे का ?',
    'telephone'             => 'दूरध्वनी (Telephone) ची सुविधा उपलब्ध आहे का ?',
    'generator_inverter'    => 'जनरेटर / इन्व्हर्टर ची सुविधा आहे का ?',
    'vehicle'               => 'वाहनाची उपलब्धता आहे का ?',
    'computer_internet'     => 'संगणक व इंटरनेटची सुविधा आहे का ?',
    'solar_water_heater'    => 'सौर जलतापक प्रणाली उपलब्ध आहे का ?',
];


$data = [];

// Loop through each field and get yes/no counts
foreach ($fields as $col => $label) {
    $query = "
        SELECT 
            SUM(CASE WHEN `$col` = 'yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$col` = 'no' THEN 1 ELSE 0 END) AS no_count
        FROM arogya_kendra_visit
    ";

    if ($stmt = $conn->prepare($query)) {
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
        error_log("Database query error for field: $col");
    }
}

$conn->close();

// Output as JSON (array of arrays)
echo json_encode($data);
?>



