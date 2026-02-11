<?php 
session_start();
?>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
</head>
<body>
</body>
<?php

include('include/conn.php');
include('function.php');
include('include/sweatAlert.php');

$unique_id = $_SESSION['unique_id'];

    $dis = $_POST['distance'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];
    $ofc = $_POST['ofc'];

if (empty($lat)) {
    echo "<script>alert('Something went wrong, please try again');window.location='Homepage.php'</script>";
    exit;
}
date_default_timezone_set("Asia/kolkata");
$date = date('Y-m-d');
$time = date("H:i:s");
$day = date('D');
$dateTIme = date('Y-m-d H:i:s');

$attendance_var = "attendance";
$category = ($day == "Sun" || $_SESSION['forced_link'] == "SET") ? ($_SESSION['forced_link'] == "SET" ? "forced" : "holiday") : "";

$sql = mysqli_query($conn, "SELECT manhours FROM $attendance_var WHERE date='$date' AND unique_id='$unique_id' ORDER BY id DESC");
$count = mysqli_num_rows($sql);
$res_c = mysqli_fetch_assoc($sql);

if ($res_c['manhours'] != NULL || $count == 0) {

    $inf = mysqli_query($conn, "SELECT name, office_id, ac_manhour FROM staff_master WHERE unique_id='$unique_id'");
    $resin = mysqli_fetch_assoc($inf);

    $filename = "FILE_IMG" . rand() . ".jpg";
    // $filename = "test.jpg";
    $image_parts = explode(";base64,", $_POST['captured_image_data']);
    $image_base64 = base64_decode($image_parts[1]);
    file_put_contents("selfies/$filename", $image_base64);

    $sql1 = mysqli_query($conn, "INSERT INTO $attendance_var (date, intime, user, office_id, unique_id, latitude, longitude, ac_manhour, p_office, category, image,dateTIme) VALUES ('$date', '$time', '{$resin['name']}',  '{$resin['office_id']}', '$unique_id', '$lat', '$long', '{$resin['ac_manhour']}', '$ofc', '$category', '$filename','$dateTIme')");

    echo "<script>sweetalert('{$resin['name']} Punched In Successfully', 'staffDashboard.php');</script>";
    exit;
} else {
    $getQ = mysqli_query($conn, "SELECT id, intime, user FROM $attendance_var WHERE unique_id='$unique_id' AND date='$date' ORDER BY id DESC LIMIT 1");
    $mysqliD = mysqli_fetch_assoc($getQ);
    $sr_no = $mysqliD['id'];
    
    $ent = $mysqliD['intime'];
    $exi = $time;
    
    $difference = strtotime($exi) - strtotime($ent);
    $pass = sprintf("%02d:%02d:%02d", ($difference / 3600), ($difference / 60 % 60), ($difference % 60));
    
    $filename = "FILE_IMG" . rand() . ".jpg";
    // $filename = "test.jpg";
    $image_parts = explode(";base64,", $_POST['captured_image_data']);
    $image_base64 = base64_decode($image_parts[1]);
    file_put_contents("selfies/$filename", $image_base64);
    
    $update = mysqli_query($conn, "UPDATE $attendance_var SET outtime='$time', o_ofc='$ofc', o_lat='$lat', o_long='$long', manhours='$pass', outImage='$filename' WHERE unique_id='$unique_id' AND date='$date' AND id='$sr_no'");
    
    echo "<script>sweetalert('{$mysqliD['user']} Punched Out Successfully', 'staffDashboard.php');</script>";   
}

?>
</html>