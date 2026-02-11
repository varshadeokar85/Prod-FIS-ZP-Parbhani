<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include('include/conn.php');

function sanitizeInput($conn, $data) {
    if ($data === null) return null; 
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $conn->real_escape_string($data);
}

function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (empty($base64Data) || strpos($base64Data, 'base64,') === false) {
        return false;
    }

    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            error_log("Failed to create directory: " . $uploadDir); 
            return false;
        }
    }
    if (!is_writable($uploadDir)) {
         error_log("Directory not writable: " . $uploadDir); 
    }


    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) return false; 

    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1] ?? 'jpeg'; 
    $image_type = preg_replace('/[^a-zA-Z0-9]/', '', $image_type); 
    $image_base64 = base64_decode($image_parts[1], true);
    if ($image_base64 === false) {
        error_log("Failed to base64 decode image data.");
        return false;
    }

    $fileName = uniqid('img_', true) . '.' . $image_type;
    $filePath = $uploadDir . $fileName;
    $relativeFilePath = '/' . $filePath;

    if (file_put_contents($filePath, $image_base64)) {
        return $relativeFilePath;
    } else {
        error_log("Failed to save image file: " . $filePath); 
        return false;
    }
}
$columns = ['form_id', 'healthFacility', 'Functioning', 'Builiding', 'Staff', 'Quarters', 'categories', 'Electricity', 'Running', 'Clean', 'labour', 'labourroom', 'wards', 'Separate', 'box', 'mechanisms', 'testing', 'albumin', 'OCPs', 'pills', 'IUCDs', 'napkins', 'availability', 'IFA', 'blue', 'syrup', 'Vit', 'ORS', 'Sulphate', 'Oxytocin', 'antibiotics', 'Diabetes', 'Vaccine', 'testingkit', 'sugar', 'ocps1', 'pills1', 'IUCDs1', 'napkins1', 'roads', 'Citizen', 'Timings', 'services', 'Posters', 'JSSK', 'Schedule', 'entitlements', 'Other', 'anmNumber', 'twoanmNumber', 'mpwmale', 'otherai', 'pharmacist', 'PHN', 'others1', 'humanShera', 'BP', 'ILR', 'Freezer1', 'remark1', 'OPD1', 'OPD2', 'OPD3', 'OPD4', 'OPD5', 'OPD6', 'Registration1', 'Registration2', 'Registration3', 'ANC1', 'ANC2', 'ANC3', 'delivery1', 'delivery2', 'delivery3', 'conducted1', 'conducted2', 'conducted3', 'weighadult1', 'weighadult2', 'weighadult3', 'Insertions1', 'Insertions2', 'Insertions3', 'Tubectomy1', 'Tubectomy2', 'Tubectomy3', 'Vasectomy1', 'Vasectomy2', 'Vasectomy3', 'Minilap1', 'Minilap2', 'Minilap3', 'rbsk1', 'rbsk2', 'rbsk3', 'q13', 'feeding', 'q14', 'Hepatitis', 'q15', 'IYCF', 'q16', 'Family', 'q17', 'stay', 'q18', 'discharge', 'q19', 'Transfer', 'q20', 'provided', 'q21', 'Maternal', 'q22', 'Still', 'q23', 'port', 'q24', 'Infant', 'OPDRegister1', 'OPDRegister2', 'OPDRegister3', 'IPDRegister1', 'IPDRegister2', 'IPDRegister3', 'ANCRegister1', 'ANCRegister2', 'ANCRegister3', 'PNCRegister1', 'PNCRegister2', 'PNCRegister3', 'pregnantwomen1', 'pregnantwomen2', 'pregnantwomen3', 'DeliveryRegister1', 'DeliveryRegister2', 'DeliveryRegister3', 'Partographs1', 'Partographs2', 'Partographs3', 'OTRegister1', 'OTRegister2', 'OTRegister3', 'FPRegister1', 'FPRegister2', 'FPRegister3', 'Microplan1', 'Microplan2', 'Microplan3', 'Stock1', 'Stock2', 'Stock3', 'ReferralRegisters1', 'ReferralRegisters2', 'ReferralRegisters3', 'underJSY1', 'underJSY2', 'underJSY3', 'expenditure1', 'expenditure2', 'expenditure3', 'severely1', 'severely2', 'severely3', 'RKSexpenditure1', 'RKSexpenditure2', 'RKSexpenditure3', 'control1', 'facility1', 'facility2', 'facility3', 'facility4', 'Inter1', 'Inter2', 'Inter3', 'dropback1', 'dropback2', 'dropback3', 'dropback4', 'sec9_remark', 'LabServices', 'latitude_1', 'longitude_1',  'latitude_2', 'longitude_2' , 'latitude_3', 'longitude_3','latitude_4', 'longitude_4'
];

$form_id = $_POST['form_id'];
$inspDate =  date("Y-m-d");
$cols = [];
$vals = [];
$cols[] = "inspection_date";
$vals[] = "'" . mysqli_real_escape_string($conn, $inspDate) . "'";

// Collect images
$imageFilenames = [];
$imageColumn = [];

for ($i = 1; $i <= 4; $i++) {
    $imgKey = "image_filename_$i";
    $existingImgKey = "existing_image_$i";

    $imageFilenames[$i] = null;
    $imageColumn[$i] = $imgKey;

    if (!empty($_POST[$imgKey]) && strpos($_POST[$imgKey], 'base64,') !== false) {
        $savedFilename = saveBase64Image($_POST[$imgKey]);
        if ($savedFilename) {
            $imageFilenames[$i] = sanitizeInput($conn, $savedFilename);
        } else {
            $_SESSION['message'] = "फोटो $i जतन करण्यात अयशस्वी.";
            $_SESSION['icon'] = "error";
            header("Location: school_report.php");
            exit();
        }
    } elseif (!empty($_POST[$existingImgKey])) {
        $imageFilenames[$i] = sanitizeInput($conn, $_POST[$existingImgKey]);
    }
}

// Add other normal columns
foreach ($columns as $column) {
    // Skip image fields, ते आपण खाली add करू
    if (!preg_match('/^image_filename_[1-4]$/', $column)) {
        $cols[] = $column;
        $vals[] = "'" . mysqli_real_escape_string($conn, $_POST[$column] ?? '') . "'";
    }
}

// Add image columns separately
foreach ($imageFilenames as $i => $filename) {
    $cols[] = $imageColumn[$i];
    $vals[] = "'" . mysqli_real_escape_string($conn, $filename ?? '') . "'";
}

// print_r($cols);
  $sql = "INSERT INTO health_center_inspection (" . implode(", ", $cols) . ") 
        VALUES (" . implode(", ", $vals) . ")";
// die();
        $query = mysqli_query($conn, $sql) or die("Something Went wrong ,Please contact development team");
        
        $queryStatus = mysqli_query($conn,"UPDATE arogya_kendra_visit SET status='Completed' WHERE id='$form_id' ");
        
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
    header("Location: arogyaform_report.php"); 
    exit(); 


?>