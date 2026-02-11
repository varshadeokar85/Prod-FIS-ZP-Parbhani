<?php
session_start();
include('include/conn.php');

// Function to reset session variables
function resetFilters() {
    unset($_SESSION['fromDate']);
    unset($_SESSION['toDate']);
    // Add other session variable resets if you add more persistent filters later
}

// Check if the reset button was clicked
if (isset($_GET['resetFilters'])) {
    resetFilters();
    header("Location: " . $_SERVER['PHP_SELF']); // Redirect to the same page to clear the GET parameter
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?php include("include/title.php"); ?>

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <style>
        /* ... (Your existing CSS styles - no changes needed here) ... */
        .card a {
            text-decoration: none;
            color: white;
            /* Prevent the link from changing text color */
        }

        .card-body {
            padding: 15px;
        }

        /* Top section: main title and count */
        .card-top {
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 10px;
            margin-bottom: 10px;
            color: white;
        }

        /* Bottom section: split into two equal parts */
        .card-bottom {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .card-bottom>div {
            width: 50%;
            font-weight: bold;
        }

        .card-category {
            margin: 0;
            font-size: 20px;
            text-align: end;
            align-content: center;
        }

        .card-title {
            margin: 0;
            font-size: 20px;
        }

        .card-primary1 {
            background-color: #426cf5;
            color: white;
        }

        #reportDept {
            width: 100%;
            height: 100vh;
            /* Full height */
            border: none;
            overflow: hidden;
            /* Hides scrollbar */
        }

        @media (max-width: 1250px) {
            .card-category {
                text-align: center;
            }

            .newone {
                padding-right: 0px !important;
                margin-left: 10px;
            }
        }

        .card a {
            text-decoration: none;
            color: white;
            /* Keep text color consistent */
        }

        .card-body {
            padding: 12px;
            /* Slightly reduce padding for better fit */
        }

        /* Top section: main title and count */
        .card-top {
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 8px;
            margin-bottom: 8px;
            color: white;
        }

        /* Bottom section: split into two equal parts */
        .card-bottom {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .card-bottom>div {
            width: 50%;
            font-weight: unset;
        }

        /* Adjust font size to fit in one line */
        .card-category {
            margin: 0;
            font-size: 16px;
            /* Reduced for better alignment */
            text-align: end;
            align-content: center;
            white-space: nowrap;
            /* Prevent line break */
        }

        .card-title {
            margin: 0;
            font-size: 18px;
            /* Slightly reduced */
            white-space: nowrap;
            /* Keep number in one line */
        }

        /* Background color for primary card */
        .card-primary1 {
            background-color: #426cf5;
            color: white;
        }

        #reportDept {
            width: 100%;
            height: 100vh;
            /* Full height */
            border: none;
            overflow: hidden;
            /* Hides scrollbar */
        }

        /* Responsive Fixes */
        @media (max-width: 1250px) {
            .card-category {
                text-align: center;
            }

            .newone {
                padding-right: 0px !important;
                margin-left: 10px;
            }

            .card-category,
            .card-title {
                font-size: 14px;
                /* Further reduce font size on smaller screens */
            }
        }

        @media (min-width: 576px) {
            .page-inner {
                padding-right: 10px;
                padding-left: 10px;
            }
        }

        @media (max-width: 1250px) {
            .newone {
                padding-right: 16px !important;
                margin-left: 0;
            }
        }

        .alert-secondary {
            display: none !important;
        }
    </style>
</head>

<body>
    <?php
    // $minDate = '';
    // $maxDate = '';
    // // Find min and max inspection_date from all relevant tables
    // $queries = [
    //     "SELECT MIN(inspection_date) AS min_date FROM anganwadi_inspection",
    //     "SELECT MAX(inspection_date) AS max_date FROM anganwadi_inspection",
    //     "SELECT MIN(inspection_date) AS min_date FROM school_visit",
    //     "SELECT MAX(inspection_date) AS max_date FROM school_visit",
    //     "SELECT MIN(inspection_date) AS min_date FROM arogya_kendra_visit",
    //     "SELECT MAX(inspection_date) AS max_date FROM arogya_kendra_visit",
    //     "SELECT MIN(inspection_date) AS min_date FROM health_subcenter_inspection",
    //     "SELECT MAX(inspection_date) AS max_date FROM health_subcenter_inspection",
    // ];
    
    // $minDates = [];
    // $maxDates = [];
    
    // foreach ($queries as $query) {
    //     $result = mysqli_query($conn, $query);
    //     if ($result) {
    //         $row = mysqli_fetch_assoc($result);
    //         if (isset($row['min_date'])) $minDates[] = $row['min_date'];
    //         if (isset($row['max_date'])) $maxDates[] = $row['max_date'];
    //     }
    // }
    
    // $minDate = !empty($minDates) ? min($minDates) : date('Y-m-01');
    // $maxDate = !empty($maxDates) ? max($maxDates) : date('Y-m-d');
    // $fromDate = $_SESSION['fromDate'] ?? $minDate;
    // $toDate = $_SESSION['toDate'] ?? $maxDate;
    // $fromDate = $_SESSION['fromDate'] ?? date('Y-m-01'); 
    // $fromDate = $_SESSION['fromDate'] ?? date('Y-m-01'); 
    // $toDate = $_SESSION['toDate'] ?? date('Y-m-d');
$fromDate = null;
$toDate = null;

// Apply date filter only if submitted and not reset
if (isset($_GET['fromDate']) && isset($_GET['toDate']) && !isset($_GET['resetFilters'])) {
    $_SESSION['fromDate'] = $_GET['fromDate'];
    $_SESSION['toDate'] = $_GET['toDate'];
}

// Reset filter
if (isset($_GET['resetFilters'])) {
    unset($_SESSION['fromDate'], $_SESSION['toDate']);
}

// Use session if set
if (isset($_SESSION['fromDate']) && isset($_SESSION['toDate'])) {
    $fromDate = $_SESSION['fromDate'];
    $toDate = $_SESSION['toDate'];
}
    ?>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!-- Header -->
            <?php include('include/header.php'); ?>
            <!-- End Header -->
            <div class="container">
                <div class="page-inner">
                    <!-- Card -->
                    <h3 class="fw-bold mb-3">डॅशबोर्ड</h3>

                    <!-- Date Range Filter Form -->
                    <form method="GET" class="mb-3">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <label for="fromDate" class="col-form-label">From Date:</label>
                            </div>
                            <div class="col-auto">
                                <input type="date" class="form-control" id="fromDate" name="fromDate" value="<?php echo htmlspecialchars($fromDate); ?>">
                            </div>
                            <div class="col-auto">
                                <label for="toDate" class="col-form-label">To Date:</label>
                            </div>
                            <div class="col-auto">
                                <input type="date" class="form-control" id="toDate" name="toDate" value="<?php echo htmlspecialchars($toDate); ?>">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary">Apply Date Range</button>
                            </div>
                            <!-- Reset Button -->
                            <div class="col-auto">
                                <button type="submit" class="btn btn-secondary" name="resetFilters" value="1">Reset Filters</button>
                            </div>
                        </div>
                    </form>
                    <?php
                    // Store date range in session
                    if (isset($_GET['fromDate']) && isset($_GET['toDate']) && !isset($_GET['resetFilters'])) {
                        $_SESSION['fromDate'] = $_GET['fromDate'];
                        $_SESSION['toDate'] = $_GET['toDate'];

                        // Use the session values in the following queries
                        $fromDate = $_SESSION['fromDate'];
                        $toDate = $_SESSION['toDate'];
                    }

                    function addDateRange($query, $fromDate, $toDate, $dateField = 'inspection_date') {
                        if ($fromDate && $toDate) {
                            $whereClause = " WHERE DATE($dateField) BETWEEN '$fromDate' AND '$toDate'";
                            if (stripos($query, 'WHERE') !== false) {
                                $query .= " AND DATE($dateField) BETWEEN '$fromDate' AND '$toDate'";
                            } else {
                                $query .= $whereClause;
                            }
                        }
                        return $query;
                    }
                    

                    ?>

                    <div class="row d-flex justify-content-between">

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-primary card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">एकूण उद्धिष्ट</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    // Anganwadi Inspection Count (All) - For Admin
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;
                                                    $phcCount = 0;
                                                    $uphcCount = 0;

                                                    if ($_SESSION['system_role'] != "") { //Admin
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        echo "<script>
                                                        console.log('Anganwadi : " . $queryAnganwadi . "');
                                                        </script>";
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        echo "<script>
                                                        console.log('School : " . $querySchool . "');
                                                        </script>";
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    } else { // Regular User
                                                        $userId = $_SESSION['user_id'];

                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE inspection_officer = '$userId'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);

                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE inspection_officer = '$userId'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);

                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE inspection_officer = '$userId'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE inspection_officer = '$userId'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    }

                                                    // Function to execute queries and fetch counts
                                                    function fetchCount($conn, $query) {
                                                        $result = mysqli_query($conn, $query);
                                                        if ($result) {
                                                            $fetch = mysqli_fetch_assoc($result);
                                                            return (int)$fetch[key($fetch)];
                                                        }
                                                        return 0;
                                                    }

                                                    $anganwadiCount = fetchCount($conn, $queryAnganwadi);
                                                    $schoolCount = fetchCount($conn, $querySchool);
                                                    $phcCount = fetchCount($conn, $queryPHC);
                                                    $uphcCount = fetchCount($conn, $queryuPHC);
                                                    echo "<script>
                                                        console.log('Anganwadi Count: " . $anganwadiCount . "');
                                                        console.log('School Count: " . $schoolCount . "');
                                                        console.log('PHC Count: " . $phcCount . "');
                                                        console.log('UPHC Count: " . $uphcCount . "');
                                                    </script>";

                                                    // Total Count
                                                    $totalCount = $anganwadiCount + $schoolCount + $phcCount + $uphcCount;
                                                    echo $totalCount;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?filter=all">
                                                <span>अंगणवाडी <br> <?php echo $anganwadiCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=all"><span>शाळा <br>
                                                    <?php echo $schoolCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=all"><span>आरोग्य<br>
                                                    <?php echo $phcCount + $uphcCount; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-warning card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">आजचे उद्धिष्ट</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    $today = date("Y-m-d");
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;
                                                    $phcCount = 0;
                                                    $uphcCount = 0;

                                                    if ($_SESSION['system_role'] == "Admin") { // Admin
                                                        // Anganwadi Inspection Count for Today
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) = '$today'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count for Today
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) = '$today'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) = '$today'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) = '$today'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    } else { //Regular User

                                                        $userId = $_SESSION['user_id'];
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) = '$today' AND inspection_officer = '$userId'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count (Date Greater Than Today)
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) = '$today' AND inspection_officer = '$userId'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) = '$today' AND inspection_officer = '$userId'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) = '$today' AND inspection_officer = '$userId'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    }
                                                    $anganwadiCount = fetchCount($conn, $queryAnganwadi);
                                                    $schoolCount = fetchCount($conn, $querySchool);
                                                    $phcCount = fetchCount($conn, $queryPHC);
                                                    $uphcCount = fetchCount($conn, $queryuPHC);
                                                    $totalCount = $anganwadiCount + $schoolCount + $phcCount + $uphcCount;
                                                    echo $totalCount;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?filter=today"><span>अंगणवाडी <br>
                                                    <?php echo $anganwadiCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=today"><span>शाळा <br>
                                                    <?php echo $schoolCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=all"><span>आरोग्य<br>
                                                    <?php echo $phcCount + $uphcCount; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-success card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">पूर्ण उद्धिष्ट</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;
                                                    $phcCount = 0;
                                                    $uphcCount = 0;

                                                    if ($_SESSION['system_role'] == "Admin") { // Admin
                                                        // Anganwadi Inspection Count for Today
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE status = 'Completed'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count for Today
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE status = 'Completed'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE status = 'Completed'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE status = 'Completed'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    } else { //Regular User

                                                        $userId = $_SESSION['user_id'];
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE  status = 'Completed' AND inspection_officer = '$userId'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count (Date Greater Than Today)
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE  status = 'Completed' AND inspection_officer = '$userId'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE status = 'Completed' AND inspection_officer = '$userId'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE status = 'Completed' AND inspection_officer = '$userId'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    }
                                                    $anganwadiCount = fetchCount($conn, $queryAnganwadi);
                                                    $schoolCount = fetchCount($conn, $querySchool);
                                                    $phcCount = fetchCount($conn, $queryPHC);
                                                    $uphcCount = fetchCount($conn, $queryuPHC);
                                                    $totalCount = $anganwadiCount + $schoolCount + $phcCount + $uphcCount;
                                                    echo $totalCount;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?filter=completed"><span>अंगणवाडी <br>
                                                    <?php echo $anganwadiCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=completed"><span>शाळा <br>
                                                    <?php echo $schoolCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=all"><span>आरोग्य<br>
                                                    <?php echo $phcCount + $uphcCount; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-info card-round">
                                <!-- Wrap the card content in an anchor to make the whole card clickable -->
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">येणाऱ्या उद्धिष्ट</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;
                                                    $phcCount = 0;
                                                    $uphcCount = 0;

                                                    if ($_SESSION['system_role'] == "Admin") { // Admin
                                                        // Anganwadi Inspection Count for Today
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) > '$today' AND status = ''";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count for Today
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) > '$today' AND status = ''";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) > '$today' AND status = ''";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) > '$today' AND status = ''";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    } else { //Regular User

                                                        $userId = $_SESSION['user_id'];
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) > '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count (Date Greater Than Today)
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) > '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) > '$today' AND status = '' AND inspector_id = '$userId'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) > '$today' AND status = '' AND inspector_id = '$userId'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    }
                                                    $anganwadiCount = fetchCount($conn, $queryAnganwadi);
                                                    $schoolCount = fetchCount($conn, $querySchool);
                                                    $phcCount = fetchCount($conn, $queryPHC);
                                                    $uphcCount = fetchCount($conn, $queryuPHC);
                                                    $totalCount = $anganwadiCount + $schoolCount + $phcCount + $uphcCount;
                                                    echo $totalCount;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?filter=upcoming"> <span>अंगणवाडी <br> <?php echo $anganwadiCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=upcoming"><span>शाळा <br> <?php echo $schoolCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=upcoming"><span>आरोग्य <br> <?php echo $phcCount + $uphcCount; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-danger card-round">
                                <!-- Wrap the card content in an anchor to make the whole card clickable -->
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">अपूर्ण उद्धिष्ट</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;
                                                    $phcCount = 0;
                                                    $uphcCount = 0;

                                                    if ($_SESSION['system_role'] != "") { // Admin
                                                        // Anganwadi Inspection Count for Today
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) < '$today' AND status = ''";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count for Today
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) < '$today' AND status = ''";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) < '$today' AND status = ''";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);
                                                        echo "<script>console.log('PHC Query: " . addslashes($queryPHC) . "');</script>";
                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) < '$today' AND status = ''";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                        
                                                        echo "<script>console.log('UPHC Query: " . addslashes($queryuPHC) . "');</script>";
                                                    } else { //Regular User

                                                        $userId = $_SESSION['user_id'];
                                                        $queryAnganwadi = "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) < '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $queryAnganwadi = addDateRange($queryAnganwadi, $fromDate, $toDate);
                                                        // School Count (Date Greater Than Today)
                                                        $querySchool = "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) < '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $querySchool = addDateRange($querySchool, $fromDate, $toDate);
                                                        $queryPHC = "SELECT COUNT(*) AS arogya_kendra FROM arogya_kendra_visit WHERE DATE(inspection_date) < '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $queryPHC = addDateRange($queryPHC, $fromDate, $toDate);

                                                        $queryuPHC = "SELECT COUNT(*) AS uparogya_kendra FROM health_subcenter_inspection WHERE DATE(inspection_date) < '$today' AND status = '' AND inspection_officer = '$userId'";
                                                        $queryuPHC = addDateRange($queryuPHC, $fromDate, $toDate);
                                                    }
                                                    $anganwadiCount = fetchCount($conn, $queryAnganwadi);
                                                    $schoolCount = fetchCount($conn, $querySchool);
                                                    $phcCount = fetchCount($conn, $queryPHC);
                                                    $uphcCount = fetchCount($conn, $queryuPHC);
                                                    $totalCount = $anganwadiCount + $schoolCount + $phcCount + $uphcCount;
                                                    echo $totalCount;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?filter=incomplete"><span>अंगणवाडी <br> <?php echo $anganwadiCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=incomplete"><span>शाळा <br> <?php echo $schoolCount; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?filter=incomplete"><span>आरोग्य <br> <?php echo $phcCount + $uphcCount; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <form id="departmentForm" method="GET" class="row">
                                    <div class="col-sm-6 col-md-10 mt-2 my-2 m-1">
                                        <label for="talukaSelect">तालुका निवडा:</label>
                                        <select class="form-select" id="talukaSelect" name="talukaSelect">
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
                                </form>

                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;" id="graphFrameExp" src="talukawisegraph.php"></iframe>
                            </div>
                        </div>

                        <script>
                            document.getElementById('talukaSelect').addEventListener('change', function() {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('graphFrameExp');
                                iframe.src = "talukawisegraph.php?taluka=" + encodeURIComponent(selectedTaluka) + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                            });

                            // Resize iframe dynamically
                            function resizeIframe() {
                                let iframe = document.getElementById('graphFrameExp');
                                // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                            }

                            document.getElementById('graphFrameExp').addEventListener('load', resizeIframe);
                        </script>


                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <form id="departmentForm" method="GET" class="row">
                                    <div class="col-sm-6 col-md-6 mt-2 my-2 m-1">
                                        <label for="month">महिना निवडा:</label>
                                        <input type="month" class="form-control" id="month" name="month">
                                    </div>
                                </form>

                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;" id="monthgraph" src="datewisegraph.php"></iframe>
                            </div>
                        </div>

                        <script>
                            document.getElementById('month').addEventListener('change', function() {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('monthgraph');
                                iframe.src = "datewisegraph.php?month=" + encodeURIComponent(selectedTaluka) + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                            });

                            // Resize iframe dynamically
                            function resizeIframe() {
                                let iframe = document.getElementById('monthgraph');
                                // iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
                            }

                            document.getElementById('monthgraph').addEventListener('load', resizeIframe);
                        </script>


                        <!-- <div class="col-sm-12 col-md-6">
                <div class="card card-stats card-round">
                     <form id="departmentForm" method="GET">
    <div class="col-sm-4 col-md-4 m-2">
        <label for="Department">विभाग</label>
        <select class="form-select" id="Department" name="department" onchange="changeSRC()" required>
            <option selected  value="">सर्व</option>
            
            <?php
            $query = mysqli_query($conn, "SELECT DISTINCT(department) FROM Department");
            while ($row = mysqli_fetch_assoc($query)) {
                $selected = ($row['department'] === $selectedDepartment) ? 'selected' : '';
                echo "<option value='{$row['department']}' $selected>{$row['department']}</option>";
            }
            ?>
        </select>
    </div>
</form>
                          <iframe style="width: 100%; height: 400px; border: none;" id="graphFrame"></iframe>
                  </div>
             </div> -->
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">

                                <div class="card-header">
                                    <h4 class="card-title">प्रलंबित उद्धिष्ट अहवाल</h4>
                                </div>

                                <!-- <form id="departmentForm" method="GET">
                                        <div class="col-sm-6 col-md-6 mt-2 my-2 m-1">


                                            <label for="Department">तालुका</label>
                                            <select class="form-select" id="taluka" name="taluka"
                                                onchange="changeSRCDept()" required>
                                                <option selected value="">सर्व</option>

                                                <?php
                                                $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka");
                                                while ($row = mysqli_fetch_assoc($query)) {
                                                    $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                                    echo "<option value='{$row['taluka']}' $selected>{$row['taluka']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>




                                        <div class="col-sm-6 col-md-6 row"
                                            style="justify-content: space-around;align-content: flex-end">
                                            <h5 style="text-align :right;margin-left: 100%;margin-top: -13%;">विभाग
                                                निहाय भेटीचे ग्राफ</h5>
                                        </div>


                                    </form> -->
                                <hr style="margin :0px">
                                <iframe style="width: 100%; height: 435px; border: none;" id="reportDept" src="pendingreport.php"></iframe>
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

                                        <option value="facility1">आनंददायी अभ्यासक्रम अंमलबजावणी</option>
                                        <option value="facility2">सखी सावित्री समिती</option>
                                        <option value="facility3">तक्रार पेटी</option>
                                        <option value="facility4">सी.सी.टी.व्ही.</option>
                                        <option value="facility5">मुलांचे स्वच्छतागृह- मुलांचे मुतारी</option>
                                        <option value="facility6">मुलींचे स्वच्छतागृह- मुलांच्या मुतारी</option>
                                        <option value="facility7">पिण्याचे पाणी</option>
                                        <option value="facility8">शाळेत रेन वाटर हार्वेस्टिंग</option>
                                        <option value="facility9">परसबाग</option>
                                        <option value="facility10">प्रधानमंत्री पोषण शक्ती निर्माण योजना</option>
                                        <option value="facility11">शालेय परिसर स्वच्छ आहे काय ?</option>
                                        <option value="facility12">ग्रामपंचायत कडून शाळा स्वच्छतेसाठी कर्मचारी नियुक्त केलेले आहेत का?</option>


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
                                <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;" id="buildingChartFrame" src="anganwadi_building_chart.php"></iframe>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round" style="height: 94%;">
                                <!-- Added height: 100% to the card -->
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
                                <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;" id="newGraphFrame" src="no.php"></iframe>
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
                                        chartFrame.src = newSrc + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                                        console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                    });
                                } else {
                                    console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                }
                            });

                            document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('newGraphFrame');
                                iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka) + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                            });
                        </script>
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
                                <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;" id="ChartFrame" src="graph_yash.php"></iframe>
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
                                        chartFrame.src = newSrc + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                                        console.log(`Iframe src updated to: ${newSrc}`); // For debugging
                                    });
                                } else {
                                    console.error("Could not find Taluka select dropdown or chart iframe element for building chart.");
                                }
                            });

                            document.getElementById('newTalukaSelect').addEventListener('change', function() {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('newGraphFrame');
                                iframe.src = "no.php?taluka=" + encodeURIComponent(selectedTaluka) + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
                            });
                        </script>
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
                                <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;" id="sChartFrame" src="school_chart.php"></iframe>
                            </div>
                        </div>
                        <script>
                            // Ensure the DOM is fully loaded before running the script
                            document.addEventListener('DOMContentLoaded', function() {
                                const talukaSelect = document.getElementById('schooltaluka');
                                const chartFrame = document.getElementById('sChartFrame');
                                const baseChartUrl = 'school_chart.php'; // Base URL of your chart page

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
                                        chartFrame.src = newSrc + "&fromDate=" + "<?php echo $fromDate; ?>" + "&toDate=" + "<?php echo $toDate; ?>";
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