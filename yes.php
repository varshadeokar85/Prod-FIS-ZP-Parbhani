<?php
header('Content-Type: application/json');
include('include/conn.php'); // Assuming this file contains your database connection

$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : null;

// Array to store the counts for each question
$data = [
    "toilet_available" => ["yes" => 0, "no" => 0],
    "toilet_usage" => ["yes" => 0, "no" => 0],
    "electricity_supply" => ["yes" => 0, "no" => 0],
    "drinking_water_supply" => ["yes" => 0, "no" => 0],
];

// SQL query to count "Yes" and "No" answers for each question, filtered by taluka
$sql = "SELECT
            SUM(CASE WHEN toilet_available = 'yes' THEN 1 ELSE 0 END) AS toilet_available_yes,
            SUM(CASE WHEN toilet_available = 'no' THEN 1 ELSE 0 END) AS toilet_available_no,
            SUM(CASE WHEN toilet_usage = 'yes' THEN 1 ELSE 0 END) AS toilet_usage_yes,
            SUM(CASE WHEN toilet_usage = 'no' THEN 1 ELSE 0 END) AS toilet_usage_no,
            SUM(CASE WHEN electricity_supply = 'yes' THEN 1 ELSE 0 END) AS electricity_supply_yes,
            SUM(CASE WHEN electricity_supply = 'no' THEN 1 ELSE 0 END) AS electricity_supply_no,
            SUM(CASE WHEN drinking_water_supply = 'yes' THEN 1 ELSE 0 END) AS drinking_water_supply_yes,
            SUM(CASE WHEN drinking_water_supply = 'no' THEN 1 ELSE 0 END) AS drinking_water_supply_no
        FROM anganwadi_inspection";

if ($taluka) {
    $sql .= " WHERE taluka = ?";
}

$stmt = $conn->prepare($sql);

if ($taluka) {
    $stmt->bind_param("s", $taluka);
}

$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $data["toilet_available"]["yes"] = (int)$row['toilet_available_yes'];
    $data["toilet_available"]["no"] = (int)$row['toilet_available_no'];
    $data["toilet_usage"]["yes"] = (int)$row['toilet_usage_yes'];
    $data["toilet_usage"]["no"] = (int)$row['toilet_usage_no'];
    $data["electricity_supply"]["yes"] = (int)$row['electricity_supply_yes'];
    $data["electricity_supply"]["no"] = (int)$row['electricity_supply_no'];
    $data["drinking_water_supply"]["yes"] = (int)$row['drinking_water_supply_yes'];
    $data["drinking_water_supply"]["no"] = (int)$row['drinking_water_supply_no'];
}

$stmt->close();
$conn->close();

echo json_encode($data);
?>