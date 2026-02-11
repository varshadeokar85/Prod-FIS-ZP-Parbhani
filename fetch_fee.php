<?php
include('include/conn.php');

// Get sport and duration from the AJAX request
$sport = $_POST['sport'];
$duration = $_POST['duration'];

// Prepare the query to get the sport details from the database
$query = "SELECT fee_oneday, fee_onemonth FROM guest_plans WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $sport);
$stmt->execute();
$result = $stmt->get_result();

// Check if the sport exists
if ($result->num_rows > 0) {
    $sportDetails = $result->fetch_assoc();
    // Send the fee details based on duration
    if ($duration === 'Day_fees') {
        echo json_encode(['fee_oneday' => $sportDetails['fee_oneday']]);
    } else if ($duration === 'Month_fees') {
        echo json_encode(['fee_onemonth' => $sportDetails['fee_onemonth']]);
    }
} else {
    echo json_encode(['fee_oneday' => 0, 'fee_onemonth' => 0]);
}

$stmt->close();
?>
