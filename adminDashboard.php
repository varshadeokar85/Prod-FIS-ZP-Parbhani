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
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
        
        
  .profile-username2 {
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
<style>
.main-dashboard-btn {
    background-color: darkgreen !important;
    color: #fff !important;
    border: none !important;
    border-radius: 20px;
    font-weight: 600;
    padding: 6px 16px;
    margin-right: 20px; /* button aur text ke bich space */
}

.main-dashboard-btn:hover,
.main-dashboard-btn:focus,
.main-dashboard-btn:active {
    background-color: darkgreen !important;
    color: #fff !important;
    box-shadow: none !important;
}
</style>

<div class="d-flex align-items-center mb-3 justify-content-center">
    <!-- Main Dashboard Button -->
    <a href="https://zpparbhani.com/index.php" class="btn btn-sm main-dashboard-btn me-3">
        <i class="bi bi-speedometer2"></i> Main Dashboard
    </a>

    <!-- Centered Heading -->
    <div class="flex-grow-1 d-flex justify-content-center">
        <h3 class="fw-bold m-0 heading-dot text-center">
            डॅशबोर्ड 
        </h3>
    </div>
</div>
<hr>

<!-- Heading Dot Style -->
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
  background: #e7e7f1ff;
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


                    <!-- <h3 class="dashboard-heading fw-bold mb-3">
  डॅशबोर्ड 
  <span class="profile-username2 d-md-none">YourName</span>
</h3> -->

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

                      <!-- <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?php echo $_SESSION['name']; ?></span>
                    </span></h3> -->
                
                   
                    
                 
             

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
                        <style>
/* ================= Sidebar ================= */
#sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 150vh;
    overflow-y: auto;
    z-index: 1000;
    transition: all 0.3s ease;
    padding-top: 70px;
    margin-top: 100px;
}

/* Hide scrollbar but keep functionality */
#sidebar::-webkit-scrollbar {
    width: 0px;
}

/* Ensure main content doesn't overlap */
.main-panel {
    margin-left: 250px;
    transition: all 0.3s ease;
}

/* ================= Card Base ================= */
.card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 15px;
    margin: 15px;
    height: auto;
    text-align: center;
    border-radius: 16px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
    transition: all 0.3s ease-in-out;
    color: #fff;
    cursor: pointer;
    overflow: hidden;
}

/* Hover animation */
.card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

/* Card Links */
.card a {
    text-decoration: none;
    color: white;
    transition: all 0.2s;
}

.card a:hover {
    text-decoration: underline;
}

/* Card Body Fix */
.card-stats .card-body {
    padding: 1px !important;
}

/* ================= Typography ================= */
.card h4 {
    margin: 5px 0;
    font-size: 1.2rem;
    font-weight: bold;
}

.card-title {
    margin: 0;
    font-size: 20px;
}

.card-category {
    font-size: 1rem;
    font-weight: bold;
    color: #ffffff;
    margin-bottom: 5px;
    text-align: center;
    white-space: nowrap;
}

/* ================= Card Sections ================= */
.card-top {
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding-bottom: 6px;
    margin-bottom: 6px;
}

.card-bottom {
    display: flex;
    justify-content: space-around;
    gap: 10px;
    text-align: center;
}

.card-bottom div {
    flex: 1;
    font-size: 0.9rem;
    font-weight: bold;
}

/* ================= Card Variants ================= */
.card-primary {
    background: linear-gradient(135deg, #4a42c2, #6a5ae0);
}

.card-warning {
    background: linear-gradient(135deg, #f6b93b, #fa8231);
}

.card-info {
    background: linear-gradient(135deg, #17a2b8, #2ac1d5);
}

.card-success {
    background: linear-gradient(135deg, #28a745, #4cd964);
}

.card-danger {
    background: linear-gradient(135deg, #e74c3c, #ff6b6b);
}

/* Custom Blue Variant */
.card-primary1 {
    background: linear-gradient(135deg, #426cf5, #4f9eff);
    color: white;
}

/* ================= Layout Adjustments ================= */
.cards-noPad {
    padding-left: 0px;
    padding-right: 0px;
}

#reportDept {
    width: 100%;
    height: 100vh;
    border: none;
    overflow: hidden;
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

/* Responsive */
@media (max-width: 768px) {
    .card {
        margin: 8px;
        padding: 10px;
    }
    .card h4 {
        font-size: 1rem;
    }
    .card-bottom div {
        font-size: 0.8rem;
    }
}

/* Remove Bootstrap gray alert */
.alert-secondary {
    display: none !important;
}

/* Button Styling */
.btn-primary {
    background-color: #4a42c2 !important;
    border: #4a42c2 !important;
}
</style>


                      <style>
/* Card styling */
.card-primary1 {
    border-radius: 12px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.12);
    background: #fff;
    padding: 18px;
    margin-bottom: 20px;
    text-align: center;
    transition: all 0.3s ease-in-out;
    height: 100%;
    color: #fff; /* text will be white on colored cards */
}

.card-primary1:hover {
    transform: translateY(-6px);
    box-shadow: 0px 6px 14px rgba(0,0,0,0.2);
}

/* Card sections */
.card-top {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
}

.card-category {
    font-size: 14px;
    margin-bottom: 12px;
}

.card-bottom {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
}

/* Brand color-based variations (7 cards) */
#card01 { background: navy; color:white; }  /* Main signature color */
#card02 { background: #3cb371; color:white; }  /* Soft blue */
#card03 { background: #b42f07ff; }  /* Teal green */
#card04 { background: blueviolet; }  /* Pink */
#card05 { background: gray   ; }  /* Orange */
#card06 { background: #008080; }  /* Fresh green */
#card07 { background: #1679afff; }  /* Cool gray */
#card08 { background: #9b1479ff; }  /* Cool gray */

/* Grid - always 4 per row on desktop */
.row.cards .col-md-3 {
    flex: 0 0 25%;   /* 4 per row */
    max-width: 25%;
}

/* Responsive tweaks */
@media (max-width: 992px) {
    .row.cards .col-md-3 {
        flex: 0 0 50%;   /* 2 per row */
        max-width: 50%;
    }
}

@media (max-width: 576px) {
    .row.cards .col-md-3 {
        flex: 0 0 100%;  /* 1 per row */
        max-width: 100%;
    }


   
}

.card.card-stats {
    border-radius: 12px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e6e6e6;
}

.card-title {
    font-weight: 600;
    color: #2a4d94 !important;
    text-align: center;
}

.table th {
    font-size: 14px;
    letter-spacing: .5px;
}

.table td {
    font-size: 15px;
}

.table tbody tr:hover {
    background: #eef4ff !important;
    cursor: pointer;
    transition: .3s ease;
}

.badge {
    font-size: 14px;
    border-radius: 8px;
}
.table thead th{
    padding : 12px 18px!important;
}

.table>tbody>tr>td, .table>tbody>tr>th{
    padding : 16px 20px!important;
}
                    </style>
                    <!-- card 1 -->

                      <div class="row d-flex " style="justify-content: center;">
                         
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad" >
                             <!-- <a href="school_report_copy.php?dateType=all"> -->
                            <div class="card card-stats  card-round" id="card01" style="cursor:auto;">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12   ">
                                                <h4 class="card-category">एकूण भेटी</h4>
                                            </div>
                                            <div class="col-md-12">
                                                <h4 class="card-title text-white" id="total-count" style='color: white !important'>
                                                    <?php
                                                    $get_school = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM school_visit");
                                                    $row_school = mysqli_fetch_assoc($get_school)['cnt'];
                                                    
                                                    $get_arogya = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
                                                    $row_arogya = mysqli_fetch_assoc($get_arogya)['cnt'];
                                                    
                                                    $get_upkendra = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
                                                    $row_upkendra = mysqli_fetch_assoc($get_upkendra)['cnt'];
                                                    
                                                    $get_anganwadi = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
                                                    $row_anganwadi = mysqli_fetch_assoc($get_anganwadi)['cnt'];
                                                    
                                                    $get_vatenary = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM veterinary_visit");
                                                    $row_vatenary = mysqli_fetch_assoc($get_vatenary)['cnt'];

                                                    $get_gp = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM gp_visit");
                                                    $row_gp = mysqli_fetch_assoc($get_gp)['cnt'];
                                                    
                                                    $total = $row_school+$row_arogya+$row_upkendra+$row_anganwadi+$row_vatenary+$row_gp;
                                                    echo $total;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                             <!-- </a> -->
                        </div>

                        <!-- =================================== -->

                        <!-- card 2 -->

                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                             <!-- <a href="school_report_copy.php?dateType=today"> -->
                            <div class="card card-stats  card-round" id="card02" style="cursor:auto;">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category">आजच्या भेटी</h4>
                                            </div>
                                            <div class="col-md-12">
                                                <h4 class="card-title text-white" style='color: white !important'></h4>
                                                    <?php
                                                    $today = date('Y-m-d');
                                                    // $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%'");
                                                    // echo mysqli_num_rows($get_insp);
                                                    
                                                     $get_schoolT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM school_visit WHERE inspection_date = '$today'");
                                                    $row_schoolT = mysqli_fetch_assoc($get_schoolT)['cnt'];
                                                    
                                                    $get_arogyaT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit WHERE inspection_date='$today' ");
                                                    $row_arogyaT = mysqli_fetch_assoc($get_arogyaT)['cnt'];
                                                    
                                                    $get_upkendraT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection WHERE inspection_date='$today'");
                                                    $row_upkendraT = mysqli_fetch_assoc($get_upkendraT)['cnt'];
                                                    
                                                    $get_anganwadiT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection WHERE inspection_date='$today'");
                                                    $row_anganwadiT = mysqli_fetch_assoc($get_anganwadiT)['cnt'];
                                                    
                                                    $get_vatenaryT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM veterinary_visit WHERE inspection_date='$today'");
                                                    $row_vatenaryT = mysqli_fetch_assoc($get_vatenaryT)['cnt'];

                                                     $get_gpT = mysqli_query($conn,"SELECT COUNT(id) as 'cnt' FROM gp_visit WHERE inspection_date='$today'");
                                                    $row_gpT = mysqli_fetch_assoc($get_gpT)['cnt'];
                                                    
                                                    $totalT = $row_schoolT+$row_arogyaT+$row_upkendraT+$row_anganwadiT+$row_vatenaryT+$row_gpT;
                                                    echo $totalT;
                                                    ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                             </a>
                        </div>
                        <!-- =================================== -->

                        <!-- card 3 -->

                       <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2PX;" id="card03">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">शालेय भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'अंगणवाडी'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'अंगणवाडी'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="school_report_tracking.php?dateType=today&type=शालेय भेटी"><span>आजच्या <br>
                                                    <?php echo $row_schoolT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="school_report_tracking.php?dateType=all&type=शालेय भेटी"><span>एकूण <br>
                                                    <?php echo $row_school ; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- =================================== -->

                        <!-- card 4 -->
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2PX;" id="card04">
                                <div class="card-body">
                                    <!-- Top section -->
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">अंगणवाडीतील भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'अंगणवाडी'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'अंगणवाडी'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="anganwadi_report_tracking.php?dateType=today&type=अंगणवाडीतील भेटी"><span>आजच्या <br>
                                                    <?php echo $row_anganwadiT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="anganwadi_report_tracking.php?dateType=all&type=अंगणवाडीतील भेटी"><span>एकूण <br>
                                                    <?php echo $row_anganwadi ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--</div>-->
                        <!-- <div class="row d-flex justify-content-between">-->
                         <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2px;" id="card05">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top pt-1">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">आरोग्य केंद्रावरील भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="arogya_report_tracking.php?dateType=today&type=आरोग्य केंद्र"><span>आजच्या <br>
                                                    <?php echo $row_arogyaT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="arogya_report_tracking.php?dateType=all&type=आरोग्य केंद्र"><span>एकूण <br>
                                                    <?php echo $row_arogya ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card 4 -->
                        <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats  card-round" style="padding: 2px;" id="card06">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">आरोग्य उपकेंद्रावरील भेटी</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="health_report_tracking.php?dateType=today&type=आरोग्य उपकेंद्रावरील भेटी"><span>आजच्या <br>
                                                    <?php echo $row_upkendraT ?></span></a>
                                        </div>
                                        <div>
                                            <a href="health_report_tracking.php?dateType=all&type=आरोग्य उपकेंद्रावरील भेटी"><span>एकूण <br>
                                                    <?php  echo $row_upkendra ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         

<!-- card 4 -->
                            <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats " style="padding: 2px;" id="card07">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">पशुसंवर्धन</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                    <div class="card-bottom">
                                        <div>
                                            <a href="vaternary_downTrack.php?dateType=today&type=पशुसंवर्धन"><span>आजच्या <br>
                                                    <?php echo $row_vatenaryT; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="vaternary_downTrack.php?dateType=all&type=पशुसंवर्धन"><span>एकूण <br>
                                                    <?php  echo $row_vatenary ; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                           <div class="col-6 col-sm-4 col-md-3 col-lg-3 col-xxl-3 cards-noPad">
                            <div class="card card-stats " style="padding: 2px;" id="card08">
                                <div class="card-body">
                                    <!-- Top section --> 
                                    <div class="card-top">
                                        <div class="row" style="display: flex;">
                                            <div class="col-md-12">
                                                <h4 class="card-category pt-3">ग्रामपंचायत</h4>
                                            </div>
                                            <div class="col-md-6">
                                                <h4 class="card-title">
                                                    <?php
                                                        $today = date('Y-m-d');
                                                        // $get_insp_today = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE dateTime LIKE '$today%' AND Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        //  $get_insp = mysqli_query($conn,"SELECT * FROM inspectionEntry WHERE Aasthapana = 'आरोग्य उपकेंद्र'");
                                                        ?>   
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bottom section -->
                                  <div class="card-bottom">
                                        <div>
                                            <a href="gp_downTrack.php?dateType=today&type=पशुसंवर्धन"><span>आजच्या <br>
                                                    <?php echo $row_gpT; ?></span></a>
                                        </div>
                                        <div>
                                            <a href="gp_downTrack.php?dateType=all&type=पशुसंवर्धन"><span>एकूण <br>
                                                    <?php  echo $row_gp; ?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                         </div>

                        <!-- Upper 8 cards Ends  -->

                    </div>
                   <br><br>
                    <div class="row">

                           <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round" style="margin-right:0">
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
                            <div class="card card-stats card-round" style="margin-left:0">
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
                <div class="card card-stats card-round" style="margin-right:0">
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

                                        <div class="col-sm-12 col-md-6 newone" style="">
                            <div class="card card-stats card-round" style="margin-left:0">
                                <div class="card-header">
                                    <h4 class="card-title">विभाग निहाय अहवाल</h4>
                                </div>
                               
                              
     <div class="table-responsive">
    <table class="table table-hover table-bordered text-center align-middle shadow-sm">
        <thead class="bg-primary text-white">
            <tr>
               <th>विभाग</th>
<th>पूर्ण</th>
<th>प्रलंबित</th>
<th>एकूण</th>

            </tr>
        </thead>
        <tbody>
        <?php
        $sqlD = "SELECT * FROM departments LIMIT 5";
        $result = mysqli_query($conn, $sqlD);

        while($row = mysqli_fetch_assoc($result)){
            $dept_id = $row['id'];

            if($dept_id == "1"){
              $query = mysqli_query($conn,
"SELECT 
    COUNT(v.id) AS total,
    SUM(CASE WHEN d.form_id IS NOT NULL THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN d.form_id IS NULL THEN 1 ELSE 0 END) AS pending
FROM school_visit v
LEFT JOIN school_visit_details d ON v.id = d.form_id"
);


$resultCount = mysqli_fetch_assoc($query);

$completed = $resultCount['completed'];
$pending   = $resultCount['pending'];
$total     = $resultCount['total'];
               
            }else if($dept_id == "2"){
           
// Table 2: Health Subcenter Inspection
$q2 = mysqli_query($conn,
"SELECT 
    SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending,
    COUNT(*) AS total
FROM anganwadi_inspection"
);
$r2 = mysqli_fetch_assoc($q2);


// ➕ Combine Both
$completed =  $r2['completed'];
$pending   = $r2['pending'];
$total     =  $r2['total'];


            }else if($dept_id == "3"){
          // Table 1: Arogya Kendra Visit
$q1 = mysqli_query($conn,
"SELECT
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status IS NULL OR status = '' OR status != 'Completed' THEN 1 ELSE 0 END) AS pending,
    COUNT(*) AS total
FROM arogya_kendra_visit"
);
$r1 = mysqli_fetch_assoc($q1);


// Table 2: Health Subcenter Inspection
$q2 = mysqli_query($conn,
"SELECT
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN status IS NULL OR status = '' OR status != 'Completed' THEN 1 ELSE 0 END) AS pending,
    COUNT(*) AS total
FROM health_subcenter_inspection
"
);
$r2 = mysqli_fetch_assoc($q2);


// ➕ Combine Both
$completed = $r1['completed'] + $r2['completed'];
$pending   = $r1['pending'] + $r2['pending'];
$total     = $r1['total'] + $r2['total'];


            }else if($dept_id == "4"){
                
              $query = mysqli_query($conn,
"SELECT 
    COUNT(v.id) AS total,
    SUM(CASE WHEN d.form_id IS NOT NULL THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN d.form_id IS NULL THEN 1 ELSE 0 END) AS pending
FROM gp_visit v
LEFT JOIN gp_visit_details d ON v.id = d.form_id"
);


$resultCount = mysqli_fetch_assoc($query);

$completed = $resultCount['completed'];
$pending   = $resultCount['pending'];
$total     = $resultCount['total'];

            }else if($dept_id == "5"){
                $tableName = "veterinary_visit";
                
              $query = mysqli_query($conn,
"SELECT 
    COUNT(v.id) AS total,
    SUM(CASE WHEN d.form_id IS NOT NULL THEN 1 ELSE 0 END) AS completed,
    SUM(CASE WHEN d.form_id IS NULL THEN 1 ELSE 0 END) AS pending
FROM veterinary_visit v
LEFT JOIN veterinary_visit_detalis d ON v.id = d.form_id"
);


$resultCount = mysqli_fetch_assoc($query);

$completed = $resultCount['completed'];
$pending   = $resultCount['pending'];
$total     = $resultCount['total'];
            }

      

        ?>
            <tr>
                <td class="fw-semibold text-dark"><?= $row['department']; ?></td>
                <td>
                    <a href="downtracking_report.php?dept=<?= $row['id']; ?>&status=Completed" 
                        class="badge bg-success px-3 py-2 text-decoration-none">
                        <?= $completed; ?>
                    </a>
                </td>
                <td>
                    <a href="downtracking_report.php?dept=<?= $row['id']; ?>&status=Pending" 
                        class="badge bg-warning text-dark px-3 py-2 text-decoration-none">
                        <?= $pending; ?>
                    </a>
                </td>
                <td>
                    <a href="downtracking_report.php?dept=<?= $row['id']; ?>&status=Total" 
                        class="badge bg-info px-3 py-2 text-decoration-none">
                        <?= $total; ?>
                    </a>
                </td>
            </tr>
        <?php } ?>
      </tbody>
    </table>
</div>


                            </div>
                            </div>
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
                                <div class="card-header">
                                    <h4 class="card-title">प्रलंबित उद्धिष्ट अहवाल</h4>
                                </div>
                                <?php
                                // $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM taluka_villages");
                                // while ($row = mysqli_fetch_assoc($query)) {
                                //     $selected = ($row['taluka'] === $selectedDepartment) ? 'selected' : '';
                                //     echo
             include('include/footer.php'); // Optional footer 
            ?>
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Image Popup Structure -->
    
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
                $('#talukaFilter, #anganwadiFilter').prop('disabled', true);
            }

            // Function to update Anganwadi dropdown
            function updateAnganwadiDropdown(selectedTalukaValue, preselectedAnganwadiNumber) {
                const anganwadiFilter = $('#anganwadiFilter');
                const currentAnganwadiVal = anganwadiFilter.val(); // Store current value before disabling

                anganwadiFilter.prop('disabled', true).empty().append('<option value="">Loading...</option>');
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


                        anganwadiFilter.prop('disabled', false);
                        if ($.fn.select2) {
                            anganwadiFilter.trigger('change.select2'); // Refresh Select2
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("Error fetching Anganwadis via AJAX:", textStatus, errorThrown);
                        anganwadiFilter.empty().append('<option value="">Error loading Anganwadis</option>').prop('disabled', false);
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