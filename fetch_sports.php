          <?php include('include/conn.php'); ?>

<?php

// Database connection


// Check if both sport and duration are provided
if (isset($_POST['sport']) && isset($_POST['duration'])) {
    
    $sport = $_POST['sport'];
    $duration = $_POST['duration'];
    // Query the database
    $query = "SELECT * FROM `guest_fee` WHERE `id` = '$sport'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        if ($duration === 'Day_fees') {
            echo $data['Day_fees'];
        } elseif ($duration === 'Month_fees') {
            echo $data['Month_fees'];
        } else {
            echo "0"; // Default if duration doesn't match
        }
    } else {
        echo "3"; // No matching record found
    }
} else {
    echo "Invalid Request"; // Missing sport or duration
}

// Close the database connection
//mysqli_close($conn);
?>



