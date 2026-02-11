<?php
session_start();
include("include/sweetAlert.php");
include('include/conn.php');

// --- Get User Session Info ---
$Role = $_SESSION['role'] ?? '';
$Username = $_SESSION['username'] ?? '';
$SystemRole = $_SESSION['system_role'] ?? '';
if ($SystemRole == "Admin" && !empty($_REQUEST['inspection_officer'])) {
    $UserId = $_REQUEST['inspection_officer'];
} elseif ($SystemRole != "Admin") {
    $UserId = $_SESSION['user_id'] ?? '';
}
// echo $UserId;
$Name = $_SESSION['name'] ?? '';
$UserLevel = $_SESSION['level'] ?? 0; // Assuming level 1 is Admin/CEO

// --- Get Filters from URL (Example, you might have more in your actual setup) ---
$selectedTaluka = $_GET['taluka'] ?? ''; // Example, adjust as per your filter implementation
$selectedAnganwadi = $_GET['anganwadi'] ?? ''; // Example
$fromDate = $_GET['from_date'] ?? ''; // Example
$toDate = $_GET['to_date'] ?? ''; // Example

// The $filterType, $filterTaluka, $filterInspector, $whereConditions, $today, $finalWhereClause
// from your original PHP block at the top seem to be for a different filtering mechanism
// than what is used in the SQL query later. I'm keeping your original SQL query logic
// which uses $selectedTaluka, $selectedAnganwadi, $fromDate, $toDate.
// If you intended to use the $filterType, etc., for the main table, that logic needs to be integrated
// into the main SQL query's $whereClauses and $params.
// For now, I'll focus on the provided SQL and the Font Awesome fix.

$today = date("Y-m-d"); // This is used in your original action button logic

//logic for redirection::
if ($SystemRole == 'hod') {
    $backUrl = $SystemRole . 'Dashboard.php'; // default fallback
} else {
    $backUrl = 'adminDashboard.php'; // default fallback


}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Font Awesome CDN (Added for reliable icon loading) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                // Font Awesome is now loaded via CDN, so it's removed from here.
                // If 'assets/css/fonts.min.css' contains other custom fonts like simple-line-icons, keep them.
                families: [ /* "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", */ "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // This URL should point to the CSS for simple-line-icons if used
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>
    <?php include('include/links.php'); ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* --- Styles Provided By User (Keep As Is) --- */
        table.dataTable {
            width: 100%;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse;
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 10px;
            border: 1px solid #dee2e6;
            text-align: left;
            vertical-align: middle;
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 8px;
        }

        .dt-buttons button.buttons-excel {
            border: 1px solid #dee2e6 !important;
            background-color: #e9ecef !important;
            color: #495057 !important;
        }

        @media (max-width: 768px) {

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                margin-top: 10px;
            }
        }

        .dataTables_wrapper .dataTables_length select {
            padding: 5px 10px;
            padding-right: 25px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .dataTables_wrapper .dataTables_filter input {
            padding: 6px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            margin-left: 0.5em;
        }

        .filter-container {
            display: flex;
            gap: 20px;
            margin-bottom: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .filter-container label {
            margin-bottom: 5px;
            display: block;
            font-size: 14px;
            color: #212529;
            font-weight: bold;
        }

        .filter-container>div {
            flex-grow: 1;
            min-width: 200px;
        }

        .filter-container>div select {
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
            height: 40px;
            box-sizing: border-box;
        }

        .filter-container .button-container {
            display: flex;
            align-items: flex-end;
            flex-grow: 1;
            min-width: 150px;
        }

        .filter-container .show-button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            height: 40px;
            width: 100%;
            box-sizing: border-box;
        }

        .filter-container .show-button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                gap: 10px;
            }

            .filter-container>div,
            .filter-container .button-container {
                width: 100%;
            }
        }

        .action-button,
        .view-button,
        .inspect-button {
            padding: 5px 10px !important;
            color: white !important;
            border-radius: 4px !important;
            cursor: pointer !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            font-size: 13px !important;
            border: none !important;
            line-height: 1.5 !important;
            white-space: nowrap !important;
            margin: 2px !important;
            vertical-align: middle !important;
        }

        .action-button {
            background-color: #0a58ca;
            /* A general blue, can be overridden */
            color: white;
        }


        .inspect-button {
            /* This class was defined but not explicitly used on the pen icon button */
            background-color: #28a745 !important;
            /* Green for inspect/edit */
        }

        .inspect-button:hover {
            background-color: #218838 !important;
        }

        .view-button {
            /* This class was defined, used for "View Report" */
            background-color: #0a58ca !important;
            /* Blue for view */
        }

        .view-button:hover {
            background-color: #0a58ca !important;
        }

        /* Specific styling for the "fill info" (pen icon) button if needed, using existing action-button and adding specificity */
        .action-button.fill-info,
        .action-button.fill-form-btn {
            /* Target the View (eye) and Fill (pen) buttons */
            background-color: #0a58ca;
            /* Example: Teal color for "fill info" / "view" */
        }

        .action-button.fill-info:hover,
        .action-button.fill-form-btn:hover {
            background-color: #0a58ca;
        }

        .action-button.view-info {
            /* This class is used for image buttons */
            background-color: #0a58ca;
            /* Example: Purple for image buttons */
        }

        .action-button.view-info:hover {
            background-color: #0a58ca;
        }


        .action-button i,
        .view-button i,
        .inspect-button i {
            font-size: 1em !important;
            /* Make sure icons are visible */
            margin-right: 3px;
            /* Add a little space next to icon */
        }

        .status-pending {
            font-weight: bold;
            color: #dc3545;
        }

        .status-completed {
            color: #198754;
            font-weight: bold;
        }

        .image-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            display: none;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.85);
            z-index: 2000;
            overflow: hidden;
        }

        .select2-container--default .select2-selection--single {
            height: 40px !important;
            padding: 6px 12px !important;
            font-size: 16px !important;
            border: 1px solid #ced4da !important;
            border-radius: 4px !important;
            box-sizing: border-box;
            width: 100%;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 26px !important;
            color: #495057;
            padding-left: 0;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
            right: 5px !important;
        }

        .select2-container {
            width: 100% !important;
            box-sizing: border-box;
        }

        .select2-dropdown {
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .1);
        }

        .image-popup img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 5px;
            transition: transform 0.3s ease;
            cursor: zoom-in;
            z-index: 2001;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            /* Centering */
        }

        .image-popup .close-button {
            position: fixed;
            top: 70px;
            right: 20px;
            color: white;
            font-size: 30px;
            cursor: pointer;
            z-index: 2002;
        }

        .image-popup.zoomed img {
            transform: translate(-50%, -50%) scale(1.5);
            /* Adjust zoom level */
            cursor: zoom-out;
        }

        @media screen and (max-width: 600px) {
            .image-popup .close-button {
                top: 20px;
                right: 10px;
                font-size: 24px;
            }

            .image-popup img {
                max-width: 90%;
                max-height: 70%;
            }
        }

        .alert-secondary {
            display: none !important;
        }


        .back-button-container {
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .back-button-container .btn {
            font-weight: 500;
            font-size: 1rem;
            border-radius: 10px;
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
                                <div class="back-button-container pt-3" style="padding-left: 20px;">
                                    <a href="<?php echo $backUrl; ?>"
                                        class="btn btn-outline-primary d-flex align-items-center"
                                        style="max-width: 100px;">
                                        <i class="fas fa-arrow-left me-2"></i> मागे जा
                                    </a>

                                </div>

                                <div class="card-header text-center">
                                    <div class="card-title heading-dot">अंगणवाडिंची माहिती</div>

                                </div>
                                <!-- Header title style -->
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
                                        0% {
                                            transform: translateX(-50%) translateX(-60px);
                                        }

                                        50% {
                                            transform: translateX(-50%) translateX(60px);
                                        }

                                        100% {
                                            transform: translateX(-50%) translateX(-60px);
                                        }
                                    }
                                </style>


                                <!-- Card Header with Filters (Commented out as per your provided code) -->
                                <!-- <div class="card-header"> ... </div> -->
                                <div class="card-body">

                                    <div class="table-responsive">
                                        <table id="myTable" class="display responsive nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">अ. क्र.</th>
                                                    <th>अंगणवाडी क्र.</th>
                                                    <th>तालुका</th>
                                                    <th>अंगणवाडी</th>
                                                    <th>भेटीचे अधिकारी</th>  
                                                    <th>भेट दिनांक</th>
                                                    <th>Action</th>
                                                   

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php


                                                // if (isset($_REQUEST['dateType']) && $_REQUEST['dateType'] == 'today') {
                                                //     $today = date('Y-m-d');
                                                //     $dateClause .= " AND ai.inspection_date = '$today' ";
                                                // }

                                                if (isset($_REQUEST['dateType']) && $_REQUEST['dateType'] == 'today') {
                                                    $today = date('Y-m-d');
                                                    $dateClause .= " AND DATE(ai.inspection_date) = '$today' ";
                                                }


                                                
                                                // Base SQL Query - Using Prepared Statements
                                               $sql = "SELECT
    ai.id,
    ai.angwandi_number,
    ai.taluka,
    ai.anganwadi_name,
    ai.inspection_date,
    ai.inspection_officer,
    ai.status,

    

    -- 🔹 Visit location (for लोकेशन पहा button)
    

            -- ✅ users table मधून अधिकारी नाव
            u.name AS officer_name

        FROM anganwadi_inspection ai

        LEFT JOIN anganwadi aw 
            ON ai.angwandi_number = aw.anganwadi_number

        LEFT JOIN users u
            ON u.username = ai.inspection_officer

        WHERE 1=1 $dateClause";


                                                $whereClauses = [];
                                                $params = [];
                                                $types = "";



                                                // These filter variables were from your top PHP block.
                                                // If you want to use them for the main table query, you need to connect them.
                                                // For now, using the $selectedTaluka etc. as defined earlier.
                                                if (!empty($selectedTaluka)) { // Example: from $_GET['taluka']
                                                    $whereClauses[] = "ai.taluka = ?";
                                                    $params[] = $selectedTaluka;
                                                    $types .= "s";
                                                }

                                                if (!empty($selectedAnganwadi)) { // Example: from $_GET['anganwadi']
                                                    $whereClauses[] = "ai.angwandi_number = ?";
                                                    $params[] = $selectedAnganwadi;
                                                    $types .= "s";
                                                }

                                                if (!empty($fromDate)) { // Example: from $_GET['from_date']
                                                    $whereClauses[] = "ai.inspection_date >= ?";
                                                    $params[] = $fromDate;
                                                    $types .= "s";
                                                }

                                                if (!empty($toDate)) { // Example: from $_GET['to_date']
                                                    $whereClauses[] = "ai.inspection_date <= ?";
                                                    $params[] = $toDate;
                                                    $types .= "s";
                                                }


                                                // Apply User Filter:
                                                // $visitInspectionOfficer is a column from the DB, not a session variable here.
                                                // The logic for $SystemRole and $UserId from session should be used.
                                                // if ($SystemRole != "Admin" && $SystemRole != "hod") {
                                                if (!empty($UserId)) {
                                                    $whereClauses[] = " ai.inspection_officer = ? ";
                                                    $params[] = $UserId;
                                                    $types .= "s";
                                                    // } else {
                                                    //     $whereClauses[] = "1 = 0";
                                                    //     error_log("Warning: Non-Admin/Non-HOD user missing UserID. Role: $SystemRole, Session ID: " . session_id());
                                                    // }
                                                }
                                                // else Admins and HODs see all records (unless other filters apply)
                                                if (!empty($_REQUEST['filter']) and $_REQUEST['filter'] != "All" and $_REQUEST['filter'] != "all" and $_REQUEST['filter'] != "today" and $_REQUEST['filter'] != "upcoming" and $_REQUEST['filter'] != "incomplete") {
                                                    $whereClauses[] = "ai.status = ?";
                                                    $params[] = $_REQUEST['filter'];
                                                    $types .= "s";
                                                }


                                                if (!empty($_REQUEST['filter']) and $_REQUEST['filter'] == "today") {
                                                    $today = date("Y-m-d");
                                                    $whereClauses[] = "  DATE(ai.inspection_date) = ?";
                                                    $params[] = $today;
                                                    $types .= "s";
                                                }

                                                if (!empty($_REQUEST['filter']) and $_REQUEST['filter'] == "upcoming") {
                                                    $upcoming = date("Y-m-d");
                                                    $whereClauses[] = "  DATE(ai.inspection_date) > ?";
                                                    $params[] = $upcoming;
                                                    $types .= "s";
                                                }

                                                if (!empty($_REQUEST['filter']) and $_REQUEST['filter'] == "incomplete") {
                                                    $upcoming = date("Y-m-d");
                                                    $whereClauses[] = "  DATE(ai.inspection_date) < ?  AND ai.status = ?";
                                                    $params[] = $upcoming;
                                                    $params[] = 'Pending';
                                                    $types .= "ss";
                                                }


                                                if (!empty($whereClauses)) {
                                                    $sql .= " AND " . implode(" AND ", $whereClauses);
                                                }

                                                $sql .= " ORDER BY ai.inspection_date DESC, ai.anganwadi_name ASC";
                                                // echo $sql;
                                                // print_r($params);
                                                $stmt = $conn->prepare($sql);
                                                //     if (!$stmt) {
                                                //     die("Prepare failed: " . $conn->error);
                                                // }
                                                if ($stmt === false) {
                                                    error_log("Prepare failed: " . $conn->error);
                                                    die("Error preparing query.");
                                                }

                                                if (!empty($params)) {
                                                    $stmt->bind_param($types, ...$params);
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

                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $actionButton = '';
                                                        $rowStatus = isset($row['status']) ? trim($row['status']) : 'Pending';

                                                        $viewUrl = "view_anganwadi_report.php?id=" . htmlspecialchars($row['id']);
                                                        $editUrl = "anganwadi_inseption.php?id=" . htmlspecialchars($row['id']);
                                                        $visitInspectionOfficer = $row['inspection_officer'] ?? null; // Officer assigned to this specific visit
                                                        $visitDate = $row['inspection_date'];
                                                       

                                                        if ($rowStatus == 'Completed') {
                                                            $actionButton = "<a href='" . htmlspecialchars($viewUrl) . "' class='action-button fill-info'><i class='fas fa-eye'></i> भेटीची  माहिती पहा</a>";
                                                        } else {
                                                            $isCurrentUserAssigned = ($UserId == $visitInspectionOfficer);
                                                            $canUserFillForm = false;

                                                            if ($SystemRole == 'Admin') {
                                                                $canUserFillForm = true;
                                                            } else { // Not an Admin (e.g., 'hod' or other officer roles)
                                                                if ($isCurrentUserAssigned) {
                                                                    $canUserFillForm = true;
                                                                }
                                                            }

                                                            if ($canUserFillForm) {
                                                                $dataAttributes = '';
                                                                if (isset($anganwadiMasterLat) && isset($anganwadiMasterLon) && $anganwadiMasterLat !== '' && $anganwadiMasterLon !== '') {
                                                                    $dataAttributes = "data-master-lat='" . htmlspecialchars($anganwadiMasterLat) . "' " .
                                                                        "data-master-lon='" . htmlspecialchars($anganwadiMasterLon) . "'";
                                                                }
                                                                // Using 'fas fa-pen-to-square' for the edit/fill icon
                                                               $isCEO = ($UserLevel == 1 || strtolower($SystemRole) === 'ceo');

if ($isCEO) {

    // 🔴 CEO → only text, no button
    $actionButton = '<span class="status-pending">भेटीची माहिती भरलेली नाही</span>';

} else {

    // 🟢 Others → existing button unchanged
    $actionButton = "<a href='" . htmlspecialchars($editUrl) . "' class='action-button fill-form-btn' " .
        $dataAttributes . " " .
        "data-visit-id='" . htmlspecialchars($row['id']) . "'>" .
        "<i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा</a>";
}

                                                            } else {
                                                                $actionButton = '<span class="status-pending">अपूर्ण</span>';
                                                            }
                                                        }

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
                                                        echo "<td class='dt-right'>" . htmlspecialchars($row['angwandi_number'] ?? 'N/A') . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['taluka'] ?? 'N/A') . "</td>";
                                                        echo "<td>" . htmlspecialchars($row['anganwadi_name'] ?? 'N/A') . "</td>";
                                                        // ✅ भेटीचे अधिकारी (FROM anganwadi_inspection table)
                                                        $officerName = $row['officer_name'] 
    ?? $row['inspection_officer'] 
    ?? 'N/A';

echo "<td>" . htmlspecialchars($officerName) . "</td>";

                                                        $inspectionDate = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                        echo "<td>" . $inspectionDate . "</td>";
                                                        echo "<td class='dt-center'>" . $actionButton . "</td>";
                                                      

                                                        echo "</tr>";
                                                    }
                                                }
                                                if (isset($stmt) && $stmt instanceof mysqli_stmt) {
                                                    $stmt->close();
                                                }
                                                ?>
                                            </tbody>
                                        </table>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php // include('include/footer.php'); ?>
        </div>
    </div>

    <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Zoomed Image">
    </div>

    <?php include('include/scripts.php'); // Load your theme's core JS if necessary 
    ?>

    <!-- Pass PHP variables to JavaScript -->
    <script>
        const currentUserLevel = <?php echo json_encode($UserLevel); ?>; // You can use this for other JS logic if needed
        // Configurable distance as per your requirement
    </script>

    <!-- jQuery (Load First) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables Core JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <!-- DataTables Responsive JS -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <!-- DataTables Buttons JS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <!-- JSZip (needed for Excel export) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(document).ready(function () {
            // Initialize Select2 for filter dropdowns
            $('#filter_taluka').select2({
                placeholder: "-- सर्व तालुके --",
                allowClear: true
            });
            <?php if ($UserLevel == 1 || $SystemRole == ""): ?>
                $('#filter_inspector').select2({
                    placeholder: "-- सर्व अधिकारी --",
                    allowClear: true
                });
            <?php endif; ?>

            // Apply Filters Button Click
            $('#applyFilters').on('click', function () {
                var taluka = $('#filter_taluka').val();
                var inspector = $('#filter_inspector').length ? $('#filter_inspector').val() : '';
                var currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('taluka', taluka);
                if (inspector) { // Only add inspector if it has a value
                    currentUrl.searchParams.set('inspector', inspector);
                } else {
                    currentUrl.searchParams.delete('inspector');
                }
                window.location.href = currentUrl.toString();
            });


            $('#myTable').DataTable({
                responsive: {
        details: false
    },
                dom: "<'row'<'col-sm-12 mt-3'B>>" +
                    "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                }],
                language: {
                    emptyTable: "तुमच्या निकषांशी जुळणारे कोणतेही रेकॉर्ड आढळले नाहीत.",
                    search: "शोधा:",
                    lengthMenu: "_MENU_ नोंदी दर्शवा",
                    info: "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे",
                    infoEmpty: "0 नोंदी दर्शवित आहे",
                    infoFiltered: "(एकूण _MAX_ नोंदींमधून फिल्टर केलेले)",
                    paginate: {
                        first: "पहिले",
                        last: "शेवटचे",
                        next: "पुढील",
                        previous: "मागील"
                    },
                    zeroRecords: "निवडलेल्या फिल्टरसाठी कोणतेही जुळणारे रेकॉर्ड आढळले नाहीत."
                },
              columnDefs: [
    {
        orderable: false,
        targets: [6]   // Action column only
    },
    {
        className: "dt-center",
        targets: [0, 6]
    }
]

            });

            // --- Haversine Distance Calculation Function ---
            function calculateHaversineDistance(lat1, lon1, lat2, lon2) {
                const R = 6371e3; // Earth's radius in meters
                const rad = Math.PI / 180;

                const dLat = (lat2 - lat1) * rad;
                const dLon = (lon2 - lon1) * rad;
                lat1 = lat1 * rad;
                lat2 = lat2 * rad;

                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.sin(dLon / 2) * Math.sin(dLon / 2) * Math.cos(lat1) * Math.cos(lat2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c; // Distance in meters
            }

            // --- Geolocation Distance Check for Fill Form Button ---
            $(document).on('click', '.fill-form-btn', function (e) {
                e.preventDefault(); // IMPORTANT: Prevent default navigation

                const $button = $(this);
                const masterLatStr = $button.data('master-lat');
                const masterLonStr = $button.data('master-lon');
                const visitUrl = $button.attr('href');

                // Check if master coordinates are available
                if (!masterLatStr || !masterLonStr || masterLatStr === '' || masterLonStr === '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'अंगणवाडीचे स्थान उपलब्ध नाही',
                        text: 'या अंगणवाडीसाठी नकाशावरील स्थान नोंदवलेले नाही. तुम्ही माहिती भरू शकता पण स्थान तपासणी होणार नाही.',
                        confirmButtonText: 'ठीक आहे, पुढे जा',
                        showCancelButton: true,
                        cancelButtonText: 'रद्द करा'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = visitUrl; // Proceed without check
                        }
                    });
                    return;
                }

                const masterLat = parseFloat(masterLatStr);
                const masterLon = parseFloat(masterLonStr);

                if (isNaN(masterLat) || isNaN(masterLon)) {
                    console.error("Invalid master coordinates:", masterLatStr, masterLonStr);
                    Swal.fire('त्रुटी', 'अंगणवाडीचे स्थान अवैध आहे.', 'error');
                    return;
                }

                if (!navigator.geolocation) {
                    Swal.fire('जियोलोकेशन समर्थित नाही', 'तुमच्या ब्राउझरमध्ये जियोलोकेशन समर्थित नाही किंवा बंद केले आहे.', 'error');
                    return;
                }

                // Show a loading alert
                Swal.fire({
                    title: 'तुमचे स्थान तपासत आहे...',
                    text: 'कृपया थोडा वेळ थांबा.',
                    // imageUrl: 'assets/img/loader.gif', // Optional: Add a loader gif, ensure path is correct
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading(); // Use SweetAlert's built-in loader
                    }
                });

                navigator.geolocation.getCurrentPosition(
                    function (position) { // Success callback
                        Swal.close(); // Close loading alert first
                        const userLat = position.coords.latitude;
                        const userLon = position.coords.longitude;
                        const accuracy = position.coords.accuracy; // Accuracy in meters
                        //alert("User Coordinates: " + userLat + ", " + userLon + " (Accuracy: " + accuracy + "m)");

                        const distance = calculateHaversineDistance(masterLat, masterLon, userLat, userLon);
                        // console.log(`Master: ${masterLat}, ${masterLon}`);
                        // console.log(`User: ${userLat}, ${userLon}`);
                        // console.log(`Distance: ${distance.toFixed(2)}m, Accuracy: ${accuracy.toFixed(2)}m`);

                        if (distance <= 50) { // Max allowed distance in meters
                            Swal.fire({
                                icon: 'success',
                                title: 'स्थान यशस्वीरित्या तपासले!',
                                html: `तुम्ही अंगणवाडीच्या जवळ आहात (अंतर: <b>${distance.toFixed(0)} मीटर</b>). <br>तुम्ही आता फॉर्म भरू शकता.`,
                                confirmButtonText: 'फॉर्म भरा'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = visitUrl; // Proceed to form
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'तुम्ही अंगणवाडीपासून दूर आहात!',
                                html: `तुमचे आणि अंगणवाडीचे अंतर अंदाजे <b>${distance.toFixed(0)} मीटर</b> आहे. <br>फॉर्म भरण्यासाठी तुम्हाला अंगणवाडीच्या 50 मीटरच्या परिसरात असणे आवश्यक आहे.`,
                                confirmButtonText: 'ठीक आहे'
                            });
                        }
                    },
                    function (error) { // Error callback
                        Swal.close(); // Close loading alert
                        let message = 'तुमचे वर्तमान स्थान मिळू शकले नाही. ';
                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                message += "तुम्ही जियोलोकेशनसाठी परवानगी नाकारली आहे. कृपया ब्राउझर सेटिंग्जमध्ये परवानगी द्या.";
                                break;
                            case error.POSITION_UNAVAILABLE:
                                message += "स्थानाची माहिती उपलब्ध नाही. कृपया पुन्हा प्रयत्न करा.";
                                break;
                            case error.TIMEOUT:
                                message += "स्थान मिळवण्याची विनंती कालबाह्य झाली. कृपया नेटवर्क तपासा आणि पुन्हा प्रयत्न करा.";
                                break;
                            default:
                                message += "अज्ञात त्रुटी आली (Code: " + error.code + ").";
                                break;
                        }
                        Swal.fire('जियोलोकेशन त्रुटी', message, 'error');
                    }, { // Options for getCurrentPosition
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
                );
            });


            // Image Popup Logic
            $(document).on('click', '.open-popup', function (e) {
                e.preventDefault();
                var imgUrl = $(this).data('image');
                if (!imgUrl) {
                    Swal.fire('त्रुटी', 'फोटो उपलब्ध नाही.', 'error');
                    return;
                }
                var $popup = $('.image-popup'),
                    $img = $popup.find('img');
                $img.attr('src', imgUrl);
                $popup.fadeIn(200);
            });
            $(document).on('click', '.image-popup .close-button', function () {
                $('.image-popup').fadeOut(200).removeClass('zoomed');
            });
            $(document).on('click', '.image-popup', function (e) {
                if (e.target === this) {
                    $(this).fadeOut(200).removeClass('zoomed');
                }
            });
            $(document).on('click', '.image-popup img', function () {
                $('.image-popup').toggleClass('zoomed');
            });

        });
    </script>

</body>

</html>