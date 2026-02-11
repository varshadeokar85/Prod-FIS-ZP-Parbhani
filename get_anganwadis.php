<?php
include('include/conn.php'); // Your database connection

$taluka = $_POST['taluka'];
$sql = "SELECT anganwadi_name, anganwadi_number FROM anganwadi WHERE taluka = ? ORDER BY anganwadi_name ASC";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    $anganwadis = [];
    while ($row = $result->fetch_assoc()) {
        $anganwadis[] = [
            'anganwadi_name' => htmlspecialchars($row['anganwadi_name']),
            'anganwadi_number' => htmlspecialchars($row['anganwadi_number'])
        ];
    }

    echo json_encode($anganwadis);
    $stmt->close();
} else {
    // Handle error - query preparation failed
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Query preparation failed: ' . $conn->error]);
}

$conn->close();

?>