<!DOCTYPE html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
// session_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit();
}

include("include/sweatAlert.php");
include('include/conn.php');
include('include/title.php');

$id = isset($_GET['id']) ? $_GET['id'] : null;
// Default values for variables. Initialize with empty strings or appropriate defaults
$school_name = '';
$udise_code = '';
$hos_name = '';
$hos_mobile_number = '';
$inspection_date = '';
$schoolChoice = '';
$taluka = '';
// $approvedTeachers = '';
// $workingTeachers = '';
// $femaleCount = '';
// $maleCount = '';
// $presentteachers='';
// $femaleTeachers = '';
// $visitedClass = '';
$grade = '';
$section = '';
$boysCount = '';
$girlsCount = '';
$totalCount = '';
$attendancePercentage = '';
$boysPresent = '';
$girlsPresent = '';
$totalPresent = '';
$attendancePercentagePresent = '';
$boysAbsent = '';
$girlsAbsent = '';
$totalAbsent = '';
$attendancePercentageAbsent = '';
$facility1 = 0;
$facility2 = 0;
$facility3 = 0;
$facility4 = 0;
$facility5 = 0;
$facility6 = 0;
$facility7 = 0;
$facility8 = 0;
$facility9 = 0;
$facility10 = 0;
$facility11 = 0;
$facility12 = 0;
$reading_feedback = '';
$writing_feedback = '';
$math_feedback = '';
$remark='';

if ($id) {
    // Prepare SQL Query
    $sql = "SELECT school_name, udise_code, hos_name, hos_mobile_number, inspection_date, schoolChoice, taluka, grade, section, boysCount, girlsCount, totalCount, attendancePercentage, boysPresent, girlsPresent, totalPresent, attendancePercentagePresent, boysAbsent, girlsAbsent, totalAbsent, attendancePercentageAbsent, facility1, facility2, facility3, facility4, facility5, facility6, facility7, facility8, facility9, facility10, facility11, facility12, reading_feedback, writing_feedback, math_feedback,remark 
            FROM school_visit WHERE id = ?";

    // Use Prepared Statements for security
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); // Bind the ID as an integer
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch Data
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Assign values to variables
        $school_name = $row['school_name'];
        $udise_code = $row['udise_code'];
        $hos_name = $row['hos_name'];
        $hos_mobile_number = $row['hos_mobile_number'];
        $inspection_date = $row['inspection_date'];
        $schoolChoice = $row['schoolChoice'];
        $taluka = $row['taluka'];
        // $approvedTeachers = $row['approvedTeachers'];
        // $workingTeachers = $row['workingTeachers'];
        // $femaleCount = $row['femaleCount'];
        // $maleCount = $row['maleCount'];
        // $presentteachers=$row['presentteachers'];
        // $femaleTeachers = $row['femaleTeachers'];
        // $visitedClass = $row['visitedClass'];
        $grade = $row['grade'];
        $section = $row['section'];
        $boysCount = $row['boysCount'];
        $girlsCount = $row['girlsCount'];
        $totalCount = $row['totalCount'];
        $attendancePercentage = $row['attendancePercentage'];
        $boysPresent = $row['boysPresent'];
        $girlsPresent = $row['girlsPresent'];
        $totalPresent = $row['totalPresent'];
        $attendancePercentagePresent = $row['attendancePercentagePresent'];
        $boysAbsent = $row['boysAbsent'];
        $girlsAbsent = $row['girlsAbsent'];
        $totalAbsent = $row['totalAbsent'];
        $attendancePercentageAbsent = $row['attendancePercentageAbsent'];
        $facility1 = $row['facility1'];
        $facility2 = $row['facility2'];
        $facility3 = $row['facility3'];
        $facility4 = $row['facility4'];
        $facility5 = $row['facility5'];
        $facility6 = $row['facility6'];
        $facility7 = $row['facility7'];
        $facility8 = $row['facility8'];
        $facility9 = $row['facility9'];
        $facility10 = $row['facility10'];
        $facility11 = $row['facility11'];
        $facility12 = $row['facility12'];
        $reading_feedback = $row['reading_feedback'];
        $writing_feedback = $row['writing_feedback'];
        $math_feedback = $row['math_feedback'];
        $remark=$row['remark'];
    } else {
        echo "No record found for ID: " . htmlspecialchars($id);
    }

    // Close statement
    $stmt->close();
} else {
    echo "Invalid ID";
}



?>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />


    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <!-- No need for DataTables CSS/JS here, as we aren't using a DataTable -->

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
    <!-- CSS Files -->
    <style>
        
        .alert-secondary{
            display: none !important;
        }
        
        .action-buttons {
            display: inline-flex;
            gap: 10px;
            /* Adds space between buttons */
            margin-left: 95%;
        }
    </style>
    <style>
    /* Existing styles */
body {
    font-family: Arial, sans-serif;
}

.br{
    page-break-before: always !important;
}

.attendance-table,
.facilities-table{
    width: 100%;
    /* Use full width for better screen display */
    border-collapse: collapse;
    margin-top: 10px;
    margin-left: auto;
    /* Center tables if container allows */
    margin-right: auto;
}

.attendance-table th,
.attendance-table td,
.facilities-table th,
.facilities-table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
    /* Center align by default */
}

.facilities-table td:nth-child(2)
/* Align facility description left */
{
    /* Align feedback left */
    text-align: left;
}

.facilities-table th {
    /* Header alignment */
    text-align: left;
}

.facilities-table th:first-child,
/* Align Sr. No center */
.facilities-table th:nth-child(n+3) {
    /* Align Yes/No headers center */
    text-align: center;
}

.attendance-table th,
.facilities-table th:nth-child(n+3)
{
    text-align: center;
    /* Ensure specific headers are centered */
}


.attendance-table th,
.facilities-table th{
    background-color: #f2f2f2;
    font-weight: bold;
}

.attendance-table input[type="text"]{
    width: 100%;
    padding: 5px;
    box-sizing: border-box;
    border: none;
    text-align: center;
    background-color: transparent;
}


.attendance-table input[type="text"]:read-only{
    background-color: #eee;
    /* Consider removing background for print below */
}

.readonly-radio input[type="radio"] {
    pointer-events: none;
}

.radio-container {
    display: flex;
    gap: 10px;
    /* Reduced gap slightly */
    align-items: center;
    justify-content: center;
    /* Center radio buttons */
}

.radio-input {
    transform: scale(1.1);
    /* Slightly smaller radio */
}


/* --- PRINT STYLES --- */
@media print {
    body {
        font-family: 'Nikosh', Arial, sans-serif;
        /* Use a Devanagari-friendly font if available */
        font-size: 10pt;
        /* Smaller font size for print */
        margin: 0;
        padding: 0;
        background-color: #5c55bf;
        /* Ensure white background */
        color: #000;
        /* Ensure black text */
    }

    /* Hide elements not needed for print */
    .wrapper>.sidebar,
    .main-panel>.main-header,
    .main-panel>.footer,
    .breadcrumbs,
    #printReportButton,
    /* Hide the print button itself */
    .action-buttons,
    .card-header,
    #back
    {
        display: none !important;
    }

    /* Ensure main content takes full width */
    .main-panel,
    .container,
    .page-inner,
    .card,
    .card-body {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
        float: none !important;
        /* Reset floats */
    }
    .card-title {
        font-size: 14pt;
        /* Slightly larger title */
        text-align: center;
        width: 100%;
    }
    .row {
        display: block;
        /* Avoid flex issues in print */
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .col-md-4,
    .col-lg-4,
    .col-md-3,
    .col-lg-3,
    .col-md-12 {
        width: 100% !important;
        float: none !important;
        padding: 2px 5px !important;
        display: block !important;
    }

    /* Make specific info fields appear more block-like */
    .form-group {
        margin-bottom: 1px;
        /* page-break-inside: avoid; */
    }

    .form-group label {
        font-weight: bold;
        display: inline;
        margin-right: 5px;
    }

    .form-group input.form-control {
        display: inline;
        border: none !important;
        background: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        width: auto !important;
        font-size: 10pt;
        color: #000;
    }

    /* Table specific print styles */
    .attendance-table,
    .facilities-table{
        width: 100% !important;
        margin-top: 10px;
        margin-bottom: 10px;
        border: 1px solid #666 !important;
        /* Clearer border for print */
        border-collapse: collapse !important;
        page-break-inside: auto;
    }

    .attendance-table th,
    .attendance-table td,
    .facilities-table th,
    .facilities-table td {
        border: 1px solid #666 !important;
        padding: 4px !important;
        color: #000 !important;
        background-color: #fff !important;
        vertical-align: middle;
    }

    .attendance-table th,
    .facilities-table th{
        background-color: #eee !important;
        /* Light gray header for print */
        font-weight: bold;
    }

    .attendance-table{
        width: 99% !important;
    }

    /* Ensure input/textarea values are printed clearly */
    .attendance-table input[type="text"] {
        border: none !important;
        background-color: transparent !important;
        box-shadow: none !important;
        color: #000 !important;
        width: 100% !important;
        text-align: inherit;
        padding: 0 !important;
        font-size: 10pt;
        resize: none;
        overflow: visible;
        height: auto;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    /* Style radio buttons for print */
    .radio-container {
        justify-content: center;
        /* Center radios */
    }

    .radio-input {
        transform: scale(1.0);
        /* Normal size for print */
        margin-right: 3px;
        /* Browsers usually handle printing checked state well */
    }

    .radio-option {
        /* Label (होय/नाही) */
        display: inline;
    }

    /* Optionally hide the actual radio button and rely on checked + label */
    /*
          .radio-input { display: none; }
          .radio-input:checked + .radio-option { font-weight: bold; }
          */


    /* Page break control */
    h4 {
        page-break-before: avoid;
        page-break-after: avoid;
        margin-top: 18px;
        font-size: 10pt;
    }

    table {
        page-break-inside: auto;
        /* Allow tables to break */
    }

    tr {
        page-break-inside: avoid;
        /* Try to keep rows on one page */
        page-break-after: auto;
    }

    thead {
        display: table-header-group;
    }

    /* Repeat header on new page */
    tfoot {
        display: table-footer-group;
    }

    /* Repeat footer if exists */

    /* Ensure long text wraps */
    td,
    th {
        /* word-wrap: break-word; */
    }
    @page {
        margin: 0.20in;
        /* Adjust margins as needed (e.g., 1cm, 0.5in) */
        size: A4;
        /* Optional: specify paper size */
    }
}
#printReportButton {
    background-color: #5c55bf; /* Bootstrap primary color */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none; /* Remove underline if it's an <a> tag */
    display: inline-block; /* Allows padding and margin */
  }
  #printReportButton i {
    margin-right: 5px; /* Space between icon and text */
  }
.back-button {
    /* margin-left: 65%;  */
    background-color: #5c55bf; /* Bootstrap primary color */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    text-decoration: none; /* Remove underline if it's an <a> tag */
    display: inline-block; /* Allows padding and margin */
  }
  .back-button i {
    margin-right: 5px; /* Space between icon and text */
  }
        @media print {
    body {
        margin: 0;
        padding: 0;
    }

    .feedback-table {
        width: 100%;
        border-collapse: collapse;
    }

    .feedback-table th,
    .feedback-table td {
        border: 1px solid #000;
        padding: 5px;
        text-align: left;
    }

    /* Hide elements that should not be printed */
    .no-print {
        display: none !important;
    }

    /* Adjust textarea styling for print */
    textarea {
        border: none;
        background: none;
        resize: none;
        font-size: 14px;
    }
}


h1 {
  position: relative;
  padding: 0;
  margin: 0;
  font-family: "Raleway", sans-serif;
  font-weight: 300;
  font-size: 40px;
  color: #080808;
  -webkit-transition: all 0.4s ease 0s;
  -o-transition: all 0.4s ease 0s;
  transition: all 0.4s ease 0s;
}

h1 span {
  display: block;
  font-size: 0.5em;
  line-height: 1.3;
}
h1 em {
  font-style: normal;
  font-weight: 600;
}

/* === HEADING STYLE #1 === */
.one h1 {
  text-align: center;
  text-transform: uppercase;
  padding-bottom: 5px;
  font-weight: inherit;

}
.one h1:before {
  width: 28px;
  height: 5px;
  display: block;
  content: "";
  position: absolute;
  bottom: 3px;
  left: 50%;
  margin-left: -14px;
  background-color: #5c55bf;
}
.one h1:after {
  width: 100px;
  height: 1px;
  display: block;
  content: "";
  position: relative;
  /* margin-top: 25px; */
  left: 50%;
  margin-left: -50px;
  background-color: #5c55bf;
}

.three h1 {
  font-size: 28px;
  font-weight: 500;
  letter-spacing: 0;
  line-height: 1.5em;
  padding-bottom: 5px;
  position: relative;
}
.three h1:before {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  height: 5px;
  width: 55px;
  background-color: #5c55bf;
}
.three h1:after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 2px;
  height: 1px;
  width: 95%;
  max-width: 255px;
  background-color: #5c55bf;
}
.form-control:disabled, .form-control[readonly] {
    opacity: 1 !important;
    background: white !important;
}

</style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!--     Header-->
            <?php include('include/header.php'); ?>
            <!-- <?php include('include/conn.php');
             ?> -->

            <!--  Make sure this sets up your $conn variable -->
            <!--    End Header-->
            <div class="container">
                <div class="page-inner">
                    <!-- <div class="page-header">

                        <?php
                        //session_start(); // Already started at the top
                        $designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
                        $redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';
                        ?>
                    </div> -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                <button onclick="goBack()" class="back-button p-2" id="back">
                                        <i class="fas fa-arrow-left"></i>
                                    </button>
                                    <button type="button" id="printReportButton" class="p-2">
                                        <i class="fa fa-print"></i>
                                    </button>
                                    <!-- <div style="text-align: center;" class="card-title">शालेय भेट माहिती
                                </div> -->
                                </div>
                                <?php // Keep this for the "Update" functionality (editing)
                                ?>
                                <div class="card-body">
                                <div style="text-align: center;" class="card-title">शालेय भेट माहिती
                                </div>
                                    <?php
                                    // $_SESSION['unique_id']; // You probably don't need this here anymore.
                                    // Tour ID generation (Keep, but it might not be used in the school_visit table)
                                    $query = "SELECT MAX(tourId) as lastId FROM empTourEntry WHERE tourId LIKE 'TOUR%'"; // From empTourEntry
                                    $result = mysqli_query($conn, $query);
                                    $row = mysqli_fetch_assoc($result);

                                    if ($row && !empty($row['lastId'])) {
                                        $lastId = (int) substr($row['lastId'], -3);
                                        $tourId = "TOUR" . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
                                    } else {
                                        $tourId = "TOUR" . '001';
                                    }
                                    ?>

                                    <style>
                                        /* Your CSS styles (keep these) */
                                        body {
                                            font-family: Arial, sans-serif;
                                        }
                                    </style>

                                    <form action="view_school_db.php" method="POST" enctype="multipart/form-data" id="tourForm">

                                    <div class="row" style="display: flex;">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="school_name" style="color: black;">शाळेचे नाव</label>
                                            <input type="text" class="form-control" id="school_name" name="school_name"
                                                value="<?php echo htmlspecialchars($school_name); ?>" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="taluka">तालुका</label>
                                            <input type="text" class="form-control" id="taluka" name="taluka"
                                                value="<?php echo htmlspecialchars($taluka); ?>" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="inspection_date">उद्धिष्टचा दिनांक</label>
                                            <input type="date" class="form-control" id="inspection_date" name="inspection_date"
                                                value="<?php echo htmlspecialchars($inspection_date); ?>" readonly required>
                                        </div>
                                    </div>

                                           <!-- School Type -->
                                            <div class="col-6">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                                                <!-- Hidden input field to send ID -->
                                                <div class="form-group">
                                                    <label for="schoolChoice">शालेय प्रकार </label>
                                                    <input type="text" class="form-control" id="schoolChoice" name="schoolChoice"
                                                        value="<?php echo htmlspecialchars($schoolChoice); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                        <div class="form-group">
                                            <label for="hos_name">मुख्याध्यापकाचे नाव</label>
                                            <input type="text" class="form-control" id="hos_name" name="hos_name"
                                                value="<?php echo htmlspecialchars($hos_name); ?>" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="hos_mobile_number">मोबाईल नं </label>
                                            <input type="text" class="form-control" id="hos_mobile_number" name="hos_mobile_number"
                                                value="<?php echo htmlspecialchars($hos_mobile_number); ?>" readonly required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="udise_code">युडायसक्र.</label>
                                            <input type="text" class="form-control" id="udise_code" name="udise_code"
                                                value="<?php echo htmlspecialchars($udise_code); ?>" readonly required>
                                        </div>
                                    </div>

                                            <!-- Approved Teachers Count -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="approvedTeachers">मंजूर शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="approvedTeachers" name="approvedTeachers" value="<?php echo htmlspecialchars($approvedTeachers); ?>" required min="0" placeholder="मंजूर शिक्षक संख्या प्रविष्ट करा" readonly>
                                                    <div class="invalid-feedback">कृपया मंजूर शिक्षक संख्या प्रविष्ट
                                                        करा.</div>
                                                </div>
                                            </div> -->

                                            <!-- Working Teachers Count -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="workingTeachers">कार्यरत शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="workingTeachers" name="workingTeachers" value="<?php echo htmlspecialchars($workingTeachers); ?>" required min="0" placeholder="कार्यरत शिक्षक संख्या प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया कार्यरत शिक्षक संख्या प्रविष्ट
                                                        करा.</div>
                                                </div>
                                            </div> -->

                                            <!-- Female Count -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="femaleCount">स्त्री</label>
                                                    <input type="number" class="form-control" id="femaleCount" name="femaleCount" value="<?php echo htmlspecialchars($femaleCount); ?>" required min="0" placeholder="स्त्री प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया स्त्री संख्या प्रविष्ट करा.
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- Male Count -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="maleCount">पुरुष</label>
                                                    <input type="number" class="form-control" id="maleCount" name="maleCount" value="<?php echo htmlspecialchars($maleCount); ?>" required min="0" placeholder="पुरुष प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया पुरुष संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div> -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="maleCount">रिक्त शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="maleCount" name="maleCount" value="<?php echo htmlspecialchars($approvedTeachers-$workingTeachers); ?>" required min="0" placeholder="पुरुष प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया पुरुष संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div> -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="presentteachers">भेटी दिवशी हजर</label>
                                                    <input type="number" class="form-control" id="presentteachers" name="presentteachers" value="<?php echo htmlspecialchars($presentteachers); ?>" required min="0" placeholder="पुरुष प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया पुरुष संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div> -->
                                            <!-- Visited Class -->
                                            <!-- <div class="col-6">
                                                <div class="form-group">
                                                    <label for="visitedClass">भेट दिलेला वर्ग:</label>
                                                    <input type="text" class="form-control" id="visitedClass" name="visitedClass" value="<?php echo htmlspecialchars($visitedClass); ?>" required pattern="[A-Za-z0-9\s]+" placeholder="भेट दिलेला वर्ग प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया भेट दिलेला वर्ग प्रविष्ट करा.
                                                    </div>
                                                </div>
                                            </div> -->

                                            <!-- Grade -->
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="grade">इयत्ता:</label>
                                                    <input type="text" class="form-control" id="grade" name="grade" value="<?php echo htmlspecialchars($grade); ?>" required pattern="[A-Za-z0-9\s]+" placeholder="इयत्ता प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया इयत्ता प्रविष्ट करा.</div>
                                                </div>
                                            </div>

                                            <!-- Section -->
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="section">तुकडी:</label>
                                                    <input type="text" class="form-control" id="section" name="section" value="<?php echo htmlspecialchars($section); ?>" required pattern="[A-Za-z0-9\s]+" placeholder="तुकडी प्रविष्ट करा"readonly>
                                                    <div class="invalid-feedback">कृपया तुकडी प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="three">
                                                <br>
                                          <h1>भेट दिलेल्या वर्गाचा पट व उपस्थिती</h1>
                                                 </div>
                                            <!-- <h4 class="br" style="margin-top: 10px;">भेट दिलेल्या वर्गाचा पट व उपस्थिती</h4> -->
                                            <!-- Boys Count -->
                                            <style>
                                                .attendance-table {
                                                    width: 98%;
                                                    border-collapse: collapse;
                                                    margin-top: 10px;
                                                    margin-left: 12px;
                                                }

                                                .attendance-table th,
                                                .attendance-table td {
                                                    border: 1px solid #ddd;
                                                    padding: 8px;
                                                    text-align: center;
                                                }

                                                .attendance-table th {
                                                    background-color: #f2f2f2;
                                                    font-weight: bold;
                                                }

                                                .attendance-table input[type="text"] {
                                                    width: 100%;
                                                    padding: 5px;
                                                    box-sizing: border-box;
                                                    border: none;
                                                    text-align: center;
                                                    background-color: transparent; /* Make background transparent to blend with cell */
                                                }
                                                .attendance-table input[type="text"]:read-only {
                                                background-color: white; /* Or any other visual indicator */
                                                }

                                            </style>
                                            <table class="attendance-table">
                                                <thead>
                                                    <tr>
                                                        <th>तपशील</th>
                                                        <th>मुले</th>
                                                        <th>मुली</th>
                                                        <th>एकूण</th>
                                                        <th>उपस्थिती टक्केवारी</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th>पट</th>
                                                        <td><input type="text" name="boysCount" value="<?php echo htmlspecialchars($boysCount); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="girlsCount" value="<?php echo htmlspecialchars($girlsCount); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="totalCount" value="<?php echo htmlspecialchars($totalCount); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="attendancePercentage" value="<?php echo htmlspecialchars($attendancePercentage); ?>" required pattern="[0-9]+(\.[0-9]+)?" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <th>हजर</th>
                                                        <td><input type="text" name="boysPresent" value="<?php echo htmlspecialchars($boysPresent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="girlsPresent" value="<?php echo htmlspecialchars($girlsPresent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="totalPresent" value="<?php echo htmlspecialchars($totalPresent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="attendancePercentagePresent" value="<?php echo htmlspecialchars($attendancePercentagePresent); ?>" required pattern="[0-9]+(\.[0-9]+)?" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <th>गैरहजर</th>
                                                        <td><input type="text" name="boysAbsent" value="<?php echo htmlspecialchars($boysAbsent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="girlsAbsent" value="<?php echo htmlspecialchars($girlsAbsent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="totalAbsent" value="<?php echo htmlspecialchars($totalAbsent); ?>" required pattern="[0-9]+" readonly></td>
                                                        <td><input type="text" name="attendancePercentageAbsent" value="<?php echo htmlspecialchars($attendancePercentageAbsent); ?>" required pattern="[0-9]+(\.[0-9]+)?" readonly></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            
                                            <div class="three">
                                                <br>
                                                <h1>भौतिक सुविधा</h1>
                                                   </div>

                                            <!-- <h4 style="margin-top: 12px;">भौतिक सुविधा</h4> -->

<!-- CSS -->
<style>
    .radio-label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .radio-container {
        display: flex;
        gap: 15px;
        align-items: center;
        justify-content: center; /* Added to center radio buttons horizontally */
    }

    .radio-input {
        transform: scale(1.2);
        cursor: pointer;
    }

    .radio-option {
        cursor: pointer;
    }

    .readonly-radio input[type="radio"] {
        pointer-events: none; /* Disable clicking */
    }

    .readonly-textarea {
        background-color: #f0f0f0; /* Light gray background */
        border: 1px solid #ccc;
        resize: none; /* Prevents resizing */
    }

    .facilities-table {
        width: 100%;  /* Use 100% of the parent container's width */
        border-collapse: collapse;
        margin-top: 10px;
        table-layout: fixed; /* Keep cell widths consistent */
    }

    .facilities-table th,
    .facilities-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
        word-break: break-word; /* Prevent long words from overflowing */
    }

    .facilities-table th {
        background-color: #f2f2f2;
        font-weight: bold;
    }

    /* Style for the first column */
    .facilities-table td:first-child,
    .facilities-table th:first-child {
        width: 5%;  /* Adjust as needed.  Keep small. */
        text-align: center;  /* Center the content */
    }

    /* Style for the second column */
    .facilities-table td:nth-child(2),
    .facilities-table th:nth-child(2) {
        width: 75%; /* Adjust as needed.  This is the main content, so make it wider. */
    }

    /* Style for the radio button columns */
    .facilities-table td:nth-child(3),
    .facilities-table th:nth-child(3),
    .facilities-table td:nth-child(4),
    .facilities-table th:nth-child(4) {
        width: 10%;  /* Adjust as needed.  Make these equal and relatively small. */
        text-align: center;
    }
    .attendance-table th, .attendance-table td {
        padding:1px !important;
    }
</style>

<!-- HTML -->
<table class="facilities-table">
    <thead>
    <tr>
        <th rowspan="2">अ.क्र.</th>
        <th rowspan="2">तपशील</th>
        <th colspan="2">कार्यरत / वापरात</th>
    </tr>                       
    <!-- <tr>
        <th>आहे</th>
        <th>नाही</th>
    </tr> -->
    </thead>
    <tbody>
    <tr>
        <td>1</td>
        <td>आनंददायी अभ्यासक्रम अंमलबजावणी.</td>
        <td colspan="2">

        <?php
         if($facility1 == "yes"){
            ?>
         <div class="radio-container readonly-radio">
                <label for="facility1-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility1 == "no"){
            ?>
            <div class="radio-container readonly-radio">
                <label for="facility1-no" class="radio-option">नाही</label>
            </div>
            <?php
         }

        ?>
            
        </td>
        
    </tr>
    <tr>
        <td>2</td>
        <td>सखी सावित्री समिती</td>
        <td colspan="2">


        <?php
         if($facility2 == "yes"){
            ?>
         <div class="radio-container readonly-radio">
                <label for="facility2-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility2 == "no"){
            ?>
           <div class="radio-container readonly-radio">
                <label for="facility2-no" class="radio-option">नाही</label>
            </div>
            <?php
         }

        ?>
          
        </td>
      
    </tr>
    <tr>
        <td>3</td>
        <td>तक्रार पेटी</td>
        <td colspan="2">


        <?php
         if($facility3 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility3-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility3 == "no"){
            ?>
            <div class="radio-container readonly-radio">
                <label for="facility3-no" class="radio-option">नाही</label>
            </div>
            <?php
         }

        ?>
           
        </td>
    </tr>
    <tr>
        <td>4</td>
        <td>सी.सी.टी.व्ही.</td>
        <td colspan="2">


        <?php
         if($facility4 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility4-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility4 == "no"){
            ?>
             <div class="radio-container readonly-radio">
                <label for="facility4-no" class="radio-option">नाही</label>
            </div>
            <?php
         }

        ?>
            
        </td>
       
    </tr>
    <tr>
        <td>5</td>
        <td>मुलांचे स्वच्छतागृह - मुलांच्या मुताऱ्या.</td>
        <td colspan="2">

        <?php
         if($facility5 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility5-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility5 == "no"){
            ?>
             <div class="radio-container readonly-radio">
                <label for="facility5-no" class="radio-option">नाही</label>
            </div>
            <?php
         }

        ?>
        </td>
        
    </tr>
    <tr>
        <td>6</td>
        <td>मुलींचे स्वच्छता गृह- मुलींच्या मुताऱ्या.</td>
        <td colspan="2">

        <?php
         if($facility6 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility6-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility6 == "no"){
            ?>
             
            <div class="radio-container readonly-radio">
                <label for="facility6-no" class="radio-option">नाही</label>
            </div>
        
        </td>
            <?php
         }

        ?>

        </td>
        
    </tr>
    <tr>
        <td>7</td>
        <td>पिण्याचे पाणी.</td>
        <td colspan="2">
        <?php
         if($facility7 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility7-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility7 == "no"){
            ?>
              
              <div class="radio-container readonly-radio">
                <label for="facility7-no" class="radio-option">नाही</label>
            </div>
        </td>
            <?php
         }

        ?>
         </td>
        

    </tr>
    <tr>
        <td>8</td>
        <td>शाळेत पर्जन्य जल संधारण.</td>
        <td colspan="2">

        <?php
         if($facility8 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility8-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility8 == "no"){
            ?>
              
              <div class="radio-container readonly-radio">
                <label for="facility8-no" class="radio-option">नाही</label>
            </div>
        </td>
        
            <?php
         }

        ?>
    
    </tr>
    <tr>
        <td>9</td>
        <td>परसबाग.</td>
        <td colspan="2">


        <?php
         if($facility9 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility9-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility9 == "no"){
            ?>
              
              <div class="radio-container readonly-radio">
                <label for="facility9-no" class="radio-option">नाही</label>
            </div>
       
        </td>
            <?php
         }

        ?>
        </td>
        
    </tr>
    <tr>
        <td>10</td>
        <td>प्रधानमंत्री पोषण शक्ती निर्माण योजना.</td>
        <td colspan="2">
          
        <?php
         if($facility10 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility10-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility10 == "no"){
            ?>
              <div class="radio-container readonly-radio">
                <label for="facility10-no" class="radio-option">नाही</label>
            </div>
          
        
        </td>
            <?php
         }

        ?>
        </td>
        
    </tr>
    <tr>
        <td>11</td>
        <td>शालेय परिसर स्वच्छ आहे का?</td>
        <td colspan="2">

        <?php
         if($facility11 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility11-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility11 == "no"){
            ?>
              <div class="radio-container readonly-radio">
                <label for="facility11-no" class="radio-option">नाही</label>
            </div>
       
        </td>
            <?php
         }

        ?>
            
        </td>
       
    </tr>
    <tr>
        <td>12</td>
        <td>ग्रामपंचायतीकडून शाळा स्वच्छतेसाठी कर्मचारी आहेत?</td>
        <td colspan="2">


        <?php
         if($facility12 == "yes"){
            ?>
         
         <div class="radio-container readonly-radio">
                <label for="facility12-yes" class="radio-option">होय</label>
            </div>
            <?php
         }elseif($facility12 == "no"){
            ?>
              
              <div class="radio-container readonly-radio">
                <label for="facility12-no" class="radio-option">नाही</label>
            </div>
        </td>
            <?php
         }

        ?>
           
        </td>
       
    </tr>
    </tbody>
</table>
                                            <style>
                                                .feedback-table {
                                                    width: 1150px;
                                                    border-collapse: collapse;
                                                    margin-top: 10px;
                                                }

                                                .feedback-table th,
                                                .feedback-table td {
                                                    border: 1px solid #ddd;
                                                    padding: 8px;
                                                    text-align: left;
                                                }

                                                .feedback-table th {
                                                    background-color: #f2f2f2;
                                                    font-weight: bold;
                                                }

                                                .feedback-table textarea {
                                                    width: 100%;
                                                    height: 150px; /* Adjust height as needed */
                                                    box-sizing: border-box;
                                                    border: none;
                                                    resize: none;
                                                    background-color: transparent;
                                                }
                                                    .feedback-table textarea:read-only {
                                                    background-color: #eee; /* Or any other visual indicator */
                                                }
                                                .shr{
                                                    width: 100%;
                                                }
                                            </style>

<div class="three">
    <br>
  <h1>अध्ययन - क्षमता</h1>
</div>
<!-- <h4 class="br" style="margin-top: 12px;">अध्ययन - क्षमता</h4> -->

<style>
    .feedback-table {
        width: 100%; /* Take up the full width of the container */
        border-collapse: collapse;
        margin-top: 10px;
        table-layout: fixed; 
        
         /* Crucial for column widths to be respected */
    }

    .feedback-table th,
    .feedback-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
        word-break: break-word; /* Prevent long words from overflowing */
        vertical-align: top; /* Align text to the top in cells */
    }

    .feedback-table th {
        background-color: #f2f2f2;
        font-weight: bold;
    }

    .feedback-table th {
        width: 25%; /* Width for the "तपशील" column (adjust as needed) */
    }

    .feedback-table td {
        width: 75%; /* Width for the "अभिप्राय" column (adjust as needed) */
    }

    .feedback-table textarea {
        width: 100%; /* Textarea takes up the full width of its cell */
        height: 150px; /* Set a reasonable height for the textareas */
        box-sizing: border-box; /* Include padding and border in the element's total width and height */
        resize: vertical; /* Allow vertical resizing of the textarea */
        border: 1px solid #ccc;
        padding: 5px;
        font-family: sans-serif; /* or any desired font */
        font-size: 14px; /* Adjust font size if needed */
        background-color: #f0f0f0; /* Light gray background for readonly */
    }

    .feedback-table textarea[readonly] { /* Explicitly style readonly textareas */
        background-color: #f0f0f0;
    }
</style>


<table class="feedback-table">
    <thead>
    <tr>
        <th>तपशील</th>
        <th>अभिप्राय</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <th>वाचन</th>
        <td><textarea name="reading_feedback" readonly><?php echo htmlspecialchars($reading_feedback); ?></textarea></td>
    </tr>
    <tr>
        <th>लेखन</th>
        <td><textarea name="writing_feedback" readonly><?php echo htmlspecialchars($writing_feedback); ?></textarea></td>
    </tr>
    <tr>
        <th>गणितीय क्रिया</th>
        <td><textarea name="math_feedback" readonly><?php echo htmlspecialchars($math_feedback); ?></textarea></td>
    </tr>
    <tr>
        <th>शेरा</th>
        <td><textarea class="shr" name="remark" readonly><?php echo htmlspecialchars($remark); ?></textarea></td>
    </tr>
    </tbody>
</table>
                                            <!-- <div class="col-md-4 col-lg-4"> -->
                                            <!-- <div class="form-group"> -->
                                            <!-- <h4 class="br" style="margin-top: 12px;">शेरा</h4> -->

<!-- <style>
    .shr {
        width: 100%;  /* Take up the full width of the parent container */
        height: 150px; /* Adjust as needed */
        padding: 10px;
        margin-top: 5px; /* Add some space between the heading and the textarea */
        box-sizing: border-box; /* Include padding and border in width/height */
        border: 1px solid #ccc; /* Add a border for visibility */
        resize: vertical;   /* Allow vertical resizing */
        font-family: sans-serif; /* or any desired font */
        font-size: 14px;
        background-color: #f0f0f0; /* Light gray for readonly */
    }

    .shr[readonly] { /* Explicit style for readonly */
        background-color: #f0f0f0;
    }
</style> -->

<!-- <textarea class="shr" name="remark" readonly><?php echo htmlspecialchars($remark); ?></textarea> -->
                                        <!-- </div> -->
                                    <!-- </div>                         -->
                                        </div>
                                        </form>

                                        </div>
                                        </div>
                                        <!-- Removed the card containing the table -->
                                        <div class="signature-section">
                                                <div class="signature-line">
                                                    <p>तपासणी अधिकारी याचे नाव, पद व सही</p>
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
              
<style>
/* --- SIGNATURE SECTION STYLES --- */

/* Default style (hidden on screen) */
.signature-section {
    display: none;
}


/* Styles specifically for PRINT */
@media print {
    .signature-section {
        display: block !important; /* Make visible only in print */
        margin-top: 40px !important; /* Space above the signature area */
        padding-top: 20px; /* Additional padding for separation */
        border-top: 1px solid #ccc; /* Optional subtle line separator */
        text-align: right; /* Align the content (label and line) to the right */
        page-break-before: avoid; /* Try to prevent this section from starting on a new page */
        font-size: 10pt; /* Font size for the label */
        clear: both; /* Ensure it appears below any floated elements like columns */
    }

    .signature-section p {
        margin: 0 0 5px 0; /* Remove default paragraph margins, add small bottom margin */
        padding: 0;
    }

    .signature-section .signature-line {
        margin-top: 30px; /* Space between the label and the line for the actual signature */
        display: inline-block; /* Allows text-align: right to work on the container */
        width: 250px; /* Define the width of the signature line */
        border-top: 1px solid #000; /* Creates the visible black signature line */
    }
}
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const startDateInput = document.getElementById('startDate'); // These IDs don't exist in this form, so remove the event listeners
            const startTimeInput = document.getElementById('startTime');
            const endDateInput = document.getElementById('endDate');
            const endTimeInput = document.getElementById('endTime');

            // Set min date for Start Date (This part might be irrelevant now, but keep it in case you need date validation later)
            // const today = new Date().toISOString().split('T')[0];
            // startDateInput.min = today;

            // Validation on form submit or field changes (Keep this function, but adapt it if necessary)
            /* function validateDatesAndTimes() {
                 const startDate = startDateInput.value;
                 const endDate = endDateInput.value;
                 const startTime = startTimeInput.value;
                 const endTime = endTimeInput.value;

                 if (startDate && endDate) {
                     if (new Date(startDate) > new Date(endDate)) {
                         alert('समाप्ती तारीख प्रारंभ तारीखपेक्षा पुढील असावी.');
                         endDateInput.value = '';
                         return false;
                     }

                     if (startDate === endDate && startTime && endTime) {
                         if (startTime >= endTime) {
                             alert('समाप्ती वेळ प्रारंभ वेळेपेक्षा पुढील असावी.');
                             endTimeInput.value = '';
                             return false;
                         }
                     }
                 }

                 return true;
             }*/

            // Remove event listeners since the elements don't exist
            // startDateInput.addEventListener('change', validateDatesAndTimes);
            // endDateInput.addEventListener('change', validateDatesAndTimes);
            // startTimeInput.addEventListener('change', validateDatesAndTimes);
            // endTimeInput.addEventListener('change', validateDatesAndTimes);
        });
    </script>
    <script>
        // Allowed file extensions (including case-insensitive) (Keep, in case you add file uploads later)
        const allowedExtensions = ['.pdf', '.jpg', '.jpeg', '.png'];

        // Event handler for file selection (Keep, but it won't do anything unless you have a file input)
        function validateFileSelection(event) {
            const fileInput = event.target;
            const file = fileInput.files[0];

            // If no file is selected, return
            if (!file) {
                return;
            }

            const fileName = file.name.trim(); // Remove any leading or trailing spaces
            const fileExtension = fileName.slice(fileName.lastIndexOf('.')).toLowerCase();

            // Check if the file extension is in the allowed list
            if (!allowedExtensions.includes(fileExtension)) {
                // Show alert for invalid file type
                alert(`Invalid file type! Only ${allowedExtensions.join(', ')} are allowed.`);

                // Clear the file input value to allow the user to select a valid file
                fileInput.value = '';
            }
        }
    </script>

    <script>
        function removeRow(remove) { // This function is not used, but you can keep it if you plan to add dynamic row removal
            //          alert("ok");
            // Get the div element by its ID
            var divToRemove = document.getElementById(remove);
            divToRemove.remove();

        }
    </script>
    <script>
        function openFileInNewTab(fileUrl) { // Keep - for potential file viewing later
            //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
            window.open(fileUrl, '_blank'); // Opens the file in a new tab
        }
    </script>
    <script>

        function viewUploadFileInNewTab(fileUrl) { // Keep - for potential file viewing later
            //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
            window.open(fileUrl, '_blank'); // Opens the file in a new tab
        }
    </script>
    <script>
        function selectdesignation() { //Keep this, but it's not directly relevant to this specific form.
            var staff_type = document.getElementById('staff_type').value;

            document.getElementById('designation').innerHTML = "<option>Please Wait...</option>";

            $.ajax('get_designation.php', {
                type: 'POST',
                data: {
                    staff_type: staff_type
                },
                success: function(data) {

                    document.getElementById('designation').innerHTML = data;
                }
            });
        }
    </script>
    <script>
    document.getElementById('printReportButton').addEventListener('click', function() {
        window.print(); // Triggers the browser's print dialog
    });
</script>
<script>
function goBack() {
  window.location.href = "javascript:history.back()"; // Redirect to EmpDashboard.php
}
</script>
    <!--   Core JS Files   -->
    <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <!-- Remove DataTable-related scripts and CSS -->

</body>

</html>