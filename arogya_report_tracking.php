<!DOCTYPE html>
<?php
session_start();
include("include/sweetAlert.php"); // Make sure this include works and doesn't output before headers if needed
include('include/conn.php');

// --- Get User Session Info ---
// Use null coalescing operator (??) for safer access to session variables
$Role = $_SESSION['role'] ?? '';
$Username = $_SESSION['username'] ?? '';
$SystemRole = $_SESSION['system_role'] ?? ''; // Used for filtering *which* records are shown
$UserId = $_SESSION['user_id'] ?? '';
$Name = $_SESSION['name'] ?? '';
// Retrieve user level from the session. Default to 0 if not set. Used for Action button logic.
$UserLevel = $_SESSION['level'] ?? 0; // Assuming level 1 is Admin/CEO

// --- Get Filters from URL ---
$filterType = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filterTaluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
$filterInspector = isset($_GET['inspection_officer']) ? $_GET['inspection_officer'] : ''; // ID of the inspector

// --- Build WHERE clause ---
$whereConditions = []; // Use an array to build conditions
$today = date("Y-m-d");

//redirection logic
//  $backUrl = 'adminDashboard.php'; // default fallback
//logic for redirection::
if ($SystemRole == 'hod') {
    $backUrl = $SystemRole . 'Dashboard.php'; // default fallback

} else {
    $backUrl = 'adminDashboard.php'; // default fallback

}
// 1. User-based filtering (Admin vs. Regular User) - Determines *which rows* are fetched
if ($SystemRole == "" || $UserLevel == 1 || $UserLevel == 2) { // Admin/CEO
    $whereConditions[] = "ak.inspection_officer IS NOT NULL AND ak.inspection_officer != ''"; // Sees all assigned
} else { // Regular user
    if (!empty($UserId)) {
        $safeUserId = mysqli_real_escape_string($conn, $UserId);
        $whereConditions[] = "ak.inspection_officer = '$safeUserId'"; // Sees only their own
    } else {
        $whereConditions[] = "1 = 0"; // Non-admin with no ID sees nothing
    }
}

// 2. Apply additional filters (taluka, inspector, date/status)

// Taluka Filter (if provided)
if (!empty($filterTaluka)) {
    $safeFilterTaluka = mysqli_real_escape_string($conn, $filterTaluka);
    $whereConditions[] = "ak.taluka = '$safeFilterTaluka'";
}

// Inspector Filter (if provided) - Only apply if admin/CEO is viewing
if (!empty($filterInspector) && ($SystemRole == "" || $UserLevel == 1)) {
    $safeFilterInspector = mysqli_real_escape_string($conn, $filterInspector);
    $whereConditions[] = "ak.inspection_officer = '$safeFilterInspector'";
}

// Date/Status Filter (based on $filterType)
switch ($filterType) {
    case 'today':
        $whereConditions[] = "DATE(ak.inspection_date) = '$today'";
        break;
    case 'completed':
        $whereConditions[] = "ak.status = 'Completed'";
        break;
    case 'upcoming':
        $whereConditions[] = "DATE(ak.inspection_date) > '$today' AND (ak.status IS NULL OR ak.status != 'Completed')";
        break;
    case 'incomplete':
        $whereConditions[] = "DATE(ak.inspection_date) <= '$today' AND (ak.status IS NULL OR ak.status != 'Completed')";
        break;
    case 'all':
    default:
        // No additional date/status filter needed based on $filterType
        break;
}

// Combine all conditions into the final WHERE clause
$finalWhereClause = "";
if (!empty($whereConditions)) {
    $finalWhereClause = "WHERE " . implode(" AND ", $whereConditions);
}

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
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // Ensure this path is correct
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- REQUIRED CSS -->
    <!-- Core CSS -->
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


</head>
<style>
    /* --- Styles Provided By User --- */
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
        /* Added for consistency */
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
        /* Adjusted padding */
        padding-right: 25px;
        /* Ensure space for arrow */
        border: 1px solid #ced4da;
        border-radius: 4px;
    }

    .dataTables_wrapper .dataTables_filter input {
        padding: 6px 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        margin-left: 0.5em;
    }


    /* Styles for the filter dropdowns */
    .filter-container {
        display: none;
        gap: 20px;
        margin-bottom: 1rem;
        margin-top: 1rem;
        /* Added margin top */
        flex-wrap: wrap;
    }

    .filter-container label {
        margin-bottom: 5px;
        display: block;
        font-size: 14px;
        color: #212529;
        font-weight: bold;
        /* Make label clearer */
    }

    /* Apply to the div containing the select, not the select itself if using select2 */
    .filter-container>div {
        /* width:45%;  Using flex-grow is more robust */
        flex-grow: 1;
        min-width: 200px;
        /* Prevent shrinking too much */
    }

    .filter-container>div select {
        /* Style native select if NOT using Select2 */
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 16px;
        width: 100%;
        height: 40px;
        /* Set height */
        box-sizing: border-box;
    }

    /* Container specifically for the button for alignment */
    .filter-container .button-container {
        display: flex;
        align-items: flex-end;
        /* Align button to bottom */
        flex-grow: 1;
        /* Allow it to take space */
        min-width: 150px;
        /* Minimum width */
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
        /* Matches select height */
        /* margin-top: 23px; Using align-items instead */
        width: 100%;
        /* Make button fill its container */
        box-sizing: border-box;
    }

    .filter-container .show-button:hover {
        background-color: #0056b3;
    }

    /* Responsive adjustments for filter */
    @media (max-width: 768px) {
        .filter-container {
            flex-direction: column;
            gap: 10px;
        }

        .filter-container>div,
        .filter-container .button-container {
            width: 100%;
        }

        .filter-container .show-button {
            /* width: 100%; /* Already set */
            /* margin-top: 0px; /* Removed fixed margin */
        }
    }

    /* Action button styling */
    .action-button {
        padding: 1px 5px;
        background-color: #28a745;
        color: white !important;
        /* Ensure text color */
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none !important;
        /* Ensure no underline */
        display: inline-block;
        font-size: 0.85rem;
        /* Make buttons slightly smaller */
        vertical-align: middle;
        /* Align vertically */
    }

    .action-button:hover {
        background-color: #218838;
        /* Darker green on hover */
        color: white !important;
        text-decoration: none !important;
        opacity: 1;
    }

    .action-button i {
        margin-right: 3px;
    }

    /* Style for the "View" button */
    .view-button {
        padding: 1px 5px;
        background-color: #007bff;
        color: white !important;
        /* Ensure text color */
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none !important;
        /* Ensure no underline */
        display: inline-block;
        font-size: 0.85rem;
        /* Make buttons slightly smaller */
        vertical-align: middle;
        /* Align vertically */
    }

    .view-button:hover {
        background-color: #0056b3;
        /* Darker blue on hover */
        color: white !important;
        text-decoration: none !important;
        opacity: 1;
    }

    .view-button i {
        margin-right: 3px;
    }


    /* Select2 adjustments to match filter styles */
    .select2-container--default .select2-selection--single {
        height: 40px !important;
        /* Match filter select height */
        padding: 6px 12px !important;
        /* Match filter select padding */
        font-size: 16px !important;
        /* Match filter select font-size */
        border: 1px solid #ced4da !important;
        /* Match filter select border */
        border-radius: 4px !important;
        /* Match filter select border-radius */
        box-sizing: border-box;
        width: 100%;
    }

    /* Adjust vertical alignment of selected text in Select2 */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        /* Adjust line height for vertical center */
        color: #495057;
        /* Default text color */
        padding-left: 0;
    }

    /* Style the dropdown arrow in Select2 */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
        /* Match height */
        right: 5px !important;
        /* Position arrow */
    }

    /* Ensure Select2 container takes full width */
    .select2-container {
        width: 100% !important;
        box-sizing: border-box;
    }

    /* Style the dropdown panel */
    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 4px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .1);
        /* Optional subtle shadow */
    }

    /* --- End: Styles Provided By User --- */

    /* --- Style needed for functionality (Addded back) --- */
    .status-pending {
        color: #dc3545;
        /* Red color */
        font-weight: bold;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    [data-notify="container"] {
        display: none !important;
    }

    /* --- End --- */
</style>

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
                                <div class="card-body">
                                    <div class="back-button-container pt-3" style="padding-left: 20px;">
                                        <a href="<?php echo $backUrl; ?>"
                                            class="btn btn-outline-primary d-flex align-items-center"
                                            style="max-width: 100px;">
                                            <i class="fas fa-arrow-left me-2"></i> मागे जा
                                        </a>

                                    </div>
                                    <div class="card-header text-center">
                                        <div class="card-title heading-dot">आरोग्य केंद्र माहिती</div>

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

                                        <!-- Filter UI -->
                                        <div class="filter-container">
                                            <div>
                                                <label for="filter_taluka">तालुका:</label>
                                                <select id="filter_taluka" name="filter_taluka">
                                                    <option value="">-- सर्व तालुके --</option>
                                                    <?php
                                                    // Fetch distinct talukas logic (remains the same)
                                                    $userFilterForDropdown = "";
                                                    if ($SystemRole != "" && $UserLevel != 1 && !empty($UserId)) {
                                                        $safeUserIdDrop = mysqli_real_escape_string($conn, $UserId);
                                                        $userFilterForDropdown = "WHERE ak.inspection_officer = '$safeUserIdDrop'";
                                                    } elseif ($SystemRole == "" || $UserLevel == 1) {
                                                        $userFilterForDropdown = "WHERE ak.inspection_officer IS NOT NULL AND ak.inspection_officer != ''";
                                                    }

                                                    $taluka_sql = "SELECT DISTINCT ak.taluka
                                                           FROM arogya_kendra_visit ak
                                                           $userFilterForDropdown AND ak.taluka IS NOT NULL AND ak.taluka != ''
                                                           ORDER BY ak.taluka";
                                                    $taluka_query = mysqli_query($conn, $taluka_sql);
                                                    if ($taluka_query) {
                                                        while ($taluka_row = mysqli_fetch_assoc($taluka_query)) {
                                                            $selected = ($filterTaluka == $taluka_row['taluka']) ? "selected" : "";
                                                            echo "<option value='" . htmlspecialchars($taluka_row['taluka']) . "' $selected>" . htmlspecialchars($taluka_row['taluka']) . "</option>";
                                                        }
                                                    } else {
                                                        echo "<option value=''>Error loading talukas</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <?php // Conditionally show Inspector filter only for Admin/CEO
                                            if ($UserLevel == 1 || $SystemRole == ""): ?>
                                                <div>
                                                    <label for="filter_inspector">तपासणी अधिकारी:</label>
                                                    <select id="filter_inspector" name="filter_inspector">
                                                        <option value="">-- सर्व अधिकारी --</option>
                                                        <?php
                                                        // Fetch users who are potential inspection officers (remains the same)
                                                        $inspector_query = mysqli_query($conn, "SELECT DISTINCT u.user_id, u.name
                                                                                    FROM users u
                                                                                    JOIN arogya_kendra_visit ak ON u.user_id = ak.inspection_officer
                                                                                    WHERE u.user_id IS NOT NULL AND u.user_id != ''
                                                                                    ORDER BY u.name");
                                                        if ($inspector_query) {
                                                            while ($inspector_row = mysqli_fetch_assoc($inspector_query)) {
                                                                $selected = ($filterInspector == $inspector_row['user_id']) ? "selected" : "";
                                                                echo "<option value='" . htmlspecialchars($inspector_row['user_id']) . "' $selected>" . htmlspecialchars($inspector_row['name']) . "</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>Error loading inspectors</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            <?php endif; ?>
                                            <div class="button-container">
                                                <button type="button" class="show-button" id="applyFilters">फिल्टर
                                                    करा</button>
                                            </div>
                                        </div>
                                        <!-- End Filter UI -->
                                    </div>
                                    <div class="card-body">
                                        <!-- DataTable -->
                                        <div class="table-responsive">
                                            <table id="arogyaKendraTable" class="display responsive nowrap"
                                                style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="dt-center">अ. क्र.</th>
                                                        <th>तालुका</th>
                                                        <th>आरोग्य केंद्र नाव</th>
                                                        <th>भेटीचे अधिकारी</th> 
                                                        <th>भेट दिनांक</th>
                                                        <th>Action</th>
                                                        

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php

                                                    if (isset($_REQUEST['dateType']) && $_REQUEST['dateType'] == 'today') {
                                                        $today = date('Y-m-d');
                                                        $dateClause .= " AND inspection_date = '$today' ";
                                                    }
                                                     // Base SQL Query
$sql = "SELECT
    ak.id,
    ak.arogya_kendra_name,
    ak.inspection_officer,
    u.name AS inspection_officer_name,
    ak.officer_role,
    ak.taluka,
    ak.inspection_date,

    

    ak.status
FROM arogya_kendra_visit ak
LEFT JOIN users u
    ON u.user_id = ak.inspection_officer
$finalWhereClause
$dateClause";


                                                    // Execute Query
                                                    $result = $conn->query($sql);
                                                    $serial_number = 1;

                                                    // Check for errors and rows
                                                    if (!$result) {
                                                        error_log("Error executing query: " . $conn->error); // Log the specific SQL error
                                                        echo '<tr><td colspan="5" class="text-center text-danger">Error retrieving data. Please contact administrator.</td></tr>';
                                                    } elseif ($result->num_rows > 0) {
                                                        // Loop through results
                                                        while ($row = $result->fetch_assoc()) {
 



                                                            $id = htmlspecialchars($row['id']);
                                                            $taluka = htmlspecialchars($row['taluka'] ?? '-');
                                                            $officerName = htmlspecialchars($row['arogya_kendra_name'] ?? '-');

                                                            $bhetichaDinank = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                            $status = htmlspecialchars($row['status'] ?? '');  // Get the status value
                                                 
                       // Determine if the form is complete based on the status value
                                                            $isComplete = ($status === 'Completed');  // Check if status is exactly "Completed"
                                                    
                                                            // Determine the action button and URL based on user level and completeness
                                                            $actionButton = '';
                                                            if ($isComplete) {
                                                                $actionUrl = "view_arogyaform_report.php?id=" . $id;
                                                                $actionButton = "<a href='" . $actionUrl . "' class='action-button p-2'><i class='fas fa-eye'></i>भेटीची माहिती पहा</a>";
                                                            } else {
                                                                $actionUrl = "arogyaform2.php?id=" . $id;
                                                                // Non-Level 1 users can fill the form if incomplete
                                                                if ($UserLevel != 1) {
                                                                    $actionButton = "<a href='" . $actionUrl . "' class='view-button p-2'><i class='fas fa-edit'></i>भेटीची माहिती भरा</a>";
                                                                } else {
                                                                    $actionButton = '<span class="status-pending">भेटीची माहिती भरलेली नाही</span>'; // Level 1 just see status
                                                                }
                                                            }

                                                             echo "<tr>";
                                                             echo "<td class='dt-center'>" . $serial_number++ . "</td>";
                                                             echo "<td>" . $taluka . "</td>";
                                                             echo "<td>" . $officerName . "</td>";
                                                             echo "<td>" . htmlspecialchars($row['inspection_officer_name'] ?? '-') . "</td>"; 
                                                             echo "<td>" . $bhetichaDinank . "</td>";
                                                             echo "<td class='dt-center'>" . $actionButton . "</td>";
                                                           


                                                         echo "</tr>";
                                                        }
                                                        $result->free(); // Free result set
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div><!-- End table-responsive -->
                                    </div> <!-- End card-body -->
                                </div> <!-- End card -->
                            </div> <!-- End col-md-12 -->
                        </div> <!-- End row -->
                    </div> <!-- End page-inner -->
                </div> <!-- End container -->
                <?php // include('include/footer.php'); // Optional footer ?>
            </div> <!-- End main-panel -->
        </div> <!-- End wrapper -->

        <script>
            $(document).ready(function () {
                $('#arogyaKendraTable').DataTable({
                    responsive: false,
                  scrollX: true,
                    dom: "<'row'<'col-sm-12 mt-3'B>>" +
                        "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    buttons: [
        {
            extend: 'excelHtml5',
            text: 'Export to Excel'
        }
    ],
                    language: {
                        emptyTable: "No records found matching your criteria.",
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        infoEmpty: "Showing 0 entries",
                        infoFiltered: "(filtered from _MAX_ total entries)",
                        paginate: {
                            first: "First", last: "Last", next: "Next", previous: "Previous"
                        },
                        zeroRecords: "No matching records found for the selected filters."
                    },
                   columnDefs: [
    {
        orderable: false,
        targets: [5]   // Action column only
    },
    {
        className: "dt-center",
        targets: [0, 5]
    }
]

                });
            });
        </script>
        <!-- REQUIRED JS -->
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
        <!-- pdfmake (optional, for PDF export) -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
        <!-- Buttons HTML5 (provides Excel, CSV, PDF buttons) -->
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <!-- Buttons Print (optional, for print view) -->
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
</body>

</html>