<?php
// Start the session at the beginning of the page
session_start();

// Check if the user is logged in (i.e., 'username' session variable is set)
if (!isset($_SESSION['unique_id']) || empty($_SESSION['unique_id'])) {
    // If not logged in, redirect to login page
    header('Location: login.php'); // Replace 'login.php' with your actual login page
    exit(); // Ensure no further code is executed
} else {
    // If logged in, you can proceed with the content
    include('include/conn.php');
}

if(isset($_POST['office'])){
    echo "<option selected disabled value=''>Select Office</option>";
    $queryStaff = mysqli_query($conn,"SELECT DISTINCT(offices) FROM Department WHERE  department='{$_POST['department']}'");
    while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
    ?>
        <option  value='<?php echo $fetchStaff['offices']; ?>'><?php echo $fetchStaff['offices']; ?></option>
    <?php
    }
}


if(isset($_POST['Emp'])){
    echo "<option selected disabled value=''>Select Employee</option>";
    if(!empty($_POST['office_id'])){
        $office_con = " AND office='{$_POST['office_id']}'";
      }
    $queryStaff = mysqli_query($conn,"SELECT unique_id,full_name FROM users WHERE designation='Employee' AND department='{$_POST['department']}' $office_con");
    while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
    ?>
        <option <?php if($_POST['employee']==$fetchStaff['unique_id']){ echo "selected"; } ?> value='<?php echo $fetchStaff['unique_id']; ?>'><?php echo $fetchStaff['full_name']; ?></option>
    <?php
    }
}
?>