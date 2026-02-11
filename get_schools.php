<?php
// get_schools.php
include('include/conn.php');  // Ensure this path is correct

if (isset($_POST['taluka'])) {
    $taluka = $conn->real_escape_string($_POST['taluka']); // Sanitize!

    $sql = "SELECT school_name, udise_code FROM schools WHERE taluka = '$taluka'";
    $result = $conn->query($sql);

    if ($result) {
        $options = '<option value="">शाळेचे नाव निवडा</option>'; // Default option
        while ($row = $result->fetch_assoc()) {
            $options .= '<option value="' . htmlspecialchars($row['udise_code']) . '">' . htmlspecialchars($row['school_name']) . '</option>';
        }
        echo $options; // Send HTML back
    } else {
        // Database error handling (important!)
        echo '<option value="">Error: ' . $conn->error . '</option>';
    }
} else {
    echo '<option value="">No Taluka Selected</option>'; // If no taluka is sent
}

$conn->close();
?>