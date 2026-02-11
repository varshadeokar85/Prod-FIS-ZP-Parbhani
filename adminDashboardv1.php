<?php
session_start();
include('include/conn.php');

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
        /* Global card styles */
        .card {
            border-radius: 10px;
            /* Or your theme's default */
            margin-bottom: 0px;
            /* Or your theme's default */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            /* Or your theme's default */
            color: white;
            /* Default text color for these stat cards */
            display: flex;
            /* Make card a flex container for its body */
            flex-direction: column;
            /* Stack card body vertically */
            height: 100%;
            /* Make card fill its Bootstrap column height */
        }

        /* Wrapper for the link to make the whole card clickable and control padding */
        .card-link-wrapper {
            text-decoration: none;
            color: inherit;
            /* Inherit text color from .card */
            display: flex;
            /* Allow card-body to grow */
            flex-direction: column;
            flex-grow: 1;
            /* Make the link wrapper fill the card */
        }

        .card-body {
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* Vertically center content if card is taller */
            flex-grow: 1;
            /* Allow body to grow within the link wrapper */
            text-align: center;
            /* Center text by default */
        }

        /* Top section: category and count */
        .card-top {
            /* Removed border and margin-bottom, rely on card-body padding */
        }

        .card-category {
            font-size: 18px;
            /* Responsive font size: min, preferred, max */
            margin-bottom: 4px;
            /* Space between category and title */
            line-height: 1.2;
            font-weight: 500;
            /* Or normal */
            /* The text should wrap if it's too long */
            word-break: break-word;
            /* Allows breaking long words if necessary */
            overflow-wrap: break-word;
            /* Standard property for word breaking */
        }

        .card-title {
            font-size: clamp(1.2rem, 4vw, 1.8rem);
            /* Responsive font size */
            font-weight: bold;
            line-height: 1.1;
            margin: 0;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* Specific Card Backgrounds (ensure these classes exist on your cards) */
        .card.card-primary {
            background-color: #426cf5;
        }

        .card.card-warning {
            background-color: #ffc107;
        }

        /* Example color */
        .card.card-success {
            background-color: #28a745;
        }

        /* Example color */
        .card.card-info {
            background-color: #17a2b8;
        }

        /* Example color */
        .card.card-danger {
            background-color: #dc3545;
        }

        /* Example color */

        /* Responsive Adjustments (keeping your existing ones and adding/refining) */

        /* Tablet screens (<= 1250px) - your existing breakpoint */
        @media (max-width: 1250px) {

            /* .card-category and .card-title already have clamp for font size,
       so specific overrides here might not be needed unless clamp isn't enough.
       If you had fixed font-sizes, this is where you'd adjust them. */
            .newone {
                /* Your custom class, ensure it's used appropriately */
                padding-right: 16px !important;
                margin-left: 0;
                padding-bottom: 15px;
            }
        }

        /* Small screen (phones <= 576px) - Bootstrap's 'sm' breakpoint */
        @media (max-width: 576px) {
            .card-body {
                padding: 10px;
            }

            /* clamp() in .card-category and .card-title should handle font sizes.
       If more aggressive reduction is needed: */
            /*
    .card-category { font-size: 0.75rem; }
    .card-title { font-size: 1.1rem; }
    */

            .page-inner {
                /* Your custom class */
                padding: 0 8px;
            }

            #reportDept {
                /* If this ID is still relevant for another part */
                height: 80vh;
            }

            /* Responsive fix for date filter form (from your original CSS) */
            form .row.align-items-center {
                flex-direction: column;
                align-items: stretch !important;
                /* Ensure it overrides Bootstrap */
            }

            form .col-auto {
                width: 100%;
                margin-bottom: 10px;
            }

            form .col-auto label {
                margin-bottom: 5px;
                display: block;
                float: left;
            }

            form .btn {
                width: 100%;
            }
        }

        /* Hide unwanted alert box (from your original CSS) */
        .alert-secondary {
            display: none !important;
        }
        .newone{
            padding-bottom: 20px;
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

label{
    float: left;
}


</style>

            <style>
        /* Sidebar styles */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 150vh;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
            padding-top: 70px;
            margin-top: 100px 
            /* Add padding to prevent content from being hidden under navbar */
        }

        /* Hide scrollbar but keep functionality */
        #sidebar::-webkit-scrollbar {
            width: 0px;
        }

        /* Ensure main content doesn't overlap */
        .main-panel {
            margin-left: 250px;
            /* Adjust based on sidebar width */
            transition: all 0.3s ease;
        }

        /* Mobile view adjustments */
        

        .card a {
            text-decoration: none;
            color: white;
            /* Prevent the link from changing text color */
        }

        .card-stats .card-body {
            padding: 1px !important;
        }

        /* Top section: main title and count */
        .card-top {
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 5px;
            margin-bottom: 3px;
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

        .btn-primary {
            background-color: #4a42c2 !important;
            border: #4a42c2 !important;
        }
    </style>

                      <style>
                        .card {
                            display: flex;
                            flex-direction: column;
                            justify-content: space-between;
                            padding: 15px;
                            margin: 15px;
                            height: auto;
                            text-align: center;
                            border-radius: 10px;
                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                        }
                        
                        .card h4 {
                            margin: 5px 0; /* Reduce margin for headings */
                            font-size: 1.2rem; /* Adjust font size for responsiveness */
                        }
                        
                        .card div {
                            margin: 5px 0; /* Reduce margin for inner content */
                        }
                        
                        .card-bottom {
                            display: flex;
                            justify-content: space-around; /* Distribute items evenly */
                            gap: 10px; /* Add spacing between items */
                        }
                        
                        .card-bottom div {
                            flex: 1; /* Ensure equal width for all items */
                            font-size: 0.9rem; /* Adjust font size for better fit */
                        }
                        
                        /* Responsive adjustments */
                        @media (max-width: 768px) {
                            .card {
                                margin: 5px; /* Reduce margin for smaller screens */
                                padding: 8px; /* Adjust padding for smaller screens */
                            }
                        
                            .card h4 {
                                font-size: 1rem; /* Further reduce font size */
                            }
                        
                            .card-bottom div {
                                font-size: 0.8rem; /* Adjust font size for smaller screens */
                            }
                        }                        
                        .card-category {
                            font-size: 1rem; /* Adjust font size for the category */
                            font-weight: bold; /* Make the category text bold */
                            color: #ffffff; /* Ensure good contrast */
                            margin-bottom: 5px; /* Add spacing below the category */
                            text-align: center; /* Align text to the right */
                        }
                        
                        
                        .cards-noPad{
                            padding-left: 0px;
                            padding-right: 0px;
                        }
                    </style>

                     <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Google Fonts for modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        } */

        .card1 {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 0px;
        }

        .card1:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        /* Card-specific gradients */
        .card-primary1 {
            background: linear-gradient(135deg, #5e60ce, #48bfe3);
            color: #fff;
        }

        .card-warning1 {
            background: linear-gradient(135deg, #ff9f43, #feca57);
            color: #fff;
        }

        .card-info1 {
            background: linear-gradient(135deg, #00b4d8, #90e0ef);
            color: #fff;
        }

        .card-danger1 {
            background: linear-gradient(135deg, #ef233c, #d90429);
            color: #fff;
        }

        .card-success1 {
            background: linear-gradient(135deg, #38b000, #70e000);
            color: #fff;
        }

        .card-header1 {
            background: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            display: flex;
            padding-bottom:0px;

        }

        .card-title1 {
          font-size: 1.3rem;
    font-weight: 600;
    margin: 0;
    margin-left: 2%;
        }

        .card-category1 {
            font-size: 1.1rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .card-body1 {
            padding: 10px;
        }

        .card-stats1 {
           display: grid;
    grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    gap: 5px;
    text-align: center;
        }

        .card-stats1 a {
            text-decoration: none;
            color: #fff;
            font-size: 0.95rem;
            padding: 5px;
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.15);
            transition: background 0.3s ease, transform 0.3s ease;
            display: block;
        }

        .card-stats1 a:hover {
            background: rgba(0, 0, 0, 0.25);
            transform: scale(1.05);
        }

        .card-stats1 span {
            display: block;
            font-weight: 900;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .card-stats1 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    
<style>
/* Elegant Dashboard Heading */
.dashboard-heading {
  position: relative;
  display: inline-block;
  font-size: 2rem;
  font-weight: 700;
  color: #2c3e50;
  letter-spacing: 0.5px;
  padding-bottom: 10px;
}

/* Underline container */
.dashboard-heading::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  height: 3px;
  width: 120px;
  background: #5c55bf;
  border-radius: 50px;
  transform: translateX(-50%);
  overflow: hidden;
}

/* Moving dot */
.dashboard-heading::before {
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

/* Animation */
@keyframes moveDot {
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}

/* Username tag */
.profile-username2 {
  font-size: 0.9rem;
  font-weight: 500;
  color: #555;
  margin-left: 15px;
  padding: 3px 10px;
  border-left: 2px solid #5c55bf;
  opacity: 0.85;
}
</style>

</head>
<?php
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
                    <h3 class="fw-bold mb-3">डॅशबोर्ड <span class="profile-username2 d-md-none" style="margin-left:180px;">

                    <h3 class="dashboard-heading fw-bold mb-3">
                    डॅशबोर्ड 
                    <span class="profile-username2 d-md-none">YourName</span>
                  </h3>


                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?php echo $_SESSION['name']; ?></span>
                    </span></h3>
                
                   
                    
                 
             

                    <!-- Date Range Filter Form -->
                    <form method="GET" class="mb-3" style="display :none">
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

                    function addDateRange($query, $fromDate, $toDate, $dateField = 'inspection_date')
                    {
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
            
                    <!-- card 1 -->

                       <div class="row g-4">
            <!-- Card 1: Total Objectives -->
                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-6">
                          <div class="card1 card-primary1">
                              <div class="card-header1">
                                  <h4 class="card-category1">एकूण उदिष्ट</h4>
                                  <h4 class="card-title1">
                                      <?php
                                      $get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
                                      $row_school = mysqli_fetch_assoc($get_school)['cnt'];
                                      
                                      $get_arogya = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
                                      $row_arogya = mysqli_fetch_assoc($get_arogya)['cnt'];
                                      
                                      $get_upkendra = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
                                      $row_upkendra = mysqli_fetch_assoc($get_upkendra)['cnt'];
                                      
                                      $get_anganwadi = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
                                      $row_anganwadi = mysqli_fetch_assoc($get_anganwadi)['cnt'];
                                      
                                      $total = $row_school + $row_arogya + $row_upkendra + $row_anganwadi;
                                      echo $total;
                                      ?>
                                  </h4>
                              </div>
                              <div class="card-body1">
                                  <div class="card-stats1">
                                      <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>अंगणवाडी <br>भेटी<br><?php echo $row_anganwadi; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>शाळा<br> भेटी<br><?php echo $row_school; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>आरोग्य केंद्र भेटी<br><?php echo $row_arogya; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>ग्रामपंचायत भेटी<br><?php echo $row_upkendra; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>पशुसंवर्धन दवाखाने भेटी<br><?php echo $row_upkendra; ?></span></a>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <!-- Card 2: Today's Objectives -->
                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-6">
                          <div class="card1 card-warning1">
                              <div class="card-header1">
                                  <h4 class="card-category1">आजच्या उदिष्ट</h4>
                                  <h4 class="card-title1">
                                      <?php
                                      $today = date('Y-m-d');
                                      $get_schoolT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit WHERE inspection_date = '$today'");
                                      $row_schoolT = mysqli_fetch_assoc($get_schoolT)['cnt'];
                                      
                                      $get_arogyaT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date='$today'");
                                      $row_arogyaT = mysqli_fetch_assoc($get_arogyaT)['cnt'];
                                      
                                      $get_upkendraT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date='$today'");
                                      $row_upkendraT = mysqli_fetch_assoc($get_upkendraT)['cnt'];
                                      
                                      $get_anganwadiT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection WHERE inspection_date='$today'");
                                      $row_anganwadiT = mysqli_fetch_assoc($get_anganwadiT)['cnt'];
                                      
                                      $totalT = $row_schoolT + $row_arogyaT + $row_upkendraT + $row_anganwadiT;
                                      echo $totalT;
                                      ?>
                                  </h4>
                              </div>
                              <div class="card-body1">
                                  <div class="card-stats1">
                                      <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>अंगणवाडी <br>भेटी<br><?php echo $row_anganwadiT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>शाळा <br>भेटी<br><?php echo $row_schoolT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>आरोग्य केंद्र भेटी<br><?php echo $row_arogyaT + $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>ग्रामपंचायत भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>पशुसंवर्धन दवाखाने भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <!-- Card 3: Completed Objectives -->
                      <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                          <div class="card1 card-info1">
                              <div class="card-header1">
                                  <h4 class="card-category1">पूर्ण उदिष्ट</h4>
                                  <h4 class="card-title1">
                                      <?php
                                      $get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
                                      $row_school = mysqli_fetch_assoc($get_school)['cnt'];
                                      
                                      $get_arogya = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
                                      $row_arogya = mysqli_fetch_assoc($get_arogya)['cnt'];
                                      
                                      $get_upkendra = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
                                      $row_upkendra = mysqli_fetch_assoc($get_upkendra)['cnt'];
                                      
                                      $get_anganwadi = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
                                      $row_anganwadi = mysqli_fetch_assoc($get_anganwadi)['cnt'];
                                      
                                      $total = $row_school + $row_arogya + $row_upkendra + $row_anganwadi;
                                      echo $total;
                                      ?>
                                  </h4>
                              </div>
                              <div class="card-body1">
                                  <div class="card-stats1">
                                      <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>अंगणवाडी <br> भेटी<br><?php echo $row_anganwadi; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>शाळा <br> भेटी<br><?php echo $row_school; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>आरोग्य केंद्र भेटी<br><?php echo $row_arogya; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>ग्रामपंचायत भेटी<br><?php echo $row_upkendra; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>पशुसंवर्धन दवाखाने भेटी<br><?php echo $row_upkendra; ?></span></a>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <!-- Card 4: Upcoming Objectives -->
                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-6">
                          <div class="card1 card-danger1">
                              <div class="card-header1">
                                  <h4 class="card-category1">येणाऱ्या उदिष्ट</h4>
                                  <h4 class="card-title1">
                                      <?php
                                      $today = date('Y-m-d');
                                      $get_schoolT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit WHERE inspection_date = '$today'");
                                      $row_schoolT = mysqli_fetch_assoc($get_schoolT)['cnt'];
                                      
                                      $get_arogyaT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date='$today'");
                                      $row_arogyaT = mysqli_fetch_assoc($get_arogyaT)['cnt'];
                                      
                                      $get_upkendraT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date='$today'");
                                      $row_upkendraT = mysqli_fetch_assoc($get_upkendraT)['cnt'];
                                      
                                      $get_anganwadiT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection WHERE inspection_date='$today'");
                                      $row_anganwadiT = mysqli_fetch_assoc($get_anganwadiT)['cnt'];
                                      
                                      $totalT = $row_schoolT + $row_arogyaT + $row_upkendraT + $row_anganwadiT;
                                      echo $totalT;
                                      ?>
                                  </h4>
                              </div>
                              <div class="card-body1">
                                  <div class="card-stats1">
                                      <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>अंगणवाडी <br> भेटी<br><?php echo $row_anganwadiT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>शाळा <br> भेटी<br><?php echo $row_schoolT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>आरोग्य केंद्र भेटी<br><?php echo $row_arogyaT + $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>ग्रामपंचायत भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>पशुसंवर्धन दवाखाने भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <!-- Card 5: Incomplete Objectives -->
                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-6">
                          <div class="card1 card-success1">
                              <div class="card-header1">
                                  <h4 class="card-category1">अपूर्ण उदिष्ट</h4>
                                  <h4 class="card-title1">
                                      <?php
                                      $today = date('Y-m-d');
                                      $get_schoolT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit WHERE inspection_date = '$today'");
                                      $row_schoolT = mysqli_fetch_assoc($get_schoolT)['cnt'];
                                      
                                      $get_arogyaT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date='$today'");
                                      $row_arogyaT = mysqli_fetch_assoc($get_arogyaT)['cnt'];
                                      
                                      $get_upkendraT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date='$today'");
                                      $row_upkendraT = mysqli_fetch_assoc($get_upkendraT)['cnt'];
                                      
                                      $get_anganwadiT = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection WHERE inspection_date='$today'");
                                      $row_anganwadiT = mysqli_fetch_assoc($get_anganwadiT)['cnt'];
                                      
                                      $totalT = $row_schoolT + $row_arogyaT + $row_upkendraT + $row_anganwadiT;
                                      echo $totalT;
                                      ?>
                                  </h4>
                              </div>
                              <div class="card-body1">
                                  <div class="card-stats1">
                                      <a href="school_report_tracking.php?dateType=today&type=शालेय उदिष्ट"><span>अंगणवाडी <br> भेटी<br><?php echo $row_anganwadiT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>शाळा <br> भेटी<br><?php echo $row_schoolT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>आरोग्य केंद्र भेटी<br><?php echo $row_arogyaT + $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>ग्रामपंचायत भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                      <a href="school_report_tracking.php?dateType=all&type=शालेय उदिष्ट"><span>पशुसंवर्धन दवाखाने भेटी<br><?php echo $row_upkendraT; ?></span></a>
                                  </div>
                              </div>
                          </div>
                      </div>
                                </div>
                   <br><br>
              
                        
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
                            document.getElementById('month').addEventListener('change', function() {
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


                         <div class="col-sm-12 col-md-6">
                <div class="card card-stats card-round">
                     <form id="departmentForm" method="GET" style="display :none">
    <div class="col-sm-4 col-md-4 m-2">
        <label for="Department">विभाग</label>
        <select class="form-select" id="Department" name="department" onchange="changeSRC()" required>
            <option selected  value="">सर्व</option>
            
            <?php
             include('include/conn.php');
            $query = mysqli_query($conn, "SELECT DISTINCT(department) FROM departments");
            while ($row = mysqli_fetch_assoc($query)) {
                $selected = ($row['department'] === $selectedDepartment) ? 'selected' : '';
                echo "<option value='{$row['department']}' $selected>{$row['department']}</option>";
            }
            ?>
        </select>
    </div>
</form>
                          <iframe style="width: 100%; height: 500px; border: none;" id="graphFrame"></iframe>
                  </div>
             </div> 
             <script>
                    function changeSRC() {
                        // alert("plpl");
                        var department = document.getElementById("Department").value;
                        var graphFrame = document.getElementById("graphFrame");
                        graphFrame.src = "graaph.php?department=" + department;
                    }
                    changeSRC();
                    //    src="graaph.php?department=<?php echo urlencode($selectedDepartment); ?>"
                </script>
                        <div class="col-sm-12 col-md-6 newone" style="display :none">
                            <div class="card card-stats card-round">
                                <div class="card-header">
                                    <h4 class="card-title">प्रलंबित उद्धिष्ट अहवाल</h4>
                                </div>
                                <?php
                                // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka_villages");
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

                        <div class="col-sm-12 col-md-6 newone" style="display :none">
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

                        <div class="col-sm-12 col-md-6 newone" style="display :none">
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
                        <div class="col-sm-12 col-md-6 newone" style="display :none">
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

                        <div class="col-sm-12 col-md-6 newone">
                                    <div class="card card-stats card-round">
                                        <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – औषध वाटप कक्ष  होय/नाही</h5>
                                        <hr style="margin: 0px">
                                        <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                            class="graphFrame" id="graphFrameExp" src="aushadh_graph.php"
                                            data-src="aushadh_graph.php"></iframe>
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

                    function showfacility() {
                        // Get the selected date value from the dropdown
                        var facility = $("#facility").val();

                        $("#showpie").attr("src", "facilityGraph_db.php?facility=" + facility);

                    }
                </script>
                        <!-- <div class="col-sm-12 col-md-6 newone">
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
                                <iframe style="width: 100%; height: 430px; border: none; overflow: hidden;"
                                    id="sChartFrame"
                                    src="school_chart.php"></iframe>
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
                        </script> -->




                    </div>
                    <!--Footer-->


                    <?php include('include/footer.php'); ?>
                </div>

                <!--End Footer-->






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
                        var facility = $("#facility").val();

                        $("#showpie").attr("src", "facilityGraph_db.php?facility=" + facility);

                    }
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