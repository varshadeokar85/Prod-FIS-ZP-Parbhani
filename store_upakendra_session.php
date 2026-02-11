<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define the session keys used in the main report file
$sessionTalukaKey = 'selectedUpakendraTaluka';
$sessionPHCKey = 'selectedPHCName';
$sessionUpakendraKey = 'selectedUpakendraName';
$sessionFromDateKey = 'upakendraFromDate';
$sessionToDateKey = 'upakendraToDate';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION[$sessionTalukaKey] = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
    $_SESSION[$sessionPHCKey] = isset($_POST['phc_name']) ? trim($_POST['phc_name']) : '';
    $_SESSION[$sessionUpakendraKey] = isset($_POST['upakendra_name']) ? trim($_POST['upakendra_name']) : '';
    $_SESSION[$sessionFromDateKey] = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
    $_SESSION[$sessionToDateKey] = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';

    echo "Upakendra session variables updated.";
} else {
    echo "Invalid request method.";
}
?>