<?php
include('include/conn.php');  // Ensure this path is correct

if (isset($_POST['taluka'])) {
    $taluka = $conn->real_escape_string($_POST['⁠taluka']); // Sanitize input

    $sql = "SELECT school_name, udise_code FROM schools WHERE ⁠taluka = '$taluka' ORDER BY school_name";
    $result = $conn->query($sql);

    $schools = [];
    while ($row = $result->fetch_assoc()) {
        $schools[] = [
            'school_name' => $row['school_name'],
            'udise_code' => $row['udise_code']
        ];
    }

    echo json_encode($schools); // Return JSON response
}

$conn->close();
?>
