<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    

    // Retrieving form data
    $employeeId = $_POST['employee']; // Assuming 'shift' field holds employee id
    date_default_timezone_set("Asia/kolkata");
    $date = $_POST['date'];
    $shift = $_POST['shift']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $tasks = $_POST['tasks']; // This is an array of tasks
    $userId = $_SESSION['username']; // Replace with actual user ID, possibly from session data
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp for `dateTime`
    $status = "Pending";
    
    $uniq_no = uniqid();

    foreach ($tasks as $task) {
        if(!empty($task)){
        $task = mysqli_real_escape_string($conn, $task); // Sanitize input
        $sql = "INSERT INTO `shift_allocation`(`all_id`, `employee`, `shift`,`date`, `task`, `userId`, `dateTime`,`task_status`) 
                VALUES ('$uniq_no', '$employeeId', '$shift','$date', '$task', '$userId', '$dateTime','$status')";

        if (!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','shiftAllocation.php')</script>";
        }else{
            echo "<script>sweetalert('Shift Allocated Succesfully ','shiftAllocation.php')</script>";
        }
    }
    }

    
    mysqli_close($conn);
}

if(isset($_POST['Update'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
//    $id = $_POST['Update'];

    // Retrieving form data
    $employeeId = $_POST['employee']; // Assuming 'shift' field holds employee id
    date_default_timezone_set("Asia/kolkata");
    $date = $_POST['date'];
    $shift = $_POST['shift']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $tasks = $_POST['tasks']; // This is an array of tasks
    $userId = $_SESSION['username']; // Replace with actual user ID, possibly from session data
    $dateTime = $_POST['dateTime']; // Current timestamp for `dateTime`
    
    $uniq_no = $_POST['Update'];
    
    $queryDelete = mysqli_query($conn,"DELETE FROM shift_allocation WHERE all_id='$uniq_no'");

    foreach ($tasks as $task) {
        if(!empty($task)){
        $task = mysqli_real_escape_string($conn, $task); // Sanitize input
        $sql = "INSERT INTO `shift_allocation`(`all_id`, `employee`, `shift`,`date`, `task`, `userId`, `dateTime`) 
                VALUES ('$uniq_no', '$employeeId', '$shift','$date', '$task', '$userId', '$dateTime')";

        if (!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','shiftAllocation.php')</script>";
        }else{
            echo "<script>sweetalert('Shift Allocated Succesfully ','shiftAllocation.php')</script>";
        }
    }
    }

    
    mysqli_close($conn);
}

session_start();
if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
    $delete = $_REQUEST['id'];
    
    $deleteQuery = mysqli_query($conn,"DELETE FROM shift_allocation WHERE all_id='$delete'");
    
    echo "<script>sweetalert('Shift Deleted Succesfully ','shiftAllocation.php')</script>";
}
?>
