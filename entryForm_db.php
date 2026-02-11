<?php 
session_start();
 $_SESSION['unique_id'];

include('include/conn.php');
include('include/sweatAlert.php'); // Assuming you have custom alert scripts

?>

<?php
    $Destination = mysqli_real_escape_string($conn, $_POST['Destination']);
    $startDate = mysqli_real_escape_string($conn, $_POST['startDate']);
    $startTime = mysqli_real_escape_string($conn, $_POST['startTime']);
    $endDate = mysqli_real_escape_string($conn, $_POST['endDate']);
    $ModeTransportation = mysqli_real_escape_string($conn, $_POST['ModeTransportation']);
    $PurosVisit = mysqli_real_escape_string($conn, $_POST['PurosVisit']);
    $accommodation = mysqli_real_escape_string($conn, $_POST['accommodation']);
    $EstimatedCost = mysqli_real_escape_string($conn, $_POST['EstimatedCost']);
    $AdvanceRequested = mysqli_real_escape_string($conn, $_POST['AdvanceRequested']);
    $EmplId=$_SESSION['unique_id'];
    // Combine date and time
    $StartDateTime = $startDate . " " . $startTime;
    $EndDateTime = $endDate . " " . $startTime;
    

if (isset($_POST['submit'])) {
   $tourId = 'TOUR-' . strtoupper(bin2hex(random_bytes(4))); // Example: TOUR-A1B2C3D4

    $sql = "INSERT INTO `empTourEntry` 
            (`id`, `tourId`, `EmployeeID`, `PurposeofVisit`, `Destination`, `StartDateTime`, `EndDateTime`, `ModeofTransportation`, `AccommodationRequired`, `EstimatedCost`, `AdvanceRequested`, `status`, `dateTime`) 
            VALUES 
            (NULL, '$tourId', '$EmplId', '$PurosVisit', '$Destination', '$StartDateTime', '$EndDateTime', '$ModeTransportation', '$accommodation', '$EstimatedCost', '$AdvanceRequested', 'Pending', NOW());";

    if (mysqli_query($conn, $sql)) {
        echo "<script>sweetalert('टूर एंट्री यशस्वीपणे जोडली गेली', 'entryForm.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चुकले','entryForm.php');</script>";
    }

    // Close the connection
}

if (isset($_POST['Update'])) {
    $id=$_POST['Update'];

    $sql = $sql = "UPDATE `empTourEntry`
            SET 
                `EmployeeID` = '$EmplId',
                `PurposeofVisit` = '$PurosVisit',
                `Destination` = '$Destination',
                `StartDateTime` = '$StartDateTime',
                `EndDateTime` = '$EndDateTime',
                `ModeofTransportation` = '$ModeTransportation',
                `AccommodationRequired` = '$accommodation',
                `EstimatedCost` = '$EstimatedCost',
                `AdvanceRequested` = '$AdvanceRequested',
                `status` = 'Pending',
                `dateTime` = NOW() 
            WHERE `id` = '$id'";;

    if (mysqli_query($conn, $sql)) {
        echo "<script>sweetalert('डेटा यशस्वीरित्या अपडेट केला गेला आहे.', 'entryForm.php');</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चुकले',, 'entryForm.php'); </script>";
    }
    // Close the connection
}



if (isset($_REQUEST['delete']) && $_REQUEST['delete'] == 'true' && isset($_REQUEST['id'])) {
    $id = $_REQUEST['id'];
    echo $sql = mysqli_query($conn, "DELETE FROM `empTourEntry` WHERE `id`='$id'");

    if ($sql) {
        echo "<script>sweetalert('टूर एंट्री यशस्वीपणे हटवली गेली', 'entryForm.php')</script>";
    } else {
        echo "<script>erroralertsorry('काहीतरी चुकले!', 'entryForm.php')</script>";
    }
}
    mysqli_close($conn);

?>
