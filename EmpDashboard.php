<?php
session_start();
include('include/conn.php');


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
$user_con = "";
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    // IMPORTANT: Adjust 'inspection_officer' based on the actual column name in EACH table
    // Assuming it's the same column name for simplicity here. Check your DB schema!
    // For Dept 3, ensure 'inspection_officer' exists and is used in both health_subcenter_inspection and arogya_kendra_visit tables if filtering by user is needed.
    $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    // We will add the correct column name inside each query where $user_con is used
    // $user_con = " AND inspection_officer='" . $user_id_safe . "'"; // Placeholder - adjust column name in actual queries below
}
// --- End User Specific Condition ---

$today = date('Y-m-d'); // Define today's date once

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>जिल्हा परिषद, परभणी</title>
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
        .filter-container { display: flex; gap: 20px; margin-bottom: 1rem; flex-wrap: wrap; }
        .filter-container label { margin-bottom: 5px; display: block; font-size: 14px; color: #212529; }
        .filter-container select { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 16px; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 5'%3E%3Cpath fill='%23333' d='M0 0l4 4 4-4z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; background-size: 8px 5px; width: 100%; }
        .filter-container>div { width: 45%; flex-grow: 1; }
        .filter-container .show-button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; height: 40px; margin-top: 23px; }
        @media (max-width: 768px) { .filter-container { flex-direction: column; gap: 10px; } .filter-container>div { width: 100%; } .filter-container .show-button { width: 100%; margin-top: 0px; } }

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
         }
         .card-dept3 a {
            text-decoration: none;
            color: white; /* White text for links inside */
         }
         .card-dept3 .card-body-dept3 { /* Custom body class */
             padding: 12px; /* Reduced padding */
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
         }
         .card-dept3 .card-top .card-category-dept3 { /* Specific class for category */
             margin: 0;
             font-size: 16px;
             text-align: center;
             white-space: nowrap;
         }
         .card-dept3 .card-top .card-title-dept3 { /* Specific class for title */
             margin: 0;
             font-size: 18px;
             white-space: nowrap;
         }
         .card-dept3 .card-bottom {
             display: flex;
             justify-content: space-between;
             text-align: center;
             font-size: 14px; /* Smaller font for bottom part */
         }
         .card-dept3 .card-bottom > div {
             width: 50%; /* Split 50/50 */
         }
         .card-dept3 .card-bottom span {
             display: block; /* Ensure line breaks work */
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
        .card-purn-green {
    background-color: #28a745 !important; /* standard green */
    color: #ffffff !important;
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.card-purn-green .card-body,
.card-purn-green .card-body-dept3,
.card-purn-green .card-title,
.card-purn-green .card-category,
.card-purn-green .card-title-dept3,
.card-purn-green .card-category-dept3,
.card-purn-green .card-bottom a {
    color: #ffffff !important;
}

.card-purn-green .card-bottom a:hover {
    color: #c9f7cf !important;
    text-decoration: underline;
}
        
       ..profile-username2 {
  margin-left: auto;
  display: flex;
  align-items: right;
}

@media (min-width: 768px) {
  .profile-username2 {
    display: none;
    
  }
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
                    <!-- Card -->
                    <h3 class="fw-bold mb-3">डॅशबोर्ड<span class="profile-username2 d-md-none" style="margin-left:60px;">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?php echo $_SESSION['name']; ?></span>
                    </span></h3>
                    <div class="card-spacing">
                        <div class="row justify-content-center">
                            <!-- Card 1: Total Visits -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $total_tours_display = "0";
                                    $arogyaCount_total = 0;
                                    $upaCount_total = 0;
                                    $user_filter_condition = ''; // Define user filter condition string

                                    // Define user filter string based on department needs
                                    if (!empty($user_id_safe)) {
                                       if ($_SESSION['department'] == "1") $user_filter_condition = " AND inspection_officer='$user_id_safe'"; // Assuming 'inspection_officer' column
                                       elseif ($_SESSION['department'] == "2") $user_filter_condition = " AND inspection_officer='$user_id_safe'"; // Assuming 'inspection_officer' column
                                       // For Dept 3, we apply it individually in queries below
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM school_visit WHERE 1 $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM anganwadi_inspection WHERE 1 $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "3") {
                                        // Apply user filter specifically for Dept 3 tables
                                        $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed
                                        $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed
                                        
                                        $queryExpense1 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM health_subcenter_inspection WHERE 1 $user_filter_dept3_hsi");
                                        $queryExpense2 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM arogya_kendra_visit WHERE 1 $user_filter_dept3_akv");

                                        if ($queryExpense1 && $queryExpense2) {
                                            $fetchExpense1 = mysqli_fetch_assoc($queryExpense1);
                                            $fetchExpense2 = mysqli_fetch_assoc($queryExpense2);
                                            $arogyaCount_total = (int)($fetchExpense2['cnt'] ?? 0);
                                            $upaCount_total = (int)($fetchExpense1['cnt'] ?? 0);
                                            $total_tours_display = $upaCount_total + $arogyaCount_total;
                                        } else { $total_tours_display = "Error"; }
                                    } elseif ($_SESSION['department'] == "4") {
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM gp_visit_details WHERE 1 $user_filter_condition");
                                    } 
                                    elseif ($_SESSION['department'] == "5") {
                                        $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM veterinary_visit WHERE 1 $user_filter_condition");
                                    } else {
                                        $queryExpense = false; // Handle other departments or default
                                        $total_tours_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryExpense) {
                                        $fetchExpense = mysqli_fetch_assoc($queryExpense);
                                        $total_tours_display = (int)($fetchExpense['cnt'] ?? 0);
                                    } elseif ($_SESSION['department'] != "3" && !$queryExpense) {
                                         $total_tours_display = "Error";
                                    }
                                ?>
                                <div class="card card-stats card-primary card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3">एकूण उद्धिष्ट</h4></div>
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
                                                    <div class="icon-big text-center"><i class="fas fa-bus"></i></div>
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category">एकूण उद्धिष्ट</p>
                                                        <h4 class="card-title"><?php echo $total_tours_display; ?></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                             <!-- Card 2: Today's Visits -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $today_count_display = "0";
                                    $arogyaCount_today = 0;
                                    $upaCount_today = 0;
                                    $user_filter_condition = ''; // Reset for this card

                                    // Define user filter string based on department needs
                                    if (!empty($user_id_safe)) {
                                       if ($_SESSION['department'] == "1") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       elseif ($_SESSION['department'] == "2") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       // For Dept 3, apply individually
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date = '$today' AND status != 'completed' $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date = '$today' AND status != 'completed' $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMembers1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date = '$today'AND status != 'completed' $user_filter_dept3_hsi");
                                        $queryMembers2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date = '$today'AND status != 'completed' $user_filter_dept3_akv");

                                        if ($queryMembers1 && $queryMembers2) {
                                            $fetchMembers1 = mysqli_fetch_assoc($queryMembers1);
                                            $fetchMembers2 = mysqli_fetch_assoc($queryMembers2);
                                            $arogyaCount_today = (int)($fetchMembers2['cnt'] ?? 0);
                                            $upaCount_today = (int)($fetchMembers1['cnt'] ?? 0);
                                            $today_count_display = $upaCount_today + $arogyaCount_today;
                                        } else { $today_count_display = "Error"; }
                                    }elseif ($_SESSION['department'] == "4") {
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit_details WHERE general_inspection_date = '$today' AND status != 'completed' $user_filter_condition");
                                    }
                                    elseif ($_SESSION['department'] == "5") {
                                        $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE general_inspection_date = '$today' AND status != 'completed' $user_filter_condition");
                                    }else {
                                        $queryMembers = false;
                                        $today_count_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryMembers) {
                                        $fetchMembers = mysqli_fetch_assoc($queryMembers);
                                        $today_count_display = (int)($fetchMembers['cnt'] ?? 0);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMembers) {
                                         $today_count_display = "Error";
                                     }
                                ?>
                                <div class="card card-stats card-warning card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                     <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3">आजचे उद्धिष्ट</h4></div>
                                                    <div class="col-6"><h4 class="card-title-dept3"><?php echo $today_count_display; ?></h4></div>
                                                </div>
                                            </div>
                                            <div class="card-bottom">
                                                <div><a href="arogya_report_tracking.php?filter=today"><span>आरोग्य केंद्र <br> <?php echo $arogyaCount_today; ?></span></a></div>
                                                <div><a href="upakendra_report_tracking.php?filter=today"><span>उपकेंद्र भेट <br> <?php echo $upaCount_today; ?></span></a></div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                    <a href="<?php echo $DownTrackingPage; ?>?filter=today">
                                        <div class="card-body">
                                             <div class="row align-items-center">
                                                <div class="col-3">
                                                    <div class="icon-big text-center"><i class="fas fa-bus-alt"></i></div>
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category">आजचे उद्धिष्ट</p>
                                                        <h4 class="card-title"><?php echo $today_count_display; ?></h4>
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card 3: Completed Visits -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $completed_count_display = "0";
                                    $arogyaCount_completed = 0;
                                    $upaCount_completed = 0;
                                    $user_filter_condition = ''; // Reset

                                    // Define user filter string
                                     if (!empty($user_id_safe)) {
                                       if ($_SESSION['department'] == "1") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       elseif ($_SESSION['department'] == "2") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       // For Dept 3, apply individually
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE status='Completed' $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE status='Completed' $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryStaff1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE status='Completed' $user_filter_dept3_hsi");
                                        $queryStaff2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE status='Completed' $user_filter_dept3_akv");

                                         if ($queryStaff1 && $queryStaff2) {
                                            $fetchStaff1 = mysqli_fetch_assoc($queryStaff1);
                                            $fetchStaff2 = mysqli_fetch_assoc($queryStaff2);
                                            $arogyaCount_completed = (int)($fetchStaff2['cnt'] ?? 0);
                                            $upaCount_completed = (int)($fetchStaff1['cnt'] ?? 0);
                                            $completed_count_display = $upaCount_completed + $arogyaCount_completed;
                                        } else { $completed_count_display = "Error"; }
                                    } elseif ($_SESSION['department'] == "4") {
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit_details WHERE status='Completed' $user_filter_condition");
                                    }  elseif ($_SESSION['department'] == "5") {
                                        // echo "SELECT COUNT(*) as 'cnt' FROM veterinary_visit_detalis WHERE status='Completed' $user_filter_condition";
                                        $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE status='Completed' $user_filter_condition");
                                    } else {
                                        $queryStaff = false;
                                        $completed_count_display = 0;
                                    }

                                     if ($_SESSION['department'] != "3" && $queryStaff) {
                                        $fetchStaff = mysqli_fetch_assoc($queryStaff);
                                        $completed_count_display = (int)($fetchStaff['cnt'] ?? 0);
                                     } elseif ($_SESSION['department'] != "3" && !$queryStaff) {
                                         $completed_count_display = "Error";
                                     }
                                ?>
                                <div class="card card-stats card-round <?php echo in_array($_SESSION['department'], ['1', '2', '3']) ? 'card-dept3 card-purn-green' : ''; ?>">
                                <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3">पूर्ण उद्धिष्ट</h4></div>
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
                                                    <div class="icon-big text-center"><i class="fas fa-bus"></i></div>
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category">पूर्ण उद्धिष्ट</p>
                                                        <h4 class="card-title"><?php echo $completed_count_display; ?></h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card 4: Upcoming Visits -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $upcoming_count_display = "0";
                                    $arogyaCount_upcoming = 0;
                                    $upaCount_upcoming = 0;
                                    $user_filter_condition = ''; // Reset

                                    // Define user filter string
                                     if (!empty($user_id_safe)) {
                                       if ($_SESSION['department'] == "1") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       elseif ($_SESSION['department'] == "2") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       // For Dept 3, apply individually
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition"); // Added Pending
                                    } elseif ($_SESSION['department'] == "2") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition"); // Added Pending
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_dept3_hsi");
                                        $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_dept3_akv");

                                         if ($queryMreq1 && $queryMreq2) {
                                            $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                            $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                            $arogyaCount_upcoming = (int)($fetchMreq2['cnt'] ?? 0);
                                            $upaCount_upcoming = (int)($fetchMreq1['cnt'] ?? 0);
                                            $upcoming_count_display = $upaCount_upcoming + $arogyaCount_upcoming;
                                         } else { $upcoming_count_display = "Error"; }
                                    }  elseif ($_SESSION['department'] == "4") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit_details WHERE general_inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition"); // Added Pending
                                    }elseif ($_SESSION['department'] == "5") {
                                        // echo "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition";
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition");
                                    } 
                                     else {
                                        $queryMreq = false;
                                        $upcoming_count_display = 0;
                                    }

                                    if ($_SESSION['department'] != "3" && $queryMreq) {
                                        $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                        $upcoming_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMreq) {
                                         $upcoming_count_display = "Error";
                                     }
                                ?>
                                <div class="card card-stats card-info card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                     <?php if ($_SESSION['department'] == "3"): ?>
                                        <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3">येणारे उद्धिष्ट</h4></div>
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
                                                    <div class="icon-big text-center"><i class="fas fa-bus"></i></div>
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category">येणारे उद्धिष्ट</p>
                                                        <h4 class="card-title"><?php echo $upcoming_count_display; ?></h4>
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                      </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                           <!-- Card 5: Pending/Incomplete Visits (Due or Overdue) -->
                            <div class="col-6 col-md-2">
                                <?php
                                    $pending_count_display = "0";
                                    $arogyaCount_pending = 0;
                                    $upaCount_pending = 0;
                                    $user_filter_condition = ''; // Reset

                                    // Define user filter string
                                     if (!empty($user_id_safe)) {
                                       if ($_SESSION['department'] == "1") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       elseif ($_SESSION['department'] == "2") $user_filter_condition = " AND inspection_officer='$user_id_safe'";
                                       // For Dept 3, apply individually
                                    }

                                    if ($_SESSION['department'] == "1") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "2") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "3") {
                                         $user_filter_dept3_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                                         $user_filter_dept3_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

                                        $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_dept3_hsi");
                                        $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_dept3_akv");

                                         if ($queryMreq1 && $queryMreq2) {
                                            $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                            $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                            $arogyaCount_pending = (int)($fetchMreq2['cnt'] ?? 0);
                                            $upaCount_pending = (int)($fetchMreq1['cnt'] ?? 0);
                                            $pending_count_display = $upaCount_pending + $arogyaCount_pending;
                                        } else { $pending_count_display = "Error"; }
                                    }elseif ($_SESSION['department'] == "4") {
                                        $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition");
                                    } elseif ($_SESSION['department'] == "5") {
                                         $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending') $user_filter_condition");
                                    } else {
                                        $queryMreq = false;
                                        $pending_count_display = 0;
                                    }

                                     if ($_SESSION['department'] != "3" && $queryMreq) {
                                        $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                        $pending_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                     } elseif ($_SESSION['department'] != "3" && !$queryMreq) {
                                         $pending_count_display = "Error";
                                     }
                                ?>
                                <div class="card card-stats card-danger card-round <?php echo ($_SESSION['department'] == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($_SESSION['department'] == "3"): ?>
                                         <div class="card-body-dept3">
                                            <div class="card-top">
                                                 <div class="row">
                                                    <div class="col-6"><h4 class="card-category-dept3">अपूर्ण उद्धिष्ट</h4></div>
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
                                                    <div class="icon-big text-center"><i class="fas fa-bus"></i></div>
                                                </div>
                                                <div class="col-9 col-stats">
                                                    <div class="numbers text-end">
                                                        <p class="card-category">अपूर्ण उद्धिष्ट</p>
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
                                        <h4 class="card-title">आजचे उद्धिष्ट</h4>
                                    </div>

                                    <div class="card-body">

                                        <?php // --- Department Specific Table Area --- ?>
                                        <?php if ($_SESSION['department'] == "1"): ?>
                                            <div class="table-responsive">
                                                <table id="dataTableToday1" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>अ. क्र.</th>
                                                            <th>तालुका</th>
                                                            <th>शाळेचे नाव</th>
                                                            <th>उद्धिष्टचा दिनांक</th>
                                                            <th>शाळेचा प्रकार</th>
                                                            <th>मुख्याध्यापकाचे नाव</th>
                                                            <th>मोबाईल क्र.</th>
                                                            <th>यूडायस क्र.</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            $i = 1;
                                                            $today_sql = $conn->real_escape_string($today);
                                                            // Apply user filter if needed
                                                            $user_filter_sql = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed
                                                            $query = mysqli_query($conn, "SELECT * FROM school_visit WHERE inspection_date = '$today_sql' $user_filter_sql") or die("Error School Query: ".$conn->error);
                                                            if(mysqli_num_rows($query) > 0) {
                                                                while ($res = mysqli_fetch_assoc($query)) {
                                                                    echo "<tr>";
                                                                    echo "<td class='text-center'>" . $i++ . "</td>";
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
                                                                echo '<tr><td colspan="9" class="text-center">आज कोणतीही भेट नाही.</td></tr>';
                                                            }
                                                            if($query) mysqli_free_result($query); // Free result
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>




                                        <?php elseif ($_SESSION['department'] == "2"): ?>
        <div class="table-responsive">
            <table id="dataTableToday2" class="display nowrap table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>अ. क्र.</th>
                        <th>अंगणवाडी क्रमांक</th>
                        <th>तालुका</th>
                        <th>अंगणवाडी</th>
                        <th>भेट दिनांक</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 1;
                        $today_sql = $conn->real_escape_string($today);
                        // Apply user filter if needed
                        // Ensure $user_id_safe is properly sanitized before this point if it comes from user input.
                        // If $user_id_safe is an integer, consider casting: $user_id_safe_int = (int)$user_id_safe;
                        // Then use " AND inspection_officer=$user_id_safe_int" (without quotes for integer)
                        // Or if it's a string: $escaped_user_id = $conn->real_escape_string($user_id_safe);
                        // Then use " AND inspection_officer='$escaped_user_id'"
                        $user_filter_sql = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column name if needed

                        // Corrected SQL Query: Removed "SELECT *" from the beginning
                        $sql_query_string = "SELECT
                            ai.id,
                            ai.angwandi_number,
                            ai.taluka,
                            ai.anganwadi_name,
                            ai.inspection_date,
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
                            anganwadi aw ON ai.angwandi_number = aw.anganwadi_number -- JOIN condition
                        WHERE ai.inspection_date = '$today_sql' $user_filter_sql"; // Added ai. prefix for clarity

                        $query = mysqli_query($conn, $sql_query_string) or die("Error Anganwadi Query: ".$conn->error . " <br>SQL: " . htmlentities($sql_query_string));

                        if(mysqli_num_rows($query) > 0) {
                            while ($res = mysqli_fetch_assoc($query)) {
                                echo "<tr>";
                                echo "<td class='text-center'>" . $i++ . "</td>";
                                echo "<td>" . htmlspecialchars($res['angwandi_number']) . "</td>";
                                echo "<td class='taluka'>" . htmlspecialchars($res['taluka']) . "</td>";
                                echo "<td>" . htmlspecialchars($res['anganwadi_name']) . "</td>";
                                $date = DateTime::createFromFormat('Y-m-d', $res['inspection_date']);
                                echo "<td>" . ($date ? $date->format('d-m-Y') : '') . "</td>";
                                echo "<td class='dt-center'>"; // Center align action

                                if (isset($res['status']) && strtolower($res['status']) == 'completed') { // Case-insensitive check
                                    // VIEW button: No fill-form-btn class, no data-attributes for geo-check
                                    echo "<a href='view_anganwadi_report.php?id=" . $res['id'] . "' class='action-buttons view-info' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>";
                                } else {
                                    // FILL FORM button: Add fill-form-btn class and data-attributes for geo-check
                                    echo "<a href='anganwadi_inseption.php?id=" . $res['id'] . "' " .
                                        "class='action-button view-info fill-form-btn' " . // fill-form-btn class is essential for JS
                                        "data-master-lat='" . htmlspecialchars($res['master_latitude'] ?? '') . "' " .
                                        "data-master-lon='" . htmlspecialchars($res['master_longitude'] ?? '') . "' " .
                                        "title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo '<tr><td colspan="6" class="text-center">आज कोणतीही भेट नाही.</td></tr>';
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
                                                <caption style="align:center; color:Red;"><h3 class="h">आरोग्य केंद्र चेक लिस्ट-रिपोर्ट</h3></caption>
                                                    <table id="arogyaTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                                                        <style>
                                                            .h{
                                                                text-align: center !important;
                                                                color: #4a449b !important;
                                                                font-weight: 600;
                                                            }
                                                        </style>
                                                        <thead>
                                                            <tr>
                                                                <th class="dt-center">अ. क्र.</th>
                                                                <th>तालुका</th>
                                                                <th>आरोग्य केंद्र नाव</th>
                                                                <th>भेट दिनांक</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php
                                                            $i_arogya = 1;
                                                            $today_sql = $conn->real_escape_string($today);
                                                            // Apply user filter if needed for Arogya Kendra
                                                            $user_filter_sql_akv = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : ''; // Adjust column 'inspection_officer' if needed for this table
                                                            $sql_arogya = "SELECT id, arogya_kendra_name, taluka, inspection_date, status FROM arogya_kendra_visit WHERE inspection_date = '$today_sql' $user_filter_sql_akv";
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
                                                                echo '<tr><td colspan="5" class="text-center">आज आरोग्य केंद्राची कोणतीही भेट नाही.</td></tr>';
                                                            }
                                                            if ($result_arogya) $result_arogya->free(); // Free result set
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Table Container 2: Upakendra -->
                                            <?php $i_upa = 1;
    $today_sql = date('Y-m-d'); // Ensuring proper format for today's date
    $user_filter_sql_hsi = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';

    $sql_upa = "SELECT id, phc_name, upakendra_name, taluka, team_number, team_leader, inspection_date, status 
                FROM health_subcenter_inspection 
                WHERE inspection_date = '$today_sql' $user_filter_sql_hsi";

    echo "<!-- Debug SQL: " . $sql_upa . " -->"; // Print SQL for debugging

    $result_upa = $conn->query($sql_upa);

    if (!$result_upa) {
        die("<p style='color: red;'>SQL Error: " . $conn->error . "</p>");
    } else {
        // echo "<p style='color: green;'>Query executed successfully. Rows found: " . $result_upa->num_rows . "</p>";
    }?>
                                            <div id="upakendraTableContainer" class="table-container">
        <div class="table-responsive">
            <caption><h3 class="h">उपकेंद्र चेक लिस्ट-रिपोर्ट</h3></caption>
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_upa->num_rows > 0) {
                        while ($row = $result_upa->fetch_assoc()) {
                            echo "<!-- Debug Row Data: " . print_r($row, true) . " -->"; // Debug each row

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
                        echo '<tr><td colspan="8" class="text-center">आज उपकेंद्राची कोणतीही भेट नाही.</td></tr>';
                    }
                    if ($result_upa) $result_upa->free();
                    ?>
                </tbody>
            </table>
        </div>
    </div>


                                        <?php elseif ($_SESSION['department'] == "4"): ?>
        <div class="table-responsive">
            <table id="dataTableToday4" class="display nowrap table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>अ. क्र.</th>
                        <th>तालुका</th>
                        <th>ग्रामपंचायत</th>
                        <th>भेट दिनांक</th>
                        <th>गावाचे नाव</th>
                        <th>अधिकाऱ्याचे नाव</th>
                        <th>मोबाईल क्र.</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 1;
                        $today_sql = $conn->real_escape_string($today);
                        // Apply user filter if needed
                        $user_filter_sql = !empty($user_id_safe) ? " AND inspection_officer='$user_id_safe'" : '';
                        $query = mysqli_query($conn, "SELECT * FROM gp_visit_details WHERE general_inspection_date = '$today_sql' $user_filter_sql") or die("Error GP Visit Query: ".$conn->error);
                        
                        if(mysqli_num_rows($query) > 0) {
                            while ($res = mysqli_fetch_assoc($query)) {
                                echo "<tr>";
                                echo "<td class='text-center'>" . $i++ . "</td>";
                                echo "<td>" . htmlspecialchars($res['taluka']) . "</td>";
                                echo "<td>" . htmlspecialchars($res['grampanchayat_name']) . "</td>";
                                $date = DateTime::createFromFormat('Y-m-d', $res['general_inspection_date']);
                                echo "<td>" . ($date ? $date->format('d-m-Y') : '') . "</td>";
                                echo "<td>" . htmlspecialchars($res['village_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($res['sarpanch_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($res['sarpanch_mobile']) . "</td>";
                                echo "<td class='dt-center'>";
                                
                                if (isset($res['status']) && strtolower($res['status']) == 'completed') {
                                    echo "<a href='view_gp_visit_report.php?id=" . $res['id'] . "' class='action-buttons' title='उद्धिष्टची माहिती पहा'><i class='fas fa-eye'></i>उद्धिष्टची माहिती पहा</a>";
                                } else {
                                    echo "<a href='gp_visit_form.php?id=" . $res['id'] . "' class='action-button' title='उद्धिष्टची माहिती भरा'><i class='fas fa-pen-to-square'></i>उद्धिष्टची माहिती भरा</a>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo '<tr><td colspan="8" class="text-center">आज कोणतीही ग्रामपंचायत भेट नाही.</td></tr>';
                        }
                        if($query) mysqli_free_result($query);
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
                                     <?php  ?>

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
                console.warn('DataTables Error:', message);
            });
            
            // Check if DataTable is already initialized and destroy if it is
             if ($.fn.DataTable.isDataTable('#' + tableId)) {
                $('#' + tableId).DataTable().destroy();
            }

            $('#' + tableId).DataTable({
                responsive: true,
                // NO Export buttons for the dashboard "Today" tables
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
                   { targets: [-1], orderable: false, searchable: false } // Disable sort/search on Action column
                ]
            });
             // Adjust columns after initialization, especially if it was hidden
            // Use timeout to ensure rendering is complete
            setTimeout(function() {
                 if ($.fn.DataTable.isDataTable('#' + tableId)) { // Check again inside timeout
                    $('#' + tableId).DataTable().columns.adjust().responsive.recalc();
                 }
             }, 50); // Small delay
        }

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
        $(document).on('click', '.fill-form-btn', function(e) {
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
                function(position) { // Success callback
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
                function(error) { // Error callback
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

        // Function to switch tables for Department 3
        function showTable(type) {
            const arogyaContainer = document.getElementById('arogyaTableContainer');
            const upakendraContainer = document.getElementById('upakendraTableContainer');
            const btnArogya = document.getElementById('btnShowArogya');
            const btnUpakendra = document.getElementById('btnShowUpakendra');

            if (type === 'arogya') {
                arogyaContainer.classList.add('active');
                upakendraContainer.classList.remove('active');
                btnArogya.classList.add('active', 'btn-primary');
                btnArogya.classList.remove('btn-secondary');
                btnUpakendra.classList.remove('active', 'btn-primary');
                btnUpakendra.classList.add('btn-secondary');

                initializeDataTable('arogyaTable'); // Initialize or reinitialize
            } else if (type === 'upakendra') {
                arogyaContainer.classList.remove('active');
                upakendraContainer.classList.add('active');
                btnArogya.classList.remove('active', 'btn-primary');
                btnArogya.classList.add('btn-secondary');
                btnUpakendra.classList.add('active', 'btn-primary');
                btnUpakendra.classList.remove('btn-secondary');

                initializeDataTable('upakendraTable'); // Initialize or reinitialize
            }
        }

        $(document).ready(function() {
            // Initialize the default visible table on page load
            <?php if ($_SESSION['department'] == "1" || $_SESSION['department'] == "2"): ?>
                initializeDataTable('dataTableToday');
            <?php elseif ($_SESSION['department'] == "3"): ?>
                // Initialize the initially active table (Arogya)
                initializeDataTable('arogyaTable');
                // NOTE: The 'upakendraTable' will be initialized when its button is clicked via showTable()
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