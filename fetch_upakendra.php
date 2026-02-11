
    <?php
include('include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['taluka'])) {
    $taluka = $_POST['taluka'];
    $facilityType = 'Sub Center';

    $sql = "SELECT DISTINCT Facility_Name 
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka'  
              AND Facility_Type = '$facilityType' 
            ORDER BY Facility_Type ASC";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['Facility_Name']) . "'>" 
            . htmlspecialchars($row['Facility_Name']) . "</option>";
    }
}

$conn->close();


 /*
include('include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['phc_name'])) {
    $phcName = $_POST['phc_name'];

    $query = "SELECT DISTINCT Facility_Type 
              FROM healthFacilityData 
              WHERE  Facility_Type = 'Sub Center' 
              ORDER BY Facility_Type ASC";

    $result = $conn->query($query);

    echo '<option value="">उपकेंद्र निवडा</option>';
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . htmlspecialchars($row['Facility_Type']) . "'>" . htmlspecialchars($row['Facility_Type']) . "</option>";
    }
}
$conn->close();*/
?>
     
