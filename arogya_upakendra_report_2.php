<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit; // Add exit after header redirect
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included

// Check if the connection was successful
if ($conn->connect_error) {
    error_log("Database Connection failed: " . $conn->connect_error);
    die("Connection failed. Please try again later or contact support.");
}

// Function to safely get session data
function getSessionVar($key, $default = '') {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

// Retrieve user-specific session info
$Role = getSessionVar('role');
$Username = getSessionVar('username');
$SystemRole = getSessionVar('system_role'); // Might indicate admin, etc.
$UserId = getSessionVar('user_id'); // Logged-in user's ID
$Name = getSessionVar('name');
$UserLevel = getSessionVar('level', 0); // Default to 0 if not set

// --- Filter Handling ---
$selectedTaluka = '';
$selectedPHC = '';
$selectedUpakendra = '';
$fromDate = '';
$toDate = '';

$requestMethod = strtoupper($_SERVER['REQUEST_METHOD']);

// Use distinct session keys for this report
$sessionTalukaKey = 'selectedUpakendraTaluka';
$sessionPHCKey = 'selectedPHCName';
$sessionUpakendraKey = 'selectedUpakendraName';
$sessionFromDateKey = 'upakendraFromDate'; // Use specific date keys if shared
$sessionToDateKey = 'upakendraToDate';   // Use specific date keys if shared

if ($requestMethod === 'POST' && isset($_POST['show'])) {
    // Filters submitted via POST - Use trim only, escaping is done by prepared statements
    $selectedTaluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
    $selectedPHC = isset($_POST['phc_name']) ? trim($_POST['phc_name']) : '';
    $selectedUpakendra = isset($_POST['upakendra_name']) ? trim($_POST['upakendra_name']) : '';
    $fromDate = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
    $toDate = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';

    // Store in session for persistence
    $_SESSION[$sessionTalukaKey] = $selectedTaluka;
    $_SESSION[$sessionPHCKey] = $selectedPHC;
    $_SESSION[$sessionUpakendraKey] = $selectedUpakendra;
    $_SESSION[$sessionFromDateKey] = $fromDate;
    $_SESSION[$sessionToDateKey] = $toDate;

} else {
    // No POST submission, try loading from session if available
    $selectedTaluka = getSessionVar($sessionTalukaKey);
    $selectedPHC = getSessionVar($sessionPHCKey);
    $selectedUpakendra = getSessionVar($sessionUpakendraKey);
    $fromDate = getSessionVar($sessionFromDateKey);
    $toDate = getSessionVar($sessionToDateKey);
}
  $selectedTaluka = $_POST['taluka'];
    $selectedPHC = $_POST['phc_name'];
    $selectedUpakendra = $_POST['upakendra_name'];
    $fromDate = $_POST['from_date'];
    $toDate = $_POST['to_date'];
// --- End Filter Handling ---

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>उपउपकेंद्र भेट माहिती</title> <!-- Changed Title -->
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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles (Identical to Anganwadi for consistency) -->
    <style>
        /* General Table Styles */
        table.dataTable { width: 100% !important; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse !important; }
        table.dataTable th, table.dataTable td { padding: 8px 12px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        table.dataTable thead th { background-color: #f8f9fa; font-weight: bold; border-bottom: 2px solid #dee2e6; cursor: pointer; white-space: nowrap; }
        table.dataTable tbody tr:nth-child(even) { background-color: #f2f2f2; }
        table.dataTable tbody tr:hover { background-color: #e9ecef; }

        /* DataTables Controls */
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 1rem; }
        .dataTables_wrapper .dataTables_length label, .dataTables_wrapper .dataTables_filter label { margin-bottom: 0.5rem; display: inline-flex; align-items: center; gap: 5px; }
        .dataTables_wrapper .dataTables_length select, .dataTables_wrapper .dataTables_filter input { margin-left: 0.5rem; display: inline-block; width: auto; }
        .dataTables_wrapper .dt-buttons { margin-bottom: 1rem; }

        /* Filter Container */
        .filter-container { display: flex; gap: 15px; margin-bottom: 1.5rem; flex-wrap: wrap; align-items: flex-end; }
        .filter-container label { margin-bottom: 5px; display: block; font-weight: 500; font-size: 14px; color: #495057; }
        .filter-container .show-button, .filter-container .remove-button { height: 40px; padding: 0 15px; flex-shrink: 0; } /* Added remove-button class */

        @media (min-width: 768px) {
            .filter-container > div { flex: 1 1 180px; } /* Adjust basis slightly if needed */
             .filter-container .show-button, .filter-container .remove-button { width: auto; }
        }
         @media (max-width: 767.98px) { /* Target smaller screens */
            .filter-container { flex-direction: column; gap: 10px; align-items: stretch; }
            .filter-container > div { width: 100%; }
            .filter-container .show-button, .filter-container .remove-button { width: 100%; margin-top: 10px; }
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single { height: 40px; border: 1px solid #ced4da; border-radius: 0.25rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 38px; padding-left: 12px; color: #495057; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px; right: 7px; }
        .select2-container--default .select2-search--dropdown .select2-search__field { border: 1px solid #ced4da; }
        .select2-results__option { padding: 8px 12px; }
        .select2-results__option--highlighted[aria-selected] { background-color: #007bff; color: white; }

        /* Action Buttons */
        .action-button { padding: 5px 10px; color: white !important; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-flex; align-items: center; gap: 5px; font-size: 13px; border: none; line-height: 1.5; white-space: nowrap; }
        .action-button.fill-info { background-color: #28a745; }
        .action-button.fill-info:hover { background-color: #218838; }
        .action-button.view-info { background-color: #007bff; }
        .action-button.view-info:hover { background-color: #0056b3; }
        .action-button i { font-size: 1em; }

        /* Status Text */
        .status-pending { font-weight: bold; color:red; }
        .status-completed { color: #28a745; font-weight: bold; }

        /* Alignment */
        .dt-right { text-align: right; }
        .dt-center { text-align: center; }

        /* Hide Kaiadmin secondary alert if needed */
        .alert-secondary{ display: none !important; }

        /* Image Popup Styles */
        .image-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: none; /* Hidden by default */
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .image-popup img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .image-popup .close-button {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }
    </style>
    <style>
        .action-button.disabled {
            pointer-events: none;
            opacity: 0.6;
            cursor: not-allowed;
        }
        .image-popup .close-button {
            position: fixed;
            top: 80px;
            right: 30px;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }
        .image-popup img {
            left: 35%;
            top: 20%;
            position: fixed;
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }
        @media screen and (max-width: 600px) {
        .image-popup .close-button {
            top: 80px;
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
    </style>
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

                                    <div class="d-flex justify-content-center">
                                    <div class="heading-dot">उपकेंद्र भेट माहिती</div>
                                    </div>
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
<!-- Add Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div>
    <label>तालुका<span class="text-danger">*</span></label>
    <select id="taluka" name="taluka" class="form-select select2">
        <option value="" selected="" disabled="">Select Taluka</option>
        <?php
        include('include/conn.php');
        $talukaQuery = "SELECT DISTINCT Block_Name 
                        FROM healthFacilityData 
                        WHERE Block_Name IS NOT NULL AND Block_Name != '' 
                        ORDER BY Block_Name ASC";
        $talukaResult = $conn->query($talukaQuery);
        while ($row = $talukaResult->fetch_assoc()) {
            if($_POST['taluka']==$row['Block_Name']){ $selected='selected'; }else{ $selected = ''; }
            echo "<option $selected value='" . htmlspecialchars($row['Block_Name']) . "'>" . htmlspecialchars($row['Block_Name']) . "</option>";
        }
        ?>
    </select>
</div>

<div>
    <label>आरोग्य उपकेंद्र<span class="text-danger">*</span></label>
    <select id="phc_name" name="phc_name" class="form-select select2">
        <option value="" selected="" disabled="">आरोग्य उपकेंद्र निवडा</option>
        <?php
        if(!empty($_POST['taluka'])){
                $taluka = $_POST['taluka'];
    $facilityType = 'Sub Center';

    $sql = "SELECT DISTINCT Facility_Name 
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka'  
              AND Facility_Type != '$facilityType' 
            ORDER BY Facility_Name ASC";

    $result = $conn->query($sql);
echo "<option value=''>आरोग्य उपकेंद्र निवडा</option>";
    while ($row = $result->fetch_assoc()) {
        if($_POST['phc_name']==$row['Facility_Name']){ $select='selected'; }else{ $select = ''; }
        echo "<option $select value='" . htmlspecialchars($row['Facility_Name']) . "'>" 
            . htmlspecialchars($row['Facility_Name']) . "</option>";
    }
        }
        ?>
        
    </select>
</div>

<div>
    <label>उपउपकेंद्र<span class="text-danger">*</span></label>
    <select id="upakendra_name" name="upakendra_name" class="form-select select2">
        <option value="" selected="" disabled="">Select Upakendra</option>
         <?php
        if(!empty($_POST['taluka'])){
            
             $taluka = $_POST['taluka'];
    $facilityType = 'Sub Center';

    $sql = "SELECT DISTINCT Facility_Name 
            FROM healthFacilityData 
            WHERE Block_Name = '$taluka'  
              AND Facility_Type = '$facilityType' 
            ORDER BY Facility_Type ASC";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
          if($_POST['upakendra_name']==$row['Facility_Name']){ $select='selected'; }else{ $select = ''; }
        echo "<option $select value='" . htmlspecialchars($row['Facility_Name']) . "'>" 
            . htmlspecialchars($row['Facility_Name']) . "</option>";
    }
    
        }
        
        ?>
    </select>
</div>

<script>
$(document).ready(function () {
    
    
    // Initialize Select2
    $('.select2').select2({
        width: '100%'
    });

    // When Taluka changes → Fetch PHCs
    $("#taluka").change(function () 
    {
        
        var taluka = $(this).val();
        $.ajax({
            url: "fetch_phcs.php",
            method: "POST",
            data: { taluka: taluka },
            success: function (data) {
                $("#phc_name").html(data).trigger('change.select2'); // reload options
                $("#upakendra_name").html('<option value="">Select Upakendra</option>').trigger('change.select2');
            }
        });
    });

    // When PHC changes → Fetch Upakendras
    $("#taluka").change(function () {
        // alert ("php is awesome");
        var taluka = $(this).val();
        $.ajax({
            url: "fetch_upakendra.php",
            method: "POST",
            data: { taluka: taluka },
            success: function (data) {
                $("#upakendra_name").html(data).trigger('change.select2');
            }
        });
    });
    // 👉 Call on page load also
    // $("#taluka").trigger('change'); 
});
</script>

                                             <div>
                                                <label for="fromDate">From:</label>
                                                <input type="date" class="form-control" id="fromDate" name="from_date" value="<?php echo htmlspecialchars($fromDate); ?>">
                                            </div>

                                            <div>
                                                <label for="toDate">To:</label>
                                                <input type="date" class="form-control" id="toDate" name="to_date" value="<?php echo htmlspecialchars($toDate); ?>">
                                            </div>
                                            <!-- Submit button -->
                                            <button type="submit" id="applyFilters" name="show" class="show-button btn btn-primary">Show</button>
                                            <!-- Remove Filters Button -->
                                            <button type="button" id="removeUpakendraFilters" class="remove-button btn btn-secondary">Remove</button> <!-- Changed ID -->
                                        </div>
                                    </form> <!-- End Filter Form -->

                                    <hr> <!-- Separator -->

                                    <!-- DataTable -->
                                    <div class="table-responsive">
                                        <table id="upakendraVisitTable" class="display responsive nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="dt-center">अ. क्र.</th>
                                                    <th>Inspection Officer</th>

                                                    <th>आरोग्य उपकेंद्र</th>
                                                    <th>उपउपकेंद्र</th>
                                                    <th>तालुका</th>
                                                    <th>पथक क्रमांक</th>
                                                    <th>पथक प्रमुख</th>
                                                    <th>भेटीचा दिनांक</th>
                                                    <th>Action</th>
                                                    <th>विजिट फोटो</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Base SQL Query - Using Prepared Statements
                                                // *** ADJUST table names/columns if different ***
                                                $sql = "SELECT
                                                            id, phc_name, upakendra_name, taluka,
                                                            team_number, team_leader, inspection_date,
                                                            status, inspection_officer,
                                                            image_filename_1, image_filename_2, image_filename_3, image_filename_4
                                                        FROM
                                                            health_subcenter_inspection
                                                        WHERE 1 ";

                                                // $whereClauses = [];
                                                // $params = [];
                                                // $types = "";

                                                if (!empty($selectedTaluka)) {
                                                    $whereClauses[] = "taluka = ?";
                                                    $params[] = $selectedTaluka;
                                                    $types .= "s";
                                                }

                                                if (!empty($selectedPHC)) {
                                                    $whereClauses[] = "phc_name = ?";
                                                    $params[] = $selectedPHC;
                                                    $types .= "s";
                                                }

                                                if (!empty($selectedUpakendra)) {
                                                    $whereClauses[] = "upakendra_name = ?";
                                                    $params[] = $selectedUpakendra;
                                                    $types .= "s";
                                                }

                                                if (!empty($fromDate)) {
                                                    $whereClauses[] = "inspection_date >= ?";
                                                    $params[] = $fromDate;
                                                    $types .= "s";
                                                }

                                                if (!empty($toDate)) {
                                                    $whereClauses[] = "inspection_date <= ?";
                                                    $params[] = $toDate;
                                                    $types .= "s";
                                                }
                                                //  $whereClauses[] = "inspection_officer = ?";
                                                //     $params[] = $_SESSION['user_id'];
                                                //     $types .= "s";

                                                // Apply User Filter: Only show visits assigned to the logged-in user IF they don't have a specific SystemRole (like admin)
                                                // if ($SystemRole != "Admin" && $SystemRole != "hod") { // <<< MODIFIED CONDITION >>>
                                                //     if (!empty($UserId)) {
                                                //         // Filter by the logged-in user's ID for non-Admin/non-HOD roles
                                                //         $whereClauses[] = "inspection_officer = ?";
                                                //         $params[] = $UserId; // Assuming inspection_officer stores the user_id
                                                //         $types .= "s"; // Assuming user_id is a string type
                                                //     } else {
                                                //         // Safety check: If a non-Admin/non-HOD user has no UserID, block data access.
                                                //         $whereClauses[] = "1 = 0"; // This condition will always be false
                                                //         error_log("Warning: Non-Admin/Non-HOD user missing UserID for Upakendra report. Role: $SystemRole, Session ID: " . session_id());
                                                //     }
                                                // }
                                                if (!empty($whereClauses)) {
                                                    $sql .= " AND " . implode(" AND ", $whereClauses);
                                                }

                                                $sql .= " ORDER BY inspection_date DESC, upakendra_name ASC";
// echo $sql;
                                                $stmt = $conn->prepare($sql);

                                                if ($stmt === false) {
                                                    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
                                                    // Avoid outputting row on error
                                                } else {
                                                    if (!empty($params)) {
                                                        if (!$stmt->bind_param($types, ...$params)) {
                                                            error_log("Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error);
                                                            // Avoid outputting row on error
                                                            $stmt = false; // Mark stmt as false to skip execution
                                                        }
                                                    }

                                                    if ($stmt && $stmt->execute()) {
                                                        $result = $stmt->get_result();
                                                        if ($result === false) {
                                                            error_log("Getting result set failed: (" . $stmt->errno . ") " . $stmt->error);
                                                        } else {
                                                            $serial_number = 1;
                                                            if ($result->num_rows > 0) {
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $statusText = '';
                                                                    $actionButton = '';
                                                                    $rowStatus = isset($row['status']) ? trim($row['status']) : 'Pending';
                                                                    $visitInspectionOfficer = $row['inspection_officer'] ?? null;

                                                                    // *** ADJUST target PHP filenames if needed ***
                                                                    // $viewUrl = "view_arogya_upakendra.php?id=" . htmlspecialchars($row['id']);
                                                                     $viewUrl = "view_arogya_upakendra_copy.php?id=" . htmlspecialchars($row['id']);
                                                                    // $editUrl = "arogya_upakendra_inspection_report.php?id=" . htmlspecialchars($row['id']);
                                                                    $editUrl = "arogya_upakendra_inspection_copyreport.php?id=" . htmlspecialchars($row['id']);

                                                                    if ($rowStatus == 'Completed') {
                                                                        // Case 1: Visit is Completed - Show "View" button for everyone
                                                                        $actionButton = "<a href='" . $viewUrl . "' class='action-button fill-info'><i class='fas fa-eye'></i>भेटीची माहिती पहा</a>";
                                                                    }
                                                                    else {
                                                                        
                                                                          $queryLatLong = mysqli_query($conn,"SELECT Latitude,Longitude FROM healthFacilityData WHERE Facility_Type='Sub Center' AND Block_Name='{$row['taluka']}' AND Facility_Name='{$row['upakendra_name']}'  ");
                                                            $fetchLatLot = mysqli_fetch_assoc($queryLatLong);
                                                            $latArogya = $fetchLatLot['Latitude'];
                                                            $longArogya = $fetchLatLot['Longitude'];
                                                             if (isset($latArogya) && isset($longArogya) && $latArogya !== '' && $longArogya !== '') {
                                                                    $dataAttributes = "data-master-lat='" . htmlspecialchars($latArogya) . "' " .
                                                                        "data-master-lon='" . htmlspecialchars($longArogya) . "'";
                                                                }
                                                                
                                                                        // Case 2: Visit is Pending (or status is empty/null)
                                                                        $isBeforeVisit = !empty($visitDate) && strtotime($today) < strtotime($visitDate);
                                                                
                                                                        if ($isBeforeVisit) {
                                                                            // Subcase 2a: Cannot fill before the visit date
                                                                            $actionButton = "<span class='action-button view-info disabled' title='भेटीच्या तारखेपूर्वी भरता येणार नाही'><i class='fas fa-ban'></i>भेटची माहिती भरा</span>";
                                                                        }
                                                                        else {
                                                                            // Subcase 2b: Visit date is today or past - Determine who can edit
                                                                
                                                                            // Check if the logged-in user is the assigned officer for THIS visit
                                                                            $isCurrentUserAssigned = ($UserId == $visitInspectionOfficer); // Compare logged-in UserID with officer ID from row
                                                                
                                                                            if ($SystemRole == 'Admin') {
                                                                                // Admins can always fill pending forms (after visit date)
                                                                                //  fill-form-btn
                                // aad above class for live location validation
                                                                                $actionButton = "<a ".$dataAttributes." href='" . $editUrl . "' data-visit-id='" . htmlspecialchars($row['id']) . "'  class='action-button view-info fill-form-btn'><i class='fas fa-pen-to-square'></i>भेटीची माहिती भरा</a>";
                                                                            }
                                                                            elseif ($SystemRole == 'hod') {
                                                                                // HOD Role: Can fill ONLY if they are the assigned officer
                                                                                if ($isCurrentUserAssigned) {
                                                                                    //  fill-form-btn
                                // aad above class for live location validation
                                                                                    $actionButton = "<a ".$dataAttributes." href='" . $editUrl . "' data-visit-id='" . htmlspecialchars($row['id']) . "'  class='action-button view-info fill-form-btn'><i class='fas fa-pen-to-square'></i>भेटीची माहिती भरा</a>";
                                                                                } else {
                                                                                    // HOD sees a pending visit assigned to someone else
                                                                                    $actionButton = '<span class="status-pending">अपूर्ण</span>'; // Show Pending text
                                                                                }
                                                                            }
                                                                            else {
                                                                                // Other Roles (e.g., regular officers): Can fill if assigned
                                                                                // (They should only see their own records due to the main SQL filter anyway)
                                                                                if ($isCurrentUserAssigned) {
                                                                                    //  fill-form-btn
                                // aad above class for live location validation
                                                                                    $actionButton = "<a ".$dataAttributes." href='" . $editUrl . "' data-visit-id='" . htmlspecialchars($row['id']) . "'  class='action-button view-info fill-form-btn'><i class='fas fa-pen-to-square'></i>भेटीची माहिती भरा</a>";
                                                                                } else {
                                                                                    // Fallback for regular users - shouldn't normally happen if SQL filter is correct
                                                                                     $actionButton = '<span class="status-pending">अपूर्ण</span>';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                    // Image Display Logic (Similar to the previous example)
                                                                    $imageButtons = '';
                                                                    $display_images = ($rowStatus == 'Completed'); // Only show for completed

                                                                    if ($display_images) {
                                                                        // echo "select image_filename_1,image_filename_2,image_filename_3,image_filename_4 FROM health_subcenter_inspection_new WHERE form_id='{$row['id']}' ";
                                                                         $queryImages = mysqli_query($conn,"select image_filename_1,image_filename_2,image_filename_3,image_filename_4 FROM health_subcenter_inspection_new WHERE form_id='{$row['id']}' ");
                                                                        $row1 = mysqli_fetch_assoc($queryImages);
                                                                        $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='./" . htmlspecialchars($row1['image_filename_1'] ?? '') . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                                        $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='./" . htmlspecialchars($row1['image_filename_2'] ?? '') . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                                        $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='./" . htmlspecialchars($row1['image_filename_3'] ?? '') . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                                        $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='./" . htmlspecialchars($row1['image_filename_4'] ?? '') . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                                        // $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_1'] ?? '') . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                                        // $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_2'] ?? '') . "'><i class='fas fa-image'></i> फोटो 2</a> ";
                                                                        // $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_3'] ?? '') . "'><i class='fas fa-image'></i> फोटो 3</a> ";
                                                                        // $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_4'] ?? '') . "'><i class='fas fa-image'></i> फोटो 4</a> ";
                                                                    }

                                                                    echo "<tr>";
                                                                    echo "<td class='dt-center'>" . $serial_number++ . "</td>";
                                                                     $officer_id = $row['inspection_officer'];

                        $sqlName = "SELECT name FROM users WHERE user_id = '$officer_id'";
                        $resultName = mysqli_query($conn, $sqlName);

                        if ($resultName && mysqli_num_rows($resultName) > 0) {
                            $rowName = mysqli_fetch_assoc($resultName);
                            echo "<td class='dt-left' style='text-align: left !important;'>" . htmlspecialchars($rowName['name']) . "</td>";
                        } else {
                            echo "<td>N/A</td>";
                        }
                                                                    echo "<td>" . htmlspecialchars($row['phc_name'] ?? 'N/A') . "</td>";
                                                                    echo "<td>" . htmlspecialchars($row['upakendra_name'] ?? 'N/A') . "</td>";
                                                                    echo "<td>" . htmlspecialchars($row['taluka'] ?? 'N/A') . "</td>";
                                                                    echo "<td>" . htmlspecialchars($row['team_number'] ?? 'N/A') . "</td>";
                                                                    echo "<td>" . htmlspecialchars($row['team_leader'] ?? 'N/A') . "</td>";
                                                                    $inspectionDate = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                                    echo "<td>" . $inspectionDate . "</td>";
                                                                    echo "<td class='dt-center'>" . $actionButton . "</td>";
                                                                    echo "<td class='dt-center'>" . $imageButtons . "</td>";
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                            $result->free(); // Free result set
                                                        }
                                                    } elseif($stmt) { // Check if stmt is valid before logging execute error
                                                        error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
                                                    }

                                                    if ($stmt instanceof mysqli_stmt) {
                                                         $stmt->close(); // Close statement
                                                    }
                                                }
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

    <!-- Image Popup Structure -->
    <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Image Popup">
    </div>

    <!-- REQUIRED JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <!-- this is for Arogyakendra -->

    <!-- Your Custom Scripts -->
    <script>
        $(document).ready(function () {
            console.log("Document ready. Initializing Select2 and DataTable for Upakendra...");

            // Initialize Select2
            if ($.fn.select2) {
                $('.select2-filter').select2({
                    placeholder: "Select an option", // General placeholder
                    allowClear: true,
                    theme: "default"
                });
                // Set initial values *after* initialization
                $('#talukaFilter').val("<?php echo htmlspecialchars($selectedTaluka, ENT_QUOTES); ?>").trigger('change.select2');
                $('#phcFilter').val("<?php echo htmlspecialchars($selectedPHC, ENT_QUOTES); ?>").trigger('change.select2');
                $('#upakendraFilter').val("<?php echo htmlspecialchars($selectedUpakendra, ENT_QUOTES); ?>").trigger('change.select2');
            } else {
                console.error("Select2 function is NOT available.");
                $('#talukaFilter, #phcFilter, #upakendraFilter').prop('disabled', true);
            }

            // Initialize DataTable
            if ($.fn.dataTable) {
                var table = $('#upakendraVisitTable').DataTable({
                    responsive: true,
                    dom:"<'row'<'col-sm-12 mt-3'B>>"+
                        "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                         "<'row'<'col-sm-12'tr>>" +
                         "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    buttons: ['excel'],
                    language: {
                        emptyTable: "No records found matching your criteria. Please apply filters.", // Updated message
                        search: "शोधा:",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "Showing 0 to 0 of 0 entries",
                        infoFiltered: "(filtered from _MAX_ total entries)",
                        paginate: { first: "First", last: "Last", next: "Next", previous: "Previous" },
                    },
                    columnDefs: [
                        { orderable: false, targets: [7,8] }, // Action and Image column
                        { className: "dt-center", targets: [0, 7, 8] } // Sr.No and Action and Image
                    ]
                    // No default sort needed, handled by SQL ORDER BY
                });
            } else {
                console.error("DataTable function is NOT available.");
            }

            // --- Dynamic Dropdown AJAX ---

                   // TALUKA Change Event
        $('#talukaFilter').change(function() {
            var selectedTaluka = $(this).val();
            console.log("Taluka filter changed:", selectedTaluka);

            // --- Update PHC Dropdown ---
            var phcDropdown = $('#phcFilter');
            phcDropdown.empty().append('<option value="">Select Arogya Kendra</option>').prop('disabled', true).trigger('change.select2'); // Disable during load

// --- Update Upakendra Dropdown (Based only on Taluka change initially) ---
 var upakendraDropdown = $('#upakendraFilter');
 upakendraDropdown.empty().append('<option value="">Select Upakendra</option>').prop('disabled', true).trigger('change.select2'); // Disable during load

 


});



// --- Filter Persistence & Clearing ---

// Store session BEFORE form submission
$('#filterForm').on('submit', function(e) {
    var fromDateValue = $('#fromDate').val();
    var toDateValue = $('#toDate').val();

    // Basic Date Validation
    if (fromDateValue && toDateValue && new Date(fromDateValue) > new Date(toDateValue)) {
        alert("To Date must be greater than or equal to From Date.");
        e.preventDefault();
        return;
    }

    var currentTaluka = $('#talukaFilter').val();
    var currentPHC = $('#phcFilter').val();
    var currentUpakendra = $('#upakendraFilter').val();

    // Use synchronous AJAX to ensure session is set before page reloads
    $.ajax({
        url: 'store_upakendra_session.php', // *** CREATE OR ADAPT THIS PHP FILE ***
        type: 'POST',
        async: false, // Important for pre-submit
        data: {
            taluka: currentTaluka,
            phc_name: currentPHC,
            upakendra_name: currentUpakendra,
            from_date: fromDateValue,
            to_date: toDateValue
        },
        success: function(response) {
            console.log("Upakendra session updated via AJAX before form submit:", response);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Failed to update Upakendra session via AJAX:", textStatus, errorThrown);
            // Potentially prevent submission or warn user
            // e.preventDefault();
            // alert("Could not save filter settings. Please try again.");
        }
    });
    // Form submission continues...
});

// Remove Filters Button Click
$('#removeUpakendraFilters').on('click', function() {
    // 1. Clear client-side controls
    $('#talukaFilter').val("").trigger('change.select2');
    $('#phcFilter').empty().append('<option value="">Select Arogya Kendra</option>').val("").trigger('change.select2'); // Clear and reset
    $('#upakendraFilter').empty().append('<option value="">Select Upakendra</option>').val("").trigger('change.select2'); // Clear and reset
    $('#fromDate').val("");
    $('#toDate').val("");
    console.log("Client-side Upakendra filters cleared visually.");

    // 2. Clear server-side session via AJAX
    $.ajax({
        url: 'clear_upakendra_filters.php', // *** CREATE THIS PHP FILE ***
        type: 'POST',
        success: function(response) {
            console.log("Server-side Upakendra session filters cleared:", response);
            // 3. Reload the page
            window.location.href = window.location.pathname;
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error("Failed to clear Upakendra filters via AJAX:", textStatus, errorThrown);
            alert("An error occurred while removing filters. Please try reloading the page.");
        }
    });
});

// Set initial date values
$('#fromDate').val("<?php echo htmlspecialchars($fromDate, ENT_QUOTES); ?>");
$('#toDate').val("<?php echo htmlspecialchars($toDate, ENT_QUOTES); ?>");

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

console.log("Upakendra initialization scripts finished.");

}); // End document ready

// Sidebar Toggle Script (Keep if using this template structure)
$(document).ready(function() {
$('.nav-toggle').click(function() {
    $('html').toggleClass('nav_open');
});
});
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
                    Swal.fire({ icon: 'warning', title: 'आरोग्य उपकेंद्र स्थान उपलब्ध नाही', text: 'या आरोग्य उपकेंद्रसाठी नकाशावरील स्थान नोंदवलेले नाही. तुम्ही माहिती भरू शकता पण स्थान तपासणी होणार नाही.', confirmButtonText: 'ठीक आहे, पुढे जा', showCancelButton: true, cancelButtonText: 'रद्द करा'
                    }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                    return;
                }
                const masterLat = parseFloat(masterLatStr); const masterLon = parseFloat(masterLonStr);
                if (isNaN(masterLat) || isNaN(masterLon)) { Swal.fire('त्रुटी', 'आरोग्य उपकेंद्रचे स्थान अवैध आहे.', 'error'); return; }
                if (!navigator.geolocation) { Swal.fire('जियोलोकेशन समर्थित नाही', 'तुमच्या ब्राउझरमध्ये जियोलोकेशन समर्थित नाही किंवा बंद केले आहे.', 'error'); return; }

                Swal.fire({ title: 'तुमचे स्थान तपासत आहे...', text: 'कृपया थोडा वेळ थांबा.', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        Swal.close();
                        const userLat = position.coords.latitude; const userLon = position.coords.longitude;
                        const distance = calculateHaversineDistance(masterLat, masterLon, userLat, userLon);
                        if (distance <= 500) { // Increased range to 500m for testing, adjust as needed (original 50m)
                            Swal.fire({ icon: 'success', title: 'स्थान यशस्वीरित्या तपासले!', html: `तुम्ही आरोग्य उपकेंद्रच्या जवळ आहात (अंतर: <b>${distance.toFixed(0)} मीटर</b>). <br>तुम्ही आता फॉर्म भरू शकता.`, confirmButtonText: 'फॉर्म भरा'
                            }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                        } else {
                            Swal.fire({ icon: 'error', title: 'तुम्हीी आरोग्य उपकेंद्रपासून दूर आहात!', html: `तुमचे आणि आरोग्य उपकेंद्रचे अंतर अंदाजे <b>${distance.toFixed(0)} मीटर</b> आहे. <br>फॉर्म भरण्यासाठी तुम्हाला आरोग्य उपकेंद्रच्या 500 मीटरच्या परिसरात असणे आवश्यक आहे.`, confirmButtonText: 'ठीक आहे' });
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
// Close database connection
if (isset($conn) && $conn instanceof mysqli) {
$conn->close();
}
?>
<?php
if (isset($_SESSION['alert_message'])) {
    echo "<script>
            Swal.fire({
                icon: '" . $_SESSION['alert_type'] . "',
                title: '" . $_SESSION['alert_title'] . "',
                text: '" . $_SESSION['alert_message'] . "'
            });
          </script>";
    // Unset session variables so the alert doesn't show again on refresh
    unset($_SESSION['alert_type']);
    unset($_SESSION['alert_title']);
    unset($_SESSION['alert_message']);
}
// Also display standard $_SESSION['success_message'] / $_SESSION['error_message'] if needed
?>

</body>
</html>