<?php
session_start();
include('include/conn.php'); // Adjust path if needed

header('Content-Type: application/json');
$response = ['status' => 'error', 'message' => 'अज्ञात त्रुटी.'];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'प्रमाणीकरण आवश्यक आहे. कृपया पुन्हा लॉग इन करा.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'], $_POST['latitude'], $_POST['longitude'])) {
        $id = mysqli_real_escape_string($conn, $_POST['id']);
        $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
        $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

        // Validate latitude and longitude server-side as well
        if (!is_numeric($latitude) || $latitude < -90 || $latitude > 90) {
            $response['message'] = 'अवैध अक्षांश प्रदान केले.';
            echo json_encode($response);
            exit;
        }
        if (!is_numeric($longitude) || $longitude < -180 || $longitude > 180) {
            $response['message'] = 'अवैध रेखांश प्रदान केले.';
            echo json_encode($response);
            exit;
        }

        $sql = "UPDATE anganwadi SET Latitude = '$latitude', Longitude = '$longitude', updated_date = NOW() WHERE id = '$id'";
        
        if (mysqli_query($conn, $sql)) {
            if (mysqli_affected_rows($conn) > 0) {
                $response['status'] = 'success';
                $response['message'] = 'अंगणवाडी स्थान यशस्वीरित्या अद्यतनित केले!';
            } else {
                $response['status'] = 'info'; // Or 'warning'
                $response['message'] = 'कोणतेही बदल आढळले नाहीत किंवा रेकॉर्ड अस्तित्वात नाही.';
            }
        } else {
            $response['message'] = 'डाटाबेस त्रुटी: ' . mysqli_error($conn);
        }
    } else {
        $response['message'] = 'अपुरी माहिती पाठवली.';
    }
} else {
    $response['message'] = 'अवैध विनंती पद्धत.';
}

echo json_encode($response);
mysqli_close($conn);
?>