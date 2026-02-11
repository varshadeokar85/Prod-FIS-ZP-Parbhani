<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("include/conn.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $taluka = $_POST['taluka'] ?? '';
    $village = $_POST['village'] ?? '';
     $phc_name = $_POST['phc_name'] ?? '';
     $inspection_date = $_POST['bheticha_dinank'] ?? '';
      $created_datetime = date('Y-m-d H:i:s');
     $user_id = $_SESSION['user_id'];

    if (empty($taluka) || empty($village) || empty($phc_name) || empty($inspection_date)) {
        die("⚠️ Required fields missing");
    }

    // Correct column names (backticks लावले आहेत)
    $sql = "INSERT INTO veterinary_visit (`Taluka`, `Village`, `Veterinary_clinic`, `inspection_date`, `created_dateTime`,`inspection_officer`) 
            VALUES (?, ?, ?, ?, ?,?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("❌ SQL Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $taluka, $village, $phc_name, $inspection_date, $created_datetime,$user_id);

    if ($stmt->execute()) {
        // ✅ Full HTML with SweetAlert2 CDN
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
                    window.location.href = 'animalhusbandryform.php';
                });
            </script>
        </body>
        </html>";
        exit;
    } else {
        echo "❌ Insert failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "⚠️ Invalid request method";
}
?>
