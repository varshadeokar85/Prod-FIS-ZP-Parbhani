<?php
include("include/conn.php");

if (isset($_POST['taluka'])) {
    // गाव मिळवा
    $taluka = $_POST['taluka'];
    $stmt = $conn->prepare("SELECT DISTINCT GP_Name FROM grampanchayatData WHERE Block=? ORDER BY GP_Name ASC");
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>गाव निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['GP_Name']."'>".$row['GP_Name']."</option>";
    }
}


?>
