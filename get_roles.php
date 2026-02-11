<?php
include('include/conn.php'); // Ensure DB connection is included

if (isset($_GET['dept_id'])) {
    $roles=$_GET['role'];
    $dept_id = intval($_GET['dept_id']);
    $query = "SELECT role_name FROM roles WHERE dept_id = $dept_id ORDER BY role_name ASC";
    
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        echo "<option value=''>पद निवडा</option>";
        while ($row = $result->fetch_assoc()) {
            $role = htmlspecialchars($row['role_name']);
            $selected = ($role === $roles) ? "selected" : "";
            echo "<option value='$role' $selected>$role</option>";
        }
    } else {
        echo "<option value=''>पद उपलब्ध नाही</option>";
    }
}
?>
