<?php
// fetch_school_data.php (Make sure this is up-to-date!)
include('include/conn.php');  // Your database connection

$talukaFilter = isset($_POST['taluka']) ? $conn->real_escape_string($_POST['taluka']) : '';
$schoolFilter = isset($_POST['school']) ? $conn->real_escape_string($_POST['school']) : '';
$showClicked = isset($_POST['show_clicked']) && $_POST['show_clicked'] === 'true';


$sql = "SELECT * FROM school_visit";
$whereClauses = [];

// Only apply filters if the "Show" button has been clicked
if ($showClicked) {
    if (!empty($talukaFilter)) {
        $whereClauses[] = "taluka = '$talukaFilter'";
    }
    if (!empty($schoolFilter)) {
        $whereClauses[] = "udise_code = '$schoolFilter'";
    }
}
if (!empty($whereClauses)) {
      $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

$sql .= " ORDER BY taluka, school_name"; // Keep ordering consistent
$result = $conn->query($sql);

$data = [];
$serialNumber = 1;
if ($result && $result->num_rows > 0) {  //Check if $result is valid
    while ($row = $result->fetch_assoc()) {
        $row['serialNumber'] = $serialNumber++;
        $data[] = $row;
    }
}

// Return data as JSON
echo json_encode(array("data" => $data));
$conn->close();
?>