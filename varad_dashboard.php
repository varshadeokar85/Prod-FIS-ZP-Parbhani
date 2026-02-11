<?php
session_start();
include('include/conn.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>फिल्ड इन्स्पेक्शन सिस्टीम</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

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
        height: 100vh; /* Full height */
        border: none;
        overflow: hidden; /* Hides scrollbar */
    }
        @media (max-width: 1250px)  {  
            .card-category{
                text-align: center;
            }
            .newone{
                padding-right: 0px !important; 
                margin-left: 10px;
            }
        }

        .card a {
    text-decoration: none;
    color: white; /* Keep text color consistent */
}

.card-body {
    padding: 12px; /* Slightly reduce padding for better fit */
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

.card-bottom > div {
    width: 50%;
    font-weight: unset;
}

/* Adjust font size to fit in one line */
.card-category {
    margin: 0;
    font-size: 16px; /* Reduced for better alignment */
    text-align: end;
    align-content: center;
    white-space: nowrap; /* Prevent line break */
}

.card-title {
    margin: 0;
    font-size: 18px; /* Slightly reduced */
    white-space: nowrap; /* Keep number in one line */
}

/* Background color for primary card */
.card-primary1 {
    background-color: #426cf5;
    color: white;
}

#reportDept {
    width: 100%;
    height: 100vh; /* Full height */
    border: none;
    overflow: hidden; /* Hides scrollbar */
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
    .card-category, .card-title {
        font-size: 14px; /* Further reduce font size on smaller screens */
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
    </style>
</head>

<body>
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
                    <div class="row d-flex justify-content-between">

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-primary card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">एकूण भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                    // Anganwadi Inspection Count (All) - For Admin
                                                    $anganwadiCount = 0;
                                                    $schoolCount = 0;

                                                    if($_SESSION['system_role'] != ""){ //Admin
                                                         $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection");
                                                        if($queryAnganwadi) {
                                                          $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                          $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                        }

                                                        // School Count (All) - For Admin
                                                        $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit");
                                                        if($querySchool) {
                                                          $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                          $schoolCount = (int)$fetchSchool['school_count'];
                                                        }
                                                    } else { // Regular User

                                                         $userId = $_SESSION['user_id'];

                                                        $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE inspection_officer = '$userId'");
                                                         if($queryAnganwadi) {
                                                          $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                           $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                         }
                                                        $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE inspector_id = '$userId'");
                                                        if($querySchool){
                                                            $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                            $schoolCount = (int)$fetchSchool['school_count'];
                                                        }

                                                    }

                                                    // Total Count
                                                    $totalCount = $anganwadiCount + $schoolCount;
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
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-primary card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">आजच्या भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                     <?php
                                                        $today = date("Y-m-d");
                                                        $anganwadiCount = 0;
                                                        $schoolCount = 0;

                                                       if($_SESSION['system_role'] != ""){ // Admin
                                                             // Anganwadi Inspection Count for Today
                                                            $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) = '$today'");
                                                             if($queryAnganwadi){
                                                                $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                                $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count for Today
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) = '$today'");
                                                            if($querySchool){
                                                               $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }
                                                       } else { //Regular User

                                                            $userId = $_SESSION['user_id'];
                                                             $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) = '$today' AND inspection_officer = '$userId'");
                                                             if($queryAnganwadi) {
                                                              $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                              $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count (Date Greater Than Today)
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) = '$today' AND inspector_id = '$userId'");
                                                            if($querySchool){
                                                                 $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }

                                                       }
                                                        $totalCount = $anganwadiCount + $schoolCount;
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
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-info card-round">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-6">
                                                <h4 class="card-category">पूर्ण भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                               <h4 class="card-title">
                                                     <?php
                                                        $today = date("Y-m-d");
                                                        $anganwadiCount = 0;
                                                        $schoolCount = 0;

                                                       if($_SESSION['system_role'] != ""){ // Admin
                                                             // Anganwadi Inspection Count for Today
                                                            $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE status = 'Completed'");
                                                             if($queryAnganwadi){
                                                                $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                                $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count for Today
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE status = 'Completed'");
                                                            if($querySchool){
                                                               $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }
                                                       } else { //Regular User

                                                            $userId = $_SESSION['user_id'];
                                                             $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE  status = 'Completed' AND inspection_officer = '$userId'");
                                                             if($queryAnganwadi) {
                                                              $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                              $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count (Date Greater Than Today)
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE  status = 'Completed' AND inspector_id = '$userId'");
                                                            if($querySchool){
                                                                 $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }

                                                       }
                                                        $totalCount = $anganwadiCount + $schoolCount;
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
                                    </div>
                                </div>
                            </div>
                        </div>

                       <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-secondary card-round">
                                <!-- Wrap the card content in an anchor to make the whole card clickable -->
                                    <div class="card-body">
                                        <!-- Top section -->
                                        <div class="card-top">
                                            <div class="row" style="display: flex;">
                                                <div class="col-md-6">
                                                    <h4 class="card-category">येणाऱ्या भेटी</h4>
                                                </div>
                                                <div class="col-md-6">
                                                     <h4 class="card-title">
                                                     <?php
                                                        $today = date("Y-m-d");
                                                        $anganwadiCount = 0;
                                                        $schoolCount = 0;

                                                       if($_SESSION['system_role'] != ""){ // Admin
                                                             // Anganwadi Inspection Count for Today
                                                            $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) > '$today' AND status = ''");
                                                             if($queryAnganwadi){
                                                                $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                                $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count for Today
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) > '$today' AND status = ''");
                                                            if($querySchool){
                                                               $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }
                                                       } else { //Regular User

                                                            $userId = $_SESSION['user_id'];
                                                             $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) > '$today' AND status = '' AND inspection_officer = '$userId'");
                                                             if($queryAnganwadi) {
                                                              $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                              $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count (Date Greater Than Today)
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) > '$today' AND status = '' AND inspector_id = '$userId'");
                                                            if($querySchool){
                                                                 $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }

                                                       }
                                                        $totalCount = $anganwadiCount + $schoolCount;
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
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                       <div class="col-6 col-sm-4 col-md-3 col-lg-2 col-xxl-2">
                            <div class="card card-stats card-secondary card-round">
                                <!-- Wrap the card content in an anchor to make the whole card clickable -->
                                    <div class="card-body">
                                        <!-- Top section -->
                                        <div class="card-top">
                                            <div class="row" style="display: flex;">
                                                <div class="col-md-6">
                                                    <h4 class="card-category">अपूर्ण भेटी</h4>
                                                </div>
                                                <div class="col-md-6">
                                                     <h4 class="card-title">
                                                     <?php
                                                        $today = date("Y-m-d");
                                                        $anganwadiCount = 0;
                                                        $schoolCount = 0;

                                                       if($_SESSION['system_role'] != ""){ // Admin
                                                             // Anganwadi Inspection Count for Today
                                                            $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) <= '$today' AND status = ''");
                                                             if($queryAnganwadi){
                                                                $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                                $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count for Today
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) <= '$today' AND status = ''");
                                                            if($querySchool){
                                                               $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }
                                                       } else { //Regular User

                                                            $userId = $_SESSION['user_id'];
                                                             $queryAnganwadi = mysqli_query($conn, "SELECT COUNT(*) AS anganwadi_count FROM anganwadi_inspection WHERE DATE(inspection_date) <= '$today' AND status = '' AND inspection_officer = '$userId'");
                                                             if($queryAnganwadi) {
                                                              $fetchAnganwadi = mysqli_fetch_assoc($queryAnganwadi);
                                                              $anganwadiCount = (int)$fetchAnganwadi['anganwadi_count'];
                                                            }
                                                            // School Count (Date Greater Than Today)
                                                            $querySchool = mysqli_query($conn, "SELECT COUNT(*) AS school_count FROM school_visit WHERE DATE(inspection_date) <= '$today' AND status = '' AND inspector_id = '$userId'");
                                                            if($querySchool){
                                                                 $fetchSchool = mysqli_fetch_assoc($querySchool);
                                                                $schoolCount = (int)$fetchSchool['school_count'];
                                                            }

                                                       }
                                                        $totalCount = $anganwadiCount + $schoolCount;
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
                                    <div class="col-sm-6 col-md-6 mt-2 my-2 m-1">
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
                            document.getElementById('talukaSelect').addEventListener('change', function () {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('graphFrameExp');
                                iframe.src = "talukawisegraph.php?taluka=" + encodeURIComponent(selectedTaluka);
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
                            document.getElementById('month').addEventListener('change', function () {
                                let selectedTaluka = this.value;
                                let iframe = document.getElementById('monthgraph');
                                iframe.src = "datewisegraph.php?month=" + encodeURIComponent(selectedTaluka);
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
                    <h4 class="card-title">प्रलंबित भेटी अहवाल</h4>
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
                                    <!--
                     <div class="card-header">
                    <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
                  </div> -->
                         
    <div class="col-sm-6 col-md-6 mt-2 my-2 m-1">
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
                                        <form id="schoolchart" method="GET" action="" class="row" style="padding: 10px 15px 0 15px;">
                                            <div class="col-sm-12 col-md-12 mt-2 mb-2">
                                                <label for="schooltaluka" class="form-label">तालुका निवडा:</label>
                                                <select class="form-select" id="schooltaluka" name="buildingTaluka">
                                                    <option value="">सर्व तालुके</option>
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
                                            src="school_chart.php"></iframe>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-6 newone">
    <div class="card card-stats card-round" style="height: 94%;"> <!-- Added height: 100% to the card -->
        <form id="newGraphForm" method="GET" class="row">
            <div class="col-sm-6 col-md-6 mt-2 my-2 m-1">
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
 
                                <script>
    // Ensure the DOM is fully loaded before running the script
    document.addEventListener('DOMContentLoaded', function() {
        const talukaSelect = document.getElementById('schooltaluka');
        const chartFrame = document.getElementById('schoolchart');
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




                                </div>


                            </div>

                        </div>
                    </div>

                    <!--Footer-->
                    <?php include('include/footer.php'); ?>
                    <!--End Footer-->
                </div>


            </div>


        </div>




        <!--   Core JS Files   -->
        <?php include('include/scripts.php'); ?>
        <!--  End Core JS Files   -->

        <script>
        $(document).ready(function() {
            $("#basic-datatables").DataTable({});

            $("#multi-filter-select").DataTable({
                pageLength: 5,
                initComplete: function() {
                    this.api()
                        .columns()
                        .every(function() {
                            var column = this;
                            var select = $(
                                    '<select class="form-select"><option value=""></option></select>'
                                )
                                .appendTo($(column.footer()).empty())
                                .on("change", function() {
                                    var val = $.fn.dataTable.util.escapeRegex($(this)
                                        .val());

                                    column
                                        .search(val ? "^" + val + "$" : "", true, false)
                                        .draw();
                                });

                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function(d, j) {
                                    select.append(
                                        '<option value="' + d + '">' + d +
                                        "</option>"
                                    );
                                });
                        });
                },
            });

            // Add Row
            $("#add-row").DataTable({
                pageLength: 5,
            });

            var action =
                '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

            $("#addRowButton").click(function() {
                $("#add-row")
                    .dataTable()
                    .fnAddData([
                        $("#addName").val(),
                        $("#addPosition").val(),
                        $("#addOffice").val(),
                        action,
                    ]);
                $("#addRowModal").modal("hide");
            });
        });
        </script>
        <!-- Include jQuery for AJAX -->
        <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->

        <script>
        $(document).ready(function() {
            $("#basic-datatables").DataTable();
        });
        </script>


<script>
      function showfacility() {
        // Get the selected date value from the dropdown
        var  facility= $("#facility").val();
      
        $("#showpie").attr("src", "facilityGraph_db.php?facility=" + facility);
   
}
        </script>

        <script>
        function changeSRC() {
            var department = document.getElementById("Department").value;
            var graphFrame = document.getElementById("graphFrame");
            graphFrame.src = "graaph.php?department=" + department;
        }
        changeSRC();
        //    src="graaph.php?department=<?php echo urlencode($selectedDepartment); ?>"
        </script>
        <script>
        function changeExp() {
            var department = document.getElementById("DepartmentExp").value;
            var graphFrame = document.getElementById("graphFrameExp");
            graphFrame.src = "graph_expenditure.php?department=" + department;
        }
        changeExp();
        //    src="graaph.php?department=<?php echo urlencode($selectedDepartment); ?>"
        </script>
        <script>
        function changeSRCDept() {
            var taluka = document.getElementById("taluka").value;
            var graphFrame = document.getElementById("graphFrameDept");
            graphFrame.src = "graphv1.php?taluka=" + taluka;
        }
        changeSRCDept();
        </script>
        <script>
        function changeExpenditure() {
            var DepartmentExpenditure = document.getElementById("DepartmentExpenditure").value;
            var graphFrame = document.getElementById("graphFrameExpenditure");
            graphFrame.src = "graphExpenditure_taluka.php?department=" + DepartmentExpenditure;
        }
        changeExpenditure();
        </script>
        <script>
        function changeSRCDeptExp() {
            var taluka = document.getElementById("expeTaluka").value;
            var graphFrame = document.getElementById("expenditureDept");
            graphFrame.src = "graphExpenditure_Dept.php?taluka=" + taluka;
        }
        changeSRCDeptExp();
        </script>

        <!-- CSS links -->
        <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">

        <!-- JavaScript links -->
        <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->
        <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
        <script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>

        <script>
        $(document).ready(function() {
            new DataTable('#example', {
                // dom: 'Bfrtip',
                buttons: ['colvis']
            });
        });
        </script>



</body>

</html>