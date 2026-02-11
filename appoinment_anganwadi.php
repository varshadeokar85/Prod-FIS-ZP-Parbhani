<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}

include("include/title.php");
// include('include/conn.php'); // Will be included conditionally below or if needed by HTML part
include("include/sweatAlert.php");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {

    // Ensure database connection is available
    if (!isset($conn) || (isset($conn) && @!$conn->ping())) {
        if (file_exists('include/conn.php')) {
            include('include/conn.php');
        }
        if (!isset($conn) || @!$conn->ping()) { // Re-check after include
            echo "<script>Swal.fire({title: 'त्रुटी!', text: 'डाटाबेस कनेक्शन अयशस्वी.', icon: 'error', confirmButtonText: 'ठीक आहे'});</script>";
            exit;
        }
    }

    // 1. Fetch POST Data
    $taluka_posted = isset($_POST['taluka']) ? trim($_POST['taluka']) : '';
    $village_posted = isset($_POST['village_name']) ? trim($_POST['village_name']) : ''; // This will be used for 'village' and 'village_name' columns
    $project_posted = isset($_POST['Project_name']) ? trim($_POST['Project_name']) : '';
    $sector_posted = isset($_POST['Sector_name']) ? trim($_POST['Sector_name']) : '';
    // $_POST['anganwadi_name'] from the form's select actually holds the ANGANWADI_NUMBER (ID)
    $selected_anganwadi_id_from_post = isset($_POST['anganwadi_name']) ? trim($_POST['anganwadi_name']) : '';
    $visit_date_from_form = isset($_POST['created_date']) ? trim($_POST['created_date']) : ''; // This is "Uddhista Dinank"

    // 2. Validations
    if (empty($taluka_posted)) $errors[] = 'कृपया तालुका निवडा.';
    if (empty($village_posted)) $errors[] = 'कृपया गाव निवडा.';
    if (empty($project_posted)) $errors[] = 'कृपया प्रकल्प निवडा.';
    if (empty($sector_posted)) $errors[] = 'कृपया सेक्टर निवडा.';
    if (empty($selected_anganwadi_id_from_post)) $errors[] = 'कृपया अंगणवाडी निवडा.';
    if (empty($visit_date_from_form)) $errors[] = 'कृपया भेट दिनांक निवडा.';

    $visit_date_for_db = null;
    if (!empty($visit_date_from_form)) {
        if (DateTime::createFromFormat('Y-m-d', $visit_date_from_form) !== false) {
            $visit_date_for_db = $visit_date_from_form;
        } else {
            $timestamp = strtotime(str_replace(['/', '.'], '-', $visit_date_from_form));
            if ($timestamp !== false) {
                $visit_date_for_db = date('Y-m-d', $timestamp);
            } else {
                $errors[] = "अवैध दिनांक स्वरूप. (भेट दिनांक)";
            }
        }
    }

    // 3. Anganwadi Details Lookup (to get the text name using the ID from POST)
    $db_anganwadi_text_name = null;
    $valid_anganwadi_id_for_db = null; // This will be the integer ID for anganwadi_center_number

    if (empty($errors) && !empty($selected_anganwadi_id_from_post)) {
        $valid_anganwadi_id_for_db = filter_var($selected_anganwadi_id_from_post, FILTER_VALIDATE_INT);

        if ($valid_anganwadi_id_for_db && $valid_anganwadi_id_for_db > 0) {
            // Fetch anganwadi_name (text) based on the anganwadi_number (ID)
            $get_name_query = "SELECT anganwadi_name FROM anganwadi WHERE anganwadi_number = ? LIMIT 1";
            $stmt_lookup = mysqli_prepare($conn, $get_name_query);
            if ($stmt_lookup) {
                mysqli_stmt_bind_param($stmt_lookup, "i", $valid_anganwadi_id_for_db);
                mysqli_stmt_execute($stmt_lookup);
                $name_result = mysqli_stmt_get_result($stmt_lookup);

                if ($name_result && mysqli_num_rows($name_result) > 0) {
                    $fetched_name_row = mysqli_fetch_assoc($name_result);
                    $db_anganwadi_text_name = $fetched_name_row['anganwadi_name'];
                } else {
                    $errors[] = "निवडलेली अंगणवाडी माहिती सापडली नाही. (क्र: " . htmlspecialchars($selected_anganwadi_id_from_post) . ")";
                    error_log("Anganwadi name lookup failed for anganwadi_number (ID): " . $selected_anganwadi_id_from_post);
                }
                mysqli_stmt_close($stmt_lookup);
            } else {
                $errors[] = "अंगणवाडी माहिती शोधण्यात त्रुटी.";
                error_log("Anganwadi name lookup statement preparation failed: " . mysqli_error($conn));
            }
        } else {
            $errors[] = "अवैध अंगणवाडी क्रमांक. (" . htmlspecialchars($selected_anganwadi_id_from_post) . ") कृपया अंगणवाडी पुन्हा निवडा.";
            error_log("Invalid anganwadi_id parsed from POST['anganwadi_name']: " . $selected_anganwadi_id_from_post);
        }
    }

    // 4. Get Inspection Officer and other defaults
    $inspection_officer_name = "Unknown Officer"; // Default
    if (isset($_SESSION['user_name']) && !empty(trim($_SESSION['user_name']))) { // Assuming 'user_name' is set in session
        $inspection_officer_name = $_SESSION['user_name'];
    } elseif (isset($_SESSION['user_id'])) {
        $inspection_officer_name = $_SESSION['user_id']; // Fallback to user_id
    }
    $department_default = "ICDS"; // Example default
    $status_default = "Pending";   // Example default for a new appointment/inspection

    // 5. Proceed with Insertion if no errors
    if (empty($errors)) {
        $taluka_db = mysqli_real_escape_string($conn, $taluka_posted);
        $village_db = mysqli_real_escape_string($conn, $village_posted); // For both village and village_name
        $project_db = mysqli_real_escape_string($conn, $project_posted);
        $sector_db = mysqli_real_escape_string($conn, $sector_posted);
        $anganwadi_text_name_db = mysqli_real_escape_string($conn, $db_anganwadi_text_name);
        // $valid_anganwadi_id_for_db is the INT anganwadi_number
        // $visit_date_for_db is YYYY-MM-DD for created_date and inspection_date
        $inspection_officer_db = mysqli_real_escape_string($conn, $inspection_officer_name);
        $department_db = mysqli_real_escape_string($conn, $department_default);
        $status_db = mysqli_real_escape_string($conn, $status_default);
        // For `angwandi_number` (VARCHAR) column, store the same ID as a string
        $angwandi_number_varchar_db = (string)$valid_anganwadi_id_for_db;

        $insert_query = "INSERT INTO anganwadi_inspection (
                             taluka, village, Project, Sector, anganwadi_name,
                             created_date, inspection_date, village_name,
                             anganwadi_center_number, angwandi_number,
                             inspection_officer, department, status
                         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; // 13 placeholders

        $stmt = mysqli_prepare($conn, $insert_query);

        if ($stmt === false) {
            error_log("mysqli_prepare failed: " . mysqli_error($conn) . " --- SQL: " . $insert_query);
            echo "<script>Swal.fire({title: 'त्रुटी!', text: 'डाटाबेस स्टेटमेंट तयार करण्यात अयशस्वी: " . htmlspecialchars(mysqli_error($conn)) . "', icon: 'error', confirmButtonText: 'ठीक आहे'});</script>";
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssissss", // 8 strings, 1 int (anganwadi_center_number), 4 strings
                $taluka_db,                 // taluka
                $village_db,                // village
                $project_db,                // Project
                $sector_db,                 // Sector
                $anganwadi_text_name_db,    // anganwadi_name (text)
                $visit_date_for_db,         // created_date
                $visit_date_for_db,         // inspection_date (same as created_date)
                $village_db,                // village_name (same as village)
                $valid_anganwadi_id_for_db, // anganwadi_center_number (INT ID)
                $angwandi_number_varchar_db,// angwandi_number (VARCHAR, string representation of ID)
                $inspection_officer_db,     // inspection_officer
                $department_db,             // department
                $status_db                  // status
            );

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>Swal.fire({title: 'भेटीची नोंद झाली आहे!', icon: 'success', confirmButtonText: 'ठीक आहे'})
                      .then((result) => { if (result.isConfirmed) { window.location.href = 'appoinment_anganwadi.php'; } });</script>";
            } else {
                error_log("mysqli_stmt_execute failed: " . mysqli_stmt_error($stmt) . " --- SQL: " . $insert_query);
                echo "<script>Swal.fire({title: 'त्रुटी!', text: 'माहिती नोंदणी करू शकत नाही: " . htmlspecialchars(mysqli_stmt_error($stmt)) . "', icon: 'error', confirmButtonText: 'ठीक आहे'});</script>";
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $error_message = implode("<br>", array_map('htmlspecialchars', array_unique($errors)));
        echo "<script>Swal.fire({title: 'कृपया खालील त्रुटी तपासा:', html: '$error_message', icon: 'error', confirmButtonText: 'ठीक आहे'});</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>अंगणवाडी भेट नोंदणी फॉर्म</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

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
            active: function() { sessionStorage.fonts = true; },
        });
    </script>

    <!-- CSS Files -->
    <?php include('include/links.php'); ?>

    <!-- Add Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .action-buttons {
            display: inline-flex;
            gap: 10px;
            margin-left: 95%;
        }

        .error-message {
            color: red;
        }

        @media (max-width: 1250px) {
            .btnsubmit {
                text-align: center;
            }
        }

        .btn {
            margin-top: 28px;
            margin-left: 8px;
        }


        /* Style for input fields to match the Select2 appearance */
        .form-control {
            display: block;
            width: 100%;
            background-color: #fff;
            border: 1px solid #aaa;
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #999;
            background-clip: padding-box;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .select2-container .select2-selection--single {
            height:calc(2.25rem + 2px) !important;
            width: 100% !;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444;
            line-height: 30px !important;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
            display: block;
            padding-left: 11px !important;
            padding-right: 20px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .form-control:focus {
            color: #495057;
            background-color: #fff;
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .alert-secondary{
            display: none !important;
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

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
               <div class="heading-dot">अंगणवाडी भेटीची नोंद करा</div>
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
                                    <form method="POST" id="inspectionForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                        <div class="row" style="align-items: center">
                                            <!-- Taluka Selection -->
                                            <div class="col-md-6 col-lg-6"> <!-- Removed style="flex: 1;" uses flexbox properties from CSS -->
                                                <div class="form-group">
                                                    <label for="taluka">तालुका:<span class="text-danger"> * </span></label>
                                                        <select id="taluka" name="taluka" class="form-select select2-taluka" required>
                                                            <option value="">निवडा</option>
                                                            <?php
                                                            // Reconnect if connection was closed by POST processing
                                                            if (!isset($conn) || $conn->connect_error) {
                                                                include('include/conn.php'); // Re-include if needed
                                                            }
                                                            $taluka_query = "SELECT DISTINCT taluka FROM anganwadi ORDER BY taluka";
                                                            $taluka_result = mysqli_query($conn, $taluka_query);
                                                            if ($taluka_result) { // Check if query was successful
                                                                while ($row = mysqli_fetch_assoc($taluka_result)) {
                                                                    echo '<option value="'.htmlspecialchars($row['taluka']).'">'.htmlspecialchars($row['taluka']).'</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="">Error loading Talukas</option>'; // Error handling
                                                            }
                                                            ?>
                                                        </select>
                                                    <div class="invalid-feedback">कृपया तालुका निवडा.</div>
                                                </div>
                                            </div>


                                             <!-- Village Selection -->
                                            <div class="col-md-6 col-lg-6"> <!-- Removed style="flex: 1;" uses flexbox properties from CSS -->
                                                <div class="form-group">
                                                    <label for="village">गाव:<span class="text-danger"> * </span></label>
                                                    <select id="village" name="village_name" class="form-select select2-village" required>
                                                        <option value="">प्रथम तालुका निवडा</option>
                                                        <!-- Options loaded via AJAX -->
                                                    </select>
                                                    <div class="invalid-feedback">कृपया गाव निवडा.</div>
                                                </div>
                                            </div>


                                             <!-- Project Selection -->
                                            <div class="col-md-6 col-lg-6"> <!-- Removed style="flex: 1;" uses flexbox properties from CSS -->
                                                <div class="form-group">
                                                    <label for="Project">प्रकल्प:<span class="text-danger"> * </span></label>
                                                    <select id="Project" name="Project_name" class="form-select select2-Project" required>
                                                        <option value="">प्रथम गाव निवडा</option>
                                                        <!-- Options loaded via AJAX -->
                                                    </select>
                                                    <div class="invalid-feedback">कृपया प्रकल्प नाव निवडा.</div>
                                                </div>
                                            </div>


                                             <!-- Sector Selection -->
                                            <div class="col-md-6 col-lg-6"> <!-- Removed style="flex: 1;" uses flexbox properties from CSS -->
                                                <div class="form-group">
                                                    <label for="Sector">सेक्टर:<span class="text-danger"> * </span></label>
                                                    <select id="Sector" name="Sector_name" class="form-select select2-Sector" required>
                                                        <option value="">प्रथम प्रकल्प निवडा</option>
                                                        <!-- Options loaded via AJAX -->
                                                    </select>
                                                    <div class="invalid-feedback">कृपया सेक्टर नाव निवडा.</div>
                                                </div>
                                            </div>

        
                                            <!-- Anganwadi Selection -->
                                           
                                             <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="anganwadi">अंगणवाडी:<span class="text-danger"> * </span></label>
                                                    <select id="anganwadi" name="anganwadi_name" class="form-control select2-custom" required>
                                                        <option value="">प्रथम सेक्टर निवडा</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया शाळेचे नाव निवडा.</div>
                                                </div>
                                            </div>

                                            <!-- Visit Date -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="created_date">भेटीचा दिनांक:<span class="text-danger"> * </span></label>
                                                    <input type="date" id="created_date" name="created_date" class="form-control" required min="<?= date('Y-m-d'); ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-lg-6 btnsubmit">
                                            <button type="submit" name="submit" class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);">सबमिट</button>
                                            <button type="reset" class="btn btn-danger" id="resetBtn">रिसेट</button>
                                            </div>
                                        </div>

                                        <!-- <div class="card-action">
                                            <button type="submit" name="submit" class="btn btn-success">सबमिट</button>
                                            <button type="reset" class="btn btn-danger" id="resetBtn">रिसेट</button>
                                        </div> -->
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php include('include/footer.php'); ?>
            <!-- End Footer -->
        </div>
    </div>

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>

    <!-- Add Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
$(document).ready(function() {
    // Initialize all Select2 elements with a common class
    $('.select2-custom').select2({
        // theme: "bootstrap-5", // You might need select2-bootstrap-5-theme CSS for this to work perfectly
        width: '100%', // Ensures Select2 takes the full width of its container
        placeholder: "निवडा",
        allowClear: true
    });

    // Helper function to reset and disable/enable a select element
    function resetSelect(selector, placeholderText, isDisabled = true) {
        var el = $(selector);
        el.empty().append('<option value="">' + placeholderText + '</option>');
        el.val('').prop('disabled', isDisabled);
        if (el.hasClass('select2-custom')) { // Check if it's a select2 instance
             el.trigger('change.select2'); // Crucial for Select2 to update its display
        }
    }

    // Function to populate select options from AJAX response
    function populateSelect(selector, data, defaultOptionText, valueKey = 'value_to_send', textKey = 'text_to_display') {
        var selectElement = $(selector);
        selectElement.empty().append('<option value="">' + defaultOptionText + '</option>');

        if (data && data.length > 0) {
            $.each(data, function(index, item) {
                if (typeof item === 'object' && item.hasOwnProperty(valueKey) && item.hasOwnProperty(textKey)) {
                    selectElement.append($('<option></option>').attr('value', item[valueKey]).text(item[textKey]));
                } else if (typeof item === 'string') { // Fallback for simple string arrays
                    selectElement.append($('<option></option>').attr('value', item).text(item));
                }
            });
            selectElement.prop('disabled', false);
        } else {
            selectElement.append('<option value="">माहिती उपलब्ध नाही</option>');
            selectElement.prop('disabled', true);
        }
        if (selectElement.hasClass('select2-custom')) {
            selectElement.val('').trigger('change.select2'); // Ensure placeholder is selected and Select2 updates
        } else {
            selectElement.val('');
        }
    }

    // 1. On Taluka Change -> Load Villages
    $('#taluka').on('change', function() {
        var talukaName = $(this).val();
        resetSelect('#village', 'प्रथम तालुका निवडा');
        resetSelect('#Project', 'प्रथम गाव निवडा');
        resetSelect('#Sector', 'प्रथम प्रकल्प निवडा');
        resetSelect('#anganwadi', 'प्रथम सेक्टर निवडा');

        if (talukaName) {
            resetSelect('#village', 'लोड होत आहे...', false); // Enable but show loading
            $.ajax({
    url: 'fetch_villages.php',
    type: 'POST',
    data: { taluka: talukaName },
    dataType: 'html',   // ✅ HTML परत मिळेल
    success: function(response) {
        $('#village').html(response); // direct set करा
    },
    error: function(xhr) {
        console.error("Village Load Error:", xhr.responseText);
    }
});
        }
    });

    // 2. On Village Change -> Load Projects
    $('#village').on('change', function() {
        var villageName = $(this).val();
        var talukaName = $('#taluka').val();
        resetSelect('#Project', 'प्रथम गाव निवडा');
        resetSelect('#Sector', 'प्रथम प्रकल्प निवडा');
        resetSelect('#anganwadi', 'प्रथम सेक्टर निवडा');

        if (villageName && talukaName) {
            resetSelect('#Project', 'लोड होत आहे...', false);
            $.ajax({
                url: 'fetch_projects.php',
                type: 'POST', data: { taluka: talukaName, village: villageName }, dataType: 'json',
                success: function(response) { populateSelect('#Project', response, 'प्रकल्प निवडा'); },
                error: function(xhr) {
                    console.error("Project Load Error:", xhr.responseText);
                    resetSelect('#Project', 'प्रकल्प लोड करण्यात त्रुटी', true);
                }
            });
        }
    });

    // 3. On Project Change -> Load Sectors
    $('#Project').on('change', function() {
        var projectName = $(this).val(); // Corrected variable name
        var talukaName = $('#taluka').val();
        var villageName = $('#village').val();
        resetSelect('#Sector', 'प्रथम प्रकल्प निवडा');
        resetSelect('#anganwadi', 'प्रथम सेक्टर निवडा');

        if (projectName && talukaName && villageName) {
            resetSelect('#Sector', 'लोड होत आहे...', false);
            $.ajax({
                url: 'fetch_sectors.php',
                type: 'POST', data: { taluka: talukaName, village: villageName, Project: projectName }, dataType: 'json',
                success: function(response) { populateSelect('#Sector', response, 'सेक्टर निवडा'); },
                error: function(xhr) {
                    console.error("Sector Load Error:", xhr.responseText);
                    resetSelect('#Sector', 'सेक्टर लोड करण्यात त्रुटी', true);
                }
            });
        }
    });

    // 4. On Sector Change -> Load Anganwadis
    $('#Sector').on('change', function() {
        var sectorName = $(this).val(); // Corrected variable name
        var talukaName = $('#taluka').val();
        var villageName = $('#village').val();
        var projectName = $('#Project').val(); // Corrected variable name
        resetSelect('#anganwadi', 'प्रथम सेक्टर निवडा');

        if (sectorName && talukaName && villageName && projectName) {
            resetSelect('#anganwadi', 'लोड होत आहे...', false);
            $.ajax({
                url: 'fetch_anganwadis.php',
                type: 'POST',
                data: { taluka: talukaName, village: villageName, Project: projectName, Sector: sectorName },
                dataType: 'json',
                success: function(response) {
                    populateSelect('#anganwadi', response, 'अंगणवाडी निवडा', 'value_to_send', 'text_to_display');
                },
                error: function(xhr) {
                    console.error("Anganwadi Load Error:", xhr.responseText);
                    resetSelect('#anganwadi', 'अंगणवाडी लोड करण्यात त्रुटी', true);
                }
            });
        }
    });

    // Reset button functionality
    $('#resetBtn').click(function() {
        $('#inspectionForm')[0].reset();
        // Reset all select2 dropdowns to their initial placeholder and state
        $('#taluka').val(null).trigger('change.select2').trigger('change'); // Trigger 'change' to cascade resets
        // The .trigger('change') on #taluka should handle disabling and resetting dependent dropdowns
        // but explicitly reset them to be sure
        resetSelect('#village', 'प्रथम तालुका निवडा', true);
        resetSelect('#Project', 'प्रथम गाव निवडा', true);
        resetSelect('#Sector', 'प्रथम प्रकल्प निवडा', true);
        resetSelect('#anganwadi', 'प्रथम सेक्टर निवडा', true);

        $('#inspectionForm').removeClass('was-validated');
        // Reset date field (if needed, though form reset should handle it)
        $('#created_date').val('');
    });

    // Bootstrap form validation (client-side)
    // Add novalidate to your form tag to prevent default browser validation
    // <form method="POST" id="inspectionForm" action="..." novalidate>
    $('#inspectionForm').on('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});
</script>
</body>
</html>