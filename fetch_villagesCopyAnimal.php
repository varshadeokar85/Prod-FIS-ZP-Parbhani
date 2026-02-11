<?php
include("include/conn.php");

if (isset($_POST['taluka'])) {
    // गाव मिळवा
    $taluka = $_POST['taluka'];
    $stmt = $conn->prepare("SELECT DISTINCT Village FROM VeterinaryDispensary WHERE Taluka=? ORDER BY Village ASC");
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>गाव निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['Village']."'>".$row['Village']."</option>";
    }
}


?>
