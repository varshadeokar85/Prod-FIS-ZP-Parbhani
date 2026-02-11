<?php
// store_session.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Authentication required.']);
    exit;
}

$response = ['status' => 'error', 'message' => 'Invalid request.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $_SESSION['selectedAnganwadiTaluka'] = isset($_POST['selectedAnganwadiTaluka']) ? trim($_POST['selectedAnganwadiTaluka']) : '';
        $_SESSION['selectedAnganwadiNumber'] = isset($_POST['selectedAnganwadiNumber']) ? trim($_POST['selectedAnganwadiNumber']) : '';
        $_SESSION['fromDate'] = isset($_POST['fromDate']) ? trim($_POST['fromDate']) : '';
        $_SESSION['toDate'] = isset($_POST['toDate']) ? trim($_POST['toDate']) : '';

        $response = ['status' => 'success', 'message' => 'Filters saved to session.'];
    } catch (Exception $e) {
        error_log("Error in store_session.php: " . $e->getMessage());
        $response = ['status' => 'error', 'message' => 'An internal error occurred while saving filters.'];
    }
}

echo json_encode($response);
exit;
?>