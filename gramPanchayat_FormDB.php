<?php
// DB Connection
include("include/conn.php"); 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // All fields from your big form
    $fields = [
        "form_id","general_inspection_date", "general_inspection_place", "officer_name_post",
        "clerk_name_since", "monthly_meeting_status", "gramsabha_status", "cashbook_details",
        "date_1","bank_1","post_1","hand_1",
        "date_2","bank_2","post_2","hand_2",
        "date_3","bank_3","post_3","hand_3",
        "date_4","bank_4","post_4","hand_4",
        "date_5","bank_5","post_5","hand_5",
        "date_6","bank_6","post_6","hand_6",
        "date_7","bank_7","post_7","hand_7",
        "tax_records","last_reassessment","new_reassessment1",
        "q1","q2","q3","q4",
        "scheme_name_1","work_type_1","estimated_amount_1","grant_received_1","balance_1",
        "scheme_name_2","work_type_2","estimated_amount_2","grant_received_2","balance_2",
        "scheme_name_3","work_type_3","estimated_amount_3","grant_received_3","balance_3",
        "scheme_name_4","work_type_4","estimated_amount_4","grant_received_4","balance_4",
        "scheme_name_5","work_type_5","estimated_amount_5","grant_received_5","balance_5",
        "scheme_name_6","work_type_6","estimated_amount_6","grant_received_6","balance_6",
        "work_start_date","work_end_date","current_status","next_proposal_period","remaining",
        "yojana_name_1","dilele_uddesht_1","sady_uddesht_1",
        "yojana_name_2","dilele_uddesht_2","sady_uddesht_2",
        "yojana_name_3","dilele_uddesht_3","sady_uddesht_3",
        "yojana_name_4","dilele_uddesht_4","sady_uddesht_4",
        "yojana_name_5","dilele_uddesht_5","sady_uddesht_5",
        "program_1","biogas","nindhuvar_chul","family_welfare","small_savings","employment_scheme_progress",
        "visit_photo_1", "latitude_1", "longitude_1", 
        "visit_photo_2", "latitude_2", "longitude_2",
        "visit_photo_3", "latitude_3", "longitude_3",
        "visit_photo_4", "latitude_4", "longitude_4"
    ];
    // print_r($_POST);

    // Collect form_id
    $form_id = $_POST['form_id'] ?? '';

     $signature = null;
    if (isset($_FILES['inspector_signature']) && $_FILES['inspector_signature']['error'] == 0) {
        $uploadDir = "uploads/signatures/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES['inspector_signature']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['inspector_signature']['tmp_name'], $targetPath)) {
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
// Remove inspection_officer from $fields array

// Add session user ID
$inspection_officer = $_SESSION['user_id'];

// Prepare values for insert
$values = [];
foreach ($fields as $f) {
    $values[$f] = $_POST[$f] ?? '';
}

// Add inspection_officer manually
$columns = implode(",", $fields) . ",inspection_officer,inspector_signature";
$placeholders = implode(",", array_fill(0, count($fields), "?")) . ",?,?";

$sql = "INSERT INTO gp_visit_details ($columns) VALUES ($placeholders)";
$stmt = $conn->prepare($sql);

$types = str_repeat("s", count($fields) + 2);

$bindValues = array_values($values);
$bindValues[] = $inspection_officer;
$bindValues[] = $signature;

$stmt->bind_param($types, ...$bindValues);


    // --- Execute insert ---
    if ($stmt->execute()) {
        // Update parent form status
        $conn->query("UPDATE gp_visit SET status='Completed' WHERE id='$form_id' ");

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
                    window.location.href = 'grampanchayat_Detailreport.php';
                });
            </script>
        </body>
        </html>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
