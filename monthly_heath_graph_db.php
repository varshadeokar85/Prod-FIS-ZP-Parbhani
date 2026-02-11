<?php
header('Content-Type: application/json');

// Include your database connection
include('include/conn.php');

// Field list with Marathi labels
$fields = [
    'takraar_pustika'                         => 'तक्रार पुस्तीका आहे का ?',
    'rugnanchya_natewaikansathi_suvidha'     => 'रुग्णाच्या नातेवाईकांसाठी सुविधा आहे का ?',
    'parisarat_sathichya_aajarancha_pradurbhav' => 'परिसरात साथीच्या आजारांचा प्रादुर्भाव आहे का ?',
    'mata_mrutyu_sandarbh'                   => 'माता मृत्यु अर्भक मृत्यु संशोधन अहवाल आहे का ?',
    '24_taas_atyavashyak_seva'               => '२४ तास अत्यावश्यक सेवा मिळतील याची सुविधा केली आहे का ?',
    'paa_kendra_adiadchani'                  => 'प्रा.आ. केंद्राच्या अडीअडचणी बाबत उपाययोजना केली आहे का ?',
    'paa_kendramadhye_nikami_vastu'          => 'प्रा.आ. केंद्रामध्ये निकामी वस्तू आहेत का ?',
    'vaia_karmachari_atyavashyak_seva'       => 'वै.अ / कर्मचारी अत्यावश्यक सेवे करीता प्रशिक्षित आहेत का ?',
    'prashikshan_aavashyak_karmcharyache_naav' => 'प्रशिक्षण आवश्यक असलेल्या कर्मचाऱ्याचे नाव',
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

// Output as JSON (array of arrays)
echo json_encode($data);
?>
