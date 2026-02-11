<?php
// clear_school_filters.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Unset the specific session variables used for filtering
unset($_SESSION['selectedSchoolTaluka']);
unset($_SESSION['selectedSchoolUdise']);
unset($_SESSION['fromDate']);
unset($_SESSION['toDate']);

echo "School filters cleared from session.";
?>