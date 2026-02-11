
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
$sql = "SELECT * FROM arogya_kendra_visit WHERE id = ?";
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
    <title>आरोग्य तपासणी माहिती</title>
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
    <h2 style="margin-top:50px;text-align:center;">आरोग्य तपासणी माहिती</h2>
    <hr>
        <!-- Additional Information Table -->
        <table class="t1">
            <tr>
                <th>तालुका :</th>
                <td><?= htmlspecialchars($row['taluka']); ?></td>
                <th>आरोग्य केंद्र :</strong> </th>
                <td><?= htmlspecialchars($row['arogya_kendra_name']); ?></td>
            </tr>
            <tr>
                <th>दिनांक :</th>
                <td><?= date("d/m/Y", strtotime($row['inspection_date'])); ?></td>
            </tr>
            <tr>

            </tr>
        
        </table>

                 </div>   
                 
                 
                 
                 
                 
                 
  

    <h3>२. आरोग्य उपलब्ध असलेल्या सेवा</h3>
                            <table class="dataTable display"> <!-- Added 'display' class for basic styling -->
                                        <thead>
                                            <tr>
                                                <th>अनु. क्र.</th>
                                                <th>तपासणी विषय</th> <!-- Simplified Header -->
                                                <th>तपशील</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                           <?php
$table = "arogya_kendra_visit";
$inspectionList = [

/* 1–7 Infrastructure */
['label'=>'Health facility easily accessible from nearest road head','col'=>'HealthCenterAvailability247'],
['label'=>'Functioning in Government building','col'=>'HealthCenterAvailabilityIPHS'],
['label'=>'Building in good condition','col'=>'RKS_Sthapan'],
['label'=>'Staff quarters for Medical Officers available','col'=>'RKS_Nondani'],
['label'=>'Staff quarters for Staff Nurses available','col'=>'RKS_Sabha_Niyamit'],
['label'=>'Staff quarters for other categories available','col'=>'RKS_Ekun_Sabha'],
['label'=>'Electricity with power backup available','col'=>'vidyut_purvatha'],

/* 8–15 Water, sanitation & cleanliness */
['label'=>'Running 24×7 water supply','col'=>'pani_purvatha'],
['label'=>'Clean toilets separate for male and female','col'=>'delivery_room_swachata'],
['label'=>'Functional and clean labour room','col'=>'prasuti_kakshat_protocol'],
['label'=>'Functional and clean toilet attached to labour room','col'=>'cot_bed'],
['label'=>'Clean wards','col'=>'karmachari_ganveshat'],
['label'=>'Separate male and female wards (at least by partitions)','col'=>'rugnanchya_natewaikansathi_suvidha'],
['label'=>'Complaint / suggestion box available','col'=>'takraar_pustika'],
['label'=>'Biomedical waste management mechanism available','col'=>'biomedical_waste_vyavastha'],

/* 16–21 Kits & consumables */
['label'=>'Pregnancy testing kits available','col'=>'delivery_kit'],
['label'=>'Urine albumin and sugar testing kits available','col'=>'baby_weight_machine'],
['label'=>'Oral Contraceptive Pills (OCPs) available','col'=>'aushadhancha_satha'],
['label'=>'Emergency contraceptive pills available','col'=>'lasikaran_divas'],
['label'=>'IUCDs available','col'=>'arv_asv_satha'],
['label'=>'Sanitary napkins available','col'=>'ort_corner'],

/* 22–31 Drugs */
['label'=>'Essential drugs available','col'=>'baherun_aushadhi'],
['label'=>'IFA tablets available','col'=>'sanrakshak_bhint'],
['label'=>'IFA tablets (Blue) available','col'=>'lokseva_hakk_board'],
['label'=>'IFA syrup with dispenser available','col'=>'vai_opd_diwas'],
['label'=>'Vitamin A syrup available','col'=>'saha_rashtriya_aarogya'],
['label'=>'ORS packets available','col'=>'rugnansathi_waiting'],
['label'=>'Injection Magnesium Sulphate available','col'=>'emergency_tray'],
['label'=>'Injection Oxytocin available','col'=>'adi_sirinj'],
['label'=>'Antibiotics available','col'=>'rugnana_kespaper'],
['label'=>'Drugs for hypertension, diabetes and common ailments available','col'=>'kespaper_opd_fee'],

/* 32–34 Immunization & access */
['label'=>'Adequate vaccine stock available','col'=>'iec_material'],
['label'=>'Immunization schedule displayed','col'=>'pani_namune_tapasani'],
['label'=>'Approach road directions to health facility available','col'=>'vahan_chalu'],

/* 35–42 Boards & IEC */
['label'=>'Citizen Charter displayed','col'=>'mahiti_adhikar_board'],
['label'=>'Health facility timings displayed','col'=>'lokseva_hakk_board'],
['label'=>'List of services available displayed','col'=>'vai_opd_diwas'],
['label'=>'Protocol posters displayed','col'=>'sanrakshak_bhint'],
['label'=>'JSSK entitlements displayed','col'=>'saha_rashtriya_aarogya'],
['label'=>'JSY entitlements displayed','col'=>'pani_namune_tapasani'],
['label'=>'Other IEC material available','col'=>'iec_material'],

/* 43–49 Human Resources */
['label'=>'Medical Officer available','col'=>'vaidyakiya_adhikari_opd'],
['label'=>'Staff Nurses / GNMs available','col'=>'karmachari_ganveshat'],
['label'=>'ANM available','col'=>'lasikaran_divas'],
['label'=>'Laboratory Technician available','col'=>'paa_kendra_adiadchani'],
['label'=>'Pharmacist available','col'=>'arv_asv_satha'],
['label'=>'LHV / PHN available','col'=>'paa_kendramadhye_nikami_vastu'],
['label'=>'Other staff available','col'=>'vaia_karmachari_atyavashyak_seva'],

/* 50 Remark */
['label'=>'General remarks','col'=>'prashikshan_aavashyak_karmcharyache_naav'],

/* 51–53 Equipment */
['label'=>'Functional BP instrument and stethoscope','col'=>'weight_machine_bp'],
['label'=>'Functional ILR and deep freezer','col'=>'generator_inverter'],
['label'=>'Functional deep freezer','col'=>'solar_water_heater'],

/* 54–64 Service statistics */
['label'=>'OPD attendance','col'=>'opd_sankhya'],
['label'=>'Total ANC registrations','col'=>'upkendra_sankhya'],
['label'=>'ANC registrations within 12 weeks','col'=>'gavanchi_sankhya'],
['label'=>'Pregnant women provided IFA','col'=>'kutumb_kalyan_shasrkriya'],
['label'=>'Total deliveries conducted','col'=>'delivery_sankhya'],
['label'=>'Pregnant women referred','col'=>'referral_sankhya'],
['label'=>'IUCD insertions','col'=>'arv_asv_satha'],
['label'=>'Tubectomy cases','col'=>'kutumb_kalyan_shasrkriya'],
['label'=>'Vasectomy cases','col'=>'24_taas_atyavashyak_seva'],
['label'=>'Minilap cases','col'=>'paa_kendra_adiadchani'],
['label'=>'Children fully immunized','col'=>'opd_sankhya'],

/* 65–76 Maternal & child health */
['label'=>'Breastfeeding initiated within one hour','col'=>'mata_mrutyu_sandarbh'],
['label'=>'Zero dose BCG, Hep B and OPV given','col'=>'24_taas_atyavashyak_seva'],
['label'=>'IYCF counselling provided','col'=>'parisarat_sathichya_aajarancha_pradurbhav'],
['label'=>'Family planning counselling provided','col'=>'vaia_karmachari_atyavashyak_seva'],
['label'=>'Mothers advised 48-hour stay','col'=>'24_taas_atyavashyak_seva'],
['label'=>'JSY payment given before discharge','col'=>'daily_expenditure'],
['label'=>'Mode of JSY payment','col'=>'Government_Meetings'],
['label'=>'Free diet provided','col'=>'Executive_Meetings'],
['label'=>'Maternal deaths','col'=>'mata_mrutyu_sandarbh'],
['label'=>'Still births','col'=>'parisarat_sathichya_aajarancha_pradurbhav'],
['label'=>'Neonatal deaths','col'=>'rugnana_kespaper'],
['label'=>'Infant deaths','col'=>'vaia_karmachari_atyavashyak_seva'],

/* 77–88 Registers */
['label'=>'OPD register maintained','col'=>'opd_sankhya'],
['label'=>'IPD register maintained','col'=>'ipd_sankhya'],
['label'=>'ANC register maintained','col'=>'opd_sankhya'],
['label'=>'PNC register maintained','col'=>'ipd_sankhya'],
['label'=>'Severely anaemic pregnant women line list','col'=>'parisarat_sathichya_aajarancha_pradurbhav'],
['label'=>'Labour room register maintained','col'=>'delivery_sankhya'],
['label'=>'Partograph maintained','col'=>'prasuti_kakshat_protocol'],
['label'=>'OT register maintained','col'=>'Executive_Meetings'],
['label'=>'Family planning register maintained','col'=>'Government_Meetings'],
['label'=>'Updated micro-plan available','col'=>'Executive_Meetings'],
['label'=>'Drug stock register maintained','col'=>'baherun_aushadhi'],
['label'=>'Referral registers maintained','col'=>'referral_sankhya'],

/* 89–97 Finance & transport */
['label'=>'JSY payments recorded','col'=>'daily_expenditure'],
['label'=>'Untied fund expenditure','col'=>'daily_expenditure'],
['label'=>'RKS fund expenditure','col'=>'RKS_Nondani'],
['label'=>'Financial remarks','col'=>'Executive_Meetings'],
['label'=>'Home to facility transport available','col'=>'vehicle'],
['label'=>'Inter-facility transport available','col'=>'vehicle'],
['label'=>'Facility to home drop back available','col'=>'vehicle'],
['label'=>'Laboratory services available','col'=>'drinking_water'],

/* 98–109 Photos & geo-coordinates */
['label'=>'Visit photograph 1','col'=>'image_filename_1'],


['label'=>'Visit photograph 2','col'=>'image_filename_2'],

['label'=>'Visit photograph 3','col'=>'image_filename_3'],

['label'=>'Visit photograph 4','col'=>'image_filename_4'],

];

/* 1️⃣ Get service columns */
$sqlCols = "
SELECT COLUMN_NAME, COLUMN_COMMENT
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = '$table'
  AND COLUMN_NAME NOT IN (
    'id',
    'kendra_type',
    'arogya_kendra_name',
    'upkendra',
    'inspection_officer',
    'officer_role',
    'taluka',
    'inspection_date',
    'upkendra_sankhya',
    'gavanchi_sankhya',
    'opd_sankhya',
    'ipd_sankhya',
    'delivery_sankhya',
    'kutumb_kalyan_shasrkriya',
    'referral_sankhya',
    'created_at',
    'status'
  )
ORDER BY ORDINAL_POSITION
";


$colResult = mysqli_query($conn, $sqlCols);

/* 2️⃣ Fetch report row */
$dataSql = "SELECT * FROM $table WHERE id = ?";
$dataStmt = $conn->prepare($dataSql);
$dataStmt->bind_param("i", $id);
$dataStmt->execute();
$dataRow = $dataStmt->get_result()->fetch_assoc();

/* 3️⃣ Print rows */
$i = 1;
foreach ($inspectionList as $item) {

    $col   = $item['col'];
    $label = $item['label'];

    $value = trim((string)($dataRow[$col] ?? ''));

    /* 🖼️ SHOW VISIT PHOTOS */
    if (in_array($col, [
        'image_filename_1',
        'image_filename_2',
        'image_filename_3',
        'image_filename_4'
    ])) {

        if ($value !== '') {
            $value = "<img src='{$value}'
                style='max-width:120px; max-height:120px; border:1px solid #ccc; padding:3px;' />";
        } else {
            $value = '-';
        }
    }

    /* ✔ YES / NO */
    elseif ($value === '1' || strtolower($value) === 'yes' || $value === 'होय') {
        $value = 'होय';
    }
    elseif ($value === '0' || strtolower($value) === 'no' || $value === 'नाही') {
        $value = 'नाही';
    }
    elseif ($value === '') {
        $value = '-';
    }

    /* PRINT ROW */
    echo "<tr>
            <td>{$i}</td>
            <td>{$label}</td>
            <td>{$value}</td>
          </tr>";
    $i++;

    /* 📍 LOCATION ROW AFTER EACH PHOTO */
    if (strpos($col, 'image_filename_') !== false) {

        $index = str_replace('image_filename_', '', $col);

        $lat = $dataRow["latitude_{$index}"] ?? '';
        $lng = $dataRow["longitude_{$index}"] ?? '';

        if ($lat !== '' && $lng !== '') {
            $mapUrl = "https://www.google.com/maps?q={$lat},{$lng}";
            $locationValue = "<a href='{$mapUrl}' target='_blank'>लोकेशन पाहा</a>";
        } else {
            $locationValue = '-';
        }

        echo "<tr>
                <td>{$i}</td>
                <td>Location</td>
                <td>{$locationValue}</td>
              </tr>";
        $i++;
    }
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