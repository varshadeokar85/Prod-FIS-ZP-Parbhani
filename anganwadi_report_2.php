<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header("location: login.php");
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included

// Check if the connection was successful
if ($conn->connect_error) {
    // Log error instead of dying directly on production
    error_log("Database Connection failed: " . $conn->connect_error);
    // Display a user-friendly message or redirect
    die("Connection failed. Please try again later or contact support.");
}

// Function to safely get session data
function getSessionVar($key, $default = '')
{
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
$selectedAnganwadi = ''; // Using Anganwadi Number as value
$fromDate = '';
$toDate = '';

// Use trim to remove leading/trailing whitespace
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD']);

if ($requestMethod === 'POST' && isset($_POST['show'])) {
    // Filters submitted via POST
    $selectedTaluka = isset($_POST['taluka']) ? trim($_POST['taluka']) : ''; // No need for real_escape_string here, done later
    $selectedAnganwadi = isset($_POST['anganwadi']) ? trim($_POST['anganwadi']) : ''; // No need for real_escape_string here, done later
    $fromDate = isset($_POST['from_date']) ? trim($_POST['from_date']) : '';
    $toDate = isset($_POST['to_date']) ? trim($_POST['to_date']) : '';

    // Store in session for persistence
    $_SESSION['selectedAnganwadiTaluka'] = $selectedTaluka;
    $_SESSION['selectedAnganwadiNumber'] = $selectedAnganwadi;
    $_SESSION['fromDate'] = $fromDate;
    $_SESSION['toDate'] = $toDate;
} else {
    // No POST submission, try loading from session if available
    $selectedTaluka = getSessionVar('selectedAnganwadiTaluka');
    $selectedAnganwadi = getSessionVar('selectedAnganwadiNumber');
    $fromDate = getSessionVar('fromDate');
    $toDate = getSessionVar('toDate');
}
 $selectedTaluka = $_POST['taluka'];
    $selectedAnganwadi = $_POST['anganwadi'];
    $fromDate = $_POST['from_date'];
    $toDate =  $_POST['to_date'];
  
// --- End Filter Handling ---

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // Ensure this path is correct
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- REQUIRED CSS -->
    <!-- Core CSS -->
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. 
    ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Font Awesome CSS (Ensure this is loaded, required for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles (Merged & Refined) -->
    <style>
        /* General Table Styles */
        table.dataTable {
            width: 100% !important;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse !important;
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            vertical-align: middle;
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
            white-space: nowrap;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table.dataTable tbody tr:hover {
            background-color: #e9ecef;
        }

        /* DataTables Controls */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            margin-bottom: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            margin-left: 0.5rem;
            display: inline-block;
            width: auto;
        }

        .dataTables_wrapper .dt-buttons {
            margin-bottom: 1rem;
        }

        /* Filter Container */
        .filter-container {
            display: flex;
            gap: 15px;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-container label {
            margin-bottom: 5px;
            display: block;
            font-weight: 500;
            font-size: 14px;
            color: #495057;
        }

        .filter-container .show-button {
            height: 40px;
            /* Match Select2 height */
            padding: 0 15px;
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .filter-container>div {
                flex: 1 1 200px;
                /* Only applies when screen width is 768px or more */
            }
        }

        /* Select2 Customization */
        .select2-container--default .select2-selection--single {
            height: 40px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            padding-left: 12px;
            color: #495057;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 7px;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #ced4da;
        }

        .select2-results__option {
            padding: 8px 12px;
        }

        .select2-results__option--highlighted[aria-selected] {
            background-color: #007bff;
            color: white;
        }

        /* Action Buttons */
        .action-button {
            padding: 5px 10px;
            color: white !important;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            border: none;
            line-height: 1.5;
            white-space: nowrap;
        }

        .action-button.fill-info {
            background-color: #28a745;
        }

        /* Green for fill info */
        .action-button.fill-info:hover {
            background-color: #218838;
        }

        .action-button.view-info {
            background-color: #007bff;
        }

        /* Blue for view */
        .action-button.view-info:hover {
            background-color: #0056b3;
        }

        .action-button i {
            font-size: 1em;
            /* Adjust icon size relative to button text */
        }

        /* Status Text */
        .status-pending {
            font-weight: bold;
            color: red;
        }

        .status-completed {
            color: #28a745;
            font-weight: bold;
        }

        /* Alignment */
        .dt-right {
            text-align: right;
        }

        .dt-center {
            text-align: center;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                gap: 10px;
                align-items: stretch;
            }

            .filter-container>div {
                width: 100%;
            }

            .filter-container .show-button {
                width: 100%;
                margin-top: 10px;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                margin-top: 10px;
            }

            .dt-buttons {
                text-align: center;
            }
        }

        .alert-secondary {
            display: none !important;
        }

        /* Image Popup Styles */
        .image-popup {
            position: fixed;
            top: 200px;
            left: 200px;
            width: 100%;
            height: 100%;
            display: none;
            /* Hidden by default */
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

        .image-popup {
            position: fixed;
            top: 0;
            left: 0;
            /* span full viewport */
            width: 100vw;
            height: 100vh;
            display: none;
            /* Hidden by default */
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.85);
            z-index: 2000;
            /* above everything else */
            overflow: hidden;
        }

        .image-popup img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 5px;
            transition: transform 0.3s ease;
            cursor: zoom-in;
            z-index: 2001;
            /* below the close button */
        }

        .image-popup.zoomed img {
            transform: scale(2);
            cursor: zoom-out;
        }

        .image-popup .close-button {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 32px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            z-index: 2002;
            /* above the image */
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.7);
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
            left: 8%;
            top: 9%;
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        /* Optional: slightly smaller on mobile */
        /* @media (max-width: 480px) {
    .image-popup .close-button {
        top: 10px;
        right: 10px;
        font-size: 28px;
    }
} */
        @media screen and (max-width: 600px) {
            .image-popup .close-button {
                top: 20px;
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
        <?php include('include/sidebar.php'); // Ensure this path is correct 
        ?>

        <div class="main-panel">
            <?php include('include/header.php'); // Ensure this path is correct 
            ?>

            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                    <div class="heading-dot">अंगणवाडी भेटीचा अहवाल</div>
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
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                                        <div class="filter-container">
                                            <div>
    <label for="talukaFilter">तालुका निवडा:</label>
    <select id="talukaFilter" class="select2-filter form-control" style="width: 100%;" name="taluka">
        <option value="">सर्व तालुके</option>
        <?php
        // DISTINCT taluka fetch करणे anganwadi टेबल मधून
        $talukaQuery = "SELECT DISTINCT taluka 
                        FROM anganwadi 
                        WHERE taluka IS NOT NULL AND taluka != '' 
                        ORDER BY taluka ASC";
        $talukaResult = $conn->query($talukaQuery);

        if ($talukaResult && $talukaResult->num_rows > 0) {
            while ($row = $talukaResult->fetch_assoc()) {
                $talukaValue = htmlspecialchars($row['taluka']);
                $selected = ($talukaValue == $selectedTaluka) ? 'selected' : '';
                echo "<option value='$talukaValue' $selected>$talukaValue</option>";
            }
            $talukaResult->free();
        } else {
            echo "<option value=''>No Taluka Found</option>";
            error_log("Error fetching talukas: " . $conn->error);
        }
        ?>
    </select>
</div>

                                            <div>
                                                <label for="anganwadiFilter">अंगणवाडी निवडा:</label>
                                                <select id="anganwadiFilter" class="select2-filter" style="width: 100%;" name="anganwadi">
                                                    <option value="">सर्व अंगणवाडी</option>
                                                    <?php
                                                    // *** ADJUST 'anganwadi' table name and columns if different ***
                                                    $anganwadiQuery = "SELECT anganwadi_name, anganwadi_number FROM anganwadi WHERE anganwadi_name IS NOT NULL AND anganwadi_name != '' ORDER BY anganwadi_name ASC";
                                                    $anganwadiResult = $conn->query($anganwadiQuery);
                                                    if ($anganwadiResult) {
                                                        while ($row = $anganwadiResult->fetch_assoc()) {
                                                            // Value is anganwadi_number, Text is anganwadi_name
                                                            $selected = ($row['anganwadi_number'] == $selectedAnganwadi) ? 'selected' : '';
                                                            echo "<option value='" . htmlspecialchars($row['anganwadi_number']) . "' $selected>" . htmlspecialchars($row['anganwadi_name']) . " (" . htmlspecialchars($row['anganwadi_number']) . ")</option>"; // Show number in text
                                                        }
                                                        $anganwadiResult->free();
                                                    } else {
                                                        error_log("Error fetching anganwadis: " . $conn->error);
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                           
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
                                            <button type="button" id="removeAnganwadiFilters" class="btn btn-secondary" style="height: 40px;flex-shrink: 0;">Remove</button>
                                        </div>
                                    </form> <!-- End Filter Form -->

                                    <hr> <!-- Separator -->

                                    <!-- DataTable -->
                                    <div class="table-responsive">
                                        <table id="anganwadiVisitTable" class="display responsive nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="dt-center" style="background-color:#5c55bf; color: white;">अ. क्र.</th>
                                                    <th  style="background-color:#5c55bf; color: white; text-align: center !important;">Inspection Officer</th>

                                                    <th class="dt-right" style="background-color:#5c55bf; color: white;">अंगणवाडी क्र.</th> <!-- Right aligned number -->
                                                    <th style="background-color:#5c55bf; color: white;">तालुका</th>
                                                    <th style="background-color:#5c55bf; color: white;">अंगणवाडी नाव</th>
                                                    <th style="background-color:#5c55bf; color: white;">भेट दिनांक</th>
                                                    <th style="background-color:#5c55bf; color: white;">Action</th>
                                                    <th style="background-color:#5c55bf; color: white;">विजिट फोटो</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Base SQL Query - Using Prepared Statements
                                                $sql = "SELECT
                                                            ai.id,
                                                            ai.angwandi_number,
                                                            ai.taluka,
                                                            ai.anganwadi_name,
                                                            ai.inspection_date,
                                                            ai.inspection_officer, 
                                                            ai.status,
                                                            ai.image_filename_1,
                                                            ai.image_filename_2,
                                                            ai.image_filename_3,
                                                            ai.image_filename_4,
                                                            aw.latitude AS master_latitude,   
                                                            aw.longitude AS master_longitude 
                                                        FROM
                                                            anganwadi_inspection ai
                                                             LEFT JOIN
                                                            anganwadi aw ON ai.angwandi_number = aw.anganwadi_number 
                                                        WHERE 1=1 ";

                                                $whereClauses = [];
                                                $params = [];
                                                $types = "";

                                                if (!empty($selectedTaluka)) {
                                                    $whereClauses[] = "ai.taluka = ?";
                                                    $params[] = $selectedTaluka;
                                                    $types .= "s";
                                                }

                                                if (!empty($selectedAnganwadi)) {
                                                    $whereClauses[] = "ai.angwandi_number = ?";
                                                    $params[] = $selectedAnganwadi;
                                                    $types .= "s";
                                                }

                                                if (!empty($fromDate)) {
                                                    $whereClauses[] = "ai.inspection_date >= ?";
                                                    $params[] = $fromDate;
                                                    $types .= "s";
                                                }

                                                if (!empty($toDate)) {
                                                    $whereClauses[] = "ai.inspection_date <= ?";
                                                    $params[] = $toDate;
                                                    $types .= "s";
                                                }

                                                // Apply User Filter: Only show visits assigned to the logged-in user IF they don't have a specific SystemRole (like admin)
                                                // Inside the PHP block, where WHERE clauses are added:

                                                // --- MODIFIED User Role/ID based filtering ---
                                                // Apply the inspection_officer filter ONLY if the user is NEITHER Admin NOR HOD
                                                // AND they have a valid UserID.

                                                echo $visitInspectionOfficer;
                                                if ($SystemRole != "Admin" && $SystemRole != "hod") { // <<< MODIFIED CONDITION >>>
                                                    if (!empty($UserId)) {
                                                        // Filter by the logged-in user's ID for non-Admin/non-HOD roles
                                                        $whereClauses[] = "ai.inspection_officer = ?";
                                                        $params[] = $UserId;
                                                        $types .= "s";
                                                    } else {
                                                        // Safety check: If a non-Admin/non-HOD user has no UserID, block data access.
                                                        $whereClauses[] = "1 = 0"; // This condition will always be false
                                                        error_log("Warning: Non-Admin/Non-HOD user missing UserID. Role: $SystemRole, Session ID: " . session_id());
                                                    }
                                                }
                                                // --- END MODIFIED Section ---
                                                // Admins and HODs will not have the ai.inspection_officer filter applied
                                                // and will therefore see all records matching the other filters.

                                                // Combine WHERE clauses (this part remains the same)
                                                if (!empty($whereClauses)) {
                                                    $sql .= " AND " . implode(" AND ", $whereClauses);
                                                }

                                                $sql .= " ORDER BY ai.inspection_date DESC, ai.anganwadi_name ASC"; // Order added
                                                    // echo  $sql;
                                                $stmt = $conn->prepare($sql);

                                                if ($stmt === false) {
                                                    error_log("Prepare failed: " . $conn->error);
                                                    die("Error preparing query.");
                                                }

                                                if (!empty($params)) {
                                                    $stmt->bind_param($types, ...$params);  // Use the spread operator
                                                }

                                                if ($stmt->execute() === false) {
                                                    error_log("Execute failed: " . $stmt->error);
                                                    die("Error executing query.");
                                                }

                                                $result = $stmt->get_result();

                                                if ($result === false) {
                                                    error_log("Getting result set failed: " . $stmt->error);
                                                    die("Error getting result set.");
                                                }

                                                $serial_number = 1;

                                                // Check for errors and rows
                                                if ($result->num_rows > 0) {
                                                    // Loop through results
                                                    while ($row = $result->fetch_assoc()) {
                                                        // Determine status and action based on UserLevel and row status
                                                        $statusText = '';
                                                        $actionButton = '';
                                                        $rowStatus = isset($row['status']) ? trim($row['status']) : 'Pending'; // Default to Pending if null

                                                        // *** ADJUST target PHP filenames if needed: 'view_anganwadi_report.php', 'anganwadi_inseption.php' ***
                                                        $viewUrl = "view_anganwadi_report.php?id=" . htmlspecialchars($row['id']);
                                                        $editUrl = "anganwadi_inseption.php?id=" . htmlspecialchars($row['id']); // Form for filling info
                                                        $visitInspectionOfficer = $row['inspection_officer'] ?? null;
                                                        $visitDate = $row['inspection_date'];
                                                        $anganwadiMasterLat = $row['master_latitude'] ?? null;
                                                        $anganwadiMasterLon = $row['master_longitude'] ?? null;

                                                        // Initialize action button

                                                        if ($rowStatus == 'Completed') {
                                                            // Case 1: Visit is Completed - Show "View" button for everyone
                                                            $actionButton = "<a href='" . htmlspecialchars($viewUrl) . "' class='action-button fill-info'><i class='fas fa-eye'></i> उद्धिष्टची माहिती पहा</a>";
                                                        } else {
                                                            // Case 2: Visit is Pending (or status is empty/null)
                                                            $isBeforeVisit = !empty($visitDate) && strtotime($today) < strtotime($visitDate);
                                                            $isCurrentUserAssigned = ($UserId == $visitInspectionOfficer);
                                                            $canUserFillForm = false;

                                                            // Determine if the current user is allowed to fill this form
                                                            if ($SystemRole == 'Admin') {
                                                                // Admins can always fill pending forms, regardless of date or assignment to this specific visit
                                                                $canUserFillForm = true;
                                                            } else { // Not an Admin (e.g., 'hod' or other officer roles)
                                                                if ($isCurrentUserAssigned) {
                                                                    $canUserFillForm = true;
                                                                }
                                                                // If not an Admin and not assigned, $canUserFillForm remains false.
                                                            }

                                                            // Now, generate the button or "Pending" text based on $canUserFillForm
                                                            if ($canUserFillForm) {
                                                                // User is allowed to fill the form. Generate the button with geolocation data.
                                                                $dataAttributes = '';
                                                                if (isset($anganwadiMasterLat) && isset($anganwadiMasterLon) && $anganwadiMasterLat !== '' && $anganwadiMasterLon !== '') {
                                                                    $dataAttributes = "data-master-lat='" . htmlspecialchars($anganwadiMasterLat) . "' " .
                                                                        "data-master-lon='" . htmlspecialchars($anganwadiMasterLon) . "'";
                                                                }
                                                                //  fill-form-btn
                                // aad above class for live location validation
                                                        if ($_SESSION['level'] == 1) {
                                                        $actionButton = '<span class="status-pending"> भेटीची माहिती भरलेली नाही</span>';
                                                            } else{
                                                            $actionButton = "<a href='" . htmlspecialchars($editUrl) . "' class='action-button view-info fill-form-btn' " .
                                                                    $dataAttributes . " " . // Add lat/lon attributes if available
                                                                    "data-visit-id='" . htmlspecialchars($row['id']) . "'>" .
                                                                    "<i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा</a>";
                                                            }
                                                                } else {
                                                                // User is not allowed to fill this form (e.g., HOD/Officer not assigned to this visit)
                                                                $actionButton = '<span class="status-pending">अपूर्ण</span>'; // Show Pending text
                                                            }
                                                        }

                                                        // --- Image Display Logic (This part was fine, ensure it's outside the actionButton logic) ---
                                                        $imageButtons = '';
                                                        $display_images = ($rowStatus == 'Completed');

                                                        if ($display_images) {
                                                            if (!empty($row['image_filename_1'])) {
                                                                $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_1']) . "'><i class='fas fa-image'></i> फोटो 1</a> ";
                                                            }
                                                            if (!empty($row['image_filename_2'])) {
                                                                $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_2']) . "'><i class='fas fa-image'></i> फोटो 2</a> ";
                                                            }
                                                            if (!empty($row['image_filename_3'])) {
                                                                $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_3']) . "'><i class='fas fa-image'></i> फोटो 3</a> ";
                                                            }
                                                            if (!empty($row['image_filename_4'])) {
                                                                $imageButtons .= "<a href='#' class='action-button view-info open-popup' data-image='" . htmlspecialchars($row['image_filename_4']) . "'><i class='fas fa-image'></i> फोटो 4</a> ";
                                                            }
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

                                                        echo "<td class='dt-right'>" . htmlspecialchars($row['angwandi_number'] ?? 'N/A') . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['taluka'] ?? 'N/A') . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['anganwadi_name'] ?? 'N/A') . "</td>";
                                                        // Format date nicely
                                                        $inspectionDate = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                        echo "<td>" . $inspectionDate . "</td>";
                                                        echo "<td class='dt-center'>" . $actionButton . "</td>"; // Action button generated above
                                                        echo "<td class='dt-center'>" . $imageButtons . "</td>";
                                                        echo "</tr>";
                                                    }
                                                }
                                                // else {
                                                //     // No records found
                                                //     echo '<tr><td colspan="6" class="text-center">No records found matching your criteria.</td></tr>';
                                                // }
                                                if (isset($stmt) && $stmt instanceof mysqli_stmt) {
                                                    $stmt->close();
                                                }
                                                ?>
                                                <div class="image-popup">
                                                    <span class="close-button">&times;</span>
                                                    <img src="" alt="Zoomed Image">
                                                </div>
                                            </tbody>
                                        </table>
                                    </div> <!-- End table-responsive -->
                                </div> <!-- End card-body -->
                            </div> <!-- End card -->
                        </div> <!-- End col-md-12 -->
                    </div> <!-- End row -->
                </div> <!-- End page-inner -->
            </div> <!-- End container -->

            <?php include('include/footer.php'); // Optional footer 
            ?>
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Image Popup Structure -->
    <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Image Popup">
    </div>

    <!-- REQUIRED JS -->
    <!-- jQuery (Load this first!) -->
    <!-- <script src="https://code.jquery.com/jquery-3.7.0.js"></script> -->

    <!-- Bootstrap Bundle JS (usually includes Popper) -->
    <!-- Make sure Bootstrap JS version matches the CSS version used in links.php -->
    
    <!-- Your Custom Scripts -->
    <script>
        $(document).ready(function() {
            console.log("Document ready. Initializing Select2, DataTable, and Geolocation for Anganwadi...");

            var initialSelectedTalukaPHP = "<?php echo htmlspecialchars($selectedTaluka); ?>";
            var initialSelectedAnganwadiPHP = "<?php echo htmlspecialchars($selectedAnganwadi); ?>";

            // Initialize Select2 for filter dropdowns
            if ($.fn.select2) {
                console.log("Select2 function is available.");
                $('#talukaFilter, #anganwadiFilter').select2({
                    allowClear: true,
                    theme: "default"
                });
                // Set initial value for Taluka filter
                $('#talukaFilter').val(initialSelectedTalukaPHP).trigger('change.select2');
                // Anganwadi filter initial value will be set after options are potentially loaded/updated
            } else {
                console.error("Select2 function is NOT available. Check script loading order and network requests.");
                $('#talukaFilter, #anganwadiFilter').prop('', true);
            }

            // Function to update Anganwadi dropdown
            function updateAnganwadiDropdown(selectedTalukaValue, preselectedAnganwadiNumber) {
                const anganwadiFilter = $('#anganwadiFilter');
                const currentAnganwadiVal = anganwadiFilter.val(); // Store current value before disabling

                anganwadiFilter.prop('', true).empty().append('<option value="">Loading...</option>');
                if ($.fn.select2) { anganwadiFilter.trigger('change.select2'); }


                $.ajax({
                    url: 'get_anganwadis_by_taluka.php', // Path to your new PHP file
                    type: 'GET',
                    data: { taluka: selectedTalukaValue },
                    dataType: 'json',
                    success: function(anganwadis) {
                        anganwadiFilter.empty();
                        anganwadiFilter.append('<option value="">सर्व अंगणवाडी</option>');

                        if (anganwadis && anganwadis.length > 0) {
                            $.each(anganwadis, function(index, anganwadi) {
                                let optionText = anganwadi.anganwadi_name + " (" + anganwadi.anganwadi_number + ")";
                                let option = new Option(optionText, anganwadi.anganwadi_number);
                                $(option).html(optionText); // Ensure HTML entities are rendered if any
                                anganwadiFilter.append(option);
                            });
                        } else if (anganwadis.error) {
                             anganwadiFilter.append('<option value="">Error: '+ anganwadis.error +'</option>');
                             console.error("Error from server fetching anganwadis:", anganwadis.error);
                        }


                        // Pre-select anganwadi if a value is provided
                        if (preselectedAnganwadiNumber) {
                            anganwadiFilter.val(preselectedAnganwadiNumber);
                        } else if (selectedTalukaValue === initialSelectedTalukaPHP) {
                             // If the taluka is the one from session, try to reselect the session anganwadi
                             anganwadiFilter.val(initialSelectedAnganwadiPHP);
                        }


                        anganwadiFilter.prop('', false);
                        if ($.fn.select2) {
                            anganwadiFilter.trigger('change.select2'); // Refresh Select2
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Error fetching Anganwadis via AJAX:", textStatus, errorThrown);
                        anganwadiFilter.empty().append('<option value="">Error loading Anganwadis</option>').prop('', false);
                        if ($.fn.select2) {
                            anganwadiFilter.trigger('change.select2');
                        }
                    }
                });
            }

            // Event listener for Taluka dropdown change
            $('#talukaFilter').on('change', function() {
                let selectedTaluka = $(this).val();
                // When Taluka changes, we don't preselect an Anganwadi unless it's the initial load
                // and the changed taluka matches the initial taluka.
                // For manual changes, typically reset anganwadi selection or let user choose.
                updateAnganwadiDropdown(selectedTaluka, null); // Pass null for preselectedAnganwadi
            });

            // Initial population of Anganwadi dropdown based on session-selected Taluka (if any)
            // This needs to run after Select2 is initialized for anganwadiFilter
            if (initialSelectedTalukaPHP) {
                updateAnganwadiDropdown(initialSelectedTalukaPHP, initialSelectedAnganwadiPHP);
            } else {
                // If no taluka was initially selected, ensure the anganwadi dropdown (populated by PHP)
                // has its Select2 value correctly set if there was a selectedAnganwadi from session
                // (e.g. "All Talukas" selected, but a specific Anganwadi).
                $('#anganwadiFilter').val(initialSelectedAnganwadiPHP).trigger('change.select2');
            }


            // Initialize DataTable
            if ($.fn.dataTable) {
                console.log("DataTable function is available.");
               var table = $('#anganwadiVisitTable').DataTable({
    responsive: true,
    dom: "<'row'<'col-sm-12 mt-3'B>>" +
         "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
         "<'row'<'col-sm-12'tr>>" +
         "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
    buttons: [{
        extend: 'excel',
        exportOptions: {
            columns: [0, 1, 2, 3, 4, 5] // Only export these columns; exclude "विजिट फोटो"
        }
    }],
    language: {
        emptyTable: "No records found matching your criteria.",
        search: "शोधा:",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        paginate: {
            first: "First",
            last: "Last",
            next: "Next",
            previous: "Previous"
        },
    },
    columnDefs: [
        { orderable: false, targets: [5, 6] },
        { className: "dt-center", targets: [0, 5, 6] },
        { className: "dt-right", targets: [1] }
    ],
});
            } else {
                console.error("DataTable function is NOT available.");
            }

            $('#removeAnganwadiFilters').on('click', function() {
                $('#talukaFilter').val("").trigger('change.select2'); // This will trigger anganwadi update
                // $('#anganwadiFilter').val("").trigger('change.select2'); // Updated by taluka change
                $('#fromDate').val("");
                $('#toDate').val("");
                console.log("Client-side Anganwadi filters cleared visually.");
                $.ajax({
                    url: 'clear_anganwadi_filters.php', // Ensure this file exists and works
                    type: 'POST',
                    success: function(response) {
                        console.log("Server-side Anganwadi session filters cleared:", response);
                        window.location.href = window.location.pathname; // Reload to reflect cleared filters
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Failed to clear Anganwadi filters from session via AJAX:", textStatus, errorThrown);
                        alert("An error occurred while trying to remove filters. Please try reloading the page.");
                    }
                });
            });

            $('form').on('submit', function(e) {
                var fromDateVal = $('#fromDate').val();
                var toDateVal = $('#toDate').val();
                if (fromDateVal && toDateVal && new Date(fromDateVal) > new Date(toDateVal)) {
                    Swal.fire('Invalid Date Range', "To Date must be greater than or equal to From Date.", 'warning');
                    e.preventDefault();
                    return;
                }
                // The AJAX for store_session.php can be kept if it serves a purpose beyond
                // what the standard POST and PHP session handling at the top of the page does.
                // If it's just to ensure session is updated before submit, and the form submits to the same page,
                // it might be redundant. But for now, leaving it as is.
                var selectedTaluka = $('#talukaFilter').val();
                var selectedAnganwadiNumber = $('#anganwadiFilter').val();
                $.ajax({
                    url: 'store_session.php', // Ensure this file exists and works
                    type: 'POST',
                    async: false, // Consider if async:false is truly necessary
                    data: {
                        taluka: selectedTaluka,
                        anganwadi: selectedAnganwadiNumber,
                        from_date: fromDateVal,
                        to_date: toDateVal
                    },
                    success: function(response) {
                        console.log("Anganwadi session updated via AJAX before form submit.");
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Failed to update Anganwadi session via AJAX:", textStatus, errorThrown);
                    }
                });
            });

            $('#fromDate').val("<?php echo htmlspecialchars($fromDate); ?>");
            $('#toDate').val("<?php echo htmlspecialchars($toDate); ?>");

            // --- Image Popup Functionality ---
            $(document).on('click', '.open-popup', function(e) {
                e.preventDefault();
                var imageUrl = $(this).data('image');
                if (imageUrl) {
                    $('.image-popup img').attr('src', imageUrl);
                    $('.image-popup').fadeIn(200).removeClass('zoomed'); // Reset zoom
                }
            });
            $(document).on('click', '.image-popup .close-button', function() {
                $('.image-popup').fadeOut(200);
            });
            $(document).on('click', '.image-popup', function(e) {
                if (e.target === this) { // Click on backdrop
                    $(this).fadeOut(200);
                }
            });
            $(document).on('click', '.image-popup img', function(){
                 $('.image-popup').toggleClass('zoomed');
            });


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
                    Swal.fire({ icon: 'warning', title: 'अंगणवाडीचे स्थान उपलब्ध नाही', text: 'या अंगणवाडीसाठी नकाशावरील स्थान नोंदवलेले नाही. तुम्ही माहिती भरू शकता पण स्थान तपासणी होणार नाही.', confirmButtonText: 'ठीक आहे, पुढे जा', showCancelButton: true, cancelButtonText: 'रद्द करा'
                    }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                    return;
                }
                const masterLat = parseFloat(masterLatStr); const masterLon = parseFloat(masterLonStr);
                if (isNaN(masterLat) || isNaN(masterLon)) { Swal.fire('त्रुटी', 'अंगणवाडीचे स्थान अवैध आहे.', 'error'); return; }
                if (!navigator.geolocation) { Swal.fire('जियोलोकेशन समर्थित नाही', 'तुमच्या ब्राउझरमध्ये जियोलोकेशन समर्थित नाही किंवा बंद केले आहे.', 'error'); return; }

                Swal.fire({ title: 'तुमचे स्थान तपासत आहे...', text: 'कृपया थोडा वेळ थांबा.', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        Swal.close();
                        const userLat = position.coords.latitude; const userLon = position.coords.longitude;
                        const distance = calculateHaversineDistance(masterLat, masterLon, userLat, userLon);
                        if (distance <= 500) { // Increased range to 500m for testing, adjust as needed (original 50m)
                            Swal.fire({ icon: 'success', title: 'स्थान यशस्वीरित्या तपासले!', html: `तुम्ही अंगणवाडीच्या जवळ आहात (अंतर: <b>${distance.toFixed(0)} मीटर</b>). <br>तुम्ही आता फॉर्म भरू शकता.`, confirmButtonText: 'फॉर्म भरा'
                            }).then((result) => { if (result.isConfirmed) { window.location.href = visitUrl; } });
                        } else {
                            Swal.fire({ icon: 'error', title: 'तुम्ही अंगणवाडीपासून दूर आहात!', html: `तुमचे आणि अंगणवाडीचे अंतर अंदाजे <b>${distance.toFixed(0)} मीटर</b> आहे. <br>फॉर्म भरण्यासाठी तुम्हाला अंगणवाडीच्या 500 मीटरच्या परिसरात असणे आवश्यक आहे.`, confirmButtonText: 'ठीक आहे' });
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

        // Nav toggle - kept separate as in original
        $(document).ready(function() {
            $('.nav-toggle').click(function() {
                $('html').toggleClass('nav_open');
            });
        });
    </script>

    <?php
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
    if (isset($_SESSION['message'])) {
        $message = json_encode($_SESSION['message']);
        $icon = json_encode($_SESSION['icon'] ?? 'info');
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: {$icon}, title: {$message}, showConfirmButton: true, timer: 3500, timerProgressBar: true });
                } else {
                    alert({$message});
                }
            });
        </script>";
        unset($_SESSION['message']);
        unset($_SESSION['icon']);
    }
    ?>
</body>
</html>