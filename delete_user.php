<?php
include('include/conn.php');

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);
$delete = $conn->query("DELETE FROM users WHERE id=$id");

if ($delete) {
    header("Location: create_user.php?msg=User deleted successfully");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>
