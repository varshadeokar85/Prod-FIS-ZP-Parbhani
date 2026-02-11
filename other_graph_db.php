

<?php
header('Content-Type: application/json');

// Include your database connection
include('include/conn.php');

// Field list with Marathi labels
$fields = [
    'weight_machine_bp'        => 'Weight machine , BP Apparatus , HB meter , उंची मोजण्याची सुविधा आहे का ?',
    'delivery_room_swachata'   => 'डिलीव्हरी रुम , शस्त्रकिया कक्ष , वार्ड , ओ.पी.डी कक्षात स्वच्छता आहे का ?',
    'karmachari_ganveshat'     => 'कर्मचारी गणवशात आहेत का ?',
    'iec_material'             => 'आय.ई.सी. गटेरीअल व्यवस्थित लावले आहे का ?',
    'arv_asv_satha'            => 'ARV / ASV चा पुरेसा साठा उपलब्ध आहे का ?',
    'ort_corner'               => 'ORT Corner',
    'pani_namune_tapasani'     => 'पाणी नगुने तपासणी , टीसीएल नमुने तपासणी , मासीक ह . अहवाल आहेत का ?',
];


$data = [];
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
// Loop through each field and get yes/no counts
foreach ($fields as $col => $label) {
    $query = "
        SELECT 
            SUM(CASE WHEN `$col` = 'yes' THEN 1 ELSE 0 END) AS yes_count,
            SUM(CASE WHEN `$col` = 'no' THEN 1 ELSE 0 END) AS no_count
        FROM arogya_kendra_visit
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



