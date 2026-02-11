<?php
include('include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" &&  isset($_POST['taluka'])) {
    $taluka = $_POST['taluka'];
    $facilityType = $_POST['type'] ?? 'Sub center';
    if($facilityType!='Sub center') {
        $facCon = "AND Facility_Type = '$facilityType'";
    }else{
        $facCon = "AND Facility_Type != 'Sub Center'";
    }

    $sql = "SELECT DISTINCT Facility_Name
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka'  
              $facCon
            ORDER BY Facility_Name ASC";

    $result = $conn->query($sql);
echo "<option value=''>आरोग्य केंद्र निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['Facility_Name']) . "'>" 
            . htmlspecialchars($row['Facility_Name']) . "</option>";
    }
}

$conn->close();
?>
