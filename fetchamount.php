<?php
include('include/conn.php');

if (isset($_POST['membership'])) {
    // Sanitize the input to prevent SQL injection
    $member = mysqli_real_escape_string($conn, $_POST['membership']);

    // Execute the query
    $query = "SELECT amount FROM plan_details WHERE id = '$member'";
    $result = mysqli_query($conn, $query);

    // Check if the query was successful
    if ($result && mysqli_num_rows($result) > 0) {
        $res = mysqli_fetch_assoc($result);
        echo $res['amount']; // Output the amount
    } else {
        echo "No data found for the selected membership.";
    }
} else {
    echo "Invalid request.";
}
?>
