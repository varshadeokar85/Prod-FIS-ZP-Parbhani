<!DOCTYPE html>
<?php
// Start session at the very beginning
session_start();

if(empty($_SESSION['user_id'])){
    header("location: login.php");
    exit; // Stop script execution after redirect
}
// Include necessary files
include("include/title.php");
include('include/conn.php'); // Include DB connection first
include("include/sweetAlert.php"); // Include SweetAlert (assuming it sets up session messages)

// --- Security Note: Ensure $conn is established successfully in conn.php ---
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed. Please check logs or contact admin."); // Stop script execution
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>तालुका निहाय तपासणी अहवाल</title> <!-- Changed Title -->

    <!-- CSS Includes -->
    <?php include('include/links.php'); // Base CSS (Bootstrap, etc.) ?>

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
        /* Keep existing styles */
        table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #ddd;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: middle; /* Align content vertically */
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            vertical-align: middle; /* Align headers vertically */
        }
        thead th {
             background-color: #6861CE;
             color: white;
        }

        td.numeric {
            text-align: right;
        }
        td a {
            color: #007bff;
            text-decoration: none;
        }
         td a:hover {
            text-decoration: underline;
         }

        .filter-form {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 5px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center; /* Align items vertically */
            gap: 15px;
            margin-bottom: 10px;
        }

        .filter-item {
            display: flex;
            align-items: center;
            flex-grow: 1;
            min-width: 200px;
            flex-wrap: wrap; /* Allow label and select to wrap if needed */
        }

        .filter-item label {
            margin-right: 8px;
            white-space: nowrap;
            font-weight: bold;
            min-width: 60px; /* Adjust as needed for consistency */
            text-align: right;
        }

        /* Ensure officer label aligns well */
        .filter-item label.officer-label {
             min-width: 60px; /* Or match other labels */
        }
        .filter-item label.taluka-label {
             min-width: 60px; /* Or match other labels */
        }


        .filter-item input[type="date"],
        .filter-item select,
        .filter-item .select2-container {
            flex-grow: 1;
            border-radius: 4px;
            border: 1px solid #ced4da;
            height: 36px;
            box-sizing: border-box;
        }

        .select2-container .select2-selection--single {
            height: 36px !important;
            border: 1px solid #ced4da !important;
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px;
            padding-left: 8px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px;
        }

        .button-container {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-left: auto; /* Push buttons right */
            padding-top: 5px; /* Add slight space if needed */
        }

        .filter-form button, .filter-form .reset-button {
            padding: 6px 15px;
            border-radius: 4px;
            cursor: pointer;
            white-space: nowrap;
            height: 36px; /* Match input height */
             display: flex; /* Align text vertically */
             align-items: center; /* Align text vertically */
        }
         .reset-button {
            background-color: #6c757d;
            color: white;
            border: 1px solid #6c757d;
            text-decoration: none;
            display: inline-flex; /* Use inline-flex for alignment */
            line-height: normal;
        }
         .reset-button:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
         }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
             .filter-item { min-width: 180px; }
        }
        @media (max-width: 992px) {
            .filter-row { gap: 10px; }
             .filter-item { min-width: calc(50% - 10px); } /* Try 2 items per row */
             .filter-item label { min-width: 50px; } /* Reduce label width */
            .button-container { margin-left: 0; width: 100%; justify-content: flex-start; padding-top: 10px; }
        }
        @media (max-width: 768px) {
            .filter-row { flex-direction: column; align-items: stretch; gap: 10px; }
            .filter-item { width: 100%; margin-bottom: 5px; min-width: unset; } /* Full width */
            .filter-item label { text-align: left; margin-bottom: 3px; min-width: unset; }
            .filter-item input, .filter-item select, .filter-item .select2-container { width: 100%; }
            .button-container { width: 100%; justify-content: flex-start; padding-top: 10px; }
        }
        .select2-container { z-index: 9999 !important; }
        .alert-secondary{ display: none !important; }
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
                                        
                                    
                                    <div class="heading-dot">तालुका निहाय उद्धिष्टचा  अहवाल</div> <!-- Changed Title -->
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

                                                <!-- ********** TALUKA FILTER - START ********** -->
                                                <div class="filter-item">
                                                    <label for="taluka" class="taluka-label">तालुका:</label>
                                                    <select name="taluka" id="taluka">
                                                        <option value="">सर्व तालुके</option>
                                                        <?php
                                                        // Fetch Talukas for the dropdown
                                                        $sql_talukas_dropdown = "SELECT DISTINCT taluka FROM taluka_villages ORDER BY taluka ASC";
                                                        $result_talukas_dropdown = mysqli_query($conn, $sql_talukas_dropdown);
                                                        if ($result_talukas_dropdown && mysqli_num_rows($result_talukas_dropdown) > 0) {
                                                            while ($taluka_row_dd = mysqli_fetch_assoc($result_talukas_dropdown)) {
                                                                $taluka_val_dd = htmlspecialchars($taluka_row_dd['taluka']);
                                                                // Retain selection after form submission
                                                                $selected = (isset($_POST['taluka']) && $_POST['taluka'] == $taluka_val_dd) ? 'selected' : '';
                                                                echo "<option value='" . $taluka_val_dd . "' $selected>" . $taluka_val_dd . "</option>";
                                                            }
                                                        } else {
                                                            if(!$result_talukas_dropdown) error_log("Error fetching talukas for dropdown: " . mysqli_error($conn));
                                                        }
                                                        if ($result_talukas_dropdown) mysqli_free_result($result_talukas_dropdown);
                                                        ?>
                                                    </select>
                                                </div>
                                                <!-- ********** TALUKA FILTER - END ********** -->

                                                <!-- <div class="filter-item">
                                                    <label for="inspection_officer" class="officer-label">अधिकारी:</label>
                                                    <select name="inspection_officer" id="inspection_officer">
                                                        <option value="">सर्व अधिकारी</option>
                                                        <?php
                                                        // Fetch Inspection Officers
                                                         $sql_officers_dd = "SELECT DISTINCT u.user_id, u.name
                                                                           FROM users u
                                                                           WHERE EXISTS (SELECT 1 FROM anganwadi_inspection ai WHERE ai.inspection_officer = u.user_id)
                                                                              OR EXISTS (SELECT 1 FROM school_visit sv WHERE sv.inspection_officer = u.user_id)
                                                                              OR EXISTS (SELECT 1 FROM arogya_kendra_visit akv WHERE akv.inspection_officer = u.user_id)
                                                                              OR EXISTS (SELECT 1 FROM health_subcenter_inspection hsi WHERE hsi.inspection_officer = u.user_id)
                                                                           ORDER BY u.name ASC";
                                                        $result_officers_dd = mysqli_query($conn, $sql_officers_dd);
                                                        if ($result_officers_dd) {
                                                            if (mysqli_num_rows($result_officers_dd) > 0) {
                                                                while ($officer_dd = mysqli_fetch_assoc($result_officers_dd)) {
                                                                    $officer_id_val_dd = htmlspecialchars($officer_dd['user_id']);
                                                                    $officer_name_val_dd = htmlspecialchars($officer_dd['name']);
                                                                    // Retain selection
                                                                    $selected_officer = (isset($_POST['inspection_officer']) && $_POST['inspection_officer'] == $officer_id_val_dd) ? 'selected' : '';
                                                                    echo "<option value='" . $officer_id_val_dd . "' $selected_officer>" . $officer_name_val_dd . "</option>";
                                                                }
                                                            }
                                                             mysqli_free_result($result_officers_dd); // Free result set
                                                        } else {
                                                            error_log("Error fetching officers for dropdown: " . mysqli_error($conn));
                                                            echo "<option value=''>Error loading officers</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div> -->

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
                                           </div>
                                        </form>
                                    </div>


                                    <div class="table-responsive">
                                        <table id="reportTable" class="display compact">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" style="text-align: center; vertical-align: middle;">तालुका</th>
                                                    <th colspan="2" style="text-align: center;">अंगणवाडी</th>
                                                    <th colspan="2" style="text-align: center;">शाळा</th>
                                                    <th colspan="2" style="text-align: center;">आरोग्य केंद्र</th>
                                                    <th colspan="2" style="text-align: center;">उपकेंद्र</th>
                                                    <th colspan="2" style="text-align: center;">ग्रामपंचायत</th>
                                                    <th colspan="2" style="text-align:center;">पशुवर्धन</th>


                                                </tr>
                                                <tr>
                                                    <th style="text-align: center;">एकूण</th>
                                                    <th style="text-align: center;">पूर्ण</th>
                                                    <th style="text-align: center;">एकूण</th>
                                                    <th style="text-align: center;">पूर्ण</th>
                                                    <th style="text-align: center;">एकूण</th>
                                                    <th style="text-align: center;">पूर्ण</th>
                                                    <th style="text-align: center;">एकूण</th>
                                                    <th style="text-align: center;">पूर्ण</th>
                                                    <th style="text-align: center;">एकूण</th>
                                                    <th style="text-align: center;">पूर्ण</th>
                                                    <th style="text-align:center;">एकूण</th>
                                                    <th style="text-align:center;">पूर्ण</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // --- Store Filter Values ---
                                                $filter_conditions = []; // To pass to link generator

                                                // Taluka Filter
                                                $taluka_filter_val = null;
                                                $taluka_filter_condition_sql = ""; // For the main taluka query
                                                if (isset($_POST['taluka']) && !empty($_POST['taluka'])) {
                                                    $taluka_filter_val = mysqli_real_escape_string($conn, $_POST['taluka']);
                                                    $filter_conditions['taluka'] = $taluka_filter_val;
                                                    $taluka_filter_condition_sql = " WHERE taluka = ?"; // Prepare for binding
                                                }

                                                // Officer Filter
                                                $officer_id_filter = null;
                                                if (isset($_POST['inspection_officer']) && !empty($_POST['inspection_officer'])) {
                                                    $officer_id_filter = mysqli_real_escape_string($conn, $_POST['inspection_officer']);
                                                    $filter_conditions['inspection_officer'] = $officer_id_filter;
                                                }

                                                // Date Filter
                                                $from_date_filter = null;
                                                if (isset($_POST['from_date']) && !empty($_POST['from_date'])) {
                                                    $from_date_filter = mysqli_real_escape_string($conn, $_POST['from_date']);
                                                    $filter_conditions['from_date'] = $from_date_filter;
                                                }
                                                $to_date_filter = null;
                                                if (isset($_POST['to_date']) && !empty($_POST['to_date'])) {
                                                    $to_date_filter = mysqli_real_escape_string($conn, $_POST['to_date']);
                                                     $filter_conditions['to_date'] = $to_date_filter;
                                                }

                                                // --- Build dynamic WHERE clauses for count queries ---
                                                $date_condition_sql = "";
                                                $date_params = [];
                                                $date_types = "";
                                                if ($from_date_filter && $to_date_filter) {
                                                    $date_condition_sql = " AND (DATE(inspection_date) BETWEEN ? AND ?)";
                                                    $date_params = [&$from_date_filter, &$to_date_filter];
                                                    $date_types = "ss";
                                                } elseif ($from_date_filter) {
                                                    $date_condition_sql = " AND DATE(inspection_date) >= ?";
                                                    $date_params = [&$from_date_filter];
                                                    $date_types = "s";
                                                } elseif ($to_date_filter) {
                                                    $date_condition_sql = " AND DATE(inspection_date) <= ?";
                                                    $date_params = [&$to_date_filter];
                                                    $date_types = "s";
                                                }

                                                // --- Fetch Talukas based on filter ---
                                                $sql_talukas = "SELECT DISTINCT taluka FROM taluka_villages" . $taluka_filter_condition_sql . " ORDER BY taluka";
                                                $stmt_talukas = mysqli_prepare($conn, $sql_talukas);

                                                if ($stmt_talukas) {
                                                    // Bind the taluka filter if it exists
                                                    if ($taluka_filter_val) {
                                                        mysqli_stmt_bind_param($stmt_talukas, "s", $taluka_filter_val);
                                                    }
                                                    mysqli_stmt_execute($stmt_talukas);
                                                    $result_talukas = mysqli_stmt_get_result($stmt_talukas);
                                                } else {
                                                     error_log("Error preparing taluka list query: " . mysqli_error($conn));
                                                     $result_talukas = false; // Ensure it's false if prepare failed
                                                }


                                                // --- Link Generation Helper Function --- (Same as before)
                                                function create_taluka_filtered_link($base_url, $count, $filter_type, $taluka, $filter_conditions) {
                                                    if ($count > 0) {
                                                        $params = [
                                                            'filter' => $filter_type,
                                                            'taluka' => $taluka // Current row's taluka
                                                        ];
                                                        // Add other active filters from the form
                                                        if (!empty($filter_conditions['inspection_officer'])) $params['inspection_officer'] = $filter_conditions['inspection_officer'];
                                                        if (!empty($filter_conditions['from_date'])) $params['from_date'] = $filter_conditions['from_date'];
                                                        if (!empty($filter_conditions['to_date'])) $params['to_date'] = $filter_conditions['to_date'];
                                                        // Note: We don't need to add 'taluka' from $filter_conditions again.

                                                        $query_string = http_build_query($params);
                                                        if (strpos($base_url, '.php') === false) { $base_url .= '.php'; } // Ensure .php extension
                                                        return "<a href='" . htmlspecialchars($base_url) . "?" . $query_string . "'>" . $count . "</a>";
                                                    } else {
                                                        return $count;
                                                    }
                                                }


                                                if ($result_talukas && mysqli_num_rows($result_talukas) > 0) {
                                                    while ($taluka_row = mysqli_fetch_assoc($result_talukas)) {
                                                        $taluka = $taluka_row['taluka']; // Current taluka in the loop

                                                        // Initialize counts for this Taluka
                                                        $anganwadi_total = 0; $anganwadi_completed = 0;
                                                        $school_total = 0; $school_completed = 0;
                                                        $arogya_kendra_total = 0; $arogya_kendra_completed = 0;
                                                        $subcenter_total = 0; $subcenter_completed = 0;
                                                        $pashu_total = 0;
                                                        
                                                        $grampanchayat_total = 0;
                                                        $grampanchayat_completed = 0;



                                                        // --- Anganwadi Counts (Prepared Statements) ---
                                                        // Queries remain largely the same, using $taluka (current loop taluka)
                                                        $sql_aw_total = "SELECT COUNT(ai.id) AS total
                                                                         FROM anganwadi_inspection ai
                                                                         JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
                                                                         WHERE a.taluka = ?" // Bind $taluka here
                                                                         . ($officer_id_filter ? " AND ai.inspection_officer = ?" : "")
                                                                         . str_replace("inspection_date", "ai.inspection_date", $date_condition_sql);
                                                        $stmt_aw_total = mysqli_prepare($conn, $sql_aw_total);
                                                        if ($stmt_aw_total) {
                                                            $types = "s"; $params = array(&$taluka); // Start with taluka
                                                            if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
                                                            if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }
                                                            mysqli_stmt_bind_param($stmt_aw_total, $types, ...$params);
                                                            mysqli_stmt_execute($stmt_aw_total);
                                                            $result_aw_total = mysqli_stmt_get_result($stmt_aw_total);
                                                            if ($result_aw_total) { $anganwadi_total = mysqli_fetch_assoc($result_aw_total)['total']; mysqli_free_result($result_aw_total);} // Free result
                                                            else { error_log("Error getting result for AW total: ".mysqli_stmt_error($stmt_aw_total)); }
                                                            mysqli_stmt_close($stmt_aw_total);
                                                        } else { error_log("Error preparing AW total query: " . mysqli_error($conn)); }

                                                        // --- Anganwadi Completed ---
                                                        $sql_aw_comp = "SELECT COUNT(ai.id) AS completed
                                                                        FROM anganwadi_inspection ai
                                                                        JOIN anganwadi a ON ai.angwandi_number = a.anganwadi_number
                                                                        WHERE a.taluka = ? AND ai.status = 'Completed'" // Bind $taluka here
                                                                         . ($officer_id_filter ? " AND ai.inspection_officer = ?" : "")
                                                                         . str_replace("inspection_date", "ai.inspection_date", $date_condition_sql);
                                                        $stmt_aw_comp = mysqli_prepare($conn, $sql_aw_comp);
                                                        if ($stmt_aw_comp) {
                                                             $types = "s"; $params = array(&$taluka); // Start with taluka
                                                            if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
                                                            if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }
                                                            mysqli_stmt_bind_param($stmt_aw_comp, $types, ...$params);
                                                            mysqli_stmt_execute($stmt_aw_comp);
                                                            $result_aw_comp = mysqli_stmt_get_result($stmt_aw_comp);
                                                            if($result_aw_comp){ $anganwadi_completed = mysqli_fetch_assoc($result_aw_comp)['completed']; mysqli_free_result($result_aw_comp); } // Free result
                                                            else { error_log("Error getting result for AW completed: ".mysqli_stmt_error($stmt_aw_comp)); }
                                                            mysqli_stmt_close($stmt_aw_comp);
                                                        } else { error_log("Error preparing AW completed query: " . mysqli_error($conn)); }

                                                        // --- School Counts --- (Similar binding logic)
                                                     // --- School Total ---
$sql_sch_total = "SELECT COUNT(sv.id) AS total
                  FROM school_visit sv
                  WHERE sv.taluka = ?"   // directly from school_visit
                  . ($officer_id_filter ? " AND sv.inspection_officer = ?" : "")
                  . str_replace("inspection_date", "sv.inspection_date", $date_condition_sql);

$stmt_sch_total = mysqli_prepare($conn, $sql_sch_total);
if ($stmt_sch_total) {
    $types = "s"; 
    $params = array(&$taluka); // Start with taluka

    if ($officer_id_filter) { 
        $types .= "s"; 
        $params[] = &$officer_id_filter; 
    }
    if (!empty($date_params)) { 
        $types .= $date_types; 
        $params = array_merge($params, $date_params); 
    }

    mysqli_stmt_bind_param($stmt_sch_total, $types, ...$params);
    mysqli_stmt_execute($stmt_sch_total);
    $result_sch_total = mysqli_stmt_get_result($stmt_sch_total);
    if ($result_sch_total) { 
        $school_total = mysqli_fetch_assoc($result_sch_total)['total']; 
        mysqli_free_result($result_sch_total); 
    } else { 
        error_log("Error getting result for School total: " . mysqli_stmt_error($stmt_sch_total)); 
    }
    mysqli_stmt_close($stmt_sch_total);
} else { 
    error_log("Error preparing School total query: " . mysqli_error($conn)); 
}


// --- School Completed ---
$sql_sch_comp = "SELECT COUNT(sv.id) AS completed
                 FROM school_visit sv
                 WHERE sv.taluka = ? AND sv.status = 'Completed'" // no join
                 . ($officer_id_filter ? " AND sv.inspection_officer = ?" : "")
                 . str_replace("inspection_date", "sv.inspection_date", $date_condition_sql);

$stmt_sch_comp = mysqli_prepare($conn, $sql_sch_comp);
if ($stmt_sch_comp) {
    $types = "s"; 
    $params = array(&$taluka); // Start with taluka

    if ($officer_id_filter) { 
        $types .= "s"; 
        $params[] = &$officer_id_filter; 
    }
    if (!empty($date_params)) { 
        $types .= $date_types; 
        $params = array_merge($params, $date_params); 
    }

    mysqli_stmt_bind_param($stmt_sch_comp, $types, ...$params);
    mysqli_stmt_execute($stmt_sch_comp);
    $result_sch_comp = mysqli_stmt_get_result($stmt_sch_comp);
    if ($result_sch_comp) { 
        $school_completed = mysqli_fetch_assoc($result_sch_comp)['completed']; 
        mysqli_free_result($result_sch_comp); 
    } else { 
        error_log("Error getting result for School completed: " . mysqli_stmt_error($stmt_sch_comp)); 
    }
    mysqli_stmt_close($stmt_sch_comp);
} else { 
    error_log("Error preparing School completed query: " . mysqli_error($conn)); 
}

                                                        // --- Arogya Kendra Counts --- (Similar binding logic)
                                                        // ** Assuming arogya_kendra_visit has a 'taluka' column directly **
                                                        $sql_ak_total = "SELECT COUNT(akv.id) AS total
                                                                        FROM arogya_kendra_visit akv
                                                                        WHERE akv.taluka = ?" // Bind $taluka here
                                                                        . ($officer_id_filter ? " AND akv.inspection_officer = ?" : "")
                                                                        . str_replace("inspection_date", "akv.inspection_date", $date_condition_sql);
                                                        $stmt_ak_total = mysqli_prepare($conn, $sql_ak_total);
                                                        if ($stmt_ak_total) {
                                                             $types = "s"; $params = array(&$taluka); // Start with taluka
                                                            if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
                                                            if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }
                                                            mysqli_stmt_bind_param($stmt_ak_total, $types, ...$params);
                                                            mysqli_stmt_execute($stmt_ak_total);
                                                            $result_ak_total = mysqli_stmt_get_result($stmt_ak_total);
                                                            if($result_ak_total){ $arogya_kendra_total = mysqli_fetch_assoc($result_ak_total)['total']; mysqli_free_result($result_ak_total); } // Free result
                                                            else { error_log("Error getting result for AK total: ".mysqli_stmt_error($stmt_ak_total)); }
                                                            mysqli_stmt_close($stmt_ak_total);
                                                        } else { error_log("Error preparing AK total query: " . mysqli_error($conn)); }

                                                        $sql_ak_comp = "SELECT COUNT(akv.id) AS completed
                                                                        FROM arogya_kendra_visit akv
                                                                        WHERE akv.taluka = ? AND akv.status = 'Completed'" // Bind $taluka here
                                                                        . ($officer_id_filter ? " AND akv.inspection_officer = ?" : "")
                                                                        . str_replace("inspection_date", "akv.inspection_date", $date_condition_sql);
                                                        $stmt_ak_comp = mysqli_prepare($conn, $sql_ak_comp);
                                                        if ($stmt_ak_comp) {
                                                            $types = "s"; $params = array(&$taluka); // Start with taluka
                                                            if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
                                                            if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }
                                                            mysqli_stmt_bind_param($stmt_ak_comp, $types, ...$params);
                                                            mysqli_stmt_execute($stmt_ak_comp);
                                                            $result_ak_comp = mysqli_stmt_get_result($stmt_ak_comp);
                                                            if($result_ak_comp){ $arogya_kendra_completed = mysqli_fetch_assoc($result_ak_comp)['completed']; mysqli_free_result($result_ak_comp); } // Free result
                                                            else { error_log("Error getting result for AK completed: ".mysqli_stmt_error($stmt_ak_comp)); }
                                                            mysqli_stmt_close($stmt_ak_comp);
                                                        } else { error_log("Error preparing AK completed query: " . mysqli_error($conn)); }


                                                        // --- Subcenter Counts --- (Similar binding logic)
                                                        // ** Assuming health_department_info has 'taluka' **
                                                     // --- Subcenter Total ---
$sql_sc_total = "SELECT COUNT(hsi.id) AS total
                 FROM health_subcenter_inspection hsi
                 WHERE hsi.taluka = ?"  // direct taluka filter
                 . ($officer_id_filter ? " AND hsi.inspection_officer = ?" : "")
                 . str_replace("inspection_date", "hsi.inspection_date", $date_condition_sql);

$stmt_sc_total = mysqli_prepare($conn, $sql_sc_total);
if ($stmt_sc_total) {
    $types = "s"; 
    $params = array(&$taluka); // Start with taluka
    if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
    if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }
    
    mysqli_stmt_bind_param($stmt_sc_total, $types, ...$params);
    mysqli_stmt_execute($stmt_sc_total);
    $result_sc_total = mysqli_stmt_get_result($stmt_sc_total);
    if ($result_sc_total) { 
        $subcenter_total = mysqli_fetch_assoc($result_sc_total)['total']; 
        mysqli_free_result($result_sc_total); 
    } else { 
        error_log("Error getting result for SC total: " . mysqli_stmt_error($stmt_sc_total)); 
    }
    mysqli_stmt_close($stmt_sc_total);
} else { 
    error_log("Error preparing SC total query: " . mysqli_error($conn)); 
}


// --- Subcenter Completed ---
$sql_sc_comp = "SELECT COUNT(hsi.id) AS completed
                FROM health_subcenter_inspection hsi
                WHERE hsi.taluka = ? AND hsi.status = 'Completed'" 

                . ($officer_id_filter ? " AND hsi.inspection_officer = ?" : "")
                . str_replace("inspection_date", "hsi.inspection_date", $date_condition_sql);

$stmt_sc_comp = mysqli_prepare($conn, $sql_sc_comp);
if ($stmt_sc_comp) {
    $types = "s"; 
    $params = array(&$taluka); // Start with taluka
    if ($officer_id_filter) { $types .= "s"; $params[] = &$officer_id_filter; }
    if (!empty($date_params)) { $types .= $date_types; $params = array_merge($params, $date_params); }

    mysqli_stmt_bind_param($stmt_sc_comp, $types, ...$params);
    mysqli_stmt_execute($stmt_sc_comp);
    $result_sc_comp = mysqli_stmt_get_result($stmt_sc_comp);
    if ($result_sc_comp) { 
        $subcenter_completed = mysqli_fetch_assoc($result_sc_comp)['completed']; 
        mysqli_free_result($result_sc_comp); 
    } else { 
        error_log("Error getting result for SC completed: " . mysqli_stmt_error($stmt_sc_comp)); 
    }
    mysqli_stmt_close($stmt_sc_comp);
} else { 
    error_log("Error preparing SC completed query: " . mysqli_error($conn)); 
}

// --- Pashuvardhan Total ---
$sql_pashu_total = "
    SELECT COUNT(vv.id) AS total
    FROM veterinary_visit vv
    WHERE vv.Taluka = ?
";

$stmt_pashu_total = mysqli_prepare($conn, $sql_pashu_total);
if ($stmt_pashu_total) {
    mysqli_stmt_bind_param($stmt_pashu_total, "s", $taluka);
    mysqli_stmt_execute($stmt_pashu_total);
    $res = mysqli_stmt_get_result($stmt_pashu_total);
    if ($res) {
        $pashu_total = mysqli_fetch_assoc($res)['total'];
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt_pashu_total);
}

// --- Pashuvardhan Completed ---
$sql_pashu_comp = "
    SELECT COUNT(vv.id) AS completed
    FROM veterinary_visit vv
    WHERE vv.Taluka = ? AND vv.status = 'Completed'
";

$stmt_pashu_comp = mysqli_prepare($conn, $sql_pashu_comp);
if ($stmt_pashu_comp) {
    mysqli_stmt_bind_param($stmt_pashu_comp, "s", $taluka);
    mysqli_stmt_execute($stmt_pashu_comp);
    $res = mysqli_stmt_get_result($stmt_pashu_comp);
    if ($res) {
        $pashu_completed = mysqli_fetch_assoc($res)['completed'];
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt_pashu_comp);
}

// --- Grampanchayat Total ---
$sql_gp_total = "
    SELECT COUNT(gp.id) AS total
    FROM gp_visit gp
    WHERE gp.Taluka = ?
    " . str_replace("inspection_date", "gp.inspection_date", $date_condition_sql);

$stmt_gp_total = mysqli_prepare($conn, $sql_gp_total);
if ($stmt_gp_total) {
    $types = "s";
    $params = array(&$taluka);

    if (!empty($date_params)) {
        $types .= $date_types;
        $params = array_merge($params, $date_params);
    }

    mysqli_stmt_bind_param($stmt_gp_total, $types, ...$params);
    mysqli_stmt_execute($stmt_gp_total);
    $res = mysqli_stmt_get_result($stmt_gp_total);
    if ($res) {
        $grampanchayat_total = mysqli_fetch_assoc($res)['total'];
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt_gp_total);
}


// --- Grampanchayat Completed ---
$sql_gp_comp = "
    SELECT COUNT(gp.id) AS completed
    FROM gp_visit gp
    WHERE gp.Taluka = ?
      AND gp.status = 'Completed'
    " . str_replace("inspection_date", "gp.inspection_date", $date_condition_sql);

$stmt_gp_comp = mysqli_prepare($conn, $sql_gp_comp);
if ($stmt_gp_comp) {
    $types = "s";
    $params = array(&$taluka);

    if (!empty($date_params)) {
        $types .= $date_types;
        $params = array_merge($params, $date_params);
    }

    mysqli_stmt_bind_param($stmt_gp_comp, $types, ...$params);
    mysqli_stmt_execute($stmt_gp_comp);
    $res = mysqli_stmt_get_result($stmt_gp_comp);
    if ($res) {
        $grampanchayat_completed = mysqli_fetch_assoc($res)['completed'];
        mysqli_free_result($res);
    }
    mysqli_stmt_close($stmt_gp_comp);
}


   // --- Display Row ---
                                                        echo "<tr>";
                                                        echo "<td>" . htmlspecialchars($taluka) . "</td>"; // Taluka Name
                                                        // Pass $filter_conditions to link generator
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('anganwadi_report_tracking', $anganwadi_total, 'all', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('anganwadi_report_tracking', $anganwadi_completed, 'completed', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('school_report_tracking', $school_total, 'all', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('school_report_tracking', $school_completed, 'completed', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('arogya_report_tracking', $arogya_kendra_total, 'all', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('arogya_report_tracking', $arogya_kendra_completed, 'completed', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('health_report_tracking', $subcenter_total, 'all', $taluka, $filter_conditions) . "</td>";
                                                        echo "<td class='numeric'>" . create_taluka_filtered_link('health_report_tracking', $subcenter_completed, 'completed', $taluka, $filter_conditions) . "</td>";
                                                      echo "<td class='numeric'>" .
    create_taluka_filtered_link(
        'gp_downTrack.php',
        $grampanchayat_total,
        'all',
        $taluka,
        $filter_conditions
    ) . "</td>";

echo "<td class='numeric'>" .
    create_taluka_filtered_link(
        'gp_downTrack.php',
        $grampanchayat_completed,
        'completed',
        $taluka,
        $filter_conditions
    ) . "</td>";
    

                                                         echo "<td class='numeric'>" .
                                                        create_taluka_filtered_link(
                                                        'vaternary_downTrack.php',
                                                        $pashu_total,
                                                         'all',
                                                          $taluka,
                                                         $filter_conditions
                                                          ) . "</td>";

                                                        echo "<td class='numeric'>" .
                                                         create_taluka_filtered_link(
                                                           'vaternary_downTrack.php',
                                                           $pashu_completed,
                                                         'completed',
                                                          $taluka,
                                                         $filter_conditions
                                                          ) . "</td>";

                                                        echo "</tr>";
                                                    }
                                                    mysqli_free_result($result_talukas); // Free the main taluka result set
                                                } elseif($result_talukas === false) { // Check if query failed
                                                    echo "<tr><td colspan='9' style='text-align:center; color:red;'>Error fetching taluka data.</td></tr>"; // Colspan=9
                                                }
                                                 else { // No rows returned
                                                    echo "<tr><td colspan='9' style='text-align:center;'>निवडलेल्या निकषांशी जुळणारे तालुके आढळले नाहीत.</td></tr>"; // Colspan=9
                                                }
                                                // Close the main taluka statement if it was prepared
                                                if (isset($stmt_talukas) && $stmt_talukas instanceof mysqli_stmt) {
                                                    mysqli_stmt_close($stmt_talukas);
                                                }
                                                // Close DB Connection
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
            <?php include('include/footer.php'); ?>
        </div> <!-- End main-panel -->
    </div> <!-- End wrapper -->

    <!-- Core JS Files -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <?php include('include/scripts.php'); ?>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#reportTable').DataTable({
                 "order": [],
                 "searching": false, // Disable native search as filtering is server-side
                 "language": {
                    "search": "शोधा:",
                    "lengthMenu": "प्रति पृष्ठ _MENU_ नोंदी दर्शवा",
                    "zeroRecords": "कोणताही जुळणारा डेटा आढळला नाही",
                    "info": "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे",
                    "infoEmpty": "कोणत्याही नोंदी उपलब्ध नाहीत",
                    "infoFiltered": "(_MAX_ एकूण नोंदींमधून फिल्टर केलेले)",
                    "paginate": { "first": "पहिले", "last": "शेवटचे", "next": "पुढील", "previous": "मागील" }
                },
                dom: 'lBfrtip', // l=length menu, B=buttons, f=filter input (removed searching=false), r=processing, t=table, i=info, p=paginate
                buttons: [ { extend: 'excelHtml5',text:'Export to Excel', title: 'तालुका निहाय तपासणी अहवाल' } ]
            });

            // Initialize Select2 for Taluka
            $('#taluka').select2({
                placeholder: "सर्व तालुके",
                allowClear: true,
                width: 'style', // Let CSS control width better in flex
                language: { noResults: function () { return "निकाल सापडला नाही"; } }
            });//.next('.select2-container').css('flex-grow', '1'); // Make select2 container grow

            // Initialize Select2 for Officer
            $('#inspection_officer').select2({
                placeholder: "सर्व अधिकारी",
                allowClear: true,
                width: 'style', // Let CSS control width better in flex
                language: { noResults: function () { return "निकाल सापडला नाही"; } }
            });//.next('.select2-container').css('flex-grow', '1'); // Make select2 container grow

             // Adjust flex behavior for select2 containers if needed
             $('.filter-item .select2-container').css('flex-grow', '1');

        });
    </script>
</body>
</html>