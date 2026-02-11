<?php
session_start();
if(isset($_POST['submit'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    

    // Retrieving form data
    $employeeId = $_SESSION['unique_id']; // Assuming 'shift' field holds employee id
    $employeeName = $_SESSION['name']; // Assuming 'shift' field holds employee id
    date_default_timezone_set("Asia/kolkata");
    $date = $_POST['date'];
    $from_time = $_POST['from_time']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $to_time = $_POST['to_time']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $tasks = $_POST['tasks']; // This is an array of tasks
    $userId = $_SESSION['username']; // Replace with actual user ID, possibly from session data
    $dateTime = date('Y-m-d H:i:s'); // Current timestamp for `dateTime`
    $status = "Pending";
    
    $uniq_no = uniqid();

    foreach($tasks as $task) {
        if(!empty($task)){
       $task1 .= $task.","; 
    }  
    }
//    echo $task1;
     $task = mysqli_real_escape_string($conn, $task); // Sanitize input
        $sql = "INSERT INTO `over_time`(`employee`,`unique_id`,`date`,`from_time`,`to_time`, `task`, `userId`, `dateTime`,`status`) 
                VALUES ( '$employeeName','$employeeId','$date','$from_time','$to_time', '$task1', '$userId', '$dateTime','$status')";

        if (!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','overTime.php')</script>";
        }else{
            echo "<script>sweetalert('Over Time request sent Succesfully ','overTime.php')</script>";
        }

    
    mysqli_close($conn);
}

if(isset($_POST['Update'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
//    $id = $_POST['Update'];

    // Retrieving form data
     $employeeId = $_SESSION['unique_id']; // Assuming 'shift' field holds employee id
    $employeeName = $_SESSION['name']; // Assuming 'shift' field holds employee id
    date_default_timezone_set("Asia/kolkata");
    $date = $_POST['date'];
    $from_time = $_POST['from_time']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $to_time = $_POST['to_time']; // Fix this to a unique name if it duplicates 'shift' in SQL
    $tasks = $_POST['tasks']; // This is an array of tasks
    $userId = $_SESSION['username']; // Replace with actual user ID, possibly from session data
    $dateTime = $_POST['dateTime']; // Current timestamp for `dateTime`
    
    $uniq_no = $_POST['Update'];
     foreach($tasks as $task) {
        if(!empty($task)){
       $task1 .= $task.","; 
    }  
    } 

  
        $task = mysqli_real_escape_string($conn, $task); // Sanitize input
        $sql = "UPDATE `over_time`
SET `date` = '$date',
    `from_time` = '$from_time',
    `to_time` = '$to_time',
    `task` = '$task1'
WHERE `id` = '$uniq_no'";


        if (!mysqli_query($conn, $sql)) {
            echo "<script>erroralertsorry('Sorry , Something went wrong','overTime.php')</script>";
        }else{
            echo "<script>sweetalert('Over Time request updated Succesfully ','overTime.php')</script>";
       
    }

    
    mysqli_close($conn);
}

session_start();
if(isset($_REQUEST['delete'])) {
   include('include/conn.php');
   include('include/sweatAlert.php');
    
    $delete = $_REQUEST['id'];
    
    $deleteQuery = mysqli_query($conn,"DELETE FROM over_time WHERE id='$delete'");
    
    echo "<script>sweetalert('Over Time request Deleted Succesfully ','overTime.php')</script>";
}
?>
