<?php
session_start();
include("include/conn.php");  // DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form मधले values घेणे
    $taluka = $_POST['taluka'] ?? '';
    $village = $_POST['village'] ?? '';
    $inspection_date = $_POST['bheticha_dinank'] ?? '';
    
    // Session मधून officer चे नाव (जर ठेवले असेल तर)
    $inspection_officer = $_SESSION['user_id'];

    // Current timestamp
    $created_dateTime = date('Y-m-d H:i:s');

    // Default status
    $status = 'Pending';

    // Validation
    if (!empty($taluka) && !empty($village) && !empty($inspection_date)) {
        $sql = "INSERT INTO gp_visit 
                (inspection_officer, created_dateTime, Taluka, gramPanchayat, inspection_date, status) 
                VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssssss", $inspection_officer, $created_dateTime, $taluka, $village, $inspection_date, $status);
            
         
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
                    window.location.href = 'grampanchayat_Detailreport.php';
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

    }
}
?>
