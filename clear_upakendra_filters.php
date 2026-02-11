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

// Unset only the specific session variables for this report's filters
unset($_SESSION[$sessionTalukaKey]);
unset($_SESSION[$sessionPHCKey]);
unset($_SESSION[$sessionUpakendraKey]);
unset($_SESSION[$sessionFromDateKey]);
unset($_SESSION[$sessionToDateKey]);

echo "Upakendra filter session variables cleared.";
?>