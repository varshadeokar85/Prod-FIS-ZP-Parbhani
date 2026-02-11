<?php
session_start();
include('conn.php');

if(!headers_sent()) {
    if ($_COOKIE['punch_in'] == "00:00:00" || $_COOKIE['punch_out'] != "00:00:00") { 
        $time = date('H:i:s');
        setcookie("punch_in", $time, time() + (86400 * 30), "/");
        setcookie("punch_out","00:00:00", time() + (86400 * 30), "/");
    } else {
        $time = date('H:i:s');
        setcookie("punch_out", $time, time() + (86400 * 30), "/");
    }
} else {
    echo "Headers already sent to server";
}

include('function.php');

function alertAndRedirect($message, $redirectUrl) {
    echo "<script>alert('$message'); window.location='$redirectUrl';</script>";
    exit;
}

function getUserDetails($dbconnect, $user) {
    $stmt = $dbconnect->prepare("SELECT name, village, taluka, office_id, ac_manhour FROM employee_master WHERE mobile_number = ?");
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function saveImage($imageData) {
    $filename = "FILE_IMG" . rand() . ".jpg";
    $image_parts = explode(";base64,", $imageData);
    if (count($image_parts) === 2) {
        $image_base64 = base64_decode($image_parts[1]);
        if ($image_base64 !== false) {
            file_put_contents("selfies/$filename", $image_base64);
            return $filename;
        }
    }
    return null;
    return $filename;
}

function insertAttendance($dbconnect, $data) {
    extract($data);
    $stmt = $dbconnect->prepare("INSERT INTO buffer_table (date, intime, user, village, taluka, office_id, mobileNumber, latitude, longitude, ac_manhour, p_office, category, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("sssssssdsssss", $date, $time, $name, $village, $taluka, $office_id, $user, $lat, $long, $ac_manhour, $ofc, $category, $filename);
    return $stmt->execute();
}

function updateAttendance($dbconnect, $data) {
    extract($data);
    $stmt = $dbconnect->prepare("UPDATE buffer_table SET outtime = ?, o_ofc = ?, o_lat = ?, o_long = ?, manhours = ?, outImage = ? WHERE mobileNumber = ? AND date = ? AND id = ?");
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param("ssssssssi", $time, $ofc, $lat, $long, $pass, $filename, $user, $date, $sr_no);
    return $stmt->execute();
}

$user = $_COOKIE['usname'] ?? '';
$lat = $_POST['lat'] ?? '';
$long = $_POST['long'] ?? '';
$ofc = $_POST['ofc'] ?? '';
$captured_image_data = $_POST['captured_image_data'] ?? '';

if (empty($lat)) {
    alertAndRedirect('Something went wrong, please try again', 'Homepage.php');
}

$date = date('Y-m-d');
$time = date("H:i:s");
$day = date('D');
$category = ($day == "Sun" || $_COOKIE['forced_link'] == "SET") ? ($_COOKIE['forced_link'] == "SET" ? "forced" : "holiday") : "";

$stmt = $dbconnect->prepare("SELECT id, intime, manhours FROM buffer_table WHERE date = ? AND mobileNumber = ? ORDER BY id DESC LIMIT 1");
if (!$stmt) {
    alertAndRedirect('Database error: ' . $dbconnect->error, 'Homepage.php');
}
$stmt->bind_param("ss", $date, $user);
$stmt->execute();
$result = $stmt->get_result();
$attendance = $result->fetch_assoc();

$userDetails = getUserDetails($dbconnect, $user);
if ($userDetails === null) {
    alertAndRedirect('Failed to retrieve user details', 'Homepage.php');
}

if ($attendance['manhours'] !== NULL || $result->num_rows == 0) {
    
    $filename = "FILE_IMG" . rand() . ".jpg";
    $image_parts = explode(";base64,", $_POST['captured_image_data']);
    $image_base64 = base64_decode($image_parts[1]);
    file_put_contents("selfies/$filename", $image_base64);

    /*$filename = saveImage($captured_image_data);
    if ($filename === null) {
        alertAndRedirect('Image processing failed, please try again', 'Homepage.php');
    }*/

    $data = array_merge($userDetails, [
        'date' => $date,
        'time' => $time,
        'user' => $user,
        'lat' => $lat,
        'long' => $long,
        'ofc' => $ofc,
        'category' => $category,
        'filename' => $filename
    ]);
    if (insertAttendance($dbconnect, $data)) {
        echo "<script>sweetalert('{$userDetails['name']} Punched In Successfully', 'Homepage.php');</script>";
    } else {
        alertAndRedirect('Failed to punch in, please try again', 'Homepage.php');
    }
} else {
    $sr_no = $attendance['id'];
    $ent = $attendance['intime'];
    $difference = strtotime($time) - strtotime($ent);
    $pass = sprintf("%02d:%02d:%02d", ($difference / 3600), ($difference / 60 % 60), ($difference % 60));
    /*$filename = saveImage($captured_image_data);
    if ($filename === null) {
        alertAndRedirect('Image processing failed, please try again', 'Homepage.php');
    }*/
    
    $filename = "FILE_IMG" . rand() . ".jpg";
    $image_parts = explode(";base64,", $_POST['captured_image_data']);
    $image_base64 = base64_decode($image_parts[1]);
    file_put_contents("selfies/$filename", $image_base64);

    $data = [
        'time' => $time,
        'ofc' => $ofc,
        'lat' => $lat,
        'long' => $long,
        'pass' => $pass,
        'filename' => $filename,
        'user' => $user,
        'date' => $date,
        'sr_no' => $sr_no
    ];
    if (updateAttendance($dbconnect, $data)) {
        echo "<script>sweetalert('{$userDetails['name']} Punched Out Successfully', 'Homepage.php');</script>";
    } else {
        alertAndRedirect('Failed to punch out, please try again', 'Homepage.php');
    }
}
?>