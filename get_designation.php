<?php
if (isset($_POST['staff_type'])) {
    include('include/conn.php');
    $type = $_POST['staff_type'];
    echo '<option disabled selected value="">Select Designation</option>';
    $queryStaff = mysqli_query($conn, "SELECT designation FROM `office_staff_type` WHERE office_staff='$type'");
    while ($fetchStaff = mysqli_fetch_assoc($queryStaff)) {
        ?>
        <option value="<?php echo $fetchStaff['designation']; ?>"><?php echo $fetchStaff['designation']; ?></option>
        <?php
    }
}
?>
