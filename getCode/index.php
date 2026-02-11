<?php
session_start();

if(!empty($_GET['token'])) {
    setcookie("token", strval($_GET['token']), time() + (86400 * 30), "/");
}

if(!empty($_GET['VERSION'])) {
    setcookie("VERSION", strval($_GET['VERSION']), time() + (86400 * 30), "/");
}

if(isset($_GET['VERSION']) && $_GET['VERSION']!=10) {
    header("location:showPopup.php");
    exit;
}

// Include database connection file
include('conn.php');

// Set session variables from cookies

if($_COOKIE['designation']=="Employee") {
    if($_COOKIE['check']!="checked") {
        $date = date('Y-m-d');
        $q = mysqli_query($dbconnect,"SELECT intime, outtime FROM buffer_table WHERE date = '$date' AND mobileNumber = '{$_COOKIE['usname']}' ORDER BY id DESC LIMIT 1");
                        $r = mysqli_fetch_assoc($q);
                        
                        $punch_in = $r['intime'];
                        $punch_out = $r['outtime'];
    
                        if($r['intime']==NULL) {
                          $punch_in = "00:00:00";
                        }
                        
                        if($r['outtime']==NULL) {
                          $punch_out = "00:00:00";
                        }
                        setcookie("punch_in", $punch_in, time() + (86400 * 30), "/");
                        setcookie("punch_out", $punch_out, time() + (86400 * 30), "/");
                        setcookie("check", "checked", time() + (86400 * 30), "/");
    }

    if($_COOKIE['name']==NULL) {
        $q2 = mysqli_query($dbconnect, "SELECT name FROM employee_master WHERE mobile_number = '{$_COOKIE['usname']}'");
        $r2 = mysqli_fetch_assoc($q2);
        setcookie("name", $r2['name'], time() + (86400 * 30), "/");
    }
}

if($_COOKIE['designation'] != "Employee") {
    $_SESSION['usname'] = $_COOKIE['usname'] ?? '';
    $_SESSION['category'] = $_COOKIE['category'] ?? '';
    $_SESSION['designation'] = $_COOKIE['designation'] ?? '';
    $_SESSION['username'] = $_COOKIE['username'] ?? '';
    $_SESSION['officeId'] = $_COOKIE['officeId'] ?? '';
}

// Update token in the database (commented out in original code)
// $sql1 = mysqli_query($dbconnect, "UPDATE employee_master SET token='{$_SESSION['token']}' WHERE mobile_number='{$_SESSION['usname']}'");

// Redirect based on user designation
$desi = $_COOKIE['designation'];
if ($desi == "Admin") {
    header("Location: index-admin.php");
    exit;
} elseif ($desi == "Super-Admin" || $desi == "Department-Head" || $desi == "Taluka-Head") {
    header("Location: index-super.php");
    exit;
} elseif ($desi == "Department-Head") {
    header("Location: check_location.php");
    exit;
} elseif ($desi == "Employee") {
    header("Location: Homepage.php");
}
 else {
    header("Location: login.php?token=".$_GET['token']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
</body>
</html>