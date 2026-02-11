<?php
include("include/conn.php");

if(isset($_POST['taluka']) && !empty($_POST['taluka'])){
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);

    $query = "SELECT udise_code, school_name FROM schoolData 
              WHERE block_name = ? ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        echo '<option value="">सर्व शाळा</option>';
        while($row = $result->fetch_assoc()){
            $udise = htmlspecialchars($row['udise_code']);
            $school = htmlspecialchars($row['school_name']);
            echo "<option value='$udise'>$school ($udise)</option>";
        }
    } else {
        echo '<option value="">No schools found</option>';
    }
    $stmt->close();
}
?>
