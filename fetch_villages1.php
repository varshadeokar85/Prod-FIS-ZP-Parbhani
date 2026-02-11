<?php
include("include/conn.php");

if (isset($_POST['taluka']) && !isset($_POST['village'])) {
    // गाव मिळवा
    $taluka = $_POST['taluka'];
    $stmt = $conn->prepare("SELECT DISTINCT village FROM VeterinaryDispensary WHERE taluka=? ORDER BY village ASC");
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<option value=''>गाव निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['village']."'>".$row['village']."</option>";
    }
}

if (isset($_POST['taluka']) && isset($_POST['village'])) {

    $taluka = $_POST['taluka'];
    $village = $_POST['village'];

    // Simple MySQLi query
    $sql = "SELECT DispensaryName 
            FROM VeterinaryDispensary 
            WHERE Taluka = '$taluka' AND Village = '$village' 
            ORDER BY DispensaryName ASC";

    $result = mysqli_query($conn, $sql);

    echo "<option value=''>पशु चिकित्सालय निवडा</option>";
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['DispensaryName'] . "'>" . $row['DispensaryName'] . "</option>";
        }
    }
}
?>
