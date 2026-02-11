<?php
header("Content-Type: application/json"); // Ensure JSON response

include('include/conn.php'); // Database connection

$response = ["data" => [], "status" => "success", "message" => ""]; // Added status and message

if (isset($_POST['taluka']) && !empty($_POST['taluka'])) {
    $taluka = $conn->real_escape_string($_POST['taluka']);

    $query = "SELECT school_name, udise_code FROM schoolData WHERE block_name = '$taluka'";
    $result = mysqli_query($conn, $query);  // Changed $query to $result for the actual result set.

    if ($result) { // Check if the query was successful
        if (mysqli_num_rows($result) > 0) {
            while ($res = mysqli_fetch_assoc($result)) {
                $response["data"][] = [
                    "udise_code" => $res["udise_code"],
                    "school_name" => $res["school_name"]
                ];
            }
        } else {
            $response["status"] = "info";
            $response["message"] = "No schools found for the selected taluka.";
        }
    } else {
        $response["status"] = "error";
        $response["message"] = "Database query failed: " . mysqli_error($conn); // Include error message
    }
} else {
    $response["status"] = "error";
    $response["message"] = "Taluka parameter is missing.";
}

// Return JSON response
echo json_encode($response);
$conn->close();
?>