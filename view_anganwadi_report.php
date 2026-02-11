<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("location: login.php");
}
include("include/sweetAlert.php");
include('include/conn.php');
include('include/title.php');


// --- Function to get unique values (remains the same) ---
function getUniqueValues($conn, $table, $column, $whereColumn = null, $whereValue = null) {
    $sql = "SELECT DISTINCT $column FROM $table";
    if ($whereColumn && $whereValue) {
        // Sanitize whereValue before using it in the query
        $whereValue = $conn->real_escape_string($whereValue);
        $sql .= " WHERE $whereColumn = '$whereValue'";
    }
    $sql .= " ORDER BY $column";
    $result = $conn->query($sql);

    if (!$result) {
        error_log("Error in getUniqueValues: " . $conn->error); // Log errors
        // Consider throwing an exception or returning an error indicator
        return []; // Return empty array on error
    }

    $values = [];
    while ($row = $result->fetch_assoc()) {
        $values[] = $row[$column];
    }
    $result->free_result(); // Good practice to free memory
    return $values;
}

// --- Fetch data based on ID (remains the same) ---
$anganwadi_data = [];
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']); // Sanitize the ID
    $sql = "SELECT * FROM anganwadi_inspection WHERE id = '$id'";
    $result = $conn->query($sql);

    if ($result) { // Check if query was successful
        if ($result->num_rows > 0) {
            $anganwadi_data = $result->fetch_assoc();
            $result->free_result(); // Free result set
        } else {
            // Use SweetAlert or a similar mechanism if included, otherwise fallback
            // Assuming sweetAlert.php defines a function like showSweetAlert
            if (function_exists('showSweetAlert')) {
                showSweetAlert('Error', "Anganwadi data not found with ID: $id", 'error', 'anganwadi_list.php'); // Example redirect page
            } else {
                echo "<script>alert('Anganwadi data not found with ID: $id'); window.location.href='anganwadi_list.php';</script>"; // Fallback
            }
            exit();
        }
    } else {
        error_log("Error fetching Anganwadi data: " . $conn->error);
        if (function_exists('showSweetAlert')) {
             showSweetAlert('Database Error', 'Could not retrieve data.', 'error', 'anganwadi_list.php');
        } else {
            echo "<script>alert('Error fetching data. Please try again later.'); window.location.href='anganwadi_list.php';</script>"; // Fallback
        }
        exit();
    }
} else {
    // Invalid or missing ID
    if (function_exists('showSweetAlert')) {
        showSweetAlert('Invalid Request', 'Invalid or missing Anganwadi ID.', 'warning', 'anganwadi_list.php');
    } else {
         echo "<script>alert('Invalid or missing ID in URL.'); window.location.href='anganwadi_list.php';</script>"; // Fallback
    }
    exit();
}

// --- Fetch Inspection Officer Name from users table ---
$inspectionOfficerName = '';

if (!empty($anganwadi_data['inspection_officer'])) {
    $username = $conn->real_escape_string($anganwadi_data['inspection_officer']);

    $sqlOfficer = "SELECT name FROM users WHERE username = '$username' LIMIT 1";
    $resOfficer = $conn->query($sqlOfficer);

    if ($resOfficer && $resOfficer->num_rows > 0) {
        $rowOfficer = $resOfficer->fetch_assoc();
        $inspectionOfficerName = $rowOfficer['name'];
    } else {
        // fallback if not found
        $inspectionOfficerName = $anganwadi_data['inspection_officer'];
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी तपासणी अहवाल</title>

    <!-- REQUIRED DataTables CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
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
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>
    <?php include('include/links.php'); ?>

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
            width: 50%;
        }

        th:nth-child(3), /* तपशील */
        td:nth-child(3) {
            width: 55%;
        }

         /* th:nth-child(4), /* शेरा */
        /* td:nth-child(4) {
            width: 25%; Adjusted width slightly 
        } */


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

        /* Improve table printing */
        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important; /* Take full width */
        }

        table.dataTable th,
        table.dataTable td {
            border: 1px solid #000 !important; /* Black borders */
            padding: 5px !important;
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
</head>

<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); ?>

        <div class="main-panel">
            <?php include('include/header.php'); ?>

            <div class="container"  onsubmit="event.preventDefault();">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <button onclick="goBack()" class="back-button p-2">
                                        <i class="fas fa-arrow-left"></i>
                                    </button>
                                    <button type="button" id="printReportButton" onclick="window.print()" class="p-2">
                                            <i class="fa fa-print"></i>
                                        </button>
                                        </div>
                                        <br>
                                        <h4 style="text-align: center;" class="card-title">अंगणवाडी केंद्र तपासणी अहवाल</h4>
                                <!-- <div class="heading2 text-center">एकात्मिक बाल विकास सेवा योजना, जिल्हा परिषद,परभणी<br> Added line break for better readability -->
                                    <!-- बाल विकास प्रकल्प अधिकारी, प्रकल्प कार्यालय उद्धिष्टचा दिनांक: <span><?php echo isset($anganwadi_data['inspection_date']) ? date('d-m-Y', strtotime($anganwadi_data['inspection_date'])) : 'N/A'; ?></span> -->
                               

                                <div class="card-body">

                                    <!-- Data Display Table -->
                                    <table class="dataTable display"> <!-- Added 'display' class for basic styling -->
                                        <thead>
                                            <tr>
                                                <th>अ.क्र</th>
                                                <th>तपासणी विषय</th> <!-- Simplified Header -->
                                                <th>तपशील</th>
                                                <!-- <th style="text-align: center;">शेरा</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>१</td>
                                                <td>तपासणी अधिकारी नाव</td>
                                                <td>
                                                    <?php 
                                                    if (!empty($inspectionOfficerName)) {
                                                        echo htmlspecialchars($inspectionOfficerName);
                                                    } else {
                                                        echo '<span style="color:#888;">माहिती उपलब्ध नाही</span>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>२</td>
                                                <td>तपासणी दिनांक</td>
                                                <td>
                                                    <?php 
                                                    echo date('d-m-Y', strtotime($anganwadi_data['inspection_date']));
                                                    ?>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>३</td>
                                                <td>गावाचे नाव</td>
                                                <td><?php echo isset($anganwadi_data['village']) ? htmlspecialchars($anganwadi_data['village']) : ''; ?></td>
                                                 
                                            </tr>
                                            <tr>
                                                <td>४</td>
                                                <td>अंगणवाडी केंद्राचा क्रंमाक</td>
                                                <td><?php echo isset($anganwadi_data['angwandi_number']) ? htmlspecialchars($anganwadi_data['angwandi_number']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>५</td>
                                                <td>अंगणवाडी सेविकेचे नाव</td>
                                                <td><?php echo isset($anganwadi_data['anganwadi_worker_name']) ? htmlspecialchars($anganwadi_data['anganwadi_worker_name']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>६</td>
                                                <td>अंगणवाडी मदतनीस नाव</td>
                                                <td>
                                                    <?php 
                                                    
                                                     echo isset($anganwadi_data['anganwadi_helper_name']) ? htmlspecialchars($anganwadi_data['anganwadi_helper_name']) : ''; ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>७</td>
                                                <td>उद्धिष्टच्या वेळी अंगणवाडीमध्ये सेविका/मदतनिस उपस्थित होत्या का?</td>
                                                <td><?php
                                                if($anganwadi_data['worker_helper_present']=="yes"){
                                                    echo "होय";
                                                }elseif($anganwadi_data['worker_helper_present']=="no"){
                                                    echo "नाही";
                                                }
                                                // echo isset($anganwadi_data['worker_helper_present']) ? htmlspecialchars($anganwadi_data['worker_helper_present']) : ''; ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>८</td>
                                                <td>उद्धिष्टच्या वेळी अंगणवाडी केंद्र व परिसरामध्ये स्वच्छता होती का?</td>
                                                <td>
                                                    <?php 
                                                     if($anganwadi_data['center_surroundings_clean']=="yes"){
                                                        echo "होय";
                                                    }elseif($anganwadi_data['center_surroundings_clean']=="no"){
                                                        echo "नाही";
                                                    }
                                                    ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>९</td>
                                                <td>अंगणवाडी इमारत (स्वंतत्र/भाडयाची/इतर)</td> <!-- Simplified text -->
                                                <td>
                                                    <?php 
                                                        if($anganwadi_data['building_type']=="rented"){
                                                            echo "भाड्याची";
                                                        }elseif($anganwadi_data['building_type']=="own"){
                                                            echo "स्वतःची";
                                                        }else{
                                                           echo $anganwadi_data['building_type']; 
                                                        }
                                                    ?> 
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१०</td>
                                                <td>शौचालय (आहे / नाही)</td>
                                                <td>
                                                <?php 
                                                     if($anganwadi_data['toilet_available']=="yes"){
                                                        echo "होय";
                                                    }elseif($anganwadi_data['toilet_available']=="no"){
                                                        echo "नाही";
                                                    }
                                                    ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>११</td>
                                                <td>शौचालय वापर (होतो / नाही)</td> <!-- Simplified text -->
                                                <td>
                                                    <?php 
                                                        if($anganwadi_data['toilet_usage']=="yes"){
                                                            echo "होय";
                                                        }elseif($anganwadi_data['toilet_usage']=="no"){
                                                            echo "नाही";
                                                        }
                                                    ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१२</td>
                                                <td>विद्युत पुरवठा (आहे / नाही)</td> <!-- Simplified text -->
                                                <td>
                                                    <?php 
                                                        if($anganwadi_data['electricity_supply']=="yes"){
                                                            echo "होय";
                                                        }elseif($anganwadi_data['electricity_supply']=="no"){
                                                            echo "नाही";
                                                        }
                                                    ?>
                                                </td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१३</td>
                                                <td>पिण्याचे पाणी सोय (आहे / नाही)</td> <!-- Simplified text -->
                                                <td>
                                                    <?php 
                                                        if($anganwadi_data['drinking_water_supply']=="yes"){
                                                            echo "होय";
                                                        }elseif($anganwadi_data['drinking_water_supply']=="no"){
                                                            echo "नाही";
                                                        }
                                                    ?> 
                                                </td>
   
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१४</td>
                                                <td>अंगणवाडी एकुण पट</td>
                                                <td><?php echo isset($anganwadi_data['total_enrollment']) ? htmlspecialchars($anganwadi_data['total_enrollment']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१५</td>
                                                <td>उद्धिष्टच्या दिवशी उपस्थित बालक संख्या</td> <!-- Simplified text -->
                                                <td><?php echo isset($anganwadi_data['children_present']) ? htmlspecialchars($anganwadi_data['children_present']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१६</td>
                                                <td>वजन घेतलेल्या बालकांची संख्या</td>
                                                <td><?php echo isset($anganwadi_data['children_weight_measured']) ? htmlspecialchars($anganwadi_data['children_weight_measured']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१७</td>
                                                <td>सर्वसाधारण (Normal) बालकांची संख्या</td> <!-- Added English for clarity -->
                                                <td><?php echo isset($anganwadi_data['normal_weight_children']) ? htmlspecialchars($anganwadi_data['normal_weight_children']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१८</td>
                                                <td>मध्यम कमी वजन (MUW) बालकांची संख्या</td> <!-- Corrected based on common terms -->
                                                <td><?php echo isset($anganwadi_data['suw_muw_children']) ? htmlspecialchars($anganwadi_data['suw_muw_children']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>१९</td>
                                                <td>तीव्र कमी वजन (SUW/SAM) बालके</td> <!-- Corrected based on common terms -->
                                                <td><?php echo isset($anganwadi_data['sam_children']) ? htmlspecialchars($anganwadi_data['sam_children']) : ''; ?></td>
                                                <!-- CORRECTED: Removed the second Shera TD from here -->
                                            </tr>
                                            <tr>
                                                <td>२०</td>
                                                <td>मध्यम तीव्र कमी वजन (MAM) बालके</td> <!-- Added for consistency if needed, might be same as MUW -->
                                                <td><?php echo isset($anganwadi_data['mam_children']) ? htmlspecialchars($anganwadi_data['mam_children']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>२१</td>
                                                <td>उद्धिष्टच्या दिवशी नाश्ता व आहार</td> <!-- Simplified text -->
                                                <td><?php echo isset($anganwadi_data['breakfast_meal']) ? nl2br(htmlspecialchars($anganwadi_data['breakfast_meal'])) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>२२</td>
                                                <td>आहाराची चव व दर्जा</td> <!-- Simplified text -->
                                                <td><?php echo isset($anganwadi_data['taste_quality']) ? htmlspecialchars($anganwadi_data['taste_quality']) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>
                                            <tr>
                                                <td>२३</td>
                                                <td>अंगणवाडी कामकाजाबाबत अभिप्राय व सुचना</td>
                                                <td><?php echo isset($anganwadi_data['anganwadi_feedback_suggestions']) ? nl2br(htmlspecialchars($anganwadi_data['anganwadi_feedback_suggestions'])) : ''; ?></td>
                                                <!-- No Shera TD here -->
                                            </tr>

                                            <tr>
                                                <td>२४</td>
                                                <td>शेरा</td>
                                                <td colspan="2">
                                                    <?php
                                                    echo !empty($anganwadi_data['shera'])
                                                        ? nl2br(htmlspecialchars($anganwadi_data['shera']))
                                                        : '<span style="color:#888;">शेरा नाही</span>';
                                                    ?>
                                                </td>
                                            </tr>


                                            <tr>
                                            <td>२५</td>
                                            <td>तपासणी फोटो</td>
                                            <td>
                                                <?php
                                                $photos = array_filter([
                                                    $anganwadi_data['image_filename_1'],
                                                    $anganwadi_data['image_filename_2']
                                                ]);

                                                if (!empty($photos)) {
                                                    foreach ($photos as $photo) {
                                                    echo '<img src="'.htmlspecialchars($photo).'" 
                                                                style="width:120px; height:auto; margin:5px; border:1px solid #ccc;"
                                                                onerror="this.style.display=\'none\';">';    
                                                    }
                                                } else {
                                                    echo '<span style="color:red;font-weight:bold;">No image available</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>



                                                <td>२६</td>
                                                <td>तपासणीचे लोकेशन</td>
                                                <td>
                                                    <a target="_blank"
                                                    href="https://www.google.com/maps?q=<?php 
                                                            echo $anganwadi_data['latitude_1'].','.$anganwadi_data['longitude_1']; ?>">
                                                        लोकेशन पहा
                                                    </a>
                                                </td>
                                            </tr>

                                            



                                        </tbody>
                                    </table>
                                    <!-- End Data Display Table -->
                                    <div class="signature-section">
                                                <div class="signature-line">
                                                    <p>तपासणी अधिकारी यांचे नाव व स्वाक्षरी</p>
                                            </div>
                                    </div>
                                </div> <!-- End card-body -->
                            </div> <!-- End card -->
                             </div>
                        </div> <!-- End col-md-12 -->
                    </div> <!-- End row -->
                </div> <!-- End page-inner -->
            </div> <!-- End container -->

             <?php include('include/footer.php'); ?> <!-- Assuming you have a footer include -->

        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->
    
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
    document.getElementById("printReportButton").addEventListener("onclick", function (event) {
        event.stopPropagation(); // Prevents duplicate events
        setTimeout(() => {
            window.print();
        }, 300); // Ensures print runs only once
    });
</script>
    
    
    
    
    
    
    <script>
function goBack() {
  window.location.href = "javascript:history.back()"; // Redirect to EmpDashboard.php
}
</script>

    <?php include('include/scripts.php'); ?> <!-- Assuming you have a scripts include -->

    <script>
        // Optional: Initialize DataTable if needed for features like searching/sorting on client-side
        // If this is just a display page, you might not need DataTable JS initialization.
        // $(document).ready(function() {
        //     $('.dataTable').DataTable({
        //         // DataTable options like paging, searching can be configured here
        //         // "paging": false, // Example: disable pagination
        //         // "searching": false // Example: disable search box
        //         "info": false, // Hide "Showing x to y of z entries"
        //         "lengthChange": false // Hide "Show x entries" dropdown
        //     });
        // });
    </script>

</body>
</html>