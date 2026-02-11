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
    font-weight: bold;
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
                                <iframe style="width: 100%; height: 500px; border: none; overflow: hidden;" id="graphFrameExp" src="talukawisegraph.php"></iframe>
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
                                iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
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
                                <iframe style="width: 100%; height: 500px; border: none; overflow: hidden;" id="monthgraph" src="datewisegraph.php"></iframe>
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
                                iframe.style.height = iframe.contentWindow.document.body.scrollHeight + 'px';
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
                                    <iframe style="width: 100%; height: 463px; border: none;"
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
                  </div>
-->
                                    <form id="departmentForm" method="GET" class="row">
                                        <div class="col-sm-6 col-md-6 mt-2 my-2  m-1">
                                            <label for="Department">तालुका</label>
                                            <select class="form-select" id="expeTaluka" name="expeTaluka"
                                                onchange="changeSRCDeptExp()" required>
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
                                            <h5 style="text-align :right">विभाग निहाय खर्च ग्राफ </h5>
                                        </div>

                                    </form>
                                    <hr style="margin :0px">
                                    <iframe style="width: 100%; height: 463px; border: none;"
                                        id="expenditureDept"></iframe>
                                </div>
                            </div>

                            <!-- Card With Icon States Color -->


                            <div id="member">
                                <br>


                                <div class="row">
                                    <div class="col-sm-12 col-md-12 newone">
                                        <div class="card card-stats card-round">
                                            <div class="card-header">
                                                <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table id="example" class="display responsive nowrap"
                                                        style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th>अ.क्र.</th>
                                                                <!--        <th>Tour Id</th>-->
                                                                <th>कर्मचारी नाव</th>
                                                                <th>भेटीचे ठिकाण</th>
                                                                <th>भेटीचा उद्देश</th>
                                                                <th>तारीख(सुरुवात)</th>
                                                                <th>तारीख(समाप्त)</th>
                                                                <th>वाहतुकीचा प्रकार</th>
                                                                <th>राहण्याची सोय?</th>
                                                                <th>अंदाजित खर्च</th>
                                                                <th>मिळालेली रक्कम</th>
                                                                <th>स्थिती</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <!--
                        <tfoot>
                          <tr>
                            <th>Sr.no</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </tfoot>
-->
                                                        <tbody>


                                                            <?php
                                                            $sql = "SELECT * FROM empTourEntry";


                                                            $i = 1;
                                                            $query = mysqli_query($conn, "SELECT * FROM empTourEntry ORDER BY 
    CASE 
        WHEN status = 'Pending' THEN 1
        WHEN status = 'Approved' THEN 2
        WHEN status = 'Rejected' THEN 3
        ELSE 4 
    END,
    id DESC
LIMIT 10") or die($conn->error);
                                                            while ($res = mysqli_fetch_assoc($query)) {
                                                                $query1 = mysqli_query($conn, "SELECT full_name FROM users WHERE department !='Admin' AND unique_id='{$res['EmployeeID']}' ") or die($conn->error);
                                                                $res1 = mysqli_fetch_assoc($query1);

                                                            ?>

                                                            <tr>
                                                                <td class="text-center"><?php echo $i++; ?></td>
                                                                <!--    <td class="text-start"><?php echo $res['tourId']; ?></td>    -->
                                                                <td class="text-end"><?php echo $res1['full_name']; ?></td>
                                                                <td class="text-end"><?php echo $res['Destination']; ?></td>
                                                                <td class="text-start"><?php echo $res['PurposeofVisit']; ?>
                                                                </td>
                                                                <td class="text-start">
                                                                    <?php
                                                                    echo date("d-m-Y h:i A", strtotime($res['StartDateTime']));
                                                                    ?>
                                                                </td>
                                                                <td class="text-start">
                                                                    <?php
                                                                    echo date("d-m-Y h:i A", strtotime($res['EndDateTime']));
                                                                    ?>
                                                                </td>
                                                                <td class="text-end"><?php echo $res['ModeofTransportation']; ?>
                                                                </td>
                                                                <td class="text-start">
                                                                    <?php echo $res['AccommodationRequired']; ?></td>
                                                                <td class="text-start"><?php echo $res['EstimatedCost']; ?></td>
                                                                <td class="text-end"><?php echo $res['AdvanceRequested']; ?>
                                                                </td>
                                                                <td class="text-start ">
                                                                    <span
                                                                        class="badge <?php echo ($res['status'] == 'Approved') ? 'badge-success' : (($res['status'] == 'Rejected') ? 'badge-danger' : 'badge-warning'); ?>">
                                                                        <?php echo $res['status']; ?>
                                                                    </span>
                                                                    <?php if ($res['status'] == 'Rejected') : ?>
                                                                    <br>
                                                                    <small class="text-danger mt-2"
                                                                        style="text-wrap: auto;">
                                                                        <p style="color:black">(Reason :
                                                                            <?php echo htmlspecialchars($res['rejection_reason'], ENT_QUOTES, 'UTF-8'); ?>
                                                                            )</p>
                                                                    </small>
                                                                    <?php endif; ?>
                                                                </td>


                                                                <td class="text-start">
                                                                    <form action="approval.php" method="post">
                                                                        <div class="d-inline-flex">
                                                                            <?php if ($res['status'] == "Approved") { ?>
                                                                            <button class="btn btn-danger rejectBtn"
                                                                                value="<?php echo $res['id']; ?>"
                                                                                title="Reject" data-bs-toggle="modal"
                                                                                data-bs-target="#rejectModal<?php echo $res['id']; ?>"
                                                                                type="button">
                                                                                <i class="fas fa-times"></i>
                                                                            </button>
                                                                            <?php } else if ($res['status'] == "Rejected") { ?>
                                                                            <div class="d-flex flex-column">
                                                                                <button class="btn btn-success mx-2"
                                                                                    type="submit" name="approve"
                                                                                    title="Approve"
                                                                                    value="<?php echo $res['id'] . "-" . $res['unique_id']; ?>">
                                                                                    <i class="fas fa-check"></i>
                                                                                </button>

                                                                            </div>
                                                                            <?php } else { ?>
                                                                            <button class="btn btn-success mx-2"
                                                                                type="submit" name="approve"
                                                                                title="Approve"
                                                                                value="<?php echo $res['id'] . "-" . $res['unique_id']; ?>">
                                                                                <i class="fas fa-check"></i>
                                                                            </button>
                                                                            <button class="btn btn-danger rejectBtn"
                                                                                value="<?php echo $res['id']; ?>"
                                                                                title="Reject" data-bs-toggle="modal"
                                                                                data-bs-target="#rejectModal<?php echo $res['id']; ?>"
                                                                                type="button">
                                                                                <i class="fas fa-times"></i>
                                                                            </button>
                                                                            <?php } ?>
                                                                        </div>


                                                                    </form>
                                                                </td>

                                                            </tr>

                                                            <!-- Dynamic Modals -->
                                                            <div class="modal fade"
                                                                id="rejectModal<?php echo $res['id']; ?>" tabindex="-1"
                                                                aria-labelledby="rejectModalLabel<?php echo $res['id']; ?>"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form method="POST" action="approval.php">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="rejectModalLabel<?php echo $res['id']; ?>">
                                                                                    Reason for Rejection</h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"
                                                                                    aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="reject_id"
                                                                                    value="<?php echo $res['id']; ?>">
                                                                                <div class="mb-3">
                                                                                    <label
                                                                                        for="reason<?php echo $res['id']; ?>"
                                                                                        class="form-label">Reason</label>
                                                                                    <textarea class="form-control"
                                                                                        id="reason<?php echo $res['id']; ?>"
                                                                                        name="reason" rows="3"
                                                                                        required></textarea>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button"
                                                                                    class="btn btn-secondary"
                                                                                    data-bs-dismiss="modal">Close</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-danger" name="reject"
                                                                                    value="<?php echo $res['id'] . "-" . $res['unique_id']; ?>">Submit</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <!-- Dynamic Block Modals -->
                                                            <div class="modal fade"
                                                                id="blockModal<?php echo $res['id']; ?>" tabindex="-1"
                                                                aria-labelledby="blockModalLabel<?php echo $res['id']; ?>"
                                                                aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form method="POST" action="approval.php">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="rejectModalLabel<?php echo $res['id']; ?>">
                                                                                    Reason for Block</h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"
                                                                                    aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="reject_id"
                                                                                    value="<?php echo $res['id']; ?>">
                                                                                <div class="mb-3">
                                                                                    <label
                                                                                        for="reason<?php echo $res['id']; ?>"
                                                                                        class="form-label">Reason</label>
                                                                                    <textarea class="form-control"
                                                                                        id="reason<?php echo $res['id']; ?>"
                                                                                        name="block_reason" rows="3"
                                                                                        required></textarea>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button"
                                                                                    class="btn btn-secondary"
                                                                                    data-bs-dismiss="modal">Close</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-danger" name="block"
                                                                                    value="<?php echo $res['id']; ?>">Submit</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <?php } ?>

                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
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