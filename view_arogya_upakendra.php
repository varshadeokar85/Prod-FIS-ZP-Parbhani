<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit(); // Added exit() to prevent further execution after redirection
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included

// Check if the connection was successful
if ($conn->connect_error) {
    // Log error instead of dying directly on production
    error_log("Database Connection failed: " . $conn->connect_error);
    // Display a user-friendly message or redirect
    die("Connection failed. Please try again later or contact support.");
}

// Function to safely get session data
function getSessionVar($key, $default = '') {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
}

// Retrieve user-specific session info
$Role = getSessionVar('role');
$Username = getSessionVar('username');
$SystemRole = getSessionVar('system_role'); // Might indicate admin, etc.
$UserId = getSessionVar('user_id'); // Logged-in user's ID
$Name = getSessionVar('name');
$UserLevel = getSessionVar('level', 0); // Default to 0 (e.g., basic user) if not set

// Fetch data based on ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
  die("Invalid or missing ID");
}

// $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Prepare and execute the SQL query
$sql = "SELECT * FROM health_subcenter_inspection WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if data is available
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc(); // Fetch the row
// Prepare the SQL query using a prepared statement
// $sql = "SELECT * FROM health_subcenter_inspection WHERE id = ?";
// $stmt = $conn->prepare($sql);

// if ($stmt === false) {
//   die("Error preparing statement: " . $conn->error);
// }

// $stmt->bind_param("i", $id); // "i" indicates the parameter is an integer

// if ($stmt->execute()) {
//   $result = $stmt->get_result();
//   if ($result->num_rows > 0) {
//     $row = $result->fetch_assoc();
//   } else {
//     die("No record found with ID: " . htmlspecialchars($id));
//   }
// } else {
//   die("Error executing statement: " . $stmt->error);
// }

// $stmt->close();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>आरोग्य उपकेंद्र तपासणी माहिती</title>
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
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. ?>

    <!-- Font Awesome CSS (Ensure this is loaded, required for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles -->
   <style>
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
        /* --- Your existing styles remain unchanged --- */
        table.dataTable {
            width: 100%;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse;
            border: 1px solid #dee2e6; /* Add border to the table itself */
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 10px;
            border: 1px solid #dee2e6; /* Ensure all cells have borders */
            text-align: left;
            vertical-align: top; /* Default vertical alignment */
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            /* cursor: pointer; */ /* Removed cursor pointer as it's not needed for static display */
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
            padding-right: 25px;
        }

        .heading2 {
           padding-left: 5%;
           padding-bottom: 15px; /* Add some space below the heading */
            font-size: 20px;
            font-weight: bolder;
        }

        /* Column Width Adjustments */
        th:nth-child(1), /* अ.क्र */
        td:nth-child(1) {
            width: 5%;
            text-align: center; /* Center Serial Number */
        }

        th:nth-child(2), /* तपासणी विषय */
        td:nth-child(2) {
            width: 40%;
        }

        th:nth-child(3), /* तपशील */
        td:nth-child(3) {
            width: 30%;
        }

         th:nth-child(4), /* शेरा */
        td:nth-child(4) {
            width: 25%; /* Adjusted width slightly */
        }


        /* Style for the Shera cell */
        td[rowspan="21"] {
            vertical-align: middle; /* Vertically center content */
            text-align: center; /* Horizontally center content */
        }

        .center-text {
            text-align: center;
        }

        /* --- Remove styles not relevant to this display page if any --- */
        /* For example, filter container styles might not be needed here */
        .filter-container { display: none; } /* Hide if not used */

        .alert-secondary{
            display: none !important;
        }

        .t1 {
                width: 100%;
                margin: 20px 0;
            }
            .t1 th:nth-child(1), td:nth-child(1) {
                width: 10%;
                text-align: left;
            }
            .t1 th:nth-child(3), td:nth-child(3) {
                width: 10%;
            }
            .t1 th, .t1 td {
                padding: 10px 10px;
                text-align: left;
            }
        
    </style>

    <style media="print">
       /* Hide everything except the card content */
        body * {
            visibility: hidden;
        }

        .card, .card * {
            visibility: visible;
        }

        .card {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            border: none; /* Remove card border */
        }

        .card-header .btn {
            display: none; /* Hide print button in print view */
        }

        .t1{
            border-collapse: collapse !important;
            border: none !important;
        }
        .t1 td, .t1 th {
            border: none !important;
        }

        /* Improve table printing */
        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important; /* Take full width */
        }

        table.dataTable th,
        table.dataTable td {
            border: 1px solid #000 !important; /* Black borders */
            padding: 1px !important;
            font-size: 12px !important;
        }

        table.dataTable thead th {
            background-color: #eee !important;
            color: #000 !important;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #fff !important; /* Reset even row background */
        }
        

        @media print {
    .back-button,
    #printReportButton {
        display: none !important;
    }
}

        
        
    </style>
  
      <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    
    <style>
        
        h3 {
            text-align: center;
            margin-bottom: 20px;
            margin-top:50px
        }
    </style>
</head>
    
<script>
    function printTable() {
        var printContents = document.getElementById("tableToPrint").innerHTML;
        var originalContents = document.body.innerHTML;

        // Create a new window for printing
        var printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Print</title>');
        printWindow.document.write('<style>');
        printWindow.document.write('body { font-family: Arial, sans-serif; }');
        printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
        printWindow.document.write('.t1 th, .t1 td { border:none; }');
        printWindow.document.write('th, td { border: 1px solid black; padding: 3px; text-align: left; }');
        printWindow.document.write('th { background-color: #f2f2f2; }');
        printWindow.document.write('</style></head><body>');
        printWindow.document.write(printContents);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        // printWindow.print();
        printWindow.focus(); // Bring the window to the front
        setTimeout(function() {
            printWindow.print();
        }, 250);

        printWindow.onafterprint = function () {
            printWindow.close();
        };
    }
</script>
    
      <script>
        function printReport() {
            var printContents = document.getElementById("reportToPrint").innerHTML;
            var printWindow = window.open('', '', 'height=600,width=800');
            
            printWindow.document.write('<html><head><title>Print</title>');
            printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
            printWindow.document.write('<style> body { font-family: Arial, sans-serif; padding: 20px; } .report-container { max-width: 900px; margin: auto; } </style></head><body>');
            printWindow.document.write(printContents);
            printWindow.document.write('</body></html>');
            
            printWindow.document.close();
            printWindow.print();
        }
    </script>
    
<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); // Ensure this path is correct ?>

        <div class="main-panel" style="">
            <?php include('include/header.php'); // Ensure this path is correct ?>

            <div class="container ">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                  <button onclick="goBack()" class="back-button p-2">
                                     <i class="fas fa-arrow-left"></i>
                                </button>
                         <button  onclick="printTable()" class="btn btn-primary me-2">
                               <i class="fas fa-print"></i>
                            </button>
                                      
                    </div>
                                 <div class="card-body">
             <div id="tableToPrint">   
    <div id="reportToPrint" class="report-container ">
    <h2 style="margin-top:50px;text-align:center;">आरोग्य उपकेंद्र तपासणी माहिती</h2>
    <hr>
        <!-- Additional Information Table -->
        <table class="t1">
            <tr>
                <th>आरोग्य केंद्र :</th>
                <td><?= htmlspecialchars($row['phc_name']); ?></td>
                <th>उपकेंद्र :</strong> </th>
                <td><?= htmlspecialchars($row['upakendra_name']); ?></td>
            </tr>
            <tr>
                <th>तालुका :</th>
                <td><?= htmlspecialchars($row['taluka']); ?></td>
                <th>जिल्हा :</th>
                <td>कोल्हापूर</td>
            </tr>
            <tr>
                <td><strong>पथक क्रमांक :</strong></td>
                <td><?= htmlspecialchars($row['team_number']); ?></td>
                <td><strong>पथक प्रमुख :</strong></td>
                <td><?= htmlspecialchars($row['team_leader']); ?></td>
            </tr>
            <tr>
                <td><strong>दिनांक :</strong></td>
                <td><?= date("d/m/Y", strtotime($row['inspection_date'])); ?></td>

            </tr>
        </table>

                 </div>   
                 
                 
                 
                 
                 
                 
    <!-- <h3>आरोग्य तपासणी तक्ता</h3> -->
    <h3>१. आरोग्य उपकेंद्र दिशादर्शक फलक, बाह्य सुशोभीकरण आणि परिसर</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>संरक्षित भिंत</td>
                    <td><?= ($row['sanrakshit_bhint_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>प्रवेशद्वार - लोखंडी दरवाजा</td>
                    <td><?= ($row['lokhandi_darwaja_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td rowspan="2"><?= htmlspecialchars($row['praveshdwar_findings']); ?></td>
                    <td rowspan="2"><?= htmlspecialchars($row['praveshdwar_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>प्रवेशद्वार - कमान व नामफलक</td>
                    <td><?= ($row['kamaan_namphalak_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>दिशादर्शक फलक</td>
                    <td><?= ($row['dishadarshak_phalak_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['dishadarshak_phalak_findings']); ?></td>
                    <td><?= htmlspecialchars($row['dishadarshak_phalak_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५</td>
                    <td>इमारतीचे प्लास्टर/रंगरंगोटी</td>
                    <td><?= ($row['imarati_plaster_rangoti_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['imarati_plaster_rangoti_findings']); ?></td>
                    <td><?= htmlspecialchars($row['imarati_plaster_rangoti_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>२. आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>बाह्य रुग्ण विभाग (OPD)</td>
                    <td><?= ($row['bahya_rugna_vibhag_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['bahya_rugna_vibhag_findings']); ?></td>
                    <td><?= htmlspecialchars($row['bahya_rugna_vibhag_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>प्रसुती २४*७</td>
                    <td><?= ($row['prasuti_24x7_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['prasuti_24x7_findings']); ?></td>
                    <td><?= htmlspecialchars($row['prasuti_24x7_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>मोफत आरोग्य सेवा</td>
                    <td><?= ($row['mofat_arogya_seva_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['mofat_arogya_seva_findings']); ?></td>
                    <td><?= htmlspecialchars($row['mofat_arogya_seva_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>३. अंतर्गत व बाह्य स्वच्छता</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>अंतर्गत स्वच्छता</td>
                    <td><?= ($row['antargat_swachhata_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['antargat_swachhata_findings']); ?></td>
                    <td><?= htmlspecialchars($row['antargat_swachhata_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>परिसर स्वच्छता</td>
                    <td><?= ($row['parisar_swachhata_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['parisar_swachhata_findings']); ?></td>
                    <td><?= htmlspecialchars($row['parisar_swachhata_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>प्रसुती गृहाची दैनंदिन स्वच्छता</td>
                    <td><?= ($row['prasuti_grih_swachhata_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['prasuti_grih_swachhata_findings']); ?></td>
                    <td><?= htmlspecialchars($row['prasuti_grih_swachhata_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>स्वच्छता राखण्यासाठी आवश्यक साधनांची उपलब्धता</td>
                    <td><?= ($row['swachhata_sadhane_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['swachhata_sadhane_findings']); ?></td>
                    <td><?= htmlspecialchars($row['swachhata_sadhane_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
        
    <h3>४. व्यवस्थापन</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>इलेक्ट्रिक फिटिंग</td>
                    <td><?= ($row['electric_fitting_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['electric_fitting_findings']); ?></td>
                    <td><?= htmlspecialchars($row['electric_fitting_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>तडा गेलेल्या/गळणाऱ्या भिंती</td>
                    <td><?= ($row['tada_galanarya_bhinti_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tada_galanarya_bhinti_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tada_galanarya_bhinti_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>दरवाजे व खिडक्यांची अवस्था</td>
                    <td><?= ($row['darwaje_khidkya_avastha_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['darwaje_khidkya_avastha_findings']); ?></td>
                    <td><?= htmlspecialchars($row['darwaje_khidkya_avastha_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>छतावरील साफसफाई</td>
                    <td><?= ($row['chhat_safsafai_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['chhat_safsafai_findings']); ?></td>
                    <td><?= htmlspecialchars($row['chhat_safsafai_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५</td>
                    <td>पाण्याच्या नळ/पाईप फिटिंगची अवस्था</td>
                    <td><?= ($row['pani_pipe_fitting_avastha_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pani_pipe_fitting_avastha_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pani_pipe_fitting_avastha_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
                    
          <h3>५. रुग्ण तपासणी कक्ष</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead  class="table-primary">
                <tr>
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>खुर्ची आणि टेबल</td>
                    <td><?= ($row['khurchi_table_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['khurchi_table_findings']); ?></td>
                    <td><?= htmlspecialchars($row['khurchi_table_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>रुग्ण तपासणी टेबल, स्टूल व पडदा</td>
                    <td><?= ($row['tapasani_table_stool_parda_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tapasani_table_stool_parda_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tapasani_table_stool_parda_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>संस्थेचा नकाशा</td>
                    <td><?= ($row['sansthecha_nakasha_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sansthecha_nakasha_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sansthecha_nakasha_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>आरोग्य निर्देशांकातील प्रगती दर्शविणारे चार्ट</td>
                    <td><?= ($row['arogya_pragati_chart_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['arogya_pragati_chart_findings']); ?></td>
                    <td><?= htmlspecialchars($row['arogya_pragati_chart_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५</td>
                    <td>आरोग्य विषयक सेवासत्राचे वेळापत्रक</td>
                    <td><?= ($row['seva_velapatrak_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['seva_velapatrak_findings']); ?></td>
                    <td><?= htmlspecialchars($row['seva_velapatrak_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६</td>
                    <td>Updated EDD & EPD चार्ट</td>
                    <td><?= ($row['updated_edd_epd_chart_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['updated_edd_epd_chart_findings']); ?></td>
                    <td><?= htmlspecialchars($row['updated_edd_epd_chart_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>७</td>
                    <td>न्यूमोनिया / सेप्सिस / अतिसार बाबत प्रोटोकॉल</td>
                    <td><?= ($row['pneumonia_sepsis_atisar_protocols_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pneumonia_sepsis_atisar_protocols_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pneumonia_sepsis_atisar_protocols_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८</td>
                    <td>न्यूमोनिया / सेप्सिस / अतिसार बाबत औषधी उपलब्धता</td>
                    <td><?= ($row['pneumonia_sepsis_atisar_aushadhi_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pneumonia_sepsis_atisar_aushadhi_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pneumonia_sepsis_atisar_aushadhi_action_taken']); ?></td>
                </tr>
                <!-- <tr>
                    <td>9</td>
                    <td>औषधी व्यवस्थापन</td>
                    <td><?= ($row['sanrakshit_bhint_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>AEFI Kit</td>
                    <td><?= ($row['sanrakshit_bhint_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>मुदतबाह्य औषधांचा साठा</td>
                    <td><?= ($row['sanrakshit_bhint_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sanrakshit_bhint_findings']); ?></td>
                </tr> -->
            </tbody>
        </table>
    </div>

    <h3>६. मनुष्यबळ उपलब्धता</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>संख्या</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>आरोग्य सेविका (नियमित व कंत्राटी)</td>
                    <td><?= ($row['arogya_sevika_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevika_count']); ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevika_findings']); ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevika_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>आरोग्य सेवक</td>
                    <td><?= ($row['arogya_sevak_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevak_count']); ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevak_findings']); ?></td>
                    <td><?= htmlspecialchars($row['arogya_sevak_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>पार्ट टाईम कर्मचारी</td>
                    <td><?= ($row['part_time_staff_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['part_time_staff_count']); ?></td>
                    <td><?= htmlspecialchars($row['part_time_staff_findings']); ?></td>
                    <td><?= htmlspecialchars($row['part_time_staff_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>7. औषधी व्यवस्थापन</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>  
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>औषधांची मांडणी</td>
                    <td><?= ($row['aushadh_mandani_status'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['aushadh_mandani_findings']); ?></td>
                    <td><?= htmlspecialchars($row['aushadh_mandani_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>साठा/उपलब्ध औषधांची नोंद वही</td>
                    <td><?= ($row['aushadh_nond_vahi_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['aushadh_nond_vahi_findings']); ?></td>
                    <td><?= htmlspecialchars($row['aushadh_nond_vahi_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>एईएफआय किट</td>
                    <td><?= ($row['aefi_kit_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['aefi_kit_findings']); ?></td>
                    <td><?= htmlspecialchars($row['aefi_kit_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>मुदत बाह्य साठा नोंद</td>
                    <td><?= ($row['mudat_bahya_nond_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['mudat_bahya_nond_findings']); ?></td>
                    <td><?= htmlspecialchars($row['mudat_bahya_nond_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५</td>
                    <td>तपासणी दरम्यान मुदतबाह्य औषधी आढळून आली काय?</td>
                    <td><?= ($row['mudatbahya_aushadhi_found'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['mudatbahya_aushadhi_findings']); ?></td>
                    <td><?= htmlspecialchars($row['mudatbahya_aushadhi_action_taken']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
                    
                         
  <h3>८. साथरोग विभाग</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead  class="table-primary">
                <tr>
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळलेल्या त्रुटी</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>लाल/पिवळे/हिरवे काड वाटप (गाव व वषानुसार माहिती)</td>
                    <td><?= ($row['card_distribution_info_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['card_distribution_info_findings']); ?></td>
                    <td><?= htmlspecialchars($row['card_distribution_info_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>लाल व पिवळे काड पांतर</td>
                    <td><?= ($row['card_conversion_info_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['card_conversion_info_findings']); ?></td>
                    <td><?= htmlspecialchars($row['card_conversion_info_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२.१</td>
                    <td >केलेली कार्यवाही (तपशील):</td>
                    <td colspan="3"><?= htmlspecialchars($row['card_conversion_action_details']); ?></td>
                </tr>
                <tr>
                    <td>२.२</td>
                    <td>पत्रव्यवहार (तपशील):</td>
                    <td colspan="3"><?= htmlspecialchars($row['card_conversion_correspondence']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>वर्ष निहाय साथरोग उद्रेक माहिती (लागण व मृत्यू) - मागील ५ वर्षे</td>
                    <td><?= ($row['sathrog_udrek_mahit_5yr_available'] === 'yes') ?'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sathrog_udrek_mahit_5yr_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sathrog_udrek_mahit_5yr_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>गॅस्ट्रो, कॉलरा, कावीळ, डेंग्यू, चिकुनगुनिया बाबत गाव/वर्ष निहाय माहिती</td>
                    <td><?= ($row['card_distribution_info_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['specific_sathrog_mahit_findings']); ?></td>
                    <td><?= htmlspecialchars($row['specific_sathrog_mahit_action_taken']); ?></td>
                </tr>
                <tr>
                    <th>५</th>
                    <th colspan="4">पाणी स्रोता बाबत माहिती (सद्यस्थिती)</th>
                </tr>
                <tr>
                    <td>५.१</td>
                    <td>स्रोत निहाय (आड, विहीर, बोअरवेल, नळयोजना) अद्ययावत (चालू/बंद) माहिती:</td>
                    <td><?= ($row['pani_srot_mahit_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pani_srot_mahit_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pani_srot_mahit_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५.२</td>
                    <td>पाणी शुद्धीकरणाबाबत रजिस्टर, दूषित पाणी पुरवठा पत्रव्यवहार:</td>
                    <td><?= ($row['pani_shuddhikaran_register_patra_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pani_shuddhikaran_register_patra_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pani_shuddhikaran_register_patra_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५.३</td>
                    <td>पाणी नमुने पाठवण्याचा रजिस्टर (उपकेंद्र व ग्रामस्तरावर)</td>
                    <td><?= ($row['pani_namune_register_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['pani_namune_register_findings']); ?></td>
                    <td><?= htmlspecialchars($row['pani_namune_register_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५.४</td>
                    <td>मुख्यालयातील पाणी नमुने पाठवल्याचे रेकॉर्ड</td>
                    <td><?= ($row['hq_pani_namune_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['hq_pani_namune_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['hq_pani_namune_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <th>६</th>
                    <th colspan="4">पाणी पुरवठा टँकर बाबत</th>
                </tr>
                <tr>
                    <td>६.१</td>
                    <td>टंचाईग्रस्त गावे, टँकर पुरवठा, शुद्धीकरण रेकॉर्ड (माहे एप्रिल २०१७ पासून)</td>
                    <td><?= ($row['tanker_purification_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tanker_purification_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tanker_purification_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६.२</td>
                    <td>गावानुसार टीसीएल उपलब्धता</td>
                    <td><?= ($row['tcl_availability_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tcl_availability_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tcl_availability_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६.३</td>
                    <td>खरेदी रेकॉर्ड (टी.सी.एल. इत्यादी)</td>
                    <td><?= ($row['tcl_purchase_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tcl_purchase_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tcl_purchase_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६.४</td>
                    <td>नमुना पाठवण्याचा रेकॉर्ड</td>
                    <td><?= ($row['tanker_sample_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['tanker_sample_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['tanker_sample_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६.५</td>
                    <td>२०% पेक्षा कमी क्लोरीन असलेली गावे</td>
                    <td><?= ($row['low_chlorine_villages_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['low_chlorine_villages_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['low_chlorine_villages_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>७</td>
                    <td>श्वान दंश, सर्प दंश, विंचू व इतर दंश अहवाल</td>
                    <td><?= ($row['dansh_report_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['dansh_report_findings']); ?></td>
                    <td><?= htmlspecialchars($row['dansh_report_action_taken']); ?></td>
                </tr>
                <tr>
                    <th>८</th>
                    <th colspan="4">इतर नोंदी</th>
                </tr>
                 <tr>
                    <td>८.१</td>
                    <td>मीठ नमुना, शौच नमुना बाबत रेकॉर्ड:</td>
                    <td><?= ($row['salt_stool_sample_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['salt_stool_sample_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['salt_stool_sample_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८.२</td>
                    <td>ग्राम आरोग्य, पाणी पुरवठा व स्वच्छता समिती बैठक रेकॉर्ड</td>
                    <td><?= ($row['vhsnc_meeting_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['vhsnc_meeting_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['vhsnc_meeting_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८.३</td>
                    <td>शुद्धीकरणाबाबत असलेले औषधी उपलब्धता</td>
                    <td><?= ($row['purification_chemicals_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['purification_chemicals_findings']); ?></td>
                    <td><?= htmlspecialchars($row['purification_chemicals_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८.४</td>
                    <td>साथरोग किट व झिंक व ओ.आर.टी कॉर्नर</td>
                    <td><?= ($row['sathrog_kit_ort_corner_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['sathrog_kit_ort_corner_findings']); ?></td>
                    <td><?= htmlspecialchars($row['sathrog_kit_ort_corner_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८.५</td>
                    <td>पाणी शुद्धीकरण बाबत प्रशिक्षण इतिवृत्त:</td>
                    <td><?= ($row['water_purification_training_record_available'] === 'yes') ? 'उपलब्ध आहे' : 'उपलब्ध नाही'; ?></td>
                    <td><?= htmlspecialchars($row['water_purification_training_record_findings']); ?></td>
                    <td><?= htmlspecialchars($row['water_purification_training_record_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>८.६</td>
                    <td>इतर निरीक्षणे (डीएलएस कडील)</td>
                    <td colspan="3"><?= htmlspecialchars($row['other_observations_dls']); ?></td>
                    
                </tr>
            </tbody>
        </table>
    </div>
        
         <h3>९. आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead  class="table-primary">
                <tr>
                    <th>#</th>
                    <th>तपशील</th>
                    <th>उपलब्ध आहे का?</th>
                    <th>आढळले</th>
                    <th>केलेली कार्यवाही</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>१</td>
                    <td>OPD रजिस्टर</td>
                    <td><?= ($row['opd_register_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['opd_register_findings']); ?></td>
                    <td><?= htmlspecialchars($row['opd_register_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>२</td>
                    <td>IPD रजिस्टर</td>
                    <td><?= ($row['ipd_register_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['ipd_register_findings']); ?></td>
                    <td><?= htmlspecialchars($row['ipd_register_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>३</td>
                    <td>Refer Register (In/Out)</td>
                    <td><?= ($row['refer_register_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['refer_register_findings']); ?></td>
                    <td><?= htmlspecialchars($row['refer_register_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>४</td>
                    <td>Visit Book</td>
                    <td><?= ($row['visit_book_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['visit_book_findings']); ?></td>
                    <td><?= htmlspecialchars($row['visit_book_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>५</td>
                    <td>Muster Roll</td>
                    <td><?= ($row['muster_roll_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['muster_roll_findings']); ?></td>
                    <td><?= htmlspecialchars($row['muster_roll_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>६</td>
                    <td>Movement Register</td>
                    <td><?= ($row['movement_register_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['movement_register_findings']); ?></td>
                    <td><?= htmlspecialchars($row['movement_register_action_taken']); ?></td>
                </tr>
                <tr>
                    <td>७</td>
                    <td>Master File (Soft & Hard Copy)</td>
                    <td><?= ($row['master_file_available'] === 'yes') ? 'होय' : 'नाही'; ?></td>
                    <td><?= htmlspecialchars($row['master_file_findings']); ?></td>
                    <td><?= htmlspecialchars($row['master_file_action_taken']); ?></td>
                </tr>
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
            <?php include('include/footer.php'); ?>
            </div>       
    </div>


    <script>
    function goBack() {
        window.location.href = "javascript:history.back()"; // Redirect to previous page
    }
    </script>
    <?php
        } else {
            echo "<p>No records found.</p>";
        }

        // Close the connection
        $stmt->close();
        $conn->close();
    ?>
    <?php
    // Close database connection
    // if (isset($conn) && $conn instanceof mysqli) {
    //     $conn->close();
    // }
    // ?>
</body>

</html>