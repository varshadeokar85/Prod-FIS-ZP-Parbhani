<?php
session_start();

// --- Check Login ---
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$loggedInUserId = $_SESSION['user_id'];
$loggedInUserRole = strtolower($_SESSION['role']);

include('include/conn.php');
if (!$conn) { die("Database connection failed."); }

// --- HOD Department ---
$hodDepartmentId = null;
$hodDepartmentName = null;

if ($loggedInUserRole === 'hod') {
    $stmt = mysqli_prepare($conn, "SELECT department FROM users WHERE user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $loggedInUserId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($res)) {
        $hodDepartmentId = $row['department'];
    }
    mysqli_stmt_close($stmt);

    if ($hodDepartmentId) {
        $stmt = mysqli_prepare($conn, "SELECT department FROM departments WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $hodDepartmentId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($res)) {
            $hodDepartmentName = $row['department'];
        }
        mysqli_stmt_close($stmt);
    }
}

// --- Main Query ---
$baseQuery = "
    SELECT
        u.user_id,
        u.name,
        COALESCE(anganwadi.count, 0) AS pending_anganwadi_visits
    FROM users u
    LEFT JOIN (
        SELECT inspection_officer, COUNT(*) AS count
        FROM anganwadi_inspection
        WHERE status = '' OR status IS NULL OR status = 'Pending'
        GROUP BY inspection_officer
    ) anganwadi ON u.user_id = anganwadi.inspection_officer
";

// --- Conditions ---
$whereConditions = [];
$params = [];
$types = "";

if ($loggedInUserRole === 'hod' && $hodDepartmentId !== null) {
    $whereConditions[] = "u.department = ?";
    $params[] = $hodDepartmentId;
    $types .= "s";
}

if (!empty($whereConditions)) {
    $baseQuery .= " WHERE " . implode(" AND ", $whereConditions);
}

// ✅ Instead of HAVING (not valid), filter with WHERE
$baseQuery .= " AND COALESCE(anganwadi.count, 0) > 0";

// Order & Limit
$baseQuery .= " ORDER BY pending_anganwadi_visits DESC LIMIT 10";

// --- Prepare & Execute ---
$stmt = mysqli_prepare($conn, $baseQuery);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pending Anganwadi Visits Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 1rem; }
        .highlight { background-color: #ffeb3b !important; font-weight: bold; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .tablHead th { background: #0d6efd; color: white; text-align: center; position: sticky; top: 0; }
        .maintables { width: 100%; }
        .maintables th, .maintables td { text-align: center; }
        .maintables tbody tr:hover { background-color: #e9ecef; cursor: pointer; }
        .placeholder-row td { color: #adb5bd; font-style: italic; }
    </style>
    <script>
        function highlightRow(row) {
            row.closest('table').querySelectorAll('tr.highlight').forEach(r => r.classList.remove('highlight'));
            row.classList.add('highlight');
        }
    </script>
</head>
<body>
<div class="container">
    <div class="table-container">
        <h3 class="text-center mb-3">
            प्रलंबित अंगणवाडी भेटी अहवाल
            <?php if ($hodDepartmentName) echo " ({$hodDepartmentName} विभाग)"; ?>
        </h3>
        <div class="table-responsive">
            <table class="table table-striped table-bordered maintables">
                <thead class="tablHead">
                    <tr>
                        <th>अधिकारी नाव</th>
                        <th>प्रलंबित अंगणवाडी भेटी</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $count = 0;
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $count++;
                        echo "<tr onclick='highlightRow(this)'>
                                <td>".htmlspecialchars($row['name'])."</td>
                                <td>".htmlspecialchars($row['pending_anganwadi_visits'])."</td>
                              </tr>";
                    }
                } else {
                    echo '<tr><td colspan="2" class="text-center text-muted">कोणतेही अधिकारी प्रलंबित भेटींसह आढळले नाहीत</td></tr>';
                }

                // Fill placeholders up to 10 rows
                for ($i = $count; $i < 10; $i++) {
                    echo "<tr class='placeholder-row'><td>--</td><td>--</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php
mysqli_free_result($result);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
