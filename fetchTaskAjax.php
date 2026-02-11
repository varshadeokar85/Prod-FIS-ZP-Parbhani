<?php

session_start();

   include('include/conn.php');

$date = $_POST['date'];
$queryTask = mysqli_query($conn,"SELECT * FROM shift_allocation WHERE employee='{$_SESSION['unique_id']}' AND date='$date' AND task_status='Pending'");

echo "SELECT * FROM shift_allocation WHERE employee='{$_SESSION['unique_id']}' AND date='$date' AND task_status='Pending'";

if(mysqli_num_rows($queryTask) > 0){
   while($fetch = mysqli_fetch_assoc($queryTask)){
       echo "<option>".$fetch['task']."</option>";
   }
    
}else{
       echo "<option value=''>No Task Found</option>";
   }

?>