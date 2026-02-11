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
                <td>परभणी</td>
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
                 
                 
                 
                 
                 
                 
  

    <h3>२. आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा</h3>
                            <table class="dataTable display"> <!-- Added 'display' class for basic styling -->
                                        <thead>
                                            <tr>
                                                <th>अ.क्र</th>
                                                <th>तपासणी विषय</th> <!-- Simplified Header -->
                                                <th>तपशील</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $table = "health_subcenter_inspection";   // <-- your table name
                                            $db    = "u196817721_fisZPParbhani";     // <-- your db name

                        

$sql = "
SELECT COLUMN_NAME, COLUMN_COMMENT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = '$table'
  AND COLUMN_NAME NOT IN (
    'id','created_at','updated_at','status','department'
  )
  AND COLUMN_COMMENT != ''
ORDER BY ORDINAL_POSITION
";

$result = mysqli_query($conn, $sql);

$columns = [];
while ($r = mysqli_fetch_assoc($result)) {
    $columns[$r['COLUMN_NAME']] = $r['COLUMN_COMMENT'];
}


                                        
                                            # Step 2: Get record data
                                          $dataSql = "SELECT * FROM health_subcenter_inspection WHERE id = ?";
$dataStmt = $conn->prepare($dataSql);
$dataStmt->bind_param("i", $id);
$dataStmt->execute();
$dataRow = $dataStmt->get_result()->fetch_assoc();

                                
$i = 1;

/* LABEL => COLUMN (ONLY COLUMNS THAT EXIST) */
$inspectionMap = [
    'प्राथमिक आरोग्य केंद्र' => 'phc_name',
    'उपकेंद्र' => 'upakendra_name',
    'भेटीचा दिनांक' => 'inspection_date',

    /* BUILDING & BASIC FACILITY */
    'Subcentre located near the main habitation' => 'sanrakshit_bhint_available',
    'Functioning in Govt building' => 'lokhandi_darwaja_available',
    'Building in good physical condition' => 'imarati_plaster_rangoti_available',
    'Electricity with power back up' => 'electric_fitting_available',
    'Running 24*7 water supply' => 'pani_pipe_fitting_avastha_available',

    /* CLEANLINESS */
    'General cleanliness in the facility' => 'antargat_swachhata_available',
    'Functional labour room' => 'prasuti_24x7_available',
    'Functional and clean toilet attached to labour room' => 'prasuti_grih_swachhata_available',

    /* STAFF */
    'ANM quarter available' => 'arogya_sevika_available',
    'ANM residing at SC' => 'arogya_sevika_count',

    /* REGISTERS */
    'OPD Register' => 'opd_register_available',
    'IPD Register' => 'ipd_register_available',
    'Referral Register' => 'refer_register_available',

    /* IMAGES */
    'भेटीचा थेट फोटो - 1' => 'image_filename_1',
  
    'Location - 1' => 'location_map_1',

    'भेटीचा थेट फोटो - 2' => 'image_filename_2',

    'Location - 2' => 'location_map_2',

    'भेटीचा थेट फोटो - 3' => 'image_filename_3',
    
    'Location - 3' => 'location_map_3',


    'भेटीचा थेट फोटो - 4' => 'image_filename_4',
    
    'Location - 4' => 'location_map_4'
];
foreach ($inspectionMap as $label => $col) {

    // 📍 GOOGLE MAP LOCATION HANDLER (FIRST)
    if (strpos($col, 'location_map_') !== false) {

        $index = str_replace('location_map_', '', $col);

        $lat = $dataRow["latitude_{$index}"] ?? '';
        $lng = $dataRow["longitude_{$index}"] ?? '';

        if (!empty($lat) && !empty($lng)) {
            $mapUrl = "https://www.google.com/maps?q={$lat},{$lng}";
            $value = "<a href='{$mapUrl}' target='_blank'>लोकेशन पाहा</a>";
        } else {
            $value = '-';
        }

        echo "<tr>
                <td>{$i}</td>
                <td>{$label}</td>
                <td>{$value}</td>
              </tr>";
        $i++;
        continue;
    }

    // ✅ NORMAL VALUE
    $value = $dataRow[$col] ?? '';

    /* IMAGE */
    if (strpos($col, 'image_filename') !== false) {

        if (!empty($value)) {
            $urlPath = $value;
            $serverPath = $_SERVER['DOCUMENT_ROOT'] . $urlPath;

            if (file_exists($serverPath)) {
                $value = "
                    <a href='{$urlPath}' target='_blank'>
                        <img src='{$urlPath}' style='height:100px;border:1px solid #ccc;padding:3px'>
                    </a>
                ";
            } else {
                $value = 'Image not found';
            }
        } else {
            $value = '-';
        }
    }

    /* YES / NO */
    elseif ($value === '1' || strtolower($value) === 'yes') {
        $value = 'होय';
    }
    elseif ($value === '0' || strtolower($value) === 'no') {
        $value = 'नाही';
    }
    elseif ($value === '') {
        $value = '-';
    }

    echo "<tr>
            <td>{$i}</td>
            <td>{$label}</td>
            <td>{$value}</td>
          </tr>";
    $i++;
}
                                            ?>
                                        </tbody>
                                    </table>
            

    
            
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