<?php
session_start();
include('include/conn.php');

// --- Date Range Filter Logic ---
$from_date_filter = null;
$to_date_filter = null;
$date_filter_active = false;
$date_condition_sql = ""; // SQL condition string for date range

if (isset($_GET['from_date']) && !empty($_GET['from_date']) && isset($_GET['to_date']) && !empty($_GET['to_date'])) {
    // Basic validation (you might want more robust validation)
    if (strtotime($_GET['from_date']) && strtotime($_GET['to_date'])) {
        $from_date_filter = mysqli_real_escape_string($conn, $_GET['from_date']);
        $to_date_filter = mysqli_real_escape_string($conn, $_GET['to_date']);

        // Ensure from_date is not after to_date (optional swap)
        if (strtotime($from_date_filter) > strtotime($to_date_filter)) {
             // Swap dates if from is after to
             $temp_date = $from_date_filter;
             $from_date_filter = $to_date_filter;
             $to_date_filter = $temp_date;
        }

        // IMPORTANT: Adjust 'inspection_date' based on the actual date column name in EACH table
        // Assuming 'inspection_date' for all tables for simplicity. Check your DB!
        $date_condition_sql = " AND inspection_date BETWEEN '$from_date_filter' AND '$to_date_filter'";
        $date_filter_active = true;
    }
}
// --- End Date Range Filter Logic ---


// --- Card Link Logic ---
// Default to '#'
$DownTrackingPage = "#";

// Specific pages for Dept 1 and 2
if ($_SESSION['department'] == "1") {
    $DownTrackingPage = "school_report_tracking.php";
} elseif ($_SESSION['department'] == "2") {
    $DownTrackingPage = "anganwadi_report_tracking.php";
}
// Dept 3 and others will keep the default "#" from above, matching the user request
// --- End Card Link Logic ---


// --- User Specific Condition (Ensure this is correct for your setup) ---
// Assuming $_SESSION['user_id'] holds the logged-in user's ID
$user_con_sql = ""; // SQL condition string for user
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    // IMPORTANT: Adjust 'inspection_officer' based on the actual column name in EACH table
    $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    // We will add the correct column name inside each query where $user_con is used
    // Set a base user condition string, will be adapted per query
    $user_con_sql = " AND inspection_officer='" . $user_id_safe . "'"; // Placeholder - adjust column name in actual queries below
}
// --- End User Specific Condition ---

$today = date('Y-m-d'); // Define today's date once

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [ "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <!-- End CSS Files -->

    <style>
        td.dt-center {
            display: flex !important;
            flex-direction: row !important  ;
            justify-content: center !important;
            align-items: center !important;
            text-align: center; /* Added for backup */
        }
        th.dt-center{
             text-align: center;
        }

        table.table-bordered.dataTable th:last-child {
            border-right-width: 0;
            display: flex;
            flex-direction: row;
            align-content: center;
            justify-content: center;
            align-items: center;
        }
        /* --- Original CSS (mostly) --- */
        table.dataTable { width: 100%; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse; }
        table.dataTable th, table.dataTable td { padding: 8px 10px; border: 1px solid #dee2e6; text-align: left; }
        table.dataTable thead th { background-color: #f8f9fa; font-weight: bold; border-bottom: 2px solid #dee2e6; cursor: pointer; }
        table.dataTable tbody tr:nth-child(even) { background-color: #f2f2f2; }
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 8px; }
        @media (max-width: 768px) { .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { text-align: center !important; margin-top: 10px; } }
        .dataTables_wrapper .dataTables_length select { padding-right: 25px; }

        /* --- Filter Container CSS (Original from previous request - slightly adapted) --- */
        /* Using standard Bootstrap row/col for filter layout */
        .filter-container label { margin-bottom: 5px; display: block; font-size: 14px; color: #212529; font-weight:bold; }
        .filter-container input[type="date"],
        .filter-container select { padding: 8px 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 14px; width: 100%; box-sizing: border-box;}
        .filter-buttons { display: flex; align-items: flex-end; gap: 10px; } /* Aligns buttons vertically */
        .filter-buttons button, .filter-buttons a { height: 38px; /* Match input height */ }


        .action-button { width:150px; padding: 5px 10px; background-color: #007bff; color: white !important; border: none; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-block; font-size: 14px; }
        .action-buttons {width:150px; padding: 5px 10px; background-color: #28a745; color: white !important; border: none; border-radius: 4px; cursor: pointer; text-decoration: none !important; display: inline-block; font-size: 14px; }
        .action-button i, .action-buttons i { margin-right: 5px; /* Space between icon and text */ }


        .card-spacing { margin-left: -0.75rem; margin-right: -0.75rem; }
        .card-spacing>.col-md { padding-left: 0.75rem; padding-right: 0.75rem; }
        .alert-secondary { display: none !important; }

        /* --- Original Card Style (Applied to Dept 1 & 2) --- */
         .card-stats .card-body .numbers p.card-category { /* Target specifically the category p */
            margin-bottom: 5px; /* Space between category and title */
            font-size: 16px; /* Original size */
            white-space: nowrap;
         }
         .card-stats .card-body .numbers h4.card-title { /* Target specifically the title h4 */
            margin: 0;
            font-size: 20px; /* Original size */
            white-space: nowrap;
         }
         .card-stats a { /* Ensure link covers the card content area */
             text-decoration: none;
             color: white; /* Keep text white */
             display: block; /* Make link fill the div */
         }


         /* --- CSS Specific to Department 3 Cards (Split View) --- */
         .card-dept3 { /* Use a specific class for Dept 3 card styling */
             padding: 0px; /* Remove default padding if using custom layout */
             height: 100%; /* Make cards equal height if needed */
             display: flex; /* Enable flexbox */
             flex-direction: column; /* Stack content vertically */
         }
         .card-dept3 a {
            text-decoration: none;
            color: white; /* White text for links inside */
         }
         .card-dept3 .card-body-dept3 { /* Custom body class */
             padding: 12px; /* Reduced padding */
             flex-grow: 1; /* Allow body to grow */
             display: flex; /* Use flexbox inside body too */
             flex-direction: column; /* Stack top and bottom */
             justify-content: space-between; /* Push top/bottom apart */
         }
         .card-dept3 .card-top {
             text-align: center;
             border-bottom: 1px solid rgba(255, 255, 255, 0.2);
             padding-bottom: 8px;
             margin-bottom: 8px;
             color: white;
         }
         .card-dept3 .card-top .row {
             align-items: center; /* Vertically center */
             margin: 0; /* Remove default row margins */
         }
         .card-dept3 .card-top .col-6 {
            padding: 0 5px; /* Adjust padding if needed */
         }

         .card-dept3 .card-top .card-category-dept3 { /* Specific class for category */
             margin: 0;
             font-size: 15px; /* Slightly smaller */
             text-align: center;
             white-space: nowrap;
         }
         .card-dept3 .card-top .card-title-dept3 { /* Specific class for title */
             margin: 0;
             font-size: 18px; /* Slightly smaller */
             white-space: nowrap;
         }
         .card-dept3 .card-bottom {
             display: flex;
             justify-content: space-between;
             text-align: center;
             font-size: 14px; /* Smaller font for bottom part */
             margin-top: auto; /* Push to bottom if content is short */
         }
         .card-dept3 .card-bottom > div {
             width: 50%; /* Split 50/50 */
             padding: 0 3px; /* Small padding */
         }
         .card-dept3 .card-bottom span {
             display: block; /* Ensure line breaks work */
             line-height: 1.2; /* Adjust line height */
         }
         .card-dept3 .card-bottom span br { /* Reduce space from br if needed */
             content: "";
             display: block;
             margin-bottom: -4px; /* Adjust as needed */
         }
        /* --- End Dept 3 Card CSS --- */


        /* --- CSS Added for Department 3 Table Switching --- */
        .dt-center { text-align: center; } /* Utility class for centering */
        .table-container { display: none; /* Hide tables by default */ }
        .table-container.active { display: block; /* Show active table */ }
        .btn-dept3 { margin-right: 5px; /* Spacing between buttons */ }
        .btn-dept3.active {
            /* Style for the active button (e.g., darker background) */
            background-color: #0056b3; /* Example: Darker blue */
            border-color: #0056b3;
        }
        /* --- End CSS for Table Switching --- */

        .h{ /* Table caption styling */
            text-align: center !important;
            color: #4a449b !important;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!-- Header-->
            <?php include('include/header.php'); ?>
            <!-- End Header-->

            <div class="container">
                <div class="page-inner">
                    <h3 class="fw-bold mb-3">डॅशबोर्ड</h3>

                     <!-- Date Filter Form -->
                    <div class="card mb-3">
                        <div class="card-body filter-container">
                             <form method="GET" action="" class="w-100">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label for="from_date">पासून (From Date):</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control"
                                               value="<?php echo isset($_GET['from_date']) ? htmlspecialchars($_GET['from_date']) : ''; ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="to_date">पर्यंत (To Date):</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control"
                                               value="<?php echo isset($_GET['to_date']) ? htmlspecialchars($_GET['to_date']) : ''; ?>">
                                    </div>
                                    <div class="col-md-4 filter-buttons">
                                        <button type="submit" class="btn btn-primary">फिल्टर करा</button>
                                        <a href="EmpDashboard_range.php" class="btn btn-secondary">रीसेट करा</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Date Filter Form -->


                    <!-- Cards -->
                    <div class="card-spacing">
                        <div class="row justify-content-center">
                            <!-- Card 1: Total Visits (Filtered) -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $total_tours_display = "0";
                                    $arogyaCount_total = 0;
                                    $upaCount_total = 0;
                                    $user_filter_final = ""; // Reset user filter for this query

                                    if ($_SESSION['department'] == "1") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM school_visit WHERE 1 $date_condition_sql $user_filter_final");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM anganwadi_inspection WHERE 1 $date_condition_sql $user_filter_final");
                                    } elseif ($_SESSION['department'] == "3") {
                                        $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryExpense1 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM health_subcenter_inspection WHERE 1 $date_condition_sql $user_filter_dept3_hsi");
                                        $queryExpense2 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM arogya_kendra_visit WHERE 1 $date_condition_sql $user_filter_dept3_akv");

                                        if ($queryExpense1 && $queryExpense2) {
                                            $fetchExpense1 = mysqli_fetch_assoc($queryExpense1);
                                            $fetchExpense2 = mysqli_fetch_assoc($queryExpense2);
                                            $arogyaCount_total = (int)($fetchExpense2['cnt'] ?? 0);
                                            $upaCount_total = (int)($fetchExpense1['cnt'] ?? 0);
                                            $total_tours_display = $upaCount_total + $arogyaCount_total;
                                        } else { $total_tours_display = "Error"; }
                                        if($queryExpense1) mysqli_free_result($queryExpense1);
                                        if($queryExpense2) mysqli_free_result($queryExpense2);
                                    } else {
                                        $queryExpense = false;
                                        $total_tours_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryExpense) {
                                        $fetchExpense = mysqli_fetch_assoc($queryExpense);
                                        $total_tours_display = (int)($fetchExpense['cnt'] ?? 0);
                                        mysqli_free_result($queryExpense);
                                    } elseif ($_SESSION['department'] != "3" && !$queryExpense) {
                                         $total_tours_display = "Error";
                                    }
                                    // Card Title based on filter
                                    $card1_title = $date_filter_active ? "एकूण उद्धिष्ट" : "एकूण उद्धिष्ट";
                                ?>
                                <div class="card card-stats card-primary card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3"><?php echo $card1_title; ?></h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $total_tours_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                <div><a href="arogya_report_tracking.php?filter=all"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_total; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=all"><span>उपकेंद्र भेट <br> <?php echo $upaCount_total; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                     <a href="<?php echo $DownTrackingPage; ?>?filter=All">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-calendar-alt"></i></div> <!-- Changed Icon -->
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category"><?php echo $card1_title; ?></p>
                                                        <h4 class="card-title"><?php echo $total_tours_display; ?></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card 2: Visits in Selected Range / Today's Visits -->
                             <div class="col-6 col-md-2">
                                <?php
                                    $range_count_display = "0";
                                    $arogyaCount_range = 0;
                                    $upaCount_range = 0;
                                    $user_filter_final = ""; // Reset

                                    // Determine the date condition for this card
                                    $card2_date_condition = $date_filter_active ? $date_condition_sql : " AND inspection_date = '$today'";
                                    $card2_title = $date_filter_active ? "आजचे उद्धिष्ट" : "आजचे उद्धिष्ट";
                                    $card2_filter_param = $date_filter_active ? "range&from=$from_date_filter&to=$to_date_filter" : "today"; // Adjust link param

                                    if ($_SESSION['department'] == "1") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE 1 $card2_date_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE 1 $card2_date_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "3") {
                                        $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMembers1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE 1 $card2_date_condition $user_filter_dept3_hsi");
                                        $queryMembers2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE 1 $card2_date_condition $user_filter_dept3_akv");

                                        if ($queryMembers1 && $queryMembers2) {
                                            $fetchMembers1 = mysqli_fetch_assoc($queryMembers1);
                                            $fetchMembers2 = mysqli_fetch_assoc($queryMembers2);
                                            $arogyaCount_range = (int)($fetchMembers2['cnt'] ?? 0);
                                            $upaCount_range = (int)($fetchMembers1['cnt'] ?? 0);
                                            $range_count_display = $upaCount_range + $arogyaCount_range;
                                        } else { $range_count_display = "Error"; }
                                        if($queryMembers1) mysqli_free_result($queryMembers1);
                                        if($queryMembers2) mysqli_free_result($queryMembers2);
                                    } else {
                                        $queryMembers = false;
                                        $range_count_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryMembers) {
                                        $fetchMembers = mysqli_fetch_assoc($queryMembers);
                                        $range_count_display = (int)($fetchMembers['cnt'] ?? 0);
                                        mysqli_free_result($queryMembers);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMembers) {
                                         $range_count_display = "Error";
                                     }
                                ?>
                                <div class="card card-stats card-warning card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                     <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3"><?php echo $card2_title; ?></h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $range_count_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                 <?php // Note: Links still point to generic 'today' filter on tracking page for simplicity ?>
                                                <div><a href="arogya_report_tracking.php?filter=today"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_range; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=today"><span>उपकेंद्र भेट <br> <?php echo $upaCount_range; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                     <?php // Note: Link still points to generic 'today' filter on tracking page for simplicity ?>
                                    <a href="<?php echo $DownTrackingPage; ?>?filter=today">
                                        <div class="card-body">
                                             <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-calendar-day"></i></div> <!-- Changed Icon -->
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category"><?php echo $card2_title; ?></p>
                                                        <h4 class="card-title"><?php echo $range_count_display; ?></h4>
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card 3: Completed Visits (Filtered) -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $completed_count_display = "0";
                                    $arogyaCount_completed = 0;
                                    $upaCount_completed = 0;
                                    $user_filter_final = ""; // Reset

                                    if ($_SESSION['department'] == "1") {
                                         $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE status='Completed' $date_condition_sql $user_filter_final");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE status='Completed' $date_condition_sql $user_filter_final");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryStaff1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE status='Completed' $date_condition_sql $user_filter_dept3_hsi");
                                        $queryStaff2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE status='Completed' $date_condition_sql $user_filter_dept3_akv");

                                         if ($queryStaff1 && $queryStaff2) {
                                            $fetchStaff1 = mysqli_fetch_assoc($queryStaff1);
                                            $fetchStaff2 = mysqli_fetch_assoc($queryStaff2);
                                            $arogyaCount_completed = (int)($fetchStaff2['cnt'] ?? 0);
                                            $upaCount_completed = (int)($fetchStaff1['cnt'] ?? 0);
                                            $completed_count_display = $upaCount_completed + $arogyaCount_completed;
                                        } else { $completed_count_display = "Error"; }
                                        if($queryStaff1) mysqli_free_result($queryStaff1);
                                        if($queryStaff2) mysqli_free_result($queryStaff2);
                                    } else {
                                        $queryStaff = false;
                                        $completed_count_display = 0;
                                    }

                                     if ($_SESSION['department'] != "3" && $queryStaff) {
                                        $fetchStaff = mysqli_fetch_assoc($queryStaff);
                                        $completed_count_display = (int)($fetchStaff['cnt'] ?? 0);
                                        mysqli_free_result($queryStaff);
                                     } elseif ($_SESSION['department'] != "3" && !$queryStaff) {
                                         $completed_count_display = "Error";
                                     }
                                     $card3_title = $date_filter_active ? "पूर्ण उद्धिष्ट" : "पूर्ण उद्धिष्ट";
                                ?>
                                <div class="card card-stats card-success card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3"><?php echo $card3_title; ?></h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $completed_count_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                <div><a href="arogya_report_tracking.php?filter=completed"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_completed; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=completed"><span>उपकेंद्र भेट <br> <?php echo $upaCount_completed; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                     <a href="<?php echo $DownTrackingPage; ?>?filter=completed">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-check-circle"></i></div> <!-- Changed Icon -->
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category"><?php echo $card3_title; ?></p>
                                                        <h4 class="card-title"><?php echo $completed_count_display; ?></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                             <!-- Card 4: Upcoming Visits (Filtered - within range and > today) -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $upcoming_count_display = "0";
                                    $arogyaCount_upcoming = 0;
                                    $upaCount_upcoming = 0;
                                    $user_filter_final = ""; // Reset

                                    // Upcoming condition: Must be after today AND within the selected date range (if active)
                                    $upcoming_condition = " AND inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')";
                                    if ($date_filter_active) {
                                        $upcoming_condition .= $date_condition_sql; // Add the date range filter
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE 1 $upcoming_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE 1 $upcoming_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE 1 $upcoming_condition $user_filter_dept3_hsi");
                                        $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE 1 $upcoming_condition $user_filter_dept3_akv");

                                         if ($queryMreq1 && $queryMreq2) {
                                            $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                            $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                            $arogyaCount_upcoming = (int)($fetchMreq2['cnt'] ?? 0);
                                            $upaCount_upcoming = (int)($fetchMreq1['cnt'] ?? 0);
                                            $upcoming_count_display = $upaCount_upcoming + $arogyaCount_upcoming;
                                         } else { $upcoming_count_display = "Error"; }
                                        if($queryMreq1) mysqli_free_result($queryMreq1);
                                        if($queryMreq2) mysqli_free_result($queryMreq2);
                                    } else {
                                        $queryMreq = false;
                                        $upcoming_count_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryMreq) {
                                        $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                        $upcoming_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                        mysqli_free_result($queryMreq);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMreq) {
                                         $upcoming_count_display = "Error";
                                     }
                                     $card4_title = $date_filter_active ? "येणारे उद्धिष्ट" : "येणारे उद्धिष्ट";
                                ?>
                                <div class="card card-stats card-info card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                     <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3"><?php echo $card4_title; ?></h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $upcoming_count_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                <div><a href="arogya_report_tracking.php?filter=upcoming"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_upcoming; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=upcoming"><span>उपकेंद्र भेट <br> <?php echo $upaCount_upcoming; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                     <a href="<?php echo $DownTrackingPage; ?>?filter=upcoming">
                                        <div class="card-body">
                                             <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-forward"></i></div> <!-- Changed Icon -->
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category"><?php echo $card4_title; ?></p>
                                                        <h4 class="card-title"><?php echo $upcoming_count_display; ?></h4>
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                      </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card 5: Pending/Incomplete Visits (Filtered - <= today and within range) -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $pending_count_display = "0";
                                    $arogyaCount_pending = 0;
                                    $upaCount_pending = 0;
                                    $user_filter_final = ""; // Reset

                                    // Pending condition: Must be on or before today AND pending/null status AND within the selected date range (if active)
                                    $pending_condition = " AND inspection_date <= '$today' AND (status = '' OR status IS NULL OR status = 'Pending')";
                                     if ($date_filter_active) {
                                        $pending_condition .= $date_condition_sql; // Add the date range filter
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE 1 $pending_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE 1 $pending_condition $user_filter_final");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE 1 $pending_condition $user_filter_dept3_hsi");
                                        $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE 1 $pending_condition $user_filter_dept3_akv");

                                         if ($queryMreq1 && $queryMreq2) {
                                            $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                            $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                            $arogyaCount_pending = (int)($fetchMreq2['cnt'] ?? 0);
                                            $upaCount_pending = (int)($fetchMreq1['cnt'] ?? 0);
                                            $pending_count_display = $upaCount_pending + $arogyaCount_pending;
                                        } else { $pending_count_display = "Error"; }
                                         if($queryMreq1) mysqli_free_result($queryMreq1);
                                         if($queryMreq2) mysqli_free_result($queryMreq2);
                                    } else {
                                        $queryMreq = false;
                                        $pending_count_display = 0;
                                    }

                                     if ($_SESSION['department'] != "3" && $queryMreq) {
                                        $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                        $pending_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                        mysqli_free_result($queryMreq);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMreq) {
                                         $pending_count_display = "Error";
                                     }
                                     $card5_title = $date_filter_active ? "अपूर्ण उद्धिष्ट" : "अपूर्ण उद्धिष्ट";
                                ?>
                                <div class="card card-stats card-danger card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($_SESSION['department'] == "3"): ?>
                                         <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3"><?php echo $card5_title; ?></h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $pending_count_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                <div><a href="arogya_report_tracking.php?filter=incomplete"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_pending; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=incomplete"><span>उपकेंद्र भेट <br> <?php echo $upaCount_pending; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                     <a href="<?php echo $DownTrackingPage; ?>?filter=incomplete">
                                        <div class="card-body">
                                             <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-exclamation-triangle"></i></div> <!-- Changed Icon -->
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category"><?php echo $card5_title; ?></p>
                                                        <h4 class="card-title"><?php echo $pending_count_display; ?></h4>
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                     </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div> <!-- End Card Spacing -->

                    <!-- Row Card No Padding -->
                    <div class="row">
                        <div class="col-sm-12 col-md-12">
                            <div class="card card-stats card-round">
                                <div class="card-header">
                                     <?php
                                        // Dynamic title for the table section
                                        $table_section_title = $date_filter_active
                                            ? "निवडलेल्या तारखेतील उद्धिष्ट (" . date('d-m-Y', strtotime($from_date_filter)) . " ते " . date('d-m-Y', strtotime($to_date_filter)).")"
                                            : "आजचे उद्धिष्ट (" . date('d-m-Y') . ")";
                                     ?>
                                    <h4 class="card-title"><?php echo $table_section_title; ?></h4>
                                </div>

                                <div class="card-body">
                                    <?php
                                      // --- Determine the main query condition based on filter ---
                                      $main_table_date_condition = $date_filter_active ? $date_condition_sql : " AND inspection_date = '$today'";
                                    ?>

                                    <?php // --- Department Specific Table Area --- ?>
                                    <?php if ($_SESSION['department'] == "1"): ?>
                                        <div class="table-responsive">
                                             <table id="dataTableToday" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="dt-center">अ. क्र.</th>
                                                        <th>तालुका</th>
                                                        <th>शाळेचे नाव</th>
                                                        <th>उद्धिष्टचा दिनांक</th>
                                                        <th>शाळेचा प्रकार</th>
                                                        <th>मुख्याध्यापकाचे नाव</th>
                                                        <th>मोबाईल क्र.</th>
                                                        <th>यूडायस क्र.</th>
                                                        <th class="dt-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $i = 1;
                                                        // Apply user filter if needed
                                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed
                                                        $sql = "SELECT * FROM school_visit WHERE 1 $main_table_date_condition $user_filter_final ORDER BY inspection_date DESC";
                                                        // echo "<!-- Dept 1 SQL: $sql -->"; // Debugging
                                                        $query = mysqli_query($conn, $sql) or die("Error School Query: ".$conn->error);
                                                        if(mysqli_num_rows($query) > 0) {
                                                            while ($res = mysqli_fetch_assoc($query)) {
                                                                echo "<tr>";
                                                                echo "<td class='dt-center'>" . $i++ . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['taluka']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['school_name']) . "</td>";
                                                                $date = DateTime::createFromFormat('Y-m-d', $res['inspection_date']);
                                                                echo "<td>" . ($date ? $date->format('d-m-Y') : '') . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['schoolChoice']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['hos_name']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['hos_mobile_number']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['udise_code']) . "</td>";
                                                                echo "<td class='dt-center'>"; // Center align action
                                                                if (isset($res['status']) && strtolower($res['status']) == 'completed') { // Case-insensitive check
                                                                    echo "<a href='view_school_report.php?id=" . $res['id'] . "' class='action-buttons' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>";
                                                                } else {
                                                                    echo "<a href='schoolMeetForm2.php?id=" . $res['id'] . "' class='action-button' title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";
                                                                }
                                                                echo "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="9" class="text-center">निवडलेल्या तारखांसाठी कोणतीही भेट नाही.</td></tr>';
                                                        }
                                                        if($query) mysqli_free_result($query); // Free result
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    <?php elseif ($_SESSION['department'] == "2"): ?>
                                        <div class="table-responsive">
                                            <table id="dataTableToday" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="dt-center">अ. क्र.</th>
                                                        <th>अंगणवाडी क्रमांक</th>
                                                        <th>तालुका</th>
                                                        <th>अंगणवाडी</th>
                                                        <th>भेट दिनांक</th>
                                                        <th class="dt-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $i = 1;
                                                        // Apply user filter if needed
                                                        $user_filter_final = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed
                                                        $sql = "SELECT * FROM anganwadi_inspection WHERE 1 $main_table_date_condition $user_filter_final ORDER BY inspection_date DESC";
                                                        // echo "<!-- Dept 2 SQL: $sql -->"; // Debugging
                                                        $query = mysqli_query($conn, $sql) or die("Error Anganwadi Query: ".$conn->error);
                                                        if(mysqli_num_rows($query) > 0) {
                                                            while ($res = mysqli_fetch_assoc($query)) {
                                                                echo "<tr>";
                                                                echo "<td class='dt-center'>" . $i++ . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['angwandi_number']) . "</td>";
                                                                echo "<td class='taluka'>" . htmlspecialchars($res['taluka']) . "</td>";
                                                                echo "<td>" . htmlspecialchars($res['anganwadi_name']) . "</td>";
                                                                $date = DateTime::createFromFormat('Y-m-d', $res['inspection_date']);
                                                                echo "<td>" . ($date ? $date->format('d-m-Y') : '') . "</td>";
                                                                echo "<td class='dt-center'>"; // Center align action
                                                                if (isset($res['status']) && strtolower($res['status']) == 'completed') { // Case-insensitive check
                                                                     // Assuming view page is view_anganwadi_report.php or similar
                                                                    echo "<a href='view_anganwadi_report.php?id=" . $res['id'] . "' class='action-buttons' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>";
                                                                } else {
                                                                     // Assuming form page is anganwadi_inseption.php or similar
                                                                    echo "<a href='anganwadi_inseption.php?id=" . $res['id'] . "' class='action-button' title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";
                                                                }
                                                                echo "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="6" class="text-center">निवडलेल्या तारखांसाठी कोणतीही भेट नाही.</td></tr>';
                                                        }
                                                         if($query) mysqli_free_result($query); // Free result
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    <?php elseif ($_SESSION['department'] == "3"): ?>
                                        <!-- Buttons for Department 3 -->
                                        <div style="margin-bottom: 15px;">
                                            <button class="btn btn-primary btn-dept3 active" id="btnShowArogya" onclick="showTable('arogya')">आरोग्य केंद्र माहिती</button>
                                            <button class="btn btn-secondary btn-dept3" id="btnShowUpakendra" onclick="showTable('upakendra')">उपकेंद्र भेट माहिती</button>
                                        </div>

                                        <!-- Table Container 1: Arogya Kendra -->
                                        <div id="arogyaTableContainer" class="table-container active">
                                            <div class="table-responsive">
                                            <caption style="caption-side:top;"><h3 class="h">आरोग्य केंद्र चेक लिस्ट-रिपोर्ट</h3></caption>
                                                <table id="arogyaTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th class="dt-center">अ. क्र.</th>
                                                            <th>तालुका</th>
                                                            <th>आरोग्य केंद्र नाव</th>
                                                            <th>भेट दिनांक</th>
                                                            <th class="dt-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        $i_arogya = 1;
                                                        // Apply user filter if needed for Arogya Kendra
                                                        $user_filter_sql_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column 'inspection_officer' if needed
                                                        $sql_arogya = "SELECT id, arogya_kendra_name, taluka, inspection_date, status FROM arogya_kendra_visit WHERE 1 $main_table_date_condition $user_filter_sql_akv ORDER BY inspection_date DESC";
                                                         // echo "<!-- Dept 3 Arogya SQL: $sql_arogya -->"; // Debugging
                                                        $result_arogya = $conn->query($sql_arogya);

                                                        if (!$result_arogya) {
                                                            error_log("Error Arogya Query: " . $conn->error);
                                                            echo '<tr><td colspan="5" class="text-center text-danger">आरोग्य केंद्र डेटा लोड करताना त्रुटी आली.</td></tr>';
                                                        } elseif ($result_arogya->num_rows > 0) {
                                                            while ($row = $result_arogya->fetch_assoc()) {
                                                                $id = htmlspecialchars($row['id']);
                                                                $taluka = htmlspecialchars($row['taluka'] ?? '-');
                                                                $kendraName = htmlspecialchars($row['arogya_kendra_name'] ?? '-');
                                                                $bhetichaDinank = !empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A';
                                                                $status = htmlspecialchars($row['status'] ?? '');
                                                                $isComplete = (strtolower($status) === 'completed'); // Case-insensitive check

                                                                $actionButton = '';
                                                                if ($isComplete) {
                                                                    $actionUrl = "view_arogyaform_report.php?id=" . $id;
                                                                    $actionButton = "<a href='" . $actionUrl . "' class='action-buttons' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>";
                                                                } else {
                                                                    $actionUrl = "arogyaform2.php?id=" . $id;
                                                                    $actionButton = "<a href='" . $actionUrl . "' class='action-button' title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";
                                                                }

                                                                echo "<tr>";
                                                                echo "<td class='dt-center'>" . $i_arogya++ . "</td>";
                                                                echo "<td>" . $taluka . "</td>";
                                                                echo "<td>" . $kendraName . "</td>";
                                                                echo "<td>" . $bhetichaDinank . "</td>";
                                                                echo "<td class='dt-center'>" . $actionButton . "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="5" class="text-center">निवडलेल्या तारखांसाठी आरोग्य केंद्राची कोणतीही भेट नाही.</td></tr>';
                                                        }
                                                        if ($result_arogya) $result_arogya->free(); // Free result set
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Table Container 2: Upakendra -->
                                        <?php
                                            $i_upa = 1;
                                            // Apply user filter if needed for Upakendra
                                            $user_filter_sql_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column if needed
                                            $sql_upa = "SELECT id, phc_name, upakendra_name, taluka, team_number, team_leader, inspection_date, status
                                                        FROM health_subcenter_inspection
                                                        WHERE 1 $main_table_date_condition $user_filter_sql_hsi ORDER BY inspection_date DESC";

                                            // echo "<!-- Dept 3 Upa SQL: " . $sql_upa . " -->"; // Print SQL for debugging
                                            $result_upa = $conn->query($sql_upa);

                                            if (!$result_upa) {
                                                // Handle error gracefully in the table body below
                                                $upa_error = true;
                                                error_log("SQL Error Upakendra: " . $conn->error);
                                            } else {
                                                 $upa_error = false;
                                            }
                                        ?>
                                        <div id="upakendraTableContainer" class="table-container">
                                            <div class="table-responsive">
                                                <caption style="caption-side:top;"><h3 class="h">उपकेंद्र चेक लिस्ट-रिपोर्ट</h3></caption>
                                                <table id="upakendraTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th class="dt-center">अ. क्र.</th>
                                                            <th>आरोग्य केंद्र</th>
                                                            <th>उपकेंद्र</th>
                                                            <th>तालुका</th>
                                                            <th>पथक क्रमांक</th>
                                                            <th>पथक प्रमुख</th>
                                                            <th>भेटीचा दि.</th>
                                                            <th class="dt-center">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        if ($upa_error) {
                                                             echo '<tr><td colspan="8" class="text-center text-danger">उपकेंद्र डेटा लोड करताना त्रुटी आली.</td></tr>';
                                                        } elseif ($result_upa->num_rows > 0) {
                                                            while ($row = $result_upa->fetch_assoc()) {
                                                                // echo "<!-- Debug Row Data: " . print_r($row, true) . " -->"; // Debug each row

                                                                $id = htmlspecialchars($row['id']);
                                                                $status = isset($row['status']) ? trim($row['status']) : 'Pending';
                                                                $isComplete = (strtolower($status) === 'completed');

                                                                $actionButton = $isComplete
                                                                    ? "<a href='view_arogya_upakendra.php?id=$id' class='action-buttons' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>"
                                                                    : "<a href='arogya_upakendra_inspection_report.php?id=$id' class='action-button' title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";

                                                                echo "<tr>";
                                                                echo "<td class='dt-center'>" . $i_upa++ . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['phc_name'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['upakendra_name'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['taluka'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['team_number'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . htmlspecialchars($row['team_leader'] ?? 'N/A') . "</td>";
                                                                echo "<td>" . (!empty($row['inspection_date']) ? date('d-m-Y', strtotime($row['inspection_date'])) : 'N/A') . "</td>";
                                                                echo "<td class='dt-center'>" . $actionButton . "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="8" class="text-center">निवडलेल्या तारखांसाठी उपकेंद्राची कोणतीही भेट नाही.</td></tr>';
                                                        }
                                                        if ($result_upa && !$upa_error) $result_upa->free();
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    <?php endif; ?>
                                     <?php // No 'else' needed, handled by department checks ?>

                                </div> <!-- End card-body -->
                            </div> <!-- End card -->
                        </div> <!-- End col -->
                    </div> <!-- End row -->
                </div> <!-- End page-inner -->
            </div> <!-- End container -->

            <!--Footer-->
            <?php include('include/footer.php'); ?>
            <!--End Footer-->
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
     <!-- End Core JS Files -->

    <script>
        // Function to initialize DataTable with common options
        function initializeDataTable(tableId) {
            // Suppress error alert from DataTables
            $.fn.dataTable.ext.errMode = 'none';
            // Optional: log the error if needed
            $('#' + tableId).on('error.dt', function(e, settings, techNote, message) {
                console.warn('DataTables Error on table #' + tableId + ':', message);
                // Optionally display a user-friendly message instead of the alert
                // $(this).find('tbody').html('<tr><td colspan="'+ $(this).find('thead th').length +'">Data loading failed. Please try again.</td></tr>');
            });

            // Check if DataTable is already initialized and destroy if it is
             if ($.fn.DataTable.isDataTable('#' + tableId)) {
                $('#' + tableId).DataTable().destroy();
                // Clear the tbody to prevent duplicate data if re-initializing
                $('#' + tableId + ' tbody').empty();
            }

            $('#' + tableId).DataTable({
                responsive: true,
                // NO Export buttons for the dashboard tables by default
                // dom: 'Bfrtip',
                // buttons: [],
                language: {
                    search: "शोधा:",
                    lengthMenu: "प्रति पृष्ठ _MENU_ नोंदी दर्शवा",
                    info: "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे",
                    infoEmpty: "कोणत्याही नोंदी उपलब्ध नाहीत",
                    infoFiltered: "(एकूण _MAX_ नोंदींमधून फिल्टर केले)",
                    paginate: {
                        first: "पहिले",
                        last: "शेवटचे",
                        next: "पुढील",
                        previous: "मागील"
                    },
                    zeroRecords: "कोणत्याही जुळणाऱ्या नोंदी आढळल्या नाहीत"
                },
                 // Make sure columns adjust on resize/visibility change
                autoWidth: false,
                columnDefs: [
                   // Target last column (Action) for no sorting/searching
                   { targets: -1, orderable: false, searchable: false, className: 'dt-center' },
                   // Target first column (Sr. No.) for centering
                   { targets: 0, className: 'dt-center' }
                ],
                 order: [] // Prevent default sorting on the first column
            });
             // Adjust columns after initialization, especially if it was hidden
            // Use timeout to ensure rendering is complete
            setTimeout(function() {
                 if ($.fn.DataTable.isDataTable('#' + tableId)) { // Check again inside timeout
                    try { // Add try-catch for robustness
                        $('#' + tableId).DataTable().columns.adjust().responsive.recalc();
                    } catch (e) {
                        console.warn("Error adjusting DataTable columns for #" + tableId + ":", e);
                    }
                 }
             }, 150); // Slightly increased delay
        }

        // Function to switch tables for Department 3
        function showTable(type) {
            const arogyaContainer = document.getElementById('arogyaTableContainer');
            const upakendraContainer = document.getElementById('upakendraTableContainer');
            const btnArogya = document.getElementById('btnShowArogya');
            const btnUpakendra = document.getElementById('btnShowUpakendra');

            const activeTableId = (type === 'arogya') ? 'arogyaTable' : 'upakendraTable';
            const inactiveTableId = (type === 'arogya') ? 'upakendraTable' : 'arogyaTable';

            if (type === 'arogya') {
                arogyaContainer.classList.add('active');
                upakendraContainer.classList.remove('active');
                btnArogya.classList.add('active', 'btn-primary');
                btnArogya.classList.remove('btn-secondary');
                btnUpakendra.classList.remove('active', 'btn-primary');
                btnUpakendra.classList.add('btn-secondary');
            } else if (type === 'upakendra') {
                arogyaContainer.classList.remove('active');
                upakendraContainer.classList.add('active');
                btnArogya.classList.remove('active', 'btn-primary');
                btnArogya.classList.add('btn-secondary');
                btnUpakendra.classList.add('active', 'btn-primary');
                btnUpakendra.classList.remove('btn-secondary');
            }

             // Destroy the DataTable of the table that is becoming inactive *before* initializing the new one
             if ($.fn.DataTable.isDataTable('#' + inactiveTableId)) {
                 //$('#' + inactiveTableId).DataTable().destroy(); // Optional: destroy if needed, but hiding might be enough
             }

            // Initialize or reinitialize the table that is becoming active
            initializeDataTable(activeTableId);
        }

        $(document).ready(function() {
            // Initialize the default visible table(s) on page load
            <?php if ($_SESSION['department'] == "1" || $_SESSION['department'] == "2"): ?>
                initializeDataTable('dataTableToday');
            <?php elseif ($_SESSION['department'] == "3"): ?>
                // Initialize the initially active table (Arogya)
                initializeDataTable('arogyaTable');
                // NOTE: The 'upakendraTable' will be initialized when its button is clicked via showTable()
                // Pre-emptively adjust columns for the hidden table if it exists? - Generally not needed until shown.
            <?php endif; ?>

             // Tooltip initialization (using Bootstrap 5 method)
             var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]:not([data-bs-toggle="tooltip"])')); // Select elements with title but not explicitly tooltip
             tooltipTriggerList.map(function (tooltipTriggerEl) {
                  // Add data-bs-toggle="tooltip" dynamically if missing
                  if (!tooltipTriggerEl.hasAttribute('data-bs-toggle')) {
                     tooltipTriggerEl.setAttribute('data-bs-toggle', 'tooltip');
                  }
                  // Initialize Bootstrap tooltip
                  return new bootstrap.Tooltip(tooltipTriggerEl, {
                     placement: 'top', // Or 'bottom', 'left', 'right'
                     trigger: 'hover focus' // Show on hover or focus
                  });
             });
        });
    </script>

</body>
</html>