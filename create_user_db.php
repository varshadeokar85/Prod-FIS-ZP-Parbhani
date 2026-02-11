<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include('include/conn.php'); // DB connection

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* ---------------- CREATE ---------------- */
/* ---------------- CREATE ---------------- */
if (isset($_POST['create'])) {
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $taluka     = mysqli_real_escape_string($conn, $_POST['taluka']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);
    $user_id    = mysqli_real_escape_string($conn, $_POST['user_id']);
    $password   = "123456"; // default pass
    $status     = "Active";
    $created_date = date("Y-m-d");
    $updated_date = date("Y-m-d");

    $username = $user_id;
    $hodRoles = [
        "जिल्हा कार्यक्रम अधिकारी (महिला व बाल विकास)",
        "उप मुख्य कार्यकारी अधिकारी (पं.)",
        "जिल्हा आरोग्य अधिकारी",
        "शिक्षणाधिकारी (प्राथमिक)",
        "जिल्हा पशुसंवर्धन अधिकारी"
    ];

    if (in_array($role, $hodRoles, true)) {
        $system_role = "HOD";
    } elseif (strtolower($role) === "add.ceo") {
        $system_role = "Admin";
    } else {
        $system_role = "inspection_officer";
    }

    $insert = "INSERT INTO users (user_id, name, role, system_role, department, taluka, username, password, status, created_date, updated_date) 
               VALUES ('$user_id', '$name', '$role', '$system_role', '$department', '$taluka', '$username', '$password', '$status', '$created_date', '$updated_date')";
    
    if ($conn->query($insert)) {
        header("Location: create_user.php?success=1&password=123456");
    } else {
        header("Location: create_user.php?error=" . urlencode($conn->error));
    }
    exit();
}

/* ---------------- UPDATE ---------------- */
if (isset($_POST['update'])) {
    $id         = intval($_POST['update']);
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $taluka     = mysqli_real_escape_string($conn, $_POST['taluka']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);
    $user_id    = mysqli_real_escape_string($conn, $_POST['user_id']);
    $updated_date = date("Y-m-d");

    $username = $user_id;

    if (strtolower($role) === "hod") {
        $system_role = "HOD";
    } elseif (strtolower($role) === "add.ceo") {
        $system_role = "Admin";
    } else {
        $system_role = "inspection_officer";
    }

    $update = "UPDATE users SET name='$name', taluka='$taluka', department='$department', role='$role', system_role='$system_role', user_id='$user_id', username='$username', updated_date='$updated_date' WHERE id='$id'";

    if ($conn->query($update)) {
        header("Location: create_user.php?success=2");
    } else {
        header("Location: create_user.php?error=" . urlencode($conn->error));
    }
    exit();
}

/* ---------------- DELETE ---------------- */
if (isset($_GET['delet'])) {
    $id = $_GET['delet'];
    $query = mysqli_query($conn, "DELETE FROM `users` WHERE id = '$id'");
    
    if ($query) {
        header("Location: create_user.php?success=3");
    } else {
        header("Location: create_user.php?error=डिलीट करण्यात त्रुटी आली.");
    }
    exit();
}

?>
