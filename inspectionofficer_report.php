
<?php
// Start session at the very beginning
session_start();

if (empty($_SESSION['user_id'])) {
    header("location: login.php");
    exit; // Add exit after header redirect
}
// Include necessary files
include("include/title.php");
include("include/conn.php"); // Include DB connection first
include("include/sweetAlert.php"); // Include SweetAlert (assuming it sets up session messages)

// --- Security Note: Ensure $conn is established successfully in conn.php ---
if (!$conn) {
    // Handle connection error gracefully - log error, show user message, exit
    error_log("Database connection failed: " . mysqli_connect_error());
    // Display a user-friendly error message using SweetAlert or plain HTML
    // echo "<script> Swal.fire('Error', 'Could not connect to the database. Please try again later.', 'error'); </script>";
    die("Database connection failed. Please check logs or contact admin."); // Stop script execution
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अधिकारी तपासणी अहवाल</title>

    <!-- CSS Includes -->
    <?php include('include/links.php'); // Include this first if it contains base CSS like Bootstrap ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>

    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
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

    <!-- Custom Styles -->
    <style>
        /* Keep all your existing styles */
        table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #ddd; /* Lighter border for the table */
        }

        th, td {
            border: 1px solid #ddd; /* Lighter border for cells */
            padding: 8px;
            text-align: left;
            vertical-align: middle; /* Align content vertically */
        }

        th {
            /* background-color: #f2f2f2; */
            text-align: center;
            font-weight: bold; /* Make header text bold */
        }
        thead th { /* Specific styles for table header */
             background-color: #6861CE;
             color: white;
        }

        td.numeric {
            text-align: right;
        }

        td.sr-no { /* If you use this class */
            text-align: center;
        }
         td a { /* Style links within table cells */
            color: #007bff; /* Standard link blue */
            text-decoration: none;
        }
         td a:hover {
            text-decoration: underline;
        }


        /* Filter Form Styles */
        .filter-form {
            margin-bottom: 20px;
            padding: 15px;
            /* background-color: #f8f9fa;
            border: 1px solid #dee2e6; */
            border-radius: 5px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 15px; /* Increased gap */
            margin-bottom: 10px;
        }

        .filter-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            flex-grow: 1; /* Allow items to grow */
            min-width: 200px; /* Minimum width before wrapping */
        }

        .filter-item label {
            margin-right: 8px;
            white-space: nowrap; /* Prevent label text from wrapping */
            font-weight: bold;
            min-width: 70px; /* Give label a min width */
            text-align: right;
        }
        /* Ensure consistent label alignment */
        .filter-item label.officer-label { /* Specific label class from the provided snippet */
            min-width: 60px; /* Adjust as needed */
        }

        .filter-item input[type="date"],
        .filter-item select,
        .filter-item .select2-container { /* Target Select2 container */
            flex-grow: 1; /* Allow input/select to fill space */
            /* padding: 5px; */
            border-radius: 4px;
            border: 1px solid #ced4da;
            height: 36px; /* Consistent height */
            box-sizing: border-box; /* Include padding/border in height */
        }

        /* Override Select2 default height if needed */
        .select2-container .select2-selection--single {
            height: 36px !important;
            border: 1px solid #ced4da !important; /* Ensure consistent border */
            display: flex; /* Align text vertically */
            align-items: center; /* Align text vertically */
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px; /* Adjust line height */
            padding-left: 8px; /* Add some padding */
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px;
        }

        .button-container {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-left: auto; /* Push buttons to the right in flex row */
            padding-top: 5px; /* Add some space above buttons if needed */
        }

        .filter-form button, .filter-form .reset-button {
            padding: 6px 15px; /* Slightly more padding */
            border-radius: 4px;
            cursor: pointer;
            white-space: nowrap;
        }
        .reset-button {
            background-color: #6c757d;
            color: white;
            border: 1px solid #6c757d;
            text-decoration: none; /* Remove underline from link button */
            display: inline-block; /* Align properly with button */
            line-height: normal; /* Ensure text is centered */
        }
         .reset-button:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
         }


        /* Responsive adjustments */
        @media (max-width: 992px) { /* Adjust breakpoint if needed */
             .filter-row {
                 gap: 10px;
             }
             .filter-item {
                min-width: 180px; /* Slightly smaller min-width */
             }
             .button-container {
                margin-left: 0; /* Remove margin push on smaller screens */
                width: 100%; /* Make button container full width */
                justify-content: flex-start; /* Align buttons left */
                padding-top: 10px;
             }
        }

        @media (max-width: 768px) {
            .filter-row {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            .filter-item {
                width: 100%;
                margin-bottom: 5px;
            }
             .filter-item label {
               text-align: left; /* Align label left */
               min-width: auto; /* Remove min-width */
               margin-bottom: 3px; /* Add space below label */
             }
             .filter-item input, .filter-item select, .filter-item .select2-container {
                width: 100%;
             }
             .button-container {
                 width: 100%;
                 justify-content: flex-start; /* Keep buttons aligned left */
                 padding-top: 10px;
             }
        }
         /* Ensure select2 dropdown appears above other elements if needed */
        .select2-container {
            z-index: 9999 !important;
        }
        .alert-secondary{
            display: none !important;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <?php include('include/sidebar.php'); ?>

    <div class="main-panel">
        <?php include('include/header.php'); ?>

        <div class="container">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <center>
                                <div class="heading-dot">अधिकारी निहाय उद्धिष्टचा अहवाल</div>
                                </center>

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
  background: #5c55bf;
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
                            </div>
                            <div class="card-body">

                                 <!-- Filter Form -->
                                <div class="filter-form">
                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                        <div class="filter-row">
                                            <!-- <div class="filter-item">
                                                <label for="taluka">तालुका:</label>
                                                <select name="taluka" id="taluka">
                                                    <option value="">सर्व</option>
                                                    <?php
                                                    // Fetch Talukas - Added ORDER BY
                                                    $sql_talukas = "SELECT DISTINCT taluka FROM taluka_villages ORDER BY taluka ASC";
                                                    $result_talukas = mysqli_query($conn, $sql_talukas);
                                                    if ($result_talukas && mysqli_num_rows($result_talukas) > 0) {
                                                        while ($taluka_row = mysqli_fetch_assoc($result_talukas)) {
                                                            // Use htmlspecialchars for security
                                                            $taluka_val = htmlspecialchars($taluka_row['taluka']);
                                                            // Check if this option was selected previously
                                                            $selected = (isset($_POST['taluka']) && $_POST['taluka'] == $taluka_val) ? 'selected' : '';
                                                            echo "<option value='" . $taluka_val . "' $selected>" . $taluka_val . "</option>";
                                                        }
                                                    } else {
                                                        if(!$result_talukas) error_log("Error fetching talukas: " . mysqli_error($conn));
                                                    }
                                                    if ($result_talukas) mysqli_free_result($result_talukas);
                                                    ?>
                                                </select>
                                            </div> -->

                                            <!-- ********** OFFICER FILTER - START ********** -->
                                            <div class="filter-item">
                                                <label for="inspection_officer" class="officer-label">अधिकारी: <?php echo $_POST['inspection_officer'];  ?></label>
                                                <select name="inspection_officer" id="inspection_officer">
                                                    <option value="">सर्व अधिकारी</option>
                                                    <?php
                                                    // Fetch Inspection Officers (Combined from all relevant tables)
                                                    // This query fetches ALL officers who have done ANY inspection,
                                                    // it does not need to be filtered by taluka/date here.
                                                    // The main data query below will handle the filtering.
                                                     $sql_officers_dropdown = "SELECT DISTINCT u.user_id, u.name
                                                                       FROM users u
                                                                       
                                                                       ORDER BY u.name ASC";
                                                                    //    WHERE EXISTS (SELECT 1 FROM anganwadi_inspection ai WHERE ai.inspection_officer = u.user_id)
                                                                    //       OR EXISTS (SELECT 1 FROM school_visit sv WHERE sv.inspection_officer = u.user_id)
                                                                    //       OR EXISTS (SELECT 1 FROM arogya_kendra_visit akv WHERE akv.inspection_officer = u.user_id)
                                                                    //       OR EXISTS (SELECT 1 FROM health_subcenter_inspection hsi WHERE hsi.inspection_officer = u.user_id)
                                                    $result_officers_dropdown = mysqli_query($conn, $sql_officers_dropdown);
                                                    if ($result_officers_dropdown) {
                                                        if (mysqli_num_rows($result_officers_dropdown) > 0) {
                                                            while ($officer = mysqli_fetch_assoc($result_officers_dropdown)) {
                                                                $officer_id_val = htmlspecialchars($officer['user_id']);
                                                                $officer_name_val = htmlspecialchars($officer['name']);
                                                                // Retain selection after form submission
                                                                $selected = (isset($_POST['inspection_officer']) && $_POST['inspection_officer'] == $officer_id_val) ? 'selected' : '';
                                                                echo "<option value='" . $officer_id_val . "' $selected>" . $officer_name_val . "</option>";
                                                            }
                                                        }
                                                        mysqli_free_result($result_officers_dropdown); // Free result set
                                                    } else {
                                                        error_log("Error fetching officers for dropdown: " . mysqli_error($conn));
                                                        echo "<option value=''>Error loading officers</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <!-- ********** OFFICER FILTER - END ********** -->


                                            <div class="filter-item">
                                               <label for="from_date">From:</label>
                                               <input type="date" name="from_date" id="from_date" value="<?php echo isset($_POST['from_date']) ? htmlspecialchars($_POST['from_date']) : ''; ?>">
                                            </div>

                                            <div class="filter-item">
                                                <label for="to_date">To:</label>
                                                <input type="date" name="to_date" id="to_date" value="<?php echo isset($_POST['to_date']) ? htmlspecialchars($_POST['to_date']) : ''; ?>">
                                            </div>

                                            <div class="button-container">
                                                <button type="submit" class="btn btn-primary">Filter</button>
                                                <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="reset-button">Reset</a>
                                            </div>
                                        </div> <!-- Close filter-row -->
                                    </form>
                                </div>

                                <!-- Data Table -->
                                <div class="table-responsive">
                                    <table id="reportTable" class="display compact"> <!-- Added classes for styling options -->
                                        <thead>
                                             <tr>
                                                <th rowspan="2" class="text-center align-middle">अधिकारी</th>
                                                <th colspan="2" class="text-center">अंगणवाडी</th>
                                                <th colspan="2" class="text-center">शाळा</th>
                                                <th colspan="2" class="text-center">आरोग्य केंद्र</th>
                                                <th colspan="2" class="text-center">उपकेंद्र</th>
                                                <th colspan="2"  class="text-center">पशुसंवर्धन</th>
                                                <th colspan="2"  class="text-center">ग्रामपंचायत</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                <th class="text-center">एकूण</th>
                                                <th class="text-center">पूर्ण</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                           <?php
                                            // --- Filter Logic ---
                                            $conditions = []; // Array to hold filter parameters for link generation

                                            // Taluka Filter
                                            $taluka_filter_val = null;
                                            $taluka_condition_anganwadi = "";
                                            $taluka_condition_school = "";
                                            $taluka_condition_ak_direct = "";
                                            $taluka_condition_hsc_direct = "";
                                            if (isset($_POST['taluka']) && !empty($_POST['taluka'])) {
                                                $taluka_filter_val = mysqli_real_escape_string($conn, $_POST['taluka']);
                                                $conditions['taluka'] = $taluka_filter_val; // Store for link generation
                                                $taluka_condition_anganwadi = " AND a.taluka = '$taluka_filter_val'";
                                                $taluka_condition_school = " AND s.taluka = '$taluka_filter_val'";
                                                $taluka_condition_ak_direct = " AND akv.taluka = '$taluka_filter_val'"; // Assumes 'taluka' column in akv
                                                $taluka_condition_hsc_direct = " AND hsi.taluka = '$taluka_filter_val'"; // Assumes 'taluka' column in hsi
                                            }

                                            // Officer Filter
                                            $officer_filter_val = null;
                                            $officer_filter_condition_main = ""; // Condition for the main officer query
                                            if (isset($_POST['inspection_officer']) && !empty($_POST['inspection_officer'])) {
                                                $officer_filter_val = mysqli_real_escape_string($conn, $_POST['inspection_officer']);
                                                $conditions['inspection_officer'] = $officer_filter_val; // Store for link generation
                                                $officer_filter_condition_main = " AND u.user_id = '$officer_filter_val' "; // Condition to filter the user list
                                            }

                                            // Date Filter
                                            $from_date_filter_val = null;
                                            $to_date_filter_val = null;
                                            $date_condition_anganwadi = "";
                                            $date_condition_school = "";
                                            $date_condition_ak = "";
                                            $date_condition_hsc = "";

                                            if (!empty($_POST['from_date'])) {
                                                $from_date_filter_val = mysqli_real_escape_string($conn, $_POST['from_date']);
                                                $conditions['from_date'] = $from_date_filter_val;
                                            }
                                            if (!empty($_POST['to_date'])) {
                                                $to_date_filter_val = mysqli_real_escape_string($conn, $_POST['to_date']);
                                                $conditions['to_date'] = $to_date_filter_val;
                                            }

                                            // Build date conditions based on available dates
                                            if ($from_date_filter_val && $to_date_filter_val) {
                                                $date_condition = " BETWEEN '$from_date_filter_val' AND '$to_date_filter_val'";
                                                $date_condition_anganwadi = " AND DATE(ai.inspection_date)" . $date_condition;
                                                $date_condition_school = " AND DATE(sv.inspection_date)" . $date_condition;
                                                $date_condition_ak = " AND DATE(akv.inspection_date)" . $date_condition;
                                                $date_condition_hsc = " AND DATE(hsi.inspection_date)" . $date_condition;
                                            } elseif ($from_date_filter_val) {
                                                $date_condition = " >= '$from_date_filter_val'";
                                                $date_condition_anganwadi = " AND DATE(ai.inspection_date)" . $date_condition;
                                                $date_condition_school = " AND DATE(sv.inspection_date)" . $date_condition;
                                                $date_condition_ak = " AND DATE(akv.inspection_date)" . $date_condition;
                                                $date_condition_hsc = " AND DATE(hsi.inspection_date)" . $date_condition;
                                            } elseif ($to_date_filter_val) {
                                                $date_condition = " <= '$to_date_filter_val'";
                                                $date_condition_anganwadi = " AND DATE(ai.inspection_date)" . $date_condition;
                                                $date_condition_school = " AND DATE(sv.inspection_date)" . $date_condition;
                                                $date_condition_ak = " AND DATE(akv.inspection_date)" . $date_condition;
                                                $date_condition_hsc = " AND DATE(hsi.inspection_date)" . $date_condition;
                                            }
                                            $date_condition_gp = "";
$date_condition_vet = "";

if ($from_date_filter_val && $to_date_filter_val) {
    $date_condition_gp  = " AND DATE(g.inspection_date) BETWEEN '$from_date_filter_val' AND '$to_date_filter_val'";
    $date_condition_vet = " AND DATE(v.inspection_date) BETWEEN '$from_date_filter_val' AND '$to_date_filter_val'";
}
elseif ($from_date_filter_val) {
    $date_condition_gp  = " AND DATE(g.inspection_date) >= '$from_date_filter_val'";
    $date_condition_vet = " AND DATE(v.inspection_date) >= '$from_date_filter_val'";
}
elseif ($to_date_filter_val) {
    $date_condition_gp  = " AND DATE(g.inspection_date) <= '$to_date_filter_val'";
    $date_condition_vet = " AND DATE(v.inspection_date) <= '$to_date_filter_val'";
}


                                            // --- Query to get DISTINCT officers based on filtered inspections ---
                                            // Apply taluka and date filters INSIDE the EXISTS clauses
                                            // Apply the main officer filter OUTSIDE the EXISTS clauses
                                            $sql_officers = "
                                                SELECT DISTINCT u.user_id, u.name AS officer_name
                                                FROM users u WHERE 1 $officer_filter_condition_main 
                                                ORDER BY u.name ASC
                                            ";
                                           

                                            $result_officers = mysqli_query($conn, $sql_officers);

                                            if (!$result_officers) {
                                                error_log("Error fetching officers: " . mysqli_error($conn) . " SQL: " . $sql_officers);
                                                echo "<tr><td colspan='9' style='text-align:center; color:red;'>Error retrieving officer data. Please contact support. <br>Database Error: " . htmlspecialchars(mysqli_error($conn)) . "</td></tr>"; // Updated colspan
                                            } elseif (mysqli_num_rows($result_officers) > 0) {
                                                // --- Helper function to create links with filter parameters ---
                                                function create_filtered_link($base_url, $count, $filter_type, $officer_id, $filter_conditions) {
                                                    if ($count > 0) {
                                                        $params = [
                                                            'filter' => $filter_type,
                                                            'inspection_officer' => $officer_id // Always include the specific officer for the row
                                                        ];
                                                        // Add other active filters from the form submission
                                                        if (isset($filter_conditions['taluka'])) $params['taluka'] = $filter_conditions['taluka'];
                                                        if (isset($filter_conditions['from_date'])) $params['from_date'] = $filter_conditions['from_date'];
                                                        if (isset($filter_conditions['to_date'])) $params['to_date'] = $filter_conditions['to_date'];
                                                        // Note: We don't need to add inspection_officer again from $filter_conditions
                                                        // as it's already explicitly added above.

                                                        // Build query string securely
                                                        $query_string = http_build_query($params);
                                                        return "<a href='" . htmlspecialchars($base_url) . "?" . $query_string . "'>" . $count . "</a>";
                                                    } else {
                                                        return $count; // Return 0 if count is zero
                                                    }
                                                }


                                                while ($officer = mysqli_fetch_assoc($result_officers)) {
                                                    $officer_id = $officer['user_id']; // This is the officer_id for the current row
                                                    $officer_name = htmlspecialchars($officer['officer_name']); // Sanitize output

                                                    // --- Initialize counts ---
                                                    $anganwadi_total = 0; $anganwadi_completed = 0;
                                                    $school_total = 0; $school_completed = 0;
                                                    $arogya_kendra_total = 0; $arogya_kendra_completed = 0;
                                                    $subcenter_total = 0; $subcenter_completed = 0;
                                                    $veterinary_total = 0;
                                                    $veterinary_completed = 0;

                                                    $gp_total = 0;
                                                    $gp_completed = 0;


                                                    // --- Calculate Counts for *this* officer using the filters ---
                                                    // The filters ($taluka_condition_*, $date_condition_*) are already defined above

                                                    // Anganwadi Counts
                                                    $sql_anganwadi_total = "SELECT COUNT(ai.id) AS total
                                                        FROM anganwadi_inspection ai
                                                        LEFT JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
                                                        WHERE ai.inspection_officer = '$officer_id' $taluka_condition_anganwadi $date_condition_anganwadi";
                                                    // ... (rest of the count logic remains the same) ...
                                                    $res_aw_total = mysqli_query($conn, $sql_anganwadi_total);
                                                    if($res_aw_total) { $row = mysqli_fetch_assoc($res_aw_total); $anganwadi_total = $row['total']; mysqli_free_result($res_aw_total); }
                                                    else { error_log("Error AW Total Query: ".mysqli_error($conn)." SQL: ".$sql_anganwadi_total); }

                                                    $sql_anganwadi_completed = "SELECT COUNT(ai.id) AS completed
                                                        FROM anganwadi_inspection ai
                                                        LEFT JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
                                                        WHERE ai.inspection_officer = '$officer_id' AND ai.status = 'Completed' $taluka_condition_anganwadi $date_condition_anganwadi";
                                                    $res_aw_comp = mysqli_query($conn, $sql_anganwadi_completed);
                                                    if($res_aw_comp) { $row = mysqli_fetch_assoc($res_aw_comp); $anganwadi_completed = $row['completed']; mysqli_free_result($res_aw_comp); }
                                                    else { error_log("Error AW Comp Query: ".mysqli_error($conn)." SQL: ".$sql_anganwadi_completed); }

                                                    // School Counts (Only from school_visit)
$sql_school_total = "SELECT COUNT(sv.id) AS total
    FROM school_visit sv
    WHERE sv.inspection_officer = '$officer_id' 
    $taluka_condition_school $date_condition_school";

$res_sch_total = mysqli_query($conn, $sql_school_total);
if($res_sch_total) { 
    $row = mysqli_fetch_assoc($res_sch_total); 
    $school_total = $row['total']; 
    mysqli_free_result($res_sch_total); 
} else { 
    error_log("Error School Total Query: ".mysqli_error($conn)." SQL: ".$sql_school_total); 
}

// Completed Count
$sql_school_completed = "SELECT COUNT(sv.id) AS completed
    FROM school_visit sv
    WHERE sv.inspection_officer = '$officer_id' 
    AND sv.status = 'Completed' 
    $taluka_condition_school $date_condition_school";

$res_sch_comp = mysqli_query($conn, $sql_school_completed);
if($res_sch_comp) { 
    $row = mysqli_fetch_assoc($res_sch_comp); 
    $school_completed = $row['completed']; 
    mysqli_free_result($res_sch_comp); 
} else { 
    error_log("Error School Comp Query: ".mysqli_error($conn)." SQL: ".$sql_school_completed); 
}

                                                    // Arogya Kendra Counts
                                                    $sql_ak_total = "SELECT COUNT(akv.id) AS total
                                                        FROM arogya_kendra_visit akv
                                                        WHERE akv.inspection_officer = '$officer_id' $taluka_condition_ak_direct $date_condition_ak";
                                                    $res_ak_total = mysqli_query($conn, $sql_ak_total);
                                                    if($res_ak_total) { $row = mysqli_fetch_assoc($res_ak_total); $arogya_kendra_total = $row['total']; mysqli_free_result($res_ak_total); }
                                                    else { error_log("Error AK Total Query: ".mysqli_error($conn)." SQL: ".$sql_ak_total); }

                                                    $sql_ak_completed = "SELECT COUNT(akv.id) AS completed
                                                        FROM arogya_kendra_visit akv
                                                        WHERE akv.inspection_officer = '$officer_id' AND akv.status = 'Completed' $taluka_condition_ak_direct $date_condition_ak";
                                                    $res_ak_comp = mysqli_query($conn, $sql_ak_completed);
                                                    if($res_ak_comp) { $row = mysqli_fetch_assoc($res_ak_comp); $arogya_kendra_completed = $row['completed']; mysqli_free_result($res_ak_comp); }
                                                    else { error_log("Error AK Comp Query: ".mysqli_error($conn)." SQL: ".$sql_ak_completed); }

                                                    // Health Subcenter Counts
                                                    $sql_hsc_total = "SELECT COUNT(hsi.id) AS total
                                                        FROM health_subcenter_inspection hsi
                                                        WHERE hsi.inspection_officer = '$officer_id' $taluka_condition_hsc_direct $date_condition_hsc";
                                                    $res_hsc_total = mysqli_query($conn, $sql_hsc_total);
                                                    if($res_hsc_total) { $row = mysqli_fetch_assoc($res_hsc_total); $subcenter_total = $row['total']; mysqli_free_result($res_hsc_total); }
                                                    else { error_log("Error HSC Total Query: ".mysqli_error($conn)." SQL: ".$sql_hsc_total); }

                                                    $sql_hsc_completed = "SELECT COUNT(hsi.id) AS completed
                                                        FROM health_subcenter_inspection hsi
                                                        WHERE hsi.inspection_officer = '$officer_id' AND hsi.status = 'Completed' $taluka_condition_hsc_direct $date_condition_hsc";
                                                    $res_hsc_comp = mysqli_query($conn, $sql_hsc_completed);
                                                    if($res_hsc_comp) { $row = mysqli_fetch_assoc($res_hsc_comp); $subcenter_completed = $row['completed']; mysqli_free_result($res_hsc_comp); }
                                                    else { error_log("Error HSC Comp Query: ".mysqli_error($conn)." SQL: ".$sql_hsc_comp); }
                                                    
$sql_vet_total = "SELECT COUNT(v.id) AS total
FROM veterinary_visit v
WHERE v.inspection_officer = '$officer_id' $date_condition_ak";
$res = mysqli_query($conn, $sql_vet_total);
if($res){ $veterinary_total = mysqli_fetch_assoc($res)['total']; }

$sql_vet_completed = "SELECT COUNT(v.id) AS completed
FROM veterinary_visit v
WHERE v.inspection_officer = '$officer_id'
AND v.status = 'Completed' $date_condition_ak";
$res = mysqli_query($conn, $sql_vet_completed);
if($res){ $veterinary_completed = mysqli_fetch_assoc($res)['completed']; }

$sql_gp_total = "SELECT COUNT(g.id) AS total
FROM gp_visit g
WHERE g.inspection_officer = '$officer_id' $date_condition_ak";
$res = mysqli_query($conn, $sql_gp_total);
if($res){ $gp_total = mysqli_fetch_assoc($res)['total']; }

$sql_gp_completed = "SELECT COUNT(g.id) AS completed
FROM gp_visit g
WHERE g.inspection_officer = '$officer_id'
AND g.status = 'Completed' $date_condition_ak";
$res = mysqli_query($conn, $sql_gp_completed);
if($res){ $gp_completed = mysqli_fetch_assoc($res)['completed']; }


                                                    // --- Display Row ---
                                                    // Pass the $conditions array (containing taluka, dates, etc.) to the link function
                                                    echo "<tr>";
                                                    echo "<td>" . $officer_name . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('anganwadi_report_tracking.php', $anganwadi_total, 'all', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('anganwadi_report_tracking.php', $anganwadi_completed, 'completed', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('school_report_tracking.php', $school_total, 'all', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('school_report_tracking.php', $school_completed, 'completed', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('arogya_report_tracking.php', $arogya_kendra_total, 'all', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('arogya_report_tracking.php', $arogya_kendra_completed, 'completed', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('health_report_tracking.php', $subcenter_total, 'all', $officer_id, $conditions) . "</td>";
                                                    echo "<td class='numeric'>" . create_filtered_link('health_report_tracking.php', $subcenter_completed, 'completed', $officer_id, $conditions) . "</td>";
                                                    
                                                    echo "<td class='numeric'>" .
create_filtered_link('vaternary_downTrack.php', $veterinary_total, 'all', $officer_id, $conditions)
. "</td>";

echo "<td class='numeric'>" .
create_filtered_link('vaternary_downTrack.php', $veterinary_completed, 'completed', $officer_id, $conditions)
. "</td>";

echo "<td class='numeric'>" .
create_filtered_link('gp_downTrack.php', $gp_total, 'all', $officer_id, $conditions)
. "</td>";

echo "<td class='numeric'>" .
create_filtered_link('gp_downTrack.php', $gp_completed, 'completed', $officer_id, $conditions)
. "</td>";


                                                    echo "</tr>";
                                                }
                                                mysqli_free_result($result_officers); // Free officer result set
                                            } else {
                                                // Display message if no officers match the filter criteria
                                                echo "<tr><td colspan='9' style='text-align:center;'>निवडलेल्या निकषांशी जुळणारे अधिकारी आढळले नाहीत.</td></tr>"; // Updated colspan
                                            }
                                            // Close connection
                                            if(isset($conn) && $conn instanceof mysqli) { mysqli_close($conn); }
                                            ?>
                                        </tbody>
                                    </table>
                                </div> <!-- End table-responsive -->
                            </div> <!-- End card-body -->
                        </div> <!-- End card -->
                    </div> <!-- End col-md-12 -->
                </div> <!-- End row -->
            </div> <!-- End page-inner -->
        </div> <!-- End container -->

        <?php  include('include/footer.php'); // Optional: If you have a footer ?>
    </div> <!-- End main-panel -->
</div> <!-- End wrapper -->

<!--   Core JS Files   -->
<!-- jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<!-- Include Base Scripts (Bootstrap JS, Popper, etc. - ENSURE NO DUPLICATE JQUERY HERE) -->
<?php include('include/scripts.php'); ?>

<!-- DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Your Custom Initialization Script -->
<script>
    // Wrap all jQuery code in $(document).ready()
    $(document).ready( function () {

        // Initialize DataTables
        var reportTable = $('#reportTable').DataTable({ // Store the DataTable instance
            "order": [], // Disable initial sorting
            "searching": false, // Disable DataTable's native search if using server-side filtering primarily
            "language": { // Optional: Add language settings if needed
                "search": "शोधा:",
                "lengthMenu": "प्रति पृष्ठ _MENU_ नोंदी दर्शवा",
                "zeroRecords": "कोणताही जुळणारा डेटा आढळला नाही",
                "info": "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे",
                "infoEmpty": "कोणत्याही नोंदी उपलब्ध नाहीत",
                "infoFiltered": "(_MAX_ एकूण नोंदींमधून फिल्टर केलेले)",
                "paginate": {
                    "first": "पहिले",
                    "last": "शेवटचे",
                    "next": "पुढील",
                    "previous": "मागील"
                }
            },
            dom: 'lBfrtip', // Add the buttons to the DOM (l=length menu, B=buttons, f=filtering input (can remove), r=processing, t=table, i=info, p=pagination)
             buttons: [
                 {
                    extend: 'excelHtml5',
                    text:'Export to Excel',
                    title: 'अधिकारी तपासणी अहवाल', // Set the file name here
                    exportOptions: {
                       columns: ':visible' // Export only visible columns
                    }
                 }
            ]
        });

        // Initialize Select2 on the Taluka dropdown
        $('#taluka').select2({
            placeholder: "सर्व तालुके",
            allowClear: true,
            width: 'style',
            language: { noResults: function () { return "निकाल सापडला नाही"; } }
        });

        // ********** Initialize Select2 on the Officer dropdown **********
        $('#inspection_officer').select2({
            placeholder: "सर्व अधिकारी",
            allowClear: true,
            width: 'style',
            language: { noResults: function () { return "निकाल सापडला नाही"; } }
        });

        
    }); // End of $(document).ready()
</script>

</body>
</html>