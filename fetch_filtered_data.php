<?php
// fetch_data.php (Create this file in the same directory as your HTML)
include('include/conn.php'); // Your database connection

$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];
$searchValue = $_POST['search']['value']; // Global search value


// --- Filtering ---
$taluka_condition = "";
if (isset($_POST['taluka']) && $_POST['taluka'] != "") {
	$taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
	$taluka_condition = " AND a.taluka = '$taluka'";
}

$date_condition = "";
if ((isset($_POST['from_date']) && $_POST['from_date'] != "") && (isset($_POST['to_date']) && $_POST['to_date'] != "")) {
	$from_date = mysqli_real_escape_string($conn, $_POST['from_date']);
	$to_date = mysqli_real_escape_string($conn, $_POST['to_date']);
	$date_condition = " AND (DATE(ai.inspection_date) BETWEEN '$from_date' AND '$to_date')";
}

$taluka_condition_school = "";
if (isset($_POST['taluka']) && $_POST['taluka'] != "") {
    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
    $taluka_condition_school = " AND s.⁠taluka = '$taluka'";
}

$date_condition_school = "";
if ((isset($_POST['from_date']) && $_POST['from_date'] != "") && (isset($_POST['to_date']) && $_POST['to_date'] != "")) {
    $from_date = mysqli_real_escape_string($conn, $_POST['from_date']);
    $to_date = mysqli_real_escape_string($conn, $_POST['to_date']);
    $date_condition_school = " AND (DATE(sv.inspection_date) BETWEEN '$from_date' AND '$to_date')";
}

// --- Build the WHERE clause for the main query ---
$where_clause = "WHERE 1=1 $taluka_condition $date_condition";  // Main anganwadi condition
$where_clause_school = "WHERE 1=1 $taluka_condition_school $date_condition_school"; // Main school condition


// --- Main Query (for total count and filtering) ---
$sql_base = "
    SELECT DISTINCT u.name AS officer_name, ai.inspection_officer
    FROM anganwadi_inspection ai
    LEFT JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
    INNER JOIN users u ON ai.inspection_officer = u.user_id
    $where_clause  -- Apply anganwadi conditions
    UNION ALL
    SELECT DISTINCT u.name AS officer_name, sv.inspection_officer
    FROM school_visit sv
    LEFT JOIN schools s ON sv.udise_code = s.udise_code
    INNER JOIN users u ON sv.inspection_officer = u.user_id
    $where_clause_school -- Apply school conditions

";

// --- Total Count (without limit/offset)---
$sql_count = "SELECT COUNT(*) AS total FROM ($sql_base) AS subquery";
$result_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$totalRecords = $row_count['total'];

// --- Filtered Count (if search is applied)---
$filteredRecords = $totalRecords; // Initialize
if (!empty($searchValue)) {
  $search_condition = " AND u.name LIKE '%" . mysqli_real_escape_string($conn, $searchValue) . "%'";
    $sql_filtered_count = "SELECT COUNT(*) AS filtered_total FROM ($sql_base $search_condition) AS subquery";  //Add the search

    $result_filtered_count = mysqli_query($conn, $sql_filtered_count);
	if ($result_filtered_count) {
		$row_filtered_count = mysqli_fetch_assoc($result_filtered_count);
		$filteredRecords = $row_filtered_count['filtered_total'];
	} else {
		// Handle query error appropriately, e.g., log it.
		$filteredRecords = 0; // Set to 0 on error.
	}
}

// --- Main Query (with limit/offset for pagination)---
$sql = "$sql_base";

if (!empty($searchValue)) {
	$sql .= " AND u.name LIKE '%" . mysqli_real_escape_string($conn, $searchValue) . "%' ";
}
$sql .= " LIMIT $start, $length";


$result = mysqli_query($conn, $sql);


// --- Prepare Data for DataTables ---
$data = array();
if ($result && mysqli_num_rows($result) > 0) {
    while ($officer = mysqli_fetch_assoc($result)) {
		$officer_id = $officer['inspection_officer'];
		$officer_name = $officer['officer_name'];

		// Anganwadi Counts (with filter) - No need for users join here
		$sql_anganwadi_total = "SELECT COUNT(*) AS total
			FROM anganwadi_inspection ai
			LEFT JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
			WHERE ai.inspection_officer = '$officer_id' $taluka_condition $date_condition";  // Use combined conditions

		$result_anganwadi_total = mysqli_query($conn, $sql_anganwadi_total);
		$anganwadi_total = ($result_anganwadi_total) ? mysqli_fetch_assoc($result_anganwadi_total)['total'] : 0;


		$sql_anganwadi_completed = "SELECT COUNT(*) AS completed
			FROM anganwadi_inspection ai
			LEFT JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
			WHERE ai.inspection_officer = '$officer_id' AND ai.status = 'Completed' $taluka_condition $date_condition"; // Use combined conditions

		$result_anganwadi_completed = mysqli_query($conn, $sql_anganwadi_completed);
		$anganwadi_completed = ($result_anganwadi_completed) ? mysqli_fetch_assoc($result_anganwadi_completed)['completed'] : 0;


		$sql_school_total = "SELECT COUNT(*) AS total
			FROM school_visit sv
			LEFT JOIN schools s ON sv.udise_code = s.udise_code
			WHERE sv.inspection_officer = '$officer_id' $taluka_condition_school $date_condition_school";   // Use combined conditions

		$result_school_total = mysqli_query($conn, $sql_school_total);
		$school_total = ($result_school_total) ? mysqli_fetch_assoc($result_school_total)['total'] : 0;


		$sql_school_completed = "SELECT COUNT(*) AS completed
			FROM school_visit sv
			LEFT JOIN schools s ON sv.udise_code = s.udise_code
			WHERE sv.inspection_officer = '$officer_id' AND sv.status = 'Completed' $taluka_condition_school $date_condition_school";  // Use combined conditions
		$result_school_completed = mysqli_query($conn, $sql_school_completed);
		$school_completed = ($result_school_completed) ? mysqli_fetch_assoc($result_school_completed)['completed'] : 0;

        $row = array(
            "officer_name" => $officer_name,
            "anganwadi_total" => $anganwadi_total,
            "anganwadi_completed" => $anganwadi_completed,
            "school_total" => $school_total,
            "school_completed" => $school_completed
        );
        $data[] = $row;
    }
}

// --- JSON Response ---
$response = array(
    "draw" => intval($draw),
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $filteredRecords,
    "data" => $data
);

echo json_encode($response);

mysqli_close($conn);

?>