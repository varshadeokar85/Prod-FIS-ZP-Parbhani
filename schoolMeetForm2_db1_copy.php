<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include('include/conn.php');

$columns = [
   'form_id', 'taluka','village','school_name','udise_code', 'pathsankhya_C1', 'pathsankhya_C2', 'pathsankhya_C3', 'pathsankhya_C4', 'pathsankhya_C5', 'pathsankhya_C6', 'pathsankhya_C7', 
   'pathsankhya_C8', 'pathsankhya_C9', 'pathsankhya_C10', 'pathsankhya_CEkun', 'presentStudents_C1', 'presentStudents_C2', 'presentStudents_C3', 'presentStudents_C4', 'presentStudents_C5',
   'presentStudents_C6', 'presentStudents_C7', 'presentStudents_C8', 'presentStudents_C9', 'presentStudents_C10', 'presentStudents_CEkun', 'absentStudents_C1', 'absentStudents_C2', 'absentStudents_C3',
    'absentStudents_C4', 'absentStudents_C5', 'absentStudents_C6', 'absentStudents_C7', 'absentStudents_C8', 'absentStudents_C9', 'absentStudents_C10', 'absentStudents_CEkun', 'pAbsentStudents_C1', 
    'pAbsentStudents_C2', 'pAbsentStudents_C3', 'pAbsentStudents_C4', 'pAbsentStudents_C5', 'pAbsentStudents_C6', 'pAbsentStudents_C7', 'pAbsentStudents_C8', 'pAbsentStudents_C9', 'pAbsentStudents_C10', 
    'pAbsentStudents_CEkun', 'ekun_C1', 'ekun_C2', 'ekun_C3', 'ekun_C4', 'ekun_C5', 'ekun_C6', 'ekun_C7', 'ekun_C8', 'ekun_C9', 'ekun_C10', 'ekun_CEkun', 'last_working_date', 'student_filledMDM', 'toilet_clean', 
    'class_cleanliness', 'visited_class1', 'visited_class2', 'visited_class3', 'visited_class4', 'visited_class5', 'visited_class6', 'visited_class7', 'visited_class8', 'visited_class9', 'visited_class10', 'properRedingSt_C1',
    'properRedingSt_C2', 'properRedingSt_C3', 'properRedingSt_C4', 'properRedingSt_C5', 'properRedingSt_C6', 'properRedingSt_C7', 'properRedingSt_C8', 'properRedingSt_C9', 'properRedingSt_C10', 'properRedingSt_CEkun', 
    'partiallySolved_C1', 'partiallySolved_C2', 'partiallySolved_C3', 'partiallySolved_C4', 'partiallySolved_C5', 'partiallySolved_C6', 'partiallySolved_C7', 'partiallySolved_C8', 'partiallySolved_C9', 'partiallySolved_C10', 
    'partiallySolved_CEkun', 'unsolvableStudent_C1', 'unsolvableStudent_C2', 'unsolvableStudent_C3', 'unsolvableStudent_C4', 'unsolvableStudent_C5', 'unsolvableStudent_C6', 'unsolvableStudent_C7', 'unsolvableStudent_C8', 
    'unsolvableStudent_C9', 'unsolvableStudent_C10', 'unsolvableStudent_CEkun', 'mathProperRedingSt_C1', 'mathProperRedingSt_C2', 'mathProperRedingSt_C3', 'mathProperRedingSt_C4', 'mathProperRedingSt_C5', 'mathProperRedingSt_C6', 
    'mathProperRedingSt_C7', 'mathProperRedingSt_C8', 'mathProperRedingSt_C9', 'mathProperRedingSt_C10', 'mathProperRedingSt_CEkun', 'mathPartiallySolved_C1', 'mathPartiallySolved_C2', 'mathPartiallySolved_C3', 'mathPartiallySolved_C4', 
    'mathPartiallySolved_C5', 'mathPartiallySolved_C6', 'mathPartiallySolved_C7', 'mathPartiallySolved_C8', 'mathPartiallySolved_C9', 'mathPartiallySolved_C10', 'mathPartiallySolved_CEkun', 'mathUnsolvableStudent_C1', 'mathUnsolvableStudent_C2', 'mathUnsolvableStudent_C3', 'mathUnsolvableStudent_C4', 'mathUnsolvableStudent_C5', 'mathUnsolvableStudent_C6', 'mathUnsolvableStudent_C7', 'mathUnsolvableStudent_C8', 'mathUnsolvableStudent_C9', 'mathUnsolvableStudent_C10', 'mathUnsolvableStudent_CEkun', 'engProperRedingSt_C1', 'engProperRedingSt_C2', 'engProperRedingSt_C3', 'engProperRedingSt_C4', 'engProperRedingSt_C5', 'engProperRedingSt_C6', 'engProperRedingSt_C7', 'engProperRedingSt_C8', 'engProperRedingSt_C9', 'engProperRedingSt_C10', 'engProperRedingSt_CEkun', 'engPartiallySolved_C1', 'engPartiallySolved_C2', 'engPartiallySolved_C3', 'engPartiallySolved_C4', 'engPartiallySolved_C5', 'engPartiallySolved_C6', 'engPartiallySolved_C7', 'engPartiallySolved_C8', 'engPartiallySolved_C9', 'engPartiallySolved_C10', 'engPartiallySolved_CEkun', 'engUnsolvableStudent_C1', 'engUnsolvableStudent_C2', 'engUnsolvableStudent_C3', 'engUnsolvableStudent_C4', 'engUnsolvableStudent_C5', 'engUnsolvableStudent_C6', 'engUnsolvableStudent_C7', 'engUnsolvableStudent_C8', 'engUnsolvableStudent_C9', 'engUnsolvableStudent_C10', 'engUnsolvableStudent_CEkun', 'word4to5Writing_C1', 'word4to5Writing_C2', 'word4to5Writing_C3', 'word4to5Writing_C4', 'word4to5Writing_C5', 'word4to5Writing_C6', 'word4to5Writing_C7', 'word4to5Writing_C8', 'word4to5Writing_C9', 'word4to5Writing_C10', 'word4to5Writing_CEkun', 'word2to3Writing_C1', 'word2to3Writing_C2', 'word2to3Writing_C3', 'word2to3Writing_C4', 'word2to3Writing_C5', 'word2to3Writing_C6', 'word2to3Writing_C7', 'word2to3Writing_C8', 'word2to3Writing_C9', 'word2to3Writing_C10',
    'word2to3Writing_CEkun', 'word0to1Writing_C1', 'word0to1Writing_C2', 'word0to1Writing_C3', 'word0to1Writing_C4', 'word0to1Writing_C5', 'word0to1Writing_C6', 'word0to1Writing_C7', 'word0to1Writing_C8', 'word0to1Writing_C9', 'word0to1Writing_C10', 'word0to1Writing_CEkun', 'q10', 'q11', 'q12', 'q13', 'q14', 'q15', 'q16', 'q17', 'q18', 'q19', 'q20', 'q21_1', 'q21_2', 'q21_3', 'q22', 'q23', 'q24', 'q25_photo', 'inspectionOfficerSignature', 'headmasterSignature',
   'visit_photo_1', 'latitude_1', 'longitude_1', 
   'visit_photo_2', 'latitude_2', 'longitude_2',
   'visit_photo_3', 'latitude_3', 'longitude_3',
   'visit_photo_4', 'latitude_4', 'longitude_4'
];

$inspDate =  date("Y-m-d");
$cols = [];
$vals = [];
$cols[] = "inspection_date";
$vals[] = "'" . mysqli_real_escape_string($conn, $inspDate) . "'";

foreach ($columns as $column) {
    $cols[] = $column;

    // Condition 1: Handle regular file uploads (signatures, etc.)
    if ($column === 'inspectionOfficerSignature' || $column === 'headmasterSignature' || $column === 'q25_photo') {
       if (isset($_FILES[$column]) && $_FILES[$column]['error'] === UPLOAD_ERR_OK) {
            $originalName = basename($_FILES[$column]['name']);
            $uniquePrefix = rand(1000000000, 9999999999); 
            $fileName = $uniquePrefix . "_" . $originalName;
            $uploadPath = "document/" . $fileName;

            if (move_uploaded_file($_FILES[$column]['tmp_name'], $uploadPath)) {
                $vals[] = "'" . mysqli_real_escape_string($conn, $fileName) . "'";
            } else {
                $vals[] = "''";
            }
        } else {
            $vals[] = "''";
        }
    } 
    // Condition 2: Handle the new live camera photos
    elseif (strpos($column, 'visit_photo_') === 0) {
        // Example: $column is 'visit_photo_1'
        $photo_index = substr($column, -1); // Gets the '1'
        $imageData = $_POST['captured_image_data_' . $photo_index] ?? '';

        if (!empty($imageData)) {
            list($type, $data) = explode(';', $imageData);
            list(, $data)      = explode(',', $data);
            $decodedData = base64_decode($data);
            
            $formId = $_POST['form_id'] ?? 'unknown';
            $filename = 'livevisit_' . $formId . '_' . $photo_index . '_' . uniqid() . '.jpg';
            $uploadDir = 'uploads/visit_photos/';
            if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }
            $filepath = $uploadDir . $filename;
            
            if (file_put_contents($filepath, $decodedData)) {
                $vals[] = "'" . mysqli_real_escape_string($conn, $filename) . "'";
            } else {
                $vals[] = "NULL"; // Use NULL if saving fails
            }
        } else {
            $vals[] = "NULL"; // Use NULL if no image was sent
        }
    }
    // Condition 3: Handle all other normal text/number fields
    else {
        $vals[] = "'" . mysqli_real_escape_string($conn, $_POST[$column] ?? '') . "'";
    }
}

// print_r($cols);
$form_id = $_POST['form_id'];
 $sql = "INSERT INTO school_visit_details (" . implode(", ", $cols) . ") 
        VALUES (" . implode(", ", $vals) . ")";

        $query = mysqli_query($conn, $sql) or die("Something Went wrong ,Please contact development team");
        
        $queryStatus = mysqli_query($conn,"UPDATE school_visit SET status='Completed' WHERE id='$form_id' ");

  if ($query) {
        if ($conn->affected_rows > 0) {
            $_SESSION['message'] = "भेटीची नोंद झाली आहे !";
            $_SESSION['icon'] = "success";
        } else {
            $_SESSION['message'] = "नोंद सापडली नाही किंवा कोणताही बदल केला गेला नाही.";
             $_SESSION['icon'] = "info";
        } 
    }
    else {
        $_SESSION['message'] = "त्रुटी: Update failed."; 
        $_SESSION['icon'] = "error";
        error_log("SQL Error: " . $conn->error . " | Query: " . $sql);
    }

    $conn->close();
    header("Location: school_report.php"); 
    exit(); 


?>