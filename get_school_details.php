<?php
include('include/conn.php');  // Ensure this path is correct

if (isset($_POST['udise_code'])) {
    $udise_code = $conn->real_escape_string($_POST['udise_code']); // Sanitize input

    $sql = "SELECT schoolType, hos_name, hos_mobile_number FROM schools WHERE udise_code = '$udise_code'";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {
        echo json_encode($row); // Send data as JSON
    } else {
        echo json_encode(['schoolType' => '', 'hos_name' => '', 'hos_mobile_number' => '']);
    }
}

$conn->close();
?>
