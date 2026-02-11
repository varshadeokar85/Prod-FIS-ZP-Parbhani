    <?php
    session_start();
    include('include/conn.php');

    // --- Card Link Logic ---
    // Default to '#'
    $DownTrackingPage = "#";

    // Specific pages for Dept 1 and 2
    if (isset($_SESSION['department'])) { // Check if department is set
        if ($_SESSION['department'] == "1") {
            $DownTrackingPage = "school_report_tracking.php";
        } elseif ($_SESSION['department'] == "2") {
            $DownTrackingPage = "anganwadi_report_tracking.php";
        }elseif ($_SESSION['department'] == "5") {
            $DownTrackingPage = "vaternary_downTrack.php";
        }
        elseif ($_SESSION['department'] == "4") {
            $DownTrackingPage = "gp_downTrack.php";
        }
        // Dept 3 and others will keep the default "#" from above
    }
    // --- End Card Link Logic ---


    // --- User Specific Condition (REMOVED from CARD COUNT QUERIES below) ---
    // We *keep* the $user_id_safe definition in case it's needed elsewhere (e.g., tables),
    // but we WON'T use it in the card count queries anymore.
    $user_id_safe = "";
    if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
        $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
    }
    // --- End User Specific Condition ---

    $today = date('Y-m-d'); // Define today's date once

    // --- Department Check (Important for safety) ---
    if (!isset($_SESSION['department']) || empty($_SESSION['department'])) {
        // Handle cases where department is not set in session
        // Redirect to login or show an error message
        // For now, we'll set default counts to avoid errors, but you should implement proper handling.
        $_SESSION['department'] = null; // Or some default/error indicator
        // die("Department information is missing. Please log in again."); // Example error handling
    }
    $department = $_SESSION['department']; // Use a local variable for clarity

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
            /* --- Your Existing CSS --- */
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
            .action-button i, .action-buttons i { margin-right: 5px; }


            .card-spacing { margin-left: -0.75rem; margin-right: -0.75rem; }
            .card-spacing>.col-md { padding-left: 0.75rem; padding-right: 0.75rem; }
            .alert-secondary { display: none !important; }

            .card-stats .card-body .numbers p.card-category {
                margin-bottom: 5px;
                font-size: 16px;
                white-space: nowrap;
            }
            .card-stats .card-body .numbers h4.card-title {
                margin: 0;
                font-size: 20px;
                white-space: nowrap;
            }
            .card-stats a {
                text-decoration: none;
                color: white;
                display: block;
            }
            footer{
                position: fixed !important;
                bottom: 0;
                width: 100%;
            }

            .card-dept3 { padding: 0px; }
            .card-dept3 a { text-decoration: none; color: white; }
            .card-dept3 .card-body-dept3 { padding: 12px; }
            .card-dept3 .card-top { text-align: center; border-bottom: 1px solid rgba(255, 255, 255, 0.2); padding-bottom: 8px; margin-bottom: 8px; color: white; }
            .card-dept3 .card-top .row { align-items: center; }
            .card-dept3 .card-top .card-category-dept3 { margin: 0; font-size: 16px; text-align: center; white-space: nowrap; }
            .card-dept3 .card-top .card-title-dept3 { margin: 0; font-size: 18px; white-space: nowrap; }
            .card-dept3 .card-bottom { display: flex; justify-content: space-between; text-align: center; font-size: 14px; }
            .card-dept3 .card-bottom > div { width: 50%; }
            .card-dept3 .card-bottom span { display: block; }

            .dt-center { text-align: center; }
            .table-container { display: none; }
            .table-container.active { display: block; }
            .btn-dept3 { margin-right: 5px; }
            .btn-dept3.active { background-color: #0056b3; border-color: #0056b3; }
            .card-purn-green { background-color: #28a745 !important; color: #ffffff !important; border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); }
            .card-purn-green .card-body, .card-purn-green .card-body-dept3, .card-purn-green .card-title, .card-purn-green .card-category, .card-purn-green .card-title-dept3, .card-purn-green .card-category-dept3, .card-purn-green .card-bottom a { color: #ffffff !important; }
            .card-purn-green .card-bottom a:hover { color: #c9f7cf !important; text-decoration: underline; }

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
                        <h3 class="fw-bold mb-3">डॅशबोर्ड</h3>
                        <div class="card-spacing">
                            <div class="row justify-content-center">
                                <!-- Card 1: Total Visits -->
                                <div class="col-6 col-md-2">
                                    <?php
                                        $total_tours_display = "0";
                                        $arogyaCount_total = 0;
                                        $upaCount_total = 0;
                                        // REMOVED USER FILTERING FOR CARD COUNTS

                                        if ($department == "1") {
                                            // Count ALL records for department 1
                                            $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM school_visit WHERE 1");
                                        } elseif ($department == "2") {
                                            // Count ALL records for department 2
                                            $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM anganwadi_inspection WHERE 1");
                                        } elseif ($department == "4") {
                                            // Count ALL records for department 2
                                            $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM gp_visit WHERE 1");
                                        }
                                        elseif ($department == "5") {
                                            // Count ALL records for department 2
                                            $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM veterinary_visit WHERE 1");
                                        } elseif ($department == "3") {
                                            // Count ALL records for department 3 tables
                                            $queryExpense1 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM health_subcenter_inspection WHERE 1");
                                            $queryExpense2 = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM arogya_kendra_visit WHERE 1");

                                            if ($queryExpense1 && $queryExpense2) {
                                                $fetchExpense1 = mysqli_fetch_assoc($queryExpense1);
                                                $fetchExpense2 = mysqli_fetch_assoc($queryExpense2);
                                                $arogyaCount_total = (int)($fetchExpense2['cnt'] ?? 0);
                                                $upaCount_total = (int)($fetchExpense1['cnt'] ?? 0);
                                                $total_tours_display = $upaCount_total + $arogyaCount_total;
                                            } else { $total_tours_display = "Error"; }
                                        } elseif ($department == "5") {
                                            // Count ALL records for department 2
                                            $queryExpense = mysqli_query($conn, "SELECT COUNT(*) AS 'cnt' FROM veterinary_visit WHERE 1");
                                        } else {
                                            // Handle other/invalid departments or default
                                            $queryExpense = false;
                                            $total_tours_display = 0;
                                        }

                                        // Process result for Dept 1 & 2
                                        if ($department != "3" && $queryExpense) {
                                            $fetchExpense = mysqli_fetch_assoc($queryExpense);
                                            $total_tours_display = (int)($fetchExpense['cnt'] ?? 0);
                                        } elseif ($department != "3" && !$queryExpense && $department != null) { // Avoid error if dept is null
                                            $total_tours_display = "Error";
                                        }
                                    ?>
                                    <div class="card card-stats card-primary card-round <?php echo ($department == '3') ? 'card-dept3' : ''; ?>">
                                        <?php if ($department == "3"): ?>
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
                                        <?php else: // Departments 1, 2, or others ?>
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
                                        // REMOVED USER FILTERING FOR CARD COUNTS

                                        if ($department == "1") {
                                            $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date = '$today' AND status != 'completed'");
                                        } elseif ($department == "2") {
                                            $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date = '$today' AND status != 'completed'");
                                        }elseif ($department == "4") {
                                            $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit WHERE inspection_date = '$today' AND status != 'completed'");
                                        } elseif ($department == "5") {
                                            $queryMembers = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date = '$today' AND status != 'completed'");
                                        } elseif ($department == "3") {
                                            $queryMembers1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date = '$today' AND status != 'completed'");
                                            $queryMembers2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date = '$today' AND status != 'completed'");

                                            if ($queryMembers1 && $queryMembers2) {
                                                $fetchMembers1 = mysqli_fetch_assoc($queryMembers1);
                                                $fetchMembers2 = mysqli_fetch_assoc($queryMembers2);
                                                $arogyaCount_today = (int)($fetchMembers2['cnt'] ?? 0);
                                                $upaCount_today = (int)($fetchMembers1['cnt'] ?? 0);
                                                $today_count_display = $upaCount_today + $arogyaCount_today;
                                            } else { $today_count_display = "Error"; }
                                        } else {
                                            $queryMembers = false;
                                            $today_count_display = 0;
                                        }

                                        if ($department != "3" && $queryMembers) {
                                            $fetchMembers = mysqli_fetch_assoc($queryMembers);
                                            $today_count_display = (int)($fetchMembers['cnt'] ?? 0);
                                        } elseif ($department != "3" && !$queryMembers && $department != null) {
                                            $today_count_display = "Error";
                                        }
                                    ?>
                                    <div class="card card-stats card-warning card-round <?php echo ($department == '3') ? 'card-dept3' : ''; ?>">
                                        <?php if ($department == "3"): ?>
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
                                        <?php else: // Departments 1, 2, or others ?>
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
                                        // REMOVED USER FILTERING FOR CARD COUNTS

                                        if ($department == "1") {
                                            $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE status='Completed'");
                                        } elseif ($department == "2") {
                                            $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE status='Completed'");
                                            } elseif ($department == "4") {
                                            $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit WHERE status='Completed'");
                                            } elseif ($department == "5") {
                                            $queryStaff = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE status='Completed'");
                                        } elseif ($department == "3") {
                                            $queryStaff1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE status='Completed'");
                                            $queryStaff2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE status='Completed'");

                                            if ($queryStaff1 && $queryStaff2) {
                                                $fetchStaff1 = mysqli_fetch_assoc($queryStaff1);
                                                $fetchStaff2 = mysqli_fetch_assoc($queryStaff2);
                                                $arogyaCount_completed = (int)($fetchStaff2['cnt'] ?? 0);
                                                $upaCount_completed = (int)($fetchStaff1['cnt'] ?? 0);
                                                $completed_count_display = $upaCount_completed + $arogyaCount_completed;
                                            } else { $completed_count_display = "Error"; }
                                        } else {
                                            $queryStaff = false;
                                            $completed_count_display = 0;
                                        }

                                        if ($department != "3" && $queryStaff) {
                                            $fetchStaff = mysqli_fetch_assoc($queryStaff);
                                            $completed_count_display = (int)($fetchStaff['cnt'] ?? 0);
                                        } elseif ($department != "3" && !$queryStaff && $department != null) {
                                            $completed_count_display = "Error";
                                        }
                                    ?>
                                    <div class="card card-stats card-round card-purn-green <?php echo ($department == '3') ? 'card-dept3' : ''; ?>">
                                    <?php if ($department == "3"): ?>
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
                                        <?php else: // Departments 1, 2, or others ?>
                                        <a href="<?php echo $DownTrackingPage; ?>?filter=completed">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-3">
                                                        <div class="icon-big text-center"><i class="fas fa-check-circle"></i></div> <!-- Changed Icon -->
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
                                        // REMOVED USER FILTERING FOR CARD COUNTS

                                        if ($department == "1") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                        } elseif ($department == "2") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            } elseif ($department == "4") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                    } elseif ($department == "5") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                    
                                        } elseif ($department == "3") {
                                            $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date > '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");

                                            if ($queryMreq1 && $queryMreq2) {
                                                $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                                $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                                $arogyaCount_upcoming = (int)($fetchMreq2['cnt'] ?? 0);
                                                $upaCount_upcoming = (int)($fetchMreq1['cnt'] ?? 0);
                                                $upcoming_count_display = $upaCount_upcoming + $arogyaCount_upcoming;
                                            } else { $upcoming_count_display = "Error"; }
                                        } else {
                                            $queryMreq = false;
                                            $upcoming_count_display = 0;
                                        }

                                        if ($department != "3" && $queryMreq) {
                                            $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                            $upcoming_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                        } elseif ($department != "3" && !$queryMreq && $department != null) {
                                            $upcoming_count_display = "Error";
                                        }
                                    ?>
                                    <div class="card card-stats card-info card-round <?php echo ($department == '3') ? 'card-dept3' : ''; ?>">
                                        <?php if ($department == "3"): ?>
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
                                        <?php else: // Departments 1, 2, or others ?>
                                        <a href="<?php echo $DownTrackingPage; ?>?filter=upcoming">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-3">
                                                        <div class="icon-big text-center"><i class="fas fa-calendar-alt"></i></div> <!-- Changed Icon -->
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
                                        // REMOVED USER FILTERING FOR CARD COUNTS

                                        if ($department == "1") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM school_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                        } elseif ($department == "2") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM anganwadi_inspection WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            } elseif ($department == "4") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM gp_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            } elseif ($department == "5") {
                                            $queryMreq = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM veterinary_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            
                                        } elseif ($department == "3") {
                                            $queryMreq1 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");
                                            $queryMreq2 = mysqli_query($conn, "SELECT COUNT(*) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date < '$today' AND (status = '' OR status IS NULL OR status = 'Pending')");

                                            if ($queryMreq1 && $queryMreq2) {
                                                $fetchMreq1 = mysqli_fetch_assoc($queryMreq1);
                                                $fetchMreq2 = mysqli_fetch_assoc($queryMreq2);
                                                $arogyaCount_pending = (int)($fetchMreq2['cnt'] ?? 0);
                                                $upaCount_pending = (int)($fetchMreq1['cnt'] ?? 0);
                                                $pending_count_display = $upaCount_pending + $arogyaCount_pending;
                                            } else { $pending_count_display = "Error"; }
                                        } else {
                                            $queryMreq = false;
                                            $pending_count_display = 0;
                                        }

                                        if ($department != "3" && $queryMreq) {
                                            $fetchMreq = mysqli_fetch_assoc($queryMreq);
                                            $pending_count_display = (int)($fetchMreq['cnt'] ?? 0);
                                        } elseif ($department != "3" && !$queryMreq && $department != null) {
                                            $pending_count_display = "Error";
                                        }
                                    ?>
                                    <div class="card card-stats card-danger card-round <?php echo ($department == '3') ? 'card-dept3' : ''; ?>">
                                        <?php if ($department == "3"): ?>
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
                                        <?php else: // Departments 1, 2, or others ?>
                                        <a href="<?php echo $DownTrackingPage; ?>?filter=incomplete">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-3">
                                                        <div class="icon-big text-center"><i class="fas fa-exclamation-triangle"></i></div> <!-- Changed Icon -->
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
                        </div> 
                        <?php
                        $hodDepartmentId = $_SESSION['department']; // Initialize to null
                        $hodDepartmentName = null; // Initialize department name to null
                        $deptNameStmt = mysqli_prepare($conn, "SELECT department FROM departments WHERE id = ? LIMIT 1");

                        if ($deptNameStmt) {
                            mysqli_stmt_bind_param($deptNameStmt, "s", $hodDepartmentId); // Assuming dept_id is varchar like user's department column. Change 's' to 'i' if it's an integer.
                            mysqli_stmt_execute($deptNameStmt);
                            $deptNameResult = mysqli_stmt_get_result($deptNameStmt);
                    
                            if ($deptNameRow = mysqli_fetch_assoc($deptNameResult)) {
                                $hodDepartmentName = $deptNameRow['department']; // Assign the fetched department name
                            } else {
                                // Department ID found in users table, but no matching department in departments table.
                                // Log this potential data inconsistency, but maybe allow proceeding using the ID as fallback.
                                error_log("Warning: Could not find department name for department ID: " . $hodDepartmentId . " (User ID: " . $loggedInUserId . ")");
                                // $hodDepartmentName remains null, we can handle this in the HTML title later
                            }
                            mysqli_free_result($deptNameResult);
                            mysqli_stmt_close($deptNameStmt);
                        } else {
                            // Failed to prepare the query to get the department name
                            $error_message = "Failed to prepare department name query: (" . mysqli_errno($conn) . ") " . mysqli_error($conn);
                            // Log the error, but don't necessarily die. The report might still work, just without the name.
                            error_log($error_message);
                            // $hodDepartmentName remains null
                        } 
                        ?>

                        <?php if ($department == "1" || $department == "2"): ?> 

                            <div class="row">
                        

                        
                        <?php if ($department == "1"): ?>
                            
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <div class="card-header">
                                                <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                            </div>
                                            <!-- <select>        <?php
                                                            $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka_villages ");
                                                            while ($row = mysqli_fetch_assoc($query)) {
                                                                $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                                echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                            }
                                                            ?>  
                                                            </select> -->
                                                                                    
                                            <hr style="margin :0px">
                                            <iframe style="width: 100%; height: 435px; border: none;"
                                                id="reportDept" src="pendingreportSchool.php"></iframe>
                                        </div>
                                    </div>
                                    <script>
                                        // Resize iframe dynamically
                                        function resizeIframe() {
                                            let iframe = document.getElementById('reportDept');
                                            // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                        }
                    
                                        document.getElementById('reportDept').addEventListener('load', resizeIframe);
                                    </script>
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <!--
                                        <div class="card-header">
                        <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
                    </div> -->

                                    <div class="col-sm-12 col-md-10 mt-2 my-2 m-1">
                                        <label for="Department">भौतिक सुविधा</label>
                                        <select class="form-select" id="facility" name="facility" onchange="showfacility()" required>
                                            <option selected value="">सर्व</option>

                                            <option value="q13">We Learn English (वेळ: 10:15 ते 10:45) Radio Program व सराव</option>
                                            <option value="q12"> प्रत्येक वर्गात घड्याळी अर्धा तास मूकवाचन उपक्रम चालतो का? (वेळ: 3:45 ते 4:15)</option>
                                            <option value="q14">चला शिकूया प्रयोगातून विज्ञान व आनंददायी शनिवार.</option>
                                            <option value="q15">नियमित वर्गप्रक्रियेत विज्ञान प्रयोगशाळा/विज्ञान पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q16">वर्गप्रक्रियेत भाषा, गणित, इंग्रजी व इतर साहित्य पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q17">वर्ग प्रक्रियेत स्वयं अध्ययन, पिअर लर्निंग , ग्रुप लर्निंग पद्धतीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q18">कार्यानुभव, कला, आरोग्य व शारीरिक शिक्षण हे विषय प्रत्यक्षात होतात का? ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q19">प्रत्येक विद्यार्थ्याच्या स्तरानुसार गृहपाठ देऊन तपासणे. ( कार्यरत शिक्षक संख्येनुसार )</option>
                                            <option value="q20">प्रत्येक वर्गात ग्रंथालय/वाचन कोपरा उपलब्ध.</option>
                                            <option value="q22">जून 2024 पासून प्रत्येक महिन्याचे SMC बैठक इतिवृत्त उपलब्ध आहे.</option>
                                            <option value="q23">प्रत्येक शुक्रवारी प्रत्येक अंगणवाडीला एका शिक्षकाची घड्याळी 1 तास भेट होते.</option>
                                            <option value="q24">शिक्षण परिषदेतील विषयाची वर्गात प्रत्यक्ष अंमलबजावणी. ( कार्यरत शिक्षक संख्येनुसार )</option>


                                        </select>
                                    </div>

                                    </form>

                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="facilityGraph_db.php"></iframe>

                                    <!-- Card With Icon States Color -->
                                </div>
                            </div>
    <div class="col-sm-12 col-md-6 newone">
        <div class="card card-stats card-round">
            <form id="schoolchart" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                <div class="col-sm-12 col-md-10 mt-2 mb-2">
                    <label for="schooltaluka" class="form-label">तालुका निवडा:</label>
                    <select class="form-select" id="schooltaluka" name="buildingTaluka">
                        <option value="">सर्व</option>
                        <?php
                        include('include/conn.php');
                        if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                            $query = "SELECT DISTINCT Taluka FROM VeterinaryDispensary WHERE Taluka IS NOT NULL AND Taluka != '' ORDER BY Taluka ASC";
                            $result = $conn->query($query);
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    $selected = (isset($_GET['buildingTaluka']) && $_GET['buildingTaluka'] === $row['Taluka']) ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($row['Taluka'], ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($row['Taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                                $result->free();
                            } else {
                                error_log("Error fetching talukas: " . $conn->error);
                                echo '<option value="">Error loading talukas</option>';
                            }
                        } else {
                            error_log("Database connection failed for taluka dropdown.");
                            echo '<option value="">Database connection failed</option>';
                        }
                        ?>
                    </select>
                </div>
            </form>
            <hr style="margin: 0px">
            <div id="loading" style="text-align: center; padding: 10px; display: none;">Loading...</div>
            <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                    id="sChartFrame"
                    src="school_chart.php?buildingTaluka=<?php echo isset($_GET['buildingTaluka']) ? urlencode($_GET['buildingTaluka']) : 'Gangakhed'; ?>"></iframe>
        </div>
    </div>

    <script>
        document.getElementById('schooltaluka').addEventListener('change', function() {
            const taluka = this.value;
            const iframe = document.getElementById('sChartFrame');
            const loading = document.getElementById('loading');
            
            // Show loading indicator
            loading.style.display = 'block';
            iframe.style.display = 'none';
            
            // Update iframe src
            iframe.src = 'school_chart.php?buildingTaluka=' + encodeURIComponent(taluka);
            
            // Handle iframe load
            iframe.onload = function() {
                loading.style.display = 'none';
                iframe.style.display = 'block';
                console.log('Iframe loaded for taluka: ' + taluka);
            };
            
            // Handle iframe errors
            iframe.onerror = function() {
                loading.style.display = 'none';
                console.error('Error loading iframe for taluka: ' + taluka);
                alert('Failed to load chart. Please check the console for errors.');
            };
        });
    </script>
                        <?php endif; ?>

                        <?php if ($department == "2"): ?>

                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreport.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>
                        
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <form id="buildingChartForm" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                                        <div class="col-sm-12 col-md-10 mt-2 mb-2">
                                            <label for="buildingTalukaSelect" class="form-label">तालुका निवडा:</label>
                                            <select class="form-select" id="buildingTalukaSelect" name="buildingTaluka">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php');
                                                if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                                                    $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
                                                    $result = $conn->query($query);

                                                    if ($result) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo '<option value="' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                                        }
                                                        $result->free(); // Free result set
                                                    } else {
                                                        error_log("Error fetching talukas for building chart dropdown: " . $conn->error);
                                                    }
                                                } else {
                                                    error_log("Database connection failed for building chart dropdown.");
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="buildingChartFrame"
                                        src="anganwadi_building_chart.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Ensure the DOM is fully loaded before running the script
                                document.addEventListener('DOMContentLoaded', function() {
                                    const talukaSelect = document.getElementById('buildingTalukaSelect');
                                    const chartFrame = document.getElementById('buildingChartFrame');
                                    const baseChartUrl = 'anganwadi_building_chart.php'; // Base URL of your chart page

                                    if (talukaSelect && chartFrame) {
                                        talukaSelect.addEventListener('change', function() {
                                            const selectedTaluka = this.value; // Get the selected taluka value
                                            let newSrc = baseChartUrl;

                                            if (selectedTaluka) {
                                                // If a specific taluka is selected, add it as a URL parameter
                                                newSrc += `?taluka=${encodeURIComponent(selectedTaluka)}`;
                                            }
                                            // Else (if "All Talukas" is selected, value is ""), use the base URL

                                            // Update the iframe's src attribute to reload it with the new parameter
                                            chartFrame.src = newSrc;
                                            console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                        });
                                    } else {
                                        console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                    }
                                });

                                document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                    let selectedTaluka = this.value;
                                    let iframe = document.getElementById('newGraphFrame');
                                    iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka);
                                });
                            </script>

                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round" style="height: 94%;"> <!-- Added height: 100% to the card -->
                                    <form id="newGraphForm" method="GET" class="row">
                                        <div class="col-sm-6 col-md-10 mt-2 my-2 m-1">
                                            <label for="newTalukaSelect">तालुका निवडा:</label>
                                            <select class="form-select" id="newTalukaSelect" name="newTalukaSelect">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php'); // Ensure correct path
                                                $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                                $result = $conn->query($query);
                                                while ($row = $result->fetch_assoc()) {
                                                    echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                                }
                                                $conn->close();
                                                ?>
                                            </select>
                                        </div>
                                    </form>

                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="newGraphFrame" src="no.php"></iframe>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <form id="childrenchart" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                                        <div class="col-sm-12 col-md-10 mt-2 mb-2">
                                            <label for="childrentaluka" class="form-label">तालुका निवडा:</label>
                                            <select class="form-select" id="childrentaluka" name="buildingTaluka">
                                                <option value="">सर्व</option>
                                                <?php
                                                include('include/conn.php');
                                                if ($conn && $conn instanceof mysqli && !$conn->connect_error) {
                                                    $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
                                                    $result = $conn->query($query);

                                                    if ($result) {
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo '<option value="' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['taluka'], ENT_QUOTES, 'UTF-8') . '</option>';
                                                        }
                                                        $result->free(); // Free result set
                                                    } else {
                                                        error_log("Error fetching talukas for building chart dropdown: " . $conn->error);
                                                    }
                                                } else {
                                                    error_log("Database connection failed for building chart dropdown.");
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                    <hr style="margin: 0px">
                                    <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                        id="ChartFrame"
                                        src="graph_yash.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Ensure the DOM is fully loaded before running the script
                                document.addEventListener('DOMContentLoaded', function() {
                                    const talukaSelect = document.getElementById('childrentaluka');
                                    const chartFrame = document.getElementById('ChartFrame');
                                    const baseChartUrl = 'graph_yash.php'; // Base URL of your chart page

                                    if (talukaSelect && chartFrame) {
                                        talukaSelect.addEventListener('change', function() {
                                            const selectedTaluka = this.value; // Get the selected taluka value
                                            let newSrc = baseChartUrl;

                                            if (selectedTaluka) {
                                                // If a specific taluka is selected, add it as a URL parameter
                                                newSrc += `?taluka=${encodeURIComponent(selectedTaluka)}`;
                                            }
                                            // Else (if "All Talukas" is selected, value is ""), use the base URL

                                            // Update the iframe's src attribute to reload it with the new parameter
                                            chartFrame.src = newSrc;
                                            console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                        });
                                    } else {
                                        console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                    }
                                });

                                document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                    let selectedTaluka = this.value;
                                    let iframe = document.getElementById('newGraphFrame');
                                    iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka);
                                });
                            </script>
                        <?php endif; ?>



                        </div>
                    </div> <!-- End row -->

                            <?php endif; ?>             

                            <?php if ($department == "3"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportArogya.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – औषध वाटप कक्ष  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="aushadh_graph.php"
                                                data-src="aushadh_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – प्रसूती कक्ष होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="rooms_graph.php"
                                                data-src="rooms_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – सवसाधारण मािहती होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeGeneralGraph" src="general_information_graph.php"
                                                data-src="general_information_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeArogyaGraph" src="monthly_heath_graph.php"
                                                data-src="monthly_heath_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – इतर होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" data-src="other_graph.php" src="other_graph.php"></iframe>
                                        </div>
                                    </div> -->



                                    <!-- //Subcenter Graphs -->
    <!-- 
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="parisar_graph.php"
                                                data-src="parisar_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upseva_graph.php"
                                                data-src="upseva_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">अंतर्गत व बाह्य स्वच्छता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="bahsaw_graph.php"
                                                data-src="bahsaw_graph.php"></iframe>
                                        </div>
                                    </div>
    -->
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="vyavsta_graph.php"
                                                data-src="vyavsta_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">रुग्ण तपासणी कक्ष – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="rugna_graph.php"
                                                data-src="rugna_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">मनुष्यबळ उपलब्धता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="manforce_graph.php"
                                                data-src="manforce_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">औषधी व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upaushadh_graph.php"
                                                data-src="upaushadh_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="sathrog_graph.php"
                                                data-src="sathrog_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="uprecord_graph.php"
                                                data-src="uprecord_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>

                              <?php if ($department == "4"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportGrampanchayat.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आधिक व्यवहारात नंदशवनास आलेली नियमबाह्यता	-  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                                                              <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="GramfacilityGraph_db.php"></iframe>

                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">ग्रामपंचायतीने खरेदीसाठी मान्यता ठरली आहे काय - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="q2_graph.php"
                                                data-src="q2_graph.php"></iframe>
                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">खरेदी करण्यासाठी नियमाप्रमाणे दरपत्रके मागवली होती - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeGeneralGraph" src="q2_graph_db.php"
                                                data-src="q2_graph_db.php"></iframe>
                                        </div>
                                    </div>


                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeArogyaGraph" src="monthly_heath_graph.php"
                                                data-src="monthly_heath_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – इतर होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" data-src="other_graph.php" src="other_graph.php"></iframe>
                                        </div>
                                    </div> -->



                                    <!-- //Subcenter Graphs -->
    <!-- 
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="parisar_graph.php"
                                                data-src="parisar_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upseva_graph.php"
                                                data-src="upseva_graph.php"></iframe>
                                        </div>
                                    </div>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">अंतर्गत व बाह्य स्वच्छता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="bahsaw_graph.php"
                                                data-src="bahsaw_graph.php"></iframe>
                                        </div>
                                    </div>
    -->
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">खरेदी केलेल्या साठहत्याच्या नमुना ९, १५ व १६ मधील नोंदी घेण्यात आले आहेत काय – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="q4_graph.php"
                                                data-src="vyavsta_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">रुग्ण तपासणी कक्ष – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="rugna_graph.php"
                                                data-src="rugna_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">मनुष्यबळ उपलब्धता – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="manforce_graph.php"
                                                data-src="manforce_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">औषधी व्यवस्थापन – होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="upaushadh_graph.php"
                                                data-src="upaushadh_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="sathrog_graph.php"
                                                data-src="sathrog_graph.php"></iframe>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर – उपलब्ध आहे का?</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="graphFrameExp" src="uprecord_graph.php"
                                                data-src="uprecord_graph.php"></iframe>
                                        </div>
                                    </div> -->

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>


                                  <?php if ($department == "5"): ?>
                                <div class="row">
                                    <!-- Global Taluka Filter -->
                                    <div class="col-6 mb-3">
                                        <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                                        <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                            <option value="">सर्व</option>
                                            <?php
                                            include('include/conn.php');
                                            $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                            $result = $conn->query($query);
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                            }
                                            $conn->close();
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6 mb-3">
                                        </div>
                                        <div class="col-sm-12 col-md-6 newone">
                                <div class="card card-stats card-round">
                                    <div class="card-header">
                                        <h4 class="card-title">सर्वाधिक अपूर्ण भेटी असलेले अधिकारी (Top Officers with Pending Visits) <?php echo ' - (' . htmlspecialchars($hodDepartmentName) . ')';?></h4>
                                    </div>
                                                    <?php
                                                    // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                    // while ($row = mysqli_fetch_assoc($query)) {
                                                    //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    //     echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                    // }
                                                    ?>                                  
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 435px; border: none;"
                                        id="reportDept" src="pendingreportPashu.php"></iframe>
                                </div>
                            </div>
                            <script>
                                // Resize iframe dynamically
                                function resizeIframe() {
                                    let iframe = document.getElementById('reportDept');
                                    // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                                }

                                document.getElementById('reportDept').addEventListener('load', resizeIframe);
                            </script>

                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">विल्हेवाट नोंदवही ठेवण्यात आलेली आहे का -  होय/नाही</h5>
                                            <hr style="margin: 0px">
                                                                              <iframe style="width: 100%; height: 430px; border: none;" id="showpie" src="g1_pashu.php"></iframe>

                                        </div>
                                    </div>


                                    <div class="col-sm-12 col-md-6 newone">
                                        <div class="card card-stats card-round">
                                            <h5 class="text-center mt-3">पशुवैद्यकीय बाह्यरुग्ण नोंदवही अद्यावत आहे - होय/नाही</h5>
                                            <hr style="margin: 0px">
                                            <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                                class="graphFrame" id="iframeRoomsGraph" src="g2_pashu.php"
                                                data-src="g1_pashu.php"></iframe>
                                        </div>
                                    </div>


                                 

                                </div>

                                <script>
                                    document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                                        const selectedTaluka = this.value;
                                        const iframes = document.querySelectorAll('iframe[data-src]');

                                        iframes.forEach((iframe) => {
                                            const baseSrc = iframe.getAttribute('data-src');
                                            const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                                            iframe.src = newSrc;
                                        });
                                    });

                                </script>
                            <?php endif; ?>
                    </div>
                    
                </div>
            </div> 
            
        </div>         <?php include('include/scripts.php'); ?>

            
                    <?php include('include/footer.php'); ?>

    </body>
    </html>