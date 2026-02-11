<?php
include('include/conn.php');

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM users WHERE id=$id");
if ($result->num_rows == 0) {
    die("User not found");
}
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $taluka = $_POST['taluka'];
    $department = $_POST['department'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $update = $conn->query("UPDATE users SET 
        name='$name',
        taluka='$taluka',
        department='$department',
        role='$role',
        status='$status'
        WHERE id=$id
    ");

    if ($update) {
        header("Location: create_user.php?msg=User updated successfully");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h3>Edit User</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Taluka</label>
            <input type="text" name="taluka" class="form-control" value="<?= $user['taluka'] ?>">
        </div>
        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" value="<?= $user['department'] ?>">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <input type="text" name="role" class="form-control" value="<?= $user['role'] ?>">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" <?= $user['status']=='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $user['status']=='inactive'?'selected':'' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="create_user.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
