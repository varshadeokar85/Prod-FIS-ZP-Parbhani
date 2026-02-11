<?php
if (isset($_POST['facility'])) {
    include('include/conn.php');
    $type = $_POST['facility'];
//    echo "SELECT Amount FROM `facility` WHERE facility='$type'";
    $queryStaff = mysqli_query($conn, "SELECT Amount FROM `facility` WHERE facility='$type'");
    $fetchStaff = mysqli_fetch_assoc($queryStaff);
   echo  $fetchStaff['Amount'];
  }
?>
