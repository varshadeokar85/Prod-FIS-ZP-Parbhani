<?php
header('Content-Type: application/json');
include('include/conn.php');

$selectedTaluka = isset($_GET['taluka']) ? $conn->real_escape_string($_GET['taluka']) : '';

$sql = "SELECT
            SUM(normal_weight_children) AS normal_weight_children,
            SUM(suw_muw_children) AS suw_muw_children,
            SUM(sam_children) AS sam_children,
            SUM(mam_children) AS mam_children
        FROM anganwadi_inspection";

if (!empty($selectedTaluka)) {
    $sql .= " WHERE taluka = '$selectedTaluka'";
}

$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $data = [
            'normal_weight_children' => (int)$row['normal_weight_children'],
            'suw_muw_children' => (int)$row['suw_muw_children'],
            'sam_children' => (int)$row['sam_children'],
            'mam_children' => (int)$row['mam_children'],
        ];
        echo json_encode($data);
    } else {
        echo json_encode([
            'normal_weight_children' => 0,
            'suw_muw_children' => 0,
            'sam_children' => 0,
            'mam_children' => 0
        ]); // Empty data if no rows
    }
} else {
    echo json_encode(['error' => $conn->error]); // Return error message
}

$conn->close();
?>