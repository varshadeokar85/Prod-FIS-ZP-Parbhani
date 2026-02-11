<?php
include("include/conn.php");

if (isset($_POST['taluka'])) {
    // गाव मिळवा
    $taluka = $_POST['taluka'];
    $stmt = $conn->prepare("SELECT DISTINCT village FROM anganwadi WHERE village!='' AND taluka=? ORDER BY village ASC");
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>गाव निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        if($village_filter==$row['village']){ $km = "selected"; }else{ $km=''; }
        echo "<option value='".$row['village']."'>".$row['village']."</option>";
    }
}


?>
