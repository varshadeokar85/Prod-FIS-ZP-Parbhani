<?php
session_start();
include('../conn.php');
include('../function.php');

function alertAndRedirect($message, $redirectUrl) {
    echo "<script>alert('$message'); window.location='$redirectUrl';</script>";
    exit;
}

function getUserDetailsAsync($dbconnect, $user) {
    $query = "SELECT name, village, taluka, office_id, ac_manhour FROM employee_master WHERE mobile_number = '$user'";
    return $dbconnect->query($query, MYSQLI_ASYNC);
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
}

function insertAttendanceAsync($dbconnect, $data) {
    extract($data);
    $query = "INSERT INTO attendance (date, intime, user, village, taluka, office_id, mobileNumber, latitude, longitude, ac_manhour, p_office, category, image) VALUES ('$date', '$time', '$name', '$village', '$taluka', '$office_id', '$user', $lat, $long, '$ac_manhour', '$ofc', '$category', '$filename')";
    return $dbconnect->query($query, MYSQLI_ASYNC);
}

function updateAttendanceAsync($dbconnect, $data) {
    extract($data);
    $query = "UPDATE attendance SET outtime = '$time', o_ofc = '$ofc', o_lat = $lat, o_long = $long, manhours = '$pass', outImage = '$filename' WHERE mobileNumber = '$user' AND date = '$date' AND id = $sr_no";
    return $dbconnect->query($query, MYSQLI_ASYNC);
}

function getAttendanceAsync($dbconnect, $date, $user) {
    $query = "SELECT id, intime, manhours FROM attendance WHERE date = '$date' AND mobileNumber = '$user' ORDER BY id DESC LIMIT 1";
    return $dbconnect->query($query, MYSQLI_ASYNC);
}

$user = $_SESSION['usname'] ?? '';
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
$category = ($day == "Sun" || $_SESSION['forced_link'] == "SET") ? ($_SESSION['forced_link'] == "SET" ? "forced" : "holiday") : "";

// Initiate asynchronous queries
$attendance_query = getAttendanceAsync($dbconnect, $date, $user);
$user_details_query = getUserDetailsAsync($dbconnect, $user);

// Collect asynchronous query results
$all_links = [$dbconnect];
$results = [];
$errors = [];
$processed = 0;

do {
    $ready = mysqli_poll($all_links, $all_links, $all_links, 1);
    if ($ready) {
        foreach ($all_links as $link) {
            $result = $link->reap_async_query();
            if ($result) {
                $results[] = $result;
                $processed++;
            } else {
                $errors[] = $link->error;
            }
        }
    }
} while ($processed < count($all_links));

// Check and fetch results
if (isset($results[0])) {
    $attendance = $results[0]->fetch_assoc();
} else {
    $attendance = null;
}

if (isset($results[1])) {
    $userDetails = $results[1]->fetch_assoc();
} else {
    $userDetails = null;
}

if ($attendance === null || $userDetails === null) {
    alertAndRedirect('Failed to retrieve data, please try again', 'Homepage.php');
}

if ($attendance['manhours'] !== null || $results[0]->num_rows == 0) {
    $filename = saveImage($captured_image_data);
    if ($filename === null) {
        alertAndRedirect('Image processing failed, please try again', 'Homepage.php');
    }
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
    if (insertAttendanceAsync($dbconnect, $data)) {
        echo "<script>sweetalert('{$userDetails['name']} Punched In Successfully', 'Homepage.php');</script>";
    } else {
        alertAndRedirect('Failed to punch in, please try again', 'Homepage.php');
    }
} else {
    $sr_no = $attendance['id'];
    $ent = $attendance['intime'];
    $difference = strtotime($time) - strtotime($ent);
    $pass = sprintf("%02d:%02d:%02d", ($difference / 3600), ($difference / 60 % 60), ($difference % 60));
    $filename = saveImage($captured_image_data);
    if ($filename === null) {
        alertAndRedirect('Image processing failed, please try again', 'Homepage.php');
    }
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
    if (updateAttendanceAsync($dbconnect, $data)) {
        echo "<script>sweetalert('{$userDetails['name']} Punched Out Successfully', 'Homepage.php');</script>";
    } else {
        alertAndRedirect('Failed to punch out, please try again', 'Homepage.php');
    }
}
?>