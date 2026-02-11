<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check login status
if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit; // Stop script execution after redirect
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included

// Check if the connection was successful
if ($conn->connect_error) {
    // Log error for admin, show generic message to user
    error_log("Database Connection failed: " . $conn->connect_error);
    die("Database connection error. Please try again later or contact support.");
}

// Function to safely get session data
function getSessionVar($key, $default = '') {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

// Retrieve user level and other session info
$UserLevel = getSessionVar('level', 0);
$SystemRole = getSessionVar('system_role');
$UserId = getSessionVar('user_id');

// --- Filter Handling ---
$selectedTaluka = '';
$selectedSchoolUdise = ''; // Using Udise Code for school value
$fromDate = '';
$toDate = '';

$requestMethod = strtoupper($_SERVER['REQUEST_METHOD']);

if ($requestMethod === 'POST' && isset($_POST['show'])) {
    // Filters submitted via POST
    $selectedTaluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
    $selectedSchoolUdise = isset($_POST['shala']) ? trim($_POST['shala']) : ''; // Get udise_code from 'shala'
    $fromDate = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
    $toDate = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';

    // Store in session for persistence
    $_SESSION['selectedSchoolTaluka'] = $selectedTaluka;
    $_SESSION['selectedSchoolUdise'] = $selectedSchoolUdise; // Store UDISE code
    $_SESSION['fromDate'] = $fromDate;
    $_SESSION['toDate'] = $toDate;


} else if ($requestMethod !== 'POST') { // Load from session only on GET requests (initial load or after remove filters)
    $selectedTaluka = getSessionVar('selectedSchoolTaluka');
    $selectedSchoolUdise = getSessionVar('selectedSchoolUdise'); // Load UDISE code
    $fromDate = getSessionVar('fromDate');
    $toDate = getSessionVar('toDate');

}

// --- End Filter Handling ---

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>शाळेची माहिती - उद्धिष्ट अहवाल</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- REQUIRED CSS -->
    <?php include('include/links.php'); ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles -->
    <style>
        /* General Table Styles */
        table.dataTable { width: 100% !important; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse !important; }
        table.dataTable th, table.dataTable td { padding: 8px 12px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; font-size: 0.875rem; }
        table.dataTable thead th { background-color: #f8f9fa; font-weight: 600; border-bottom: 2px solid #dee2e6; cursor: pointer; white-space: nowrap; }
        table.dataTable tbody tr:nth-child(even) { background-color: #f9f9f9; }
        table.dataTable tbody tr:hover { background-color: #f1f1f1; }

        /* DataTables Controls */
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 1rem; }
        .dataTables_wrapper .dataTables_length label, .dataTables_wrapper .dataTables_filter label { margin-bottom: 0.5rem; display: inline-flex; align-items: center; gap: 5px; font-weight: 500; }
        .dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input { margin-left: 0.5rem; display: inline-block; width: auto; }
        .dataTables_wrapper .dt-buttons { margin-bottom: 1rem; }
        .dt-buttons .btn { margin: 0 2px; }

        /* Filter Container */
        .filter-container { display: flex; gap: 15px; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end; background-color: #fdfdff; padding: 15px; border-radius: 5px; border: 1px solid #e9ecef;}
        .filter-container > div { flex: 1 1 180px; min-width: 150px; }
        .filter-container label { margin-bottom: 5px; display: block; font-weight: 500; font-size: 14px; color: #495057; }
        .filter-container .form-control, .filter-container .select2-container .select2-selection--single { height: 40px !important; } /* Ensure consistent height */
        .filter-container .show-button,
        .filter-container .remove-button { height: 40px; padding: 0 15px; flex-shrink: 0; margin-top: 24px; /* Align with inputs */ }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single { height: 40px; border: 1px solid #ced4da; border-radius: 0.25rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 38px; padding-left: 12px; color: #495057; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px; right: 7px; }
        .select2-container--default .select2-search--dropdown .select2-search__field { border: 1px solid #ced4da; }
        .select2-results__option { padding: 8px 12px; }
        .select2-results__option--highlighted[aria-selected] { background-color: #007bff; color: white; }
        .select2-container--default .select2-results__option[aria-disabled=true] { background-color: #e9ecef; color: #6c757d; cursor: not-allowed;}


        /* Action Buttons */
        .action-button { padding: 5px 10px; color: white !important; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border: none; line-height: 1.5; white-space: nowrap; }
        .action-button.fill-info { background-color: #28a745; } /* Green */
        .action-button.fill-info:hover { background-color: #218838; }
        .action-button.view-info { background-color: #007bff; } /* Blue */
        .action-button.view-info:hover { background-color: #0056b3; }
        .action-button i { font-size: 1em; }

        /* Status Text */
        .status-pending { font-weight: bold; color: #dc3545; } /* Red */
        .status-completed { color: #198754; font-weight: bold; } /* Green */

        /* Alignment */
        .dt-right { text-align: right; }
        .dt-center { text-align: center; }

        /* Responsive Adjustments */
        @media (max-width: 991px) {
             .filter-container { flex-direction: column; gap: 10px; align-items: stretch; }
             .filter-container > div { width: 100%; }
             .filter-container .show-button,
             .filter-container .remove-button { width: 100%; margin-top: 10px; }
        }
        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { text-align: center !important; margin-top: 10px; }
            .dt-buttons { text-align: center; }
        }
        .alert-secondary { display: none !important; }
        .card-title { font-weight: bold; color: #333; }
        hr { margin-top: 1rem; margin-bottom: 1rem; border-top: 1px solid #dee2e6; }
        .no-filter-message { text-align: center; padding: 20px; background-color: #f8f9fa; border: 1px dashed #ced4da; margin-top: 20px; border-radius: 5px; color: #6c757d; }

        .image-popup {
    position: fixed;
    top: 0;
    left: 0;               /* span full viewport */
    width: 100vw;
    height: 100vh;
    display: none;         /* Hidden by default */
    justify-content: center;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.85);
    z-index: 2000;         /* above everything else */
    overflow: hidden;
}

.image-popup img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 5px;
    transition: transform 0.3s ease;
    cursor: zoom-in;
    z-index: 2001;         /* below the close button */
}

.image-popup.zoomed img {
    transform: scale(2);
    cursor: zoom-out;
}
.image-popup .close-button {
    position: fixed;
    top: 70px;
    right: 20px;
    color: white;
    font-size: 30px;
    cursor: pointer;
}
.image-popup img {
    position: fixed;
    left: 30%;
    top: 25%;
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}
    </style>
    <style>
    .action-button.disabled {
        pointer-events: none;
        opacity: 0.6;
        cursor: not-allowed;
    }
    @media screen and (max-width: 600px) {
    .image-popup .close-button {
        top: 60px;
        right: 10px;
        font-size: 24px;
    }

    .image-popup img {
        position: fixed;
        top: 30%;
        left: 5%;
        max-width: 90%;
        max-height: 70%;
    }
}
.location-btn-text{
    background: #f4a641;
    color: #000;
    padding: 6px 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.25s ease;   /* ⭐ smooth hover */
}

.location-btn-text:hover{
    background: #e6932f;          /* darker orange */
    color: #000;
    transform: translateY(-1px); /* ⭐ lift effect */
    box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* ⭐ shadow */
}

.location-btn-text:active{
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.location-btn-text i{
    color: #000;
    font-size: 14px;
}

</style>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>
<body>
<div class="wrapper">
    <?php include('include/sidebar.php'); ?>

    <div class="main-panel">
        <?php include('include/header.php'); ?>

        <div class="container">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <center>
                                <div class="heading-dot">शालेय भेटीचा अहवाल</div>
                                </center>
                                               <style>

.heading-dot {
  position: relative;
  display: inline-block;
  font-size: 2rem;
  font-weight: 700;
  color: #5c55bf;
  padding-bottom: 10px;
}

.heading-dot::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 0;
  height: 3px;
  width: 120px;
  background: #5c55bf;
  border-radius: 50px;
  transform: translateX(-50%);
}

.heading-dot::before {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  height: 8px;
  width: 8px;
  background: #5c55bf;
  border-radius: 50%;
  transform: translateX(-50%);
  animation: moveDot 2s linear infinite;
}

@keyframes moveDot {
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}


                  </style>
                            </div>
                            <div class="card-body"> 
                                <!-- Filter Form -->
                                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" id="filterForm">
                                    <div class="filter-container">
                                       <div>
    <label for="taluka">तालुका निवडा:</label>
    <?php  ?>
<select id="taluka" name="taluka" class="form-select" style="width:100%;">
    <option value="">तालुका निवडा</option>
    <?php
    $taluka_query = "SELECT DISTINCT block_name FROM schoolData ORDER BY block_name";
    $taluka_result = mysqli_query($conn, $taluka_query);
    while ($row = mysqli_fetch_assoc($taluka_result)) {
        
$selectedTaluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
$selected = (trim($row['block_name']) === $selectedTaluka) ? "selected" : "";

        echo '<option '.$selected.' value="'.htmlspecialchars($row['block_name']).' ">'.htmlspecialchars($row['block_name']).'</option>';
    }
    ?>
</select>


</div>

                                        <div>
                                            <label for="shala-filter">शाळा निवडा:</label>
                                            <select id="shala-filter" class="select2-school form-control" style="width: 100%;" name="shala">
                                               
                                                <?php
                                                if(!empty($_REQUEST['taluka'])){
                                                     $taluka = mysqli_real_escape_string($conn, $_REQUEST['taluka']);

    $query = "SELECT udise_code, school_name FROM schoolData 
              WHERE block_name = ? ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $taluka);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        echo '<option value="">सर्व शाळा</option>';
        while($row = $result->fetch_assoc()){
            $udise = htmlspecialchars($row['udise_code']);
            $school = htmlspecialchars($row['school_name']);
            echo "<option value='$udise'>$school ($udise)</option>";
        }
    } else {
        echo '<option value="">No schools found</option>';
    }
                                                }else{ echo " <option value='' selected disabled>सर्व शाळा</option>"; }
                                                ?>
                                                <script>
$(document).ready(function(){
    $('#taluka').on('change', function(){
        var taluka = $(this).val();
        if(taluka !== ""){
            $.ajax({
                url: "getSchoolAjax.php",
                type: "POST",
                data: { taluka: taluka },
                success: function(response){
                    $('#shala-filter').html(response);
                    // अगर select2 use कर रहे हो तो refresh करना ज़रूरी है
                    $('#shala-filter').trigger('change');
                },
                error: function(xhr, status, error){
                    console.error("Error fetching schools:", error);
                    alert("शाळा आणताना त्रुटी आली.");
                }
            });
        } else {
            $('#shala-filter').html('<option value="">सर्व शाळा</option>');
            $('#shala-filter').trigger('change');
        }
    });
});
</script>




                                             </select>
                                        </div>
                                        <div>
                                            <label for="from-date">From Date: <?php echo $toDate; ?></label>
                                            <input type="date" id="from-date" name="from_date" class="form-control" value="<?php echo $fromDate; ?>">
                                        </div>
                                        <div>
                                            <label for="to-date">To Date:</label>
                                            <input type="date" id="to-date" name="to_date" class="form-control" value="<?php echo $toDate; ?>">
                                        </div>
                                        <!-- Buttons -->
                                        <button type="submit" id="applyFilters" name="show" class="show-button btn btn-primary">Show</button>
                                        <button type="button" id="removeFilters" class="remove-button btn btn-secondary">Remove</button>
                                    </div>
                                </form> <!-- End Filter Form -->

                                <hr>

                                <div class="table-responsive mt-3">
                                     <table id="schoolVisitTable" class="display responsive nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="dt-center">Sr. No.</th>
                                                <th>Taluka</th>
                                                <th>School Name</th>
                                                <th>Inspection Officer</th>
                                                <th>Visit Date</th>
                                                <th>School Type</th>
                                                <th>Headmaster Name</th>
                                                <th class="dt-right">Mobile No.</th>
                                                <th class="dt-right">UDISE No.</th>
                                                <th class="dt-center">Action</th>
                    
                                                <th class="dt-center">विजिट फोटो</th>
<th class="dt-center">लोकेशन</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php

// Base SQL Query - ADDED IMAGE FILENAMES
 $sql = "SELECT
    sv.id,
    sv.taluka,
    s.school_name,
    u.name AS inspection_officer_name,
    sv.inspection_date,
    sv.schoolChoice,
    sv.hos_name,
    sv.hos_mobile_number,
    s.udise_code,
    sv.status,
    sv.image_filename_1,
    sv.image_filename_2,
    sv.image_filename_3,
    sv.image_filename_4
FROM school_visit sv
JOIN schoolData s ON sv.udise_code = s.udise_code
LEFT JOIN users u ON u.user_id = sv.inspection_officer
WHERE 1=1";



$whereClauses = [];
$params = [];
$types = "";

// Append filters based on dropdown/date selection
if (!empty($selectedTaluka)) { $whereClauses[] = "s.block_name = ?"; $params[] = $selectedTaluka; $types .= "s"; }
if (!empty($selectedSchoolUdise)) { $whereClauses[] = "s.udise_code = ?"; $params[] = $selectedSchoolUdise; $types .= "s"; }
if (!empty($fromDate)) { $whereClauses[] = "sv.inspection_date >= ?"; $params[] = $fromDate; $types .= "s"; }
if (!empty($toDate)) { $whereClauses[] = "sv.inspection_date <= ?"; $params[] = $toDate; $types .= "s"; }

// --- MODIFIED User Role/ID based filtering ---
// Apply the inspection_officer filter ONLY if the user is NEITHER Admin NOR HOD
// AND they have a valid UserID.
if ($SystemRole != "Admin" && $SystemRole != "hod") {
    if (!empty($UserId)) {
        // Filter by the logged-in user's ID for non-Admin/non-HOD roles
        $whereClauses[] = "sv.inspection_officer = ?";
        $params[] = $UserId;
        $types .= "s";
    } else {
        // Safety check: If a non-Admin/non-HOD user has no UserID, block data access.
        $whereClauses[] = "1 = 0"; // This condition will always be false
        error_log("Warning: Non-Admin/Non-HOD user missing UserID. Role: $SystemRole, Session ID: " . session_id());
    }
}
// --- END MODIFIED Section ---
// Admins and HODs will not have the sv.inspection_officer filter applied
// and will therefore see all records matching the other filters.

// Combine WHERE clauses if any exist
if (!empty($whereClauses)) {
    $sql .= " AND " . implode(" AND ", $whereClauses);
}

// Add Ordering
$sql .= " ORDER BY sv.inspection_date DESC, s.school_name ASC";
// echo $sql;
// Prepare and Execute the statement (rest of the code remains the same)
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error . " SQL: " . $sql);
    echo '<tr><td colspan="10" class="text-center text-danger dt-center">Error preparing report query. Please contact support.</td></tr>';
} else {
    if (!empty($params)) {
        // Ensure types and params match count before binding
        if (strlen($types) != count($params)) {
             error_log("Parameter count mismatch! Types: '$types', Params: " . print_r($params, true));
             echo '<tr><td colspan="10" class="text-center text-danger dt-center">Internal error configuring query.</td></tr>';
        } else {
            $stmt->bind_param($types, ...$params);
        }
    }

    // Execute only if binding was successful (or not needed)
    if (!isset($bindingError)) { // Check if a binding error occurred
        if ($stmt->execute() === false) {
            error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
            echo '<tr><td colspan="10" class="text-center text-danger dt-center">Error running report query. Please try again.</td></tr>';
        } else {

            $result = $stmt->get_result();
            if ($result === false) {
                error_log("Getting result set failed: (" . $stmt->errno . ") " . $stmt->error);
                echo '<tr><td colspan="10" class="text-center text-danger dt-center">Error retrieving report results.</td></tr>';
            } else {
                // --- TABLE BODY GENERATION (Rest of the loop is unchanged) ---
                $serial_number = 1;
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                    //    Action Button Logic (unchanged)
                        $actionButton = '';
                        
                        $isCurrentUserAssigned = $row['inspection_officer']== $_SESSION['user_id'];
                        $rowStatus = $row['status'] ?? 'Pending';
                        $viewUrl = "view_school_report_copy.php?id=" . htmlspecialchars($row['id']);
                        // $editUrl = "schoolMeetForm2.php?id=" . htmlspecialchars($row['id']);
                         $editUrl = "schoolMeetForm2copy.php?id=" . htmlspecialchars($row['id']);
                        $visitInspectionOfficer = $row['inspection_officer'] ?? null; 
                        // echo $visitInspectionOfficer;
                        // echo  $_SESSION['user_id'];
                        
                        if ($SystemRole == 'Admin') {

    if ($rowStatus == 'Completed') {
        // CEO can ONLY view completed form
        $actionButton = "<a href='" . $viewUrl . "' class='action-button fill-info'>
                            <i class='fas fa-eye'></i> भेटीची माहिती पहा
                         </a>";
    } else {
        // CEO sees text only if pending
        $actionButton = "<span class='status-pending'>भेटीची माहिती भरलेली नाही</span>";
    }

} 
elseif ($rowStatus == 'Completed') {

    $actionButton = "<a href='" . $viewUrl . "' class='action-button fill-info'>
                        <i class='fas fa-eye'></i> भेटीची माहिती पहा
                     </a>";

} 
else { // Pending for HOD & others

    $queryLatLong = mysqli_query($conn,"
        SELECT latitude, longitude 
        FROM schoolData 
        WHERE block_name='{$row['taluka']}' 
          AND udise_code='{$row['udise_code']}' 
          AND school_name='{$row['school_name']}'
    ");

    $fetchLatLot = mysqli_fetch_assoc($queryLatLong);
    $latArogya = $fetchLatLot['latitude'];
    $longArogya = $fetchLatLot['longitude'];

    if (!empty($latArogya) && !empty($longArogya)) {
        $dataAttributes = "data-master-lat='" . htmlspecialchars($latArogya) . "' 
                           data-master-lon='" . htmlspecialchars($longArogya) . "'";
    }

    $today = date('Y-m-d');
    $visitDate = $row['inspection_date'];
    $isBeforeVisit = !empty($visitDate) && strtotime($today) < strtotime($visitDate);

    if ($isBeforeVisit) {
        $actionButton = "<span class='action-button view-info disabled'
                          title='भेटीच्या तारखेपूर्वी भरता येणार नाही'>
                          <i class='fas fa-ban'></i> भेटीची माहिती भरा
                         </span>";
    } 
    elseif ($SystemRole == 'hod') {

        if ($visitInspectionOfficer == $_SESSION['user_id']) {
            $actionButton = "<a $dataAttributes href='" . $editUrl . "' 
                             data-visit-id='" . htmlspecialchars($row['id']) . "' 
                             class='action-button view-info fill-form-btn'>
                             <i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा
                             </a>";
        } else {
            $actionButton = '<span class="status-pending">अपूर्ण</span>';
        }

    } 
    else {
        $actionButton = "<a $dataAttributes href='" . $editUrl . "' 
                         data-visit-id='" . htmlspecialchars($row['id']) . "' 
                         class='action-button view-info fill-form-btn'>
                         <i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा
                         </a>";
    }
}


                        // Image Button Logic (unchanged)
                        $display_images = ($rowStatus == 'Completed');
                        $imageButtons = '';
                        // echo $rowStatus;
                        if ($display_images) {
                            $queryImages = mysqli_query($conn,"select visit_photo_1,visit_photo_2,visit_photo_3,visit_photo_4 FROM school_visit_details WHERE form_id='{$row['id']}' ");
                            $row1 = mysqli_fetch_assoc($queryImages);
                            $imagePathBase = "./uploads/visit_photos/"; // Assuming images are relative to current dir
                            if (!empty($row1['visit_photo_1'])) $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . $imagePathBase . htmlspecialchars($row1['visit_photo_1']) . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                            if (!empty($row1['visit_photo_2'])) $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . $imagePathBase . htmlspecialchars($row1['visit_photo_2']) . "'><i class='fas fa-image'></i> फोटो 2</a> "; // Corrected label
                            if (!empty($row1['visit_photo_3'])) $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . $imagePathBase . htmlspecialchars($row1['visit_photo_3']) . "'><i class='fas fa-image'></i> फोटो 3</a> "; // Corrected label
                            if (!empty($row1['visit_photo_4'])) $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . $imagePathBase . htmlspecialchars($row1['visit_photo_4']) . "'><i class='fas fa-image'></i> फोटो 4</a> "; // Corrected label
                        }
                        $locationButtons = '';

$queryLatLong = mysqli_query($conn,"
    SELECT latitude, longitude 
    FROM schoolData 
    WHERE udise_code='{$row['udise_code']}'
    LIMIT 1
");

$loc = mysqli_fetch_assoc($queryLatLong);

if (!empty($loc['latitude']) && !empty($loc['longitude'])) {
    $locationButtons = "
        <a href='https://www.google.com/maps?q={$loc['latitude']},{$loc['longitude']}'
           target='_blank'
           class='location-btn-text'>
           📍 लोकेशन पहा
        </a>";
}



                        // Output Table Row (unchanged)
                        echo "<tr>";
                        echo "<td class='dt-center'>" . $serial_number++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['taluka'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($row['school_name'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($row['inspection_officer_name'] ?? 'N/A') . "</td>";

                        $inspectionDate = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                        echo "<td>" . $inspectionDate . "</td>";
                        echo "<td>" . htmlspecialchars($row['schoolChoice'] ?? 'N/A') . "</td>";
                        echo "<td>" . htmlspecialchars($row['hos_name'] ?? 'N/A') . "</td>";
                        echo "<td class='dt-right'>" . htmlspecialchars($row['hos_mobile_number'] ?? 'N/A') . "</td>";
                        echo "<td class='dt-right'>" . htmlspecialchars($row['udise_code'] ?? 'N/A') . "</td>";
                        echo "<td class='dt-center'>" . $actionButton . "</td>";
                        // Visit Photos column
echo "<td class='dt-center'>
        <div class='scroll-x'>
            $imageButtons
        </div>
      </td>";

// Location column
echo "<td class='dt-center'>
        $locationButtons
      </td>";

                        echo "</tr>";
                    }
                } else {
                     // Display message if no rows match filters
                    // echo '<tr><td colspan="10" class="text-center dt-center">निवडलेल्या फिल्टरनुसार कोणताही रेकॉर्ड आढळला नाही. (No records found matching the selected filters.)</td></tr>';
                }
                // --- END TABLE BODY GENERATION ---
                $result->free();
            } // end getting result check
        } // end execute check
        $stmt->close();
    } // end binding check
} // end prepare check

?>
</tbody>
</table>
</div> <!-- End table-responsive -->
                            </div> <!-- End card-body -->
                        </div> <!-- End card -->
                    </div> <!-- End col-md-12 -->
                </div> <!-- End row -->
            </div> <!-- End page-inner -->
        </div> <!-- End container -->

        <?php include('include/footer.php'); ?>
    </div> <!-- End main-panel -->

</div> <!-- End wrapper -->

<div class="image-popup">
    <span class="close-button">&times;</span>
    <img src="" alt="Zoomed Image">
</div>

<script>
$(function(){
    // Open the popup when any .open-popup link is clicked
    $(document).on('click', '.open-popup', function(e){
        e.preventDefault();
        var imgUrl = $(this).data('image');
        if (!imgUrl) return;

        var $popup = $('.image-popup'),
            $img   = $popup.find('img');

        $img.attr('src', imgUrl);
        $popup.fadeIn(200);
    });

    // Close button
    $(document).on('click', '.image-popup .close-button', function(){
        $('.image-popup').fadeOut(200);
    });

    // Clicking outside the image also closes
    $(document).on('click', '.image-popup', function(e){
        if (e.target === this) {
            $(this).fadeOut(200);
        }
    });

    // Optional: toggle zoom on image click
    $(document).on('click', '.image-popup img', function(){
        $('.image-popup').toggleClass('zoomed');
    });
});
</script>
<!-- REQUIRED JS -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<?php # include('include/scripts.php'); // Load your theme's core JS if necessary ?>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
function getSchools(){
    var taluka = document.getElementById("taluka")
    $.ajax({
                url: 'getSchoolAjax.php',
                type: 'POST',
                success: function(response) {
                    console.log("Server session filters cleared:", response);
                    window.location.href = window.location.pathname; // Reload page
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Failed to clear filters from session:", textStatus, errorThrown);
                    alert("Error removing filters. Please reload the page manually.");
                }
            });
}

    // Get the initially selected school UDISE code from PHP for JS use
    const initialSelectedSchool = <?php echo json_encode($selectedSchoolUdise); ?>;

    $(document).ready(function() {
        console.log("Document ready. Initializing...");

        // --- Initialize Select2 ---
        if ($.fn.select2) {
            console.log("Initializing Select2");
            $('.select2-taluka').select2({

                allowClear: true,
                theme: "default"
            });
            $('.select2-school').select2({

                allowClear: true,
                theme: "default"
            });
            console.log("Select2 Initialized");

            // Set initial TALUKA value using .val() - This is safe
            // We retrieve this value directly from PHP variable set earlier
             $('#taluka-filter').val("<?php echo htmlspecialchars($selectedTaluka); ?>").trigger('change.select2');
             console.log("Initial Taluka value set (if any):", "<?php echo htmlspecialchars($selectedTaluka); ?>");

            // *** CRITICAL FIX FOR SCHOOL SELECTION ***
            // DO NOT use .val() to set the initial school value here.
            // Select2 will automatically pick up the 'selected' attribute
            // that PHP rendered in the <option> tag.
            // $('#shala-filter').val(initialSelectedSchool).trigger('change.select2'); // REMOVED/COMMENTED OUT


        } else {
            console.error("Select2 function is NOT available.");
            $('#taluka-filter, #shala-filter').prop('disabled', true).css('background-color', '#e9ecef');
        }


        // --- Trigger initial filtering if a Taluka is pre-selected ---
        // Run this *after* Select2 is initialized and the change handler is defined.
        if ($('#taluka-filter').val() && $('#taluka-filter').val() !== "") {
             console.log("Triggering initial taluka change for pre-selected value.");
             // Use a small timeout to ensure everything is fully ready
             setTimeout(function() {
                 $('#taluka-filter').trigger('change');
             }, 100);
        } else {
            // If no taluka initially selected, ensure the school value is correctly set from PHP 'selected' attribute
            // (Select2 handles this automatically on init, but let's log for confirmation)
            console.log("No initial Taluka selected. School value relies on PHP 'selected' attribute. Current value:", $('#shala-filter').val());
            // Ensure the initial value from PHP (if any) is reflected, even without Taluka change trigger
             $('#shala-filter').val(initialSelectedSchool).trigger('change.select2');
        }

        // --- Remove Filters Button ---
        $('#removeFilters').on('click', function() {
            console.log("Remove filters clicked.");
            $('#taluka-filter').val("").trigger('change.select2'); // Reset Taluka Select2
            // Manually clear options and reset school Select2
            $('#shala-filter').find('option').prop('disabled', false); // Re-enable all school options
            $('#shala-filter').val("").trigger('change.select2');     // Reset School Select2
            $('#from-date').val("");
            $('#to-date').val("");

            $.ajax({
                url: 'clear_school_filters.php',
                type: 'POST',
                success: function(response) {
                    console.log("Server session filters cleared:", response);
                    window.location.href = window.location.pathname; // Reload page
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Failed to clear filters from session:", textStatus, errorThrown);
                    alert("Error removing filters. Please reload the page manually.");
                }
            });
        });

        // --- Form Validation ---
        $('#filterForm').on('submit', function(e) {
            var fromDate = $('#from-date').val();
            var toDate = $('#to-date').val();

            if (fromDate && toDate && new Date(fromDate) > new Date(toDate)) {
                alert("Error: 'To Date' cannot be earlier than 'From Date'.");
                 Swal.fire({ // Using SweetAlert for nicer messages
                    icon: 'error',
                    title: 'Invalid Date Range',
                    text: "'To Date' cannot be earlier than 'From Date'. Please correct the dates.",
                });
                e.preventDefault(); // Stop form submission
                return;
            }
            console.log("Form submitting...");
            // Allow submission to proceed naturally (standard POST)
        });

        // --- Sidebar Toggle (if used) ---
        $('.nav-toggle').click(function() {
            $('html').toggleClass('nav_open');
        });

        // --- Initialize DataTable ---
        if ($.fn.dataTable) {
            console.log("Initializing DataTable...");
            var table = $('#schoolVisitTable').DataTable({
                responsive: false,  
    scrollX: true, 
                dom:"<'row'<'col-sm-12 mt-3'B>>"+
                        "<'row'<'col-sm-12 col-md-6'l><'col-sm-1//sm-12 col-md-6'f>>" +
                         "<'row'<'col-sm-12'tr>>" +
                         "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                   buttons: [
    {
        extend: 'excel',
        text: 'Export to Excel'
    }
],

                language: {
                    emptyTable: "निवडलेल्या फिल्टरनुसार कोणताही रेकॉर्ड आढळला नाही. (No records found matching the selected filters.)",
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: { first: "First", last: "Last", next: "Next", previous: "Previous" },
                    zeroRecords: "No matching records found for the selected filters."
                },
               columnDefs: [
    { orderable: false, targets: [9, 10, 11] }, // Action, Visit Photos, Location
    { className: "dt-center", targets: [0, 9, 10, 11] }, // Sr No, Action, Photos, Location
    { className: "dt-right", targets: [7, 8] } // Mobile No, UDISE No
]


            });
            console.log("DataTable initialized.");
        } else {
            console.error("DataTable function is NOT available.");
        }

        console.log("Page setup finished.");

          // --- Image Popup Functionality ---
        // Event delegation for dynamically added elements
        $(document).on('click', '.open-popup', function(e) {
            e.preventDefault();
            var imageUrl = $(this).data('image');
            console.log("Image URL:", imageUrl); // Debugging: Check the URL

            if (imageUrl) {
                $('.image-popup img').attr('src', imageUrl);
                $('.image-popup').fadeIn();
            } else {
                console.warn("No image URL found for this popup."); // Debugging: Warn if no URL
            }
        });

        $('.close-button').on('click', function() {
            $('.image-popup').fadeOut();
        });

        // Close popup when clicking outside the image
        $('.image-popup').on('click', function(e) {
            if (e.target !== this) return; // Don't close if clicking on the image itself
            $('.image-popup').fadeOut();
        });

    }); // End document ready
</script>

<script>
    
  $(document).ready(function() {
            // --- Haversine Distance & Geolocation ---
            function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
                const R = 6371e3; const rad = Math.PI / 180;
                const dLat = (lat2 - lat1) * rad; const dLon = (lon2 - lon1) * rad;
                lat1 = lat1 * rad; lat2 = lat2 * rad;
                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.sin(dLon / 2) * Math.sin(dLon / 2) * Math.cos(lat1) * Math.cos(lat2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            }

            $(document).on('click', '.fill-form-btn', function(e) {
                e.preventDefault();
                const $button = $(this);
                const masterLatStr = $button.data('master-lat');
                const masterLonStr = $button.data('master-lon');
                const visitUrl = $button.attr('href');

                if (!masterLatStr || !masterLonStr || masterLatStr === '' || masterLonStr === '') {
                    Swal.fire({ icon: 'warning', title: 'शालेय स्थान उपलब्ध नाही', text: 'या शालेयसाठी नकाशावरील स्थान नोंदवलेले नाही. तुम्ही माहिती भरू शकता पण स्थान तपासणी होणार नाही.', confirmButtonText: 'ठीक आहे, पुढे जा', showCancelButton: true, cancelButtonText: 'रद्द करा'
                    }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                    return;
                }
                const masterLat = parseFloat(masterLatStr); const masterLon = parseFloat(masterLonStr);
                if (isNaN(masterLat) || isNaN(masterLon)) { Swal.fire('त्रुटी', 'शालेयचे स्थान अवैध आहे.', 'error'); return; }
                if (!navigator.geolocation) { Swal.fire('जियोलोकेशन समर्थित नाही', 'तुमच्या ब्राउझरमध्ये जियोलोकेशन समर्थित नाही किंवा बंद केले आहे.', 'error'); return; }

                Swal.fire({ title: 'तुमचे स्थान तपासत आहे...', text: 'कृपया थोडा वेळ थांबा.', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        Swal.close();
                        const userLat = position.coords.latitude; const userLon = position.coords.longitude;
                        const distance = calculateHaversineDistance(masterLat, masterLon, userLat, userLon);
                        if (distance <= 500) { // Increased range to 500m for testing, adjust as needed (original 50m)
                            Swal.fire({ icon: 'success', title: 'स्थान यशस्वीरित्या तपासले!', html: `तुम्ही शालेयच्या जवळ आहात (अंतर: <b>${distance.toFixed(0)} मीटर</b>). <br>तुम्ही आता फॉर्म भरू शकता.`, confirmButtonText: 'फॉर्म भरा'
                            }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                        } else {
                            Swal.fire({ icon: 'error', title: 'तुम्ही शाळेपासून दूर आहात!', html: `तुमचे आणि शालेयचे अंतर अंदाजे <b>${distance.toFixed(0)} मीटर</b> आहे. <br>फॉर्म भरण्यासाठी तुम्हाला शालेयच्या 500 मीटरच्या परिसरात असणे आवश्यक आहे.`, confirmButtonText: 'ठीक आहे' });
                        }
                    },
                    function(error) {
                        Swal.close(); let message = 'तुमचे वर्तमान स्थान मिळू शकले नाही. ';
                        switch (error.code) {
                            case error.PERMISSION_DENIED: message += "तुम्ही जियोलोकेशनसाठी परवानगी नाकारली आहे."; break;
                            case error.POSITION_UNAVAILABLE: message += "स्थानाची माहिती उपलब्ध नाही."; break;
                            case error.TIMEOUT: message += "स्थान मिळवण्याची विनंती कालबाह्य झाली."; break;
                            default: message += "अज्ञात त्रुटी आली (Code: " + error.code + ")."; break;
                        } Swal.fire('जियोलोकेशन त्रुटी', message, 'error');
                    }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
            console.log("Anganwadi initialization scripts finished.");
        }); // End document ready
</script>
   
  
  
<?php
// Close the database connection
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- SweetAlert Trigger Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (isset($_SESSION['message']) && isset($_SESSION['icon'])) { ?>
            Swal.fire({
                title: <?php echo json_encode($_SESSION['message']); ?>, // Use json_encode for safe JS string embedding
                icon: <?php echo json_encode($_SESSION['icon']); ?>,
                confirmButtonText: "ठीक आहे"
            });
            <?php
                // Unset the session variables so the message doesn't repeat
                unset($_SESSION['message']);
                unset($_SESSION['icon']);
            ?>
        <?php } ?>
    });
</script>

<script>
$(document).ready(function() {
    $('#taluka').select2({
        placeholder: "तालुका निवडा",
        allowClear: true
    });
});
</script>

</body>
</html>







