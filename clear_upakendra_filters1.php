<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define the NEW session keys used in the main file
$sessionTalukaKey = 'selectedUpakendraTaluka_v2';
$sessionPHCKey = 'selectedPHCName_v2';
$sessionUpakendraKey = 'selectedUpakendraName_v2';
$sessionFromDateKey = 'upakendraFromDate_v2';
$sessionToDateKey = 'upakendraToDate_v2';

// Unset the specific session variables
unset($_SESSION[$sessionTalukaKey]);
unset($_SESSION[$sessionPHCKey]);
unset($_SESSION[$sessionUpakendraKey]);
unset($_SESSION[$sessionFromDateKey]);
unset($_SESSION[$sessionToDateKey]);

// Set header and return JSON status (good practice for AJAX)
header('Content-Type: application/json');
echo json_encode(['status' => 'success', 'message' => 'Upakendra v2 filters cleared from session.']);
exit;
?>