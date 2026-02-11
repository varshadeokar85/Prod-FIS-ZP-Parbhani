<?php 
session_start();
include('include/conn.php'); 
include('include/sweatAlert.php'); 

if (!empty($_GET['status']) && !empty($_GET['id'])) { 
    $reason = mysqli_real_escape_string($conn, $_GET['reason']);
    $action = mysqli_real_escape_string($conn, $_GET['status']);
    $pass_id = (int)$_GET['id']; 
    $type = $_GET['v'] ?? ''; // Initialize $type

    $currentDate = new DateTime();
    $endDate = clone $currentDate;

    if ($type === 'Month_fees') {
        $endDate->add(new DateInterval('P1M')); 
    } elseif ($type === 'Day_fees') {
        $endDate = $currentDate;
    }

    $currentDateFormatted = $currentDate->format('Y-m-d H:i:s');
    $endDateFormatted = $endDate->format('Y-m-d H:i:s');

    $query = "UPDATE add_guest SET status='$action', reason='$reason', v_from='$currentDateFormatted', v_to='$endDateFormatted' WHERE id=$pass_id";
    $kk = mysqli_query($conn, $query) or die($conn->error);

    if ($kk) {
        if($action=="Approved"){
            echo '<script>sweetalert("Guest Approved Successfully","manageGuestReq.php");</script>';
 
        }else{
            echo '<script>sweetalert("Guest Rejected Successfully","manageGuestReq.php");</script>';
 
        }
        
        
    } else {
        echo '<script>erroralertsorry("Something went wrong!","manageGuestReq.php","");</script>';
    }
} else {
    die("Invalid request: Missing status or ID.");
}
?>
