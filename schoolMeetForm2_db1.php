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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        $_SESSION['message'] = "Database Connection Error: " . $conn->connect_error;
        $_SESSION['icon'] = "error";
        error_log("Database Connection Error: " . $conn->connect_error);
        header("Location: school_report.php"); 
        exit();
    }

    if (!isset($_POST['school_visit_id']) || !is_numeric($_POST['school_visit_id'])) {
         $_SESSION['message'] = "Error: Invalid School Visit ID for update.";
         $_SESSION['icon'] = "error";
         header("Location: school_report.php");
         exit();
    }
    $id = sanitizeInput($conn, $_POST['school_visit_id']);

    $text_fields = [
        'school_name',
        'approvedTeachers', 'workingTeachers', 'femaleCount',
        'maleCount', 'vacantTeachers', 'presentteachers', 'visitedClass',
        'grade', 'section', 'boysCount', 'girlsCount', 'totalCount',
        'attendancePercentage', 'boysPresent', 'girlsPresent', 'totalPresent',
        'attendancePercentagePresent', 'boysAbsent', 'girlsAbsent',
        'totalAbsent', 'attendancePercentageAbsent',
        'reading_feedback', 'writing_feedback', 'math_feedback', 'remark'
    ];
    $facility_fields = [];
    $image_fields = []; 
    $geo_fields = []; 

    $sanitized_data = [];

    foreach ($text_fields as $field) {
        $sanitized_data[$field] = isset($_POST[$field]) ? sanitizeInput($conn, $_POST[$field]) : null;
    }

    $inspection_officer = isset($_SESSION['username']) ? sanitizeInput($conn, $_SESSION['username']) : ''; 
    $facilities = [];
    for ($i = 1; $i <= 12; $i++) {
        $key = "facility$i";
        $value = isset($_POST[$key]) ? sanitizeInput($conn, $_POST[$key]) : 'no';
        $facilities[$key] = ($value === 'yes') ? 'yes' : 'no'; 
    }

    $imageFilenames = [];
    $latitudes = [];
    $longitudes = [];

    for ($i = 1; $i <= 4; $i++) {
        $imgKey = "captured_image_data_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";
        $existingImgKey = "existing_image_$i";

        $lat = isset($_POST[$latKey]) ? filter_var($_POST[$latKey], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $lon = isset($_POST[$lonKey]) ? filter_var($_POST[$lonKey], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $latitudes[$i] = ($lat !== false && $lat !== null) ? sanitizeInput($conn, $lat) : null; // Sanitize again after filtering
        $longitudes[$i] = ($lon !== false && $lon !== null) ? sanitizeInput($conn, $lon) : null;

        $imageFilenames[$i] = null; 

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

    $sql = "UPDATE school_visit SET
                approvedTeachers = " . ($sanitized_data['approvedTeachers'] ?? 'NULL') . ",
                workingTeachers = " . ($sanitized_data['workingTeachers'] ?? 'NULL') . ",
                femaleCount = " . ($sanitized_data['femaleCount'] ?? 'NULL') . ",
                maleCount = " . ($sanitized_data['maleCount'] ?? 'NULL') . ",
                femaleTeachers = " . ($sanitized_data['vacantTeachers'] ?? 'NULL') . ",
                presentteachers = " . ($sanitized_data['presentteachers'] ?? 'NULL') . ",
                visitedClass = " . ($sanitized_data['visitedClass'] ?? 'NULL') . ",
                grade = '" . ($sanitized_data['grade'] ?? '') . "',
                section = '" . ($sanitized_data['section'] ?? '') . "',
                boysCount = " . ($sanitized_data['boysCount'] ?? 'NULL') . ",
                girlsCount = " . ($sanitized_data['girlsCount'] ?? 'NULL') . ",
                totalCount = " . ($sanitized_data['totalCount'] ?? 'NULL') . ",
                attendancePercentage = " . ($sanitized_data['attendancePercentage'] ?? 'NULL') . ",
                boysPresent = " . ($sanitized_data['boysPresent'] ?? 'NULL') . ",
                girlsPresent = " . ($sanitized_data['girlsPresent'] ?? 'NULL') . ",
                totalPresent = " . ($sanitized_data['totalPresent'] ?? 'NULL') . ",
                attendancePercentagePresent = " . ($sanitized_data['attendancePercentagePresent'] ?? 'NULL') . ",
                boysAbsent = " . ($sanitized_data['boysAbsent'] ?? 'NULL') . ",
                girlsAbsent = " . ($sanitized_data['girlsAbsent'] ?? 'NULL') . ",
                totalAbsent = " . ($sanitized_data['totalAbsent'] ?? 'NULL') . ",
                attendancePercentageAbsent = " . ($sanitized_data['attendancePercentageAbsent'] ?? 'NULL') . ",
                facility1 = '" . ($facilities['facility1'] ?? 'no') . "',
                facility2 = '" . ($facilities['facility2'] ?? 'no') . "',
                facility3 = '" . ($facilities['facility3'] ?? 'no') . "',
                facility4 = '" . ($facilities['facility4'] ?? 'no') . "',
                facility5 = '" . ($facilities['facility5'] ?? 'no') . "',
                facility6 = '" . ($facilities['facility6'] ?? 'no') . "',
                facility7 = '" . ($facilities['facility7'] ?? 'no') . "',
                facility8 = '" . ($facilities['facility8'] ?? 'no') . "',
                facility9 = '" . ($facilities['facility9'] ?? 'no') . "',
                facility10 = '" . ($facilities['facility10'] ?? 'no') . "',
                facility11 = '" . ($facilities['facility11'] ?? 'no') . "',
                facility12 = '" . ($facilities['facility12'] ?? 'no') . "',
                reading_feedback = '" . ($sanitized_data['reading_feedback'] ?? '') . "',
                writing_feedback = '" . ($sanitized_data['writing_feedback'] ?? '') . "',
                math_feedback = '" . ($sanitized_data['math_feedback'] ?? '') . "',
                remark = '" . ($sanitized_data['remark'] ?? '') . "',
                image_filename_1 = " . ($imageFilenames[1] ? "'" . $imageFilenames[1] . "'" : 'NULL') . ",
                image_filename_2 = " . ($imageFilenames[2] ? "'" . $imageFilenames[2] . "'" : 'NULL') . ",
                image_filename_3 = " . ($imageFilenames[3] ? "'" . $imageFilenames[3] . "'" : 'NULL') . ",
                image_filename_4 = " . ($imageFilenames[4] ? "'" . $imageFilenames[4] . "'" : 'NULL') . ",
                latitude_1 = " . ($latitudes[1] ?? 'NULL') . ",
                latitude_2 = " . ($latitudes[2] ?? 'NULL') . ",
                latitude_3 = " . ($latitudes[3] ?? 'NULL') . ",
                latitude_4 = " . ($latitudes[4] ?? 'NULL') . ",
                longitude_1 = " . ($longitudes[1] ?? 'NULL') . ",
                longitude_2 = " . ($longitudes[2] ?? 'NULL') . ",
                longitude_3 = " . ($longitudes[3] ?? 'NULL') . ",
                longitude_4 = " . ($longitudes[4] ?? 'NULL') . ",
                status = 'Completed',
                updated_date = NOW()
            WHERE id = $id";
 
    if ($conn->query($sql) === TRUE) {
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

} else {
    $_SESSION['message'] = "Invalid request method.";
    $_SESSION['icon'] = "warning";
    header("Location: school_report.php"); 
    exit();
}
?>