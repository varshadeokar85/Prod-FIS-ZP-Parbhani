<?php
session_start();

include("include/conn.php"); // Your database connection file
include("include/sweatAlert.php"); // Include SweetAlert (if you're using it)
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize and Retrieve Form Data
    //    - Use mysqli_real_escape_string() to prevent SQL injection.
    //    - This is crucial for security!
    // Fetch user data from session and users table
    $officer_name = $_SESSION['user_id'];
    $user_role = $_SESSION['system_role'];
    $officer_role = $user_role;
    // New fields at the top
    // $officer_name = mysqli_real_escape_string($conn, $_POST["officer_name"]);
    // $officer_role = mysqli_real_escape_string($conn, $_POST["officer_role"]);
    $arogya_kendra_name = mysqli_real_escape_string($conn, $_POST["phc_name"]);
    $kendra_type = mysqli_real_escape_string($conn, $_POST["kendra_type"]);
    // $upakendra_name = mysqli_real_escape_string($conn, $_POST["upakendra_name"]);
    $taluka = mysqli_real_escape_string($conn, $_POST["taluka"]);
    $bheticha_dinank = mysqli_real_escape_string($conn, $_POST["bheticha_dinank"]); // Format: dd-mm-yyyy
    $bheticha_dinank_db = date('Y-m-d', strtotime(str_replace('-', '/', $bheticha_dinank)));


    // 2. Construct the SQL Query

    $sql = "INSERT INTO arogya_kendra_visit (inspection_officer, officer_role,
                 arogya_kendra_name,taluka,kendra_type, inspection_date) VALUES ('$officer_name','$officer_role',
                 '$arogya_kendra_name','$taluka', '$kendra_type', '$bheticha_dinank_db'
            )";
    // 3. Execute the Query     upakendra_name, '$upakendra_name',
    if (mysqli_query($conn, $sql)) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'भेटीची नोंद झाली आहे.',
                    text: 'माहिती अपडेट केली आहे.',
                    showConfirmButton: true,
                    timer: 1500
                }).then(function() {
                    window.location = 'arogyaform.php';
                });
              </script>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error saving data: " . mysqli_error($conn) . "',
                });
              </script>";
    }
    mysqli_close($conn);

} else {
    echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: 'This page should only be accessed after form submission.',
            }).then(function() {
                window.location = 'arogyaform.php'; // Replace with your form page
            });
          </script>";
}
?>