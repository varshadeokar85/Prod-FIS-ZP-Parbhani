<?php
header('Content-Type: application/json');
include('include/conn.php');

$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';

// Default Data Structure
$data = [
    "school" => ["total_visits" => 0, "completed_visits" => 0],
    "anganwadi" => ["total_visits" => 0, "completed_visits" => 0],
    "ArogyaKendra" => ["total_visits" => 0, "completed_visits" => 0],
    "HealthSubcenter" => ["total_visits" => 0, "completed_visits" => 0],
    "Grampanchayat"     => ["total_visits" => 0, "completed_visits" => 0],
    "Pashusavardhan"    => ["total_visits" => 0, "completed_visits" => 0]

];

// Fetch School data
$query = "SELECT COUNT(sv.id) AS total_visits, 
                 SUM(CASE WHEN sv.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM school_visit sv" . ($taluka ? " WHERE sv.taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["school"]["total_visits"] = (int)$row['total_visits'];
    $data["school"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();

// Fetch Anganwadi data
$query = "SELECT COUNT(ai.id) AS total_visits, 
                 SUM(CASE WHEN ai.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM anganwadi_inspection ai" . ($taluka ? " WHERE ai.taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["anganwadi"]["total_visits"] = (int)$row['total_visits'];
    $data["anganwadi"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();

// Fetch arogya_kendra_visit data
$query = "SELECT COUNT(ak.id) AS total_visits, 
                 SUM(CASE WHEN ak.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM arogya_kendra_visit ak" . ($taluka ? " WHERE ak.taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["ArogyaKendra"]["total_visits"] = (int)$row['total_visits'];
    $data["ArogyaKendra"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();

// Fetch Health Subcenter Inspection data
$query = "SELECT COUNT(hs.id) AS total_visits, 
                 SUM(CASE WHEN hs.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM health_subcenter_inspection hs" . ($taluka ? " WHERE hs.taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["HealthSubcenter"]["total_visits"] = (int)$row['total_visits'];
    $data["HealthSubcenter"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();


// Fetch Health Subcenter Inspection data
$query = "SELECT COUNT(gv.id) AS total_visits, 
                 SUM(CASE WHEN gv.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM gp_visit gv" . ($taluka ? " WHERE gv.Taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["Grampanchayat"]["total_visits"] = (int)$row['total_visits'];
    $data["Grampanchayat"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();

// Fetch Pashusavardhan Inspection data
$query = "SELECT COUNT(vv.id) AS total_visits, 
                 SUM(CASE WHEN vv.status = 'Completed' THEN 1 ELSE 0 END) AS completed_visits
          FROM veterinary_visit vv" . ($taluka ? " WHERE vv.Taluka = ?" : "");
$stmt = $conn->prepare($query);
if ($taluka) {
    $stmt->bind_param("s", $taluka);
}
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $data["Pashusavardhan"]["total_visits"] = (int)$row['total_visits'];
    $data["Pashusavardhan"]["completed_visits"] = (int)$row['completed_visits'];
}
$stmt->close();

$conn->close();
echo json_encode($data);
