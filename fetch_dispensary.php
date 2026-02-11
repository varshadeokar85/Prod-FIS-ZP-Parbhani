<?php
include("include/conn.php");

if(isset($_POST['taluka']) && isset($_POST['village'])){
    $taluka = $_POST['taluka'];
    $village = $_POST['village'];

    $stmt = $conn->prepare("SELECT DispensaryName FROM VeterinaryDispensary WHERE Taluka=? AND Village=? ORDER BY DispensaryName ASC");
    $stmt->bind_param("ss", $taluka, $village);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="">पशु चिकित्सालय निवडा</option>';
    while($row = $result->fetch_assoc()){
        echo '<option value="'.$row['DispensaryName'].'">'.$row['DispensaryName'].'</option>';
    }
}
?>
