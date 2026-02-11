<?php
// clear_anganwadi_filters.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

unset($_SESSION['selectedAnganwadiTaluka']);
unset($_SESSION['selectedAnganwadiNumber']);
unset($_SESSION['fromDate']);
unset($_SESSION['toDate']);

echo json_encode(['status' => 'success', 'message' => 'Anganwadi Filters Cleared']); // Send JSON response
exit;
?>