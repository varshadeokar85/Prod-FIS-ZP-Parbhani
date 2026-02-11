<?php
session_start();
include("include/conn.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // सर्व POST data fields
    $fields = [
        "form_id","village_1","cow_1","buffalo_1","total_cattle_1","goat_1","sheep_1","total_gs_1",
        "horse_1","pig_1","hen_1","other_1","total_other_1","breeding_cow_1","breeding_buffalo_1",
        "total_breeding_1","post_1","approved_1","filled_1","vacant_1","remark_1","post_2",
        "approved_2","filled_2","vacant_2","remark_2","post_3","approved_3","filled_3","vacant_3",
        "remark_3","post_4","approved_4","filled_4","vacant_4","remark_4","post_5","approved_5",
        "filled_5","vacant_5","remark_5","record_name","construction_dept","enough_space",
        "repair_needed","rent","rent_paid","cleanliness","remark_general",
        "disease_village_1","disease_1","period_1","animals_1","affected_1","deaths_1","vaccination_1","action_1",
        "disease_village_2","disease_2","period_2","animals_2","affected_2","deaths_2","vaccination_2","action_2",
        "disease_village_3","disease_3","period_3","animals_3","affected_3","deaths_3","vaccination_3","action_3",
        "record_kept","opd_register","officer_name",
        'visit_photo_1', 'latitude_1', 'longitude_1', 
        'visit_photo_2', 'latitude_2', 'longitude_2',
        'visit_photo_3', 'latitude_3', 'longitude_3',
        'visit_photo_4', 'latitude_4', 'longitude_4'
    ];

    $form_id = $_POST['form_id'] ?? '';

    // --- Handle signature upload ---
    $signature = null;
    if (isset($_FILES['inspectionOfficerSignature']) && $_FILES['inspectionOfficerSignature']['error'] == 0) {
        $uploadDir = "uploads/signatures/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES['inspectionOfficerSignature']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['inspectionOfficerSignature']['tmp_name'], $targetPath)) {
            $signature = $targetPath;
        }
    }

    // --- Handle live camera photos ---
    for ($i=1; $i<=4; $i++) {
        $photoField = 'visit_photo_'.$i;
        $photoData = $_POST['captured_image_data_'.$i] ?? '';
        if (!empty($photoData)) {
            list($type, $data) = explode(';', $photoData);
            list(, $data)      = explode(',', $data);
            $decodedData = base64_decode($data);

            $filename = 'livevisit_'.$form_id.'_'.$i.'_'.uniqid().'.jpg';
            $uploadDir = 'uploads/visit_photos/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $filepath = $uploadDir . $filename;

            if (file_put_contents($filepath, $decodedData)) {
                $_POST[$photoField] = $filename;
            } else {
                $_POST[$photoField] = '';
            }
        } else {
            $_POST[$photoField] = $_POST['keep_existing_image_'.$i] == "1" ? $_POST[$photoField] ?? '' : '';
        }
    }

    // --- Prepare values for insert ---
   $form_id = $_POST['form_id'] ?? '';
$inspection_officer = $_SESSION['user_id'];  // <-- added

// Prepare values
$values = [];
foreach ($fields as $f) {
    $values[$f] = $_POST[$f] ?? '';
}

$columns = implode(",", $fields) . ",inspection_officer,inspectionOfficerSignature";
$placeholders = implode(",", array_fill(0, count($fields), "?")) . ",?,?";

$sql = "INSERT INTO veterinary_visit_detalis ($columns) VALUES ($placeholders)";
$stmt = $conn->prepare($sql);

$types = str_repeat("s", count($fields) + 2);

$bindValues = array_values($values);
$bindValues[] = $inspection_officer; // <-- added
$bindValues[] = $signature;          // <-- existing

$stmt->bind_param($types, ...$bindValues);

    // --- Execute insert ---
    if ($stmt->execute()) {
        // Update parent form status
        $conn->query("UPDATE veterinary_visit SET status='Completed' WHERE id='$form_id' ");

        echo "<!DOCTYPE html>
        <html lang='mr'>
        <head>
            <meta charset='UTF-8'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'भेटीची नोंद यशस्वी झाली आहे!',
                    text: 'रेकॉर्ड सेव्ह झाला!',
                    confirmButtonText: 'ठीक आहे'
                }).then(() => {
                    window.location.href = 'vaternary_Detailreport.php';
                });
            </script>
        </body>
        </html>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
