<?php
session_start();
// Basic login check - uncomment if needed
// if(empty($_SESSION['user_id'])){
//     header("location: login.php");
//     exit; // Important to stop script execution
// }

// Include necessary files
include('include/conn.php'); // Include DB connection FIRST
include("include/sweatAlert.php"); // For alerts
include("include/title.php"); // Base title

// --- FORM PROCESSING LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Retrieve data from POST (Village removed)
    $upakendra_name = isset($_POST['upakendra_name']) ? trim($conn->real_escape_string($_POST['upakendra_name'])) : null;
    $phc_name = isset($_POST['phc_name']) ? trim($conn->real_escape_string($_POST['phc_name'])) : null;
    $taluka = isset($_POST['taluka']) ? trim($conn->real_escape_string($_POST['taluka'])) : null;
    // $village = isset($_POST['village']) ? trim($conn->real_escape_string($_POST['village'])) : null; // REMOVED
    $inspection_date = isset($_POST['inspection_date']) ? trim($conn->real_escape_string($_POST['inspection_date'])) : null;
    $inspection_officer_name = isset($_POST['inspection_officer_name']) ? trim($conn->real_escape_string($_POST['inspection_officer_name'])) : 'N/A'; // From hidden field
    // $team_number = isset($_POST['team_number']) ? trim($conn->real_escape_string($_POST['team_number'])) : null;
    // $team_leader = isset($_POST['team_leader']) ? trim($conn->real_escape_string($_POST['team_leader'])) : null;

    // Note: team_number and team_leader are still ignored for INSERT.

    // 2. Server-Side Validation (Village removed)
    $errors = [];
    if (empty($upakendra_name)) $errors[] = "उपकेंद्र नाव आवश्यक आहे.";
    if (empty($phc_name)) $errors[] = "प्रा. आ. केंद्र आवश्यक आहे.";
    if (empty($taluka)) $errors[] = "तालुका आवश्यक आहे.";
    // if (empty($village)) $errors[] = "गाव आवश्यक आहे."; // REMOVED
    if (empty($inspection_date)) $errors[] = "तपासणीचा दिनांक आवश्यक आहे.";
    // if (empty($team_number)) $errors[] = "पथक क्रमांक आवश्यक आहे.";
    // if (empty($team_leader)) $errors[] = "पथक प्रमुख आवश्यक आहे.";

    if (empty($errors)) {
        // 3. Prepare SQL Statement (Village column removed)
        $sql = "INSERT INTO health_subcenter_inspection
                (upakendra_name, phc_name, taluka, /* village, */ inspection_date, inspection_officer)
                VALUES (?, ?, ?, /* ?, */ ?, ?)"; // Placeholders adjusted

        if ($stmt = $conn->prepare($sql)) {
            // 4. Bind parameters (Village 's' removed) - Now 5 's'
            $stmt->bind_param("sssss", // Changed from "ssssss"
                $upakendra_name,
                $phc_name,
                $taluka,
                // $village, // REMOVED
                $inspection_date,
                $inspection_officer_name
                        );

            // 5. Execute the statement
            if ($stmt->execute()) {
                // 6. Success: Get the ID and store in session
                $last_insert_id = $stmt->insert_id;
                $_SESSION['current_inspection_id'] = $last_insert_id;
                $_SESSION['status'] = "उद्धिष्टची माहिती अपडेट केली आहे.";
                $_SESSION['status_code'] = "success";
                // 7. Redirect to the checklist page
                //header("location: arogya_upakendra_report.php");
                //exit;

            } else {
                $_SESSION['status'] = "त्रुटी: डेटा जतन करण्यात अयशस्वी. Error: " . $stmt->error;
                $_SESSION['status_code'] = "error";
            }
            $stmt->close();

        } else {
            $_SESSION['status'] = "त्रुटी: SQL स्टेटमेंट तयार करण्यात अयशस्वी. Error: " . $conn->error;
            $_SESSION['status_code'] = "error";
        }

    } else {
        $_SESSION['status'] = "कृपया सर्व आवश्यक फील्ड भरा: " . implode(" | ", $errors);
        $_SESSION['status_code'] = "warning";
    }
    
    
}
// --- END FORM PROCESSING LOGIC ---


// Fetch Talukas for the dropdown (Still needed)
// $talukaOptions = '';
// if ($conn) {
//     $talukaQuery = "SELECT DISTINCT taluka FROM health_department_info ORDER BY taluka ASC"; 
//     $talukaResult = $conn->query($talukaQuery);
//     if ($talukaResult) {
//         if ($talukaResult->num_rows > 0) {
//             while ($row = $talukaResult->fetch_assoc()) {
//                 $talukaName = htmlspecialchars($row['taluka']);
//                 $talukaOptions .= "<option value='" . $talukaName . "'>" . $talukaName . "</option>";
//             }
//         } else {
//              $talukaOptions .= "<option value='' disabled>तालुका उपलब्ध नाहीत</option>";
//         }
//          mysqli_free_result($talukaResult);
//     } else {
//         $talukaOptions .= "<option value='' disabled>तालुके लोड करण्यात त्रुटी</option>";
//         error_log("Taluka Query Error: ".$conn->error);
//     }
// } else {
//      $talukaOptions .= "<option value='' disabled>Database connection error</option>";
//      error_log("Database connection failed before fetching talukas.");
// }

$talukaOptions = '';
if ($conn) {
    $talukaQuery = "SELECT DISTINCT Block_Name AS taluka FROM healthFacilityData ORDER BY taluka ASC";
    $talukaResult = $conn->query($talukaQuery);
    if ($talukaResult && $talukaResult->num_rows > 0) {
        while ($row = $talukaResult->fetch_assoc()) {
            $talukaName = htmlspecialchars($row['taluka']);
            $talukaOptions .= "<option value='$talukaName'>$talukaName</option>";
        }
    } else {
        $talukaOptions .= "<option value='' disabled>तालुका उपलब्ध नाहीत</option>";
    }
}

// Determine redirect URL for breadcrumbs
$designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
$redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?php echo $title; ?> - आरोग्य उपकेंद्र तपासणी (भाग १)</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts, Icons, jQuery, Select2 CSS, Core CSS (links.php), Styles -->
    <!-- ... (Keep existing <head> includes) ... -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() { sessionStorage.fonts = true; },
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php include('include/links.php'); ?>
    <style>
        /* Keep your existing styles */
        .action-buttons { display: inline-flex; gap: 10px; margin-left: 95%; }
        .error-message { color: red; }
        @media (max-width: 1250px) { .btnsubmit { text-align: center; } }
        .btn { margin-top: 28px; margin-left: 8px; }

        /* Select2 styles */
        .select2-container--default .select2-selection--single { background-color: #fff; border: 1px solid #ced4da; border-radius: 0.25rem; height: calc(2.25rem + 2px); padding: 1px; font-size: 1rem; line-height: 1.5; color: #495057; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: calc(2.25rem + 2px); position: absolute; top: 1px; right: 1px; width: 20px; }
        .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #6c757d; }

        /* Standard form controls */
        .form-control, .form-select { display: block; width: 100%; height: calc(2.25rem + 2px); padding: 0.375rem 0.75rem; font-size: 1rem; font-weight: 400; line-height: 1.5; color: #495057; background-color: #fff; background-clip: padding-box; border: 1px solid #ced4da; appearance: none; border-radius: 0.25rem; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        .form-control:focus, .form-select:focus { color: #495057; background-color: #fff; border-color: #80bdff; outline: 0; box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }

        /* Standard select arrow */
        .form-select:not(.select2-hidden-accessible) {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 16px 12px;
        }
        .form-select::-moz-focus-inner { border-style: none; padding: 0; }
        .form-select::-ms-expand { display: none; }

        /* Responsive */
         @media (max-width: 767px) {
            .page-inner { padding-left: 5px; padding-right: 5px; }
             .row > div[class^="col-"] { margin-bottom: 1rem; }
            .btn { margin-top: 10px; margin-left: 0; }
            .btnsubmit { margin-top: 15px; justify-content: center; }
            .text-md-start { text-align: center !important; }
        }
        @media (min-width: 768px) {
             .text-md-start { text-align: left !important; }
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

        <div class="main-panel">
            <!-- Header -->
            <?php include('include/header.php'); ?>

            <div class="container">
                <div class="page-inner">
                     <!-- Breadcrumbs -->
                     <!-- <div class="page-header">
                        <ul class="breadcrumbs" style="margin-left: 0px; padding-left: 8px">
                            <li class="nav-home"><a href="<?php echo $redirectUrl; ?>"><i class="icon-home"></i></a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                            <li class="nav-item"><a href="#">टूर उपक्रम</a></li>
                             <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item"><a href="#">आरोग्य उपकेंद्र तपासणी</a></li>
                        </ul>
                    </div> -->
                    <!-- End Breadcrumbs -->

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                    <div class="heading-dot">उपकेंद्र चेक लिस्ट</div></center>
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
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" id="basicInfoForm" class="needs-validation" novalidate>
                                        <div class="row" style="align-items: flex-end;">

                                            <!-- Taluka Dropdown (Using Select2) -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="taluka">तालुका<span class="text-danger">*</span></label>
                                                    <!-- <select class="form-select select2" id="taluka" name="taluka" required>
                                                        <option disabled selected value="">तालुका निवडा</option>
                                                        <?php echo $talukaOptions; ?>
                                                    </select> -->
                                                    <select class="form-select select2" id="taluka" name="taluka" required>
                                                        <option disabled selected value="">तालुका निवडा</option>
                                                        <?php echo $talukaOptions; ?>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया तालुका निवडा.</div>
                                                </div>
                                            </div>

                                            <!-- PHC Name Dropdown -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="phc_name">प्राथमिक आरोग्य केंद्र<span class="text-danger">*</span></label>
                                                    <!-- <select class="form-select select2" id="phc_name" name="phc_name" required>
                                                        <option disabled selected value="">प्रा. आ. केंद्र निवडा</option>
                                                        <?php
                                                        // You might want to populate this dynamically from a PHC table
                                                        ?>
                                                        <option value="PHC Example A">PHC Example A</option>
                                                        <option value="PHC Example B">PHC Example B</option>
                                                        <option value="Another PHC">Another PHC</option>
                                                    </select> -->
                                                    <select class="form-select select2" id="phc_name" name="phc_name" required>
                                                        <option disabled selected value="">प्रा. आ. केंद्र निवडा</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया प्रा. आ. केंद्र निवडा.</div>
                                                </div>
                                            </div>

                                            <!-- UpaKendra Name -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="upakendra_name">उपकेंद्र<span class="text-danger">*</span></label>
                                                    <!-- <input type="text" class="form-control" id="upakendra_name" name="upakendra_name" required placeholder="उपकेंद्र"> -->
                                                    <select class="form-select select2" id="upakendra_name" name="upakendra_name" required>
                                                        <option disabled selected value="">उपकेंद्र निवडा</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया उपकेंद्र निवडा.</div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="inspection_date">भेटीची  दिनांक<span class="text-danger">*</span></label>
                                                    <input type="date" class="form-control" id="inspection_date" name="inspection_date" required 
                                                        min="<?php echo date('Y-m-d'); ?>" 
                                                        >
                                                    <div class="invalid-feedback">कृपया आजचा किंवा येणारा दिनांक निवडा.</div>
                                                </div>
                                            </div>

                                            <!-- ****** VILLAGE DROPDOWN REMOVED ****** -->
                                            <!-- <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="village">गाव<span class="text-danger">*</span></label>
                                                    <select class="form-select" id="village" name="village" required disabled>
                                                        <option disabled selected value="">प्रथम तालुका निवडा</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया गाव निवडा.</div>
                                                </div>
                                            </div> -->
                                            <!-- ****** END VILLAGE REMOVAL ****** -->


                                            <!-- Team Number (Optional) -->
                                            <!--<div class="col-md-6 col-lg-6">-->
                                            <!--    <div class="form-group">-->
                                            <!--        <label for="team_number">पथक क्रमांक <span class="text-danger">*</span></label>-->
                                            <!--        <input type="text" class="form-control" id="team_number" name="team_number" placeholder="पथक क्रमांक" required>-->
                                            <!--    </div>-->
                                            <!--</div>-->

                                              <!--Team Leader (Optional) -->
                                            <!--<div class="col-md-6 col-lg-6">-->
                                            <!--    <div class="form-group">-->
                                            <!--        <label for="team_leader">पथक प्रमुख <span class="text-danger">*</span></label>-->
                                            <!--        <input type="text" class="form-control" id="team_leader" name="team_leader" placeholder="पथक प्रमुख" required>-->
                                            <!--    </div>-->
                                            <!--</div>-->

                                            

                                             <!-- Empty column to potentially help alignment if needed, or adjust button column width -->
                                            <!-- <div class="col-md-6 col-lg-6"></div> -->

                                            <!-- Hidden Field for Officer Name -->
                                            <input type="hidden" name="inspection_officer_name" value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['user_id']) : 'N/A'; ?>">


                                            <!-- Submit/Reset Buttons -->
                                            <!-- Adjust column width if necessary (e.g., col-lg-12 for full width on larger screens if layout looks odd) -->
                                            <div class="col-md-6 col-lg-6 btnsubmit d-flex align-items-end">
                                                <div class="form-group w-100">
                                                  <div class="mt-3 text-center text-md-start">
                                                    <button class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);" type="submit">
                                                    सबमिट
                                                    </button>
                                                    <a class="btn btn-danger" href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                                        रिसेट
                                                    </a>
                                                  </div>
                                                </div>
                                            </div>
                                        </div> <!-- End Row -->
                                    </form>
                                </div> <!-- End Card Body -->
                            </div> <!-- End Card -->
                        </div> <!-- End Column -->
                    </div> <!-- End Outer Row -->
                </div> <!-- End Page Inner -->
            </div> <!-- End Container -->

            <!-- Footer -->
            <?php include('include/footer.php'); ?>
        </div> <!-- End Main Panel -->
    </div> <!-- End Wrapper -->

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        .select2-container .select2-selection--single {
            height:34px !important;
            font-size: 1rem !important;
            font-weight: 400 !important;
            line-height: 1.5 ;
            color: #495057 !important;
            background-color: #fff !important;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            appearance: none;
        }
    </style>
    <!-- Page Specific Script -->
     <!-- this is for Arogyakendra -->
    <script>
    $(document).ready(function() {
        $("#taluka").change(function() {
            var taluka = $(this).val();
            $.ajax({
                url: "fetch_phcs.php",
                method: "POST",
                data: { taluka: taluka },
                success: function(data) 
                {
                    
                    $("#phc_name").html(data);
                   // $("#upakendra_name").html('<option disabled selected value="">उपकेंद्र निवडा</option>'); // Reset Upakendra
                }
            });
        });

        // this is for upkendra
        $("#taluka").change(function() {
             
            var taluka = $(this).val();
            $.ajax({
                url: "fetch_upakendra.php",//fetch upkendra names form the table using filter
                method: "POST",
                data: { taluka: taluka },
                success: function(data)  
                {    
                    
                    $("#upakendra_name").html(data);
                },
                error: function() {
                    alert("Error fetching upkendra");
                }
            });
        });
    });
    </script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 for Taluka dropdown
            $('#taluka').select2({
                placeholder: "तालुका निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#phc_name').select2({
                placeholder: "प्राथमिक आरोग्य केंद्र निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#upakendra_name').select2({
                placeholder: " उपकेंद्र केंद्र निवडा",
                allowClear: false, // Required field
                width: '100%'
            });

            // ****** AJAX CODE FOR VILLAGE REMOVED ******
            // $("#taluka").on("change", function() { ... });
            // ****** END AJAX REMOVAL ******

             // --- Bootstrap Client-Side Validation Initialization ---
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    // No need to dynamically adjust 'required' for village anymore
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
             });
            // --- End Bootstrap Validation ---

        });
    </script>

    <?php
    // SweetAlert display logic (Keep as is)
    echo $_SESSION['status'];
    if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
    ?>
        <script>
             if (typeof swal === 'function') {
                 swal({
                     title: "<?php echo htmlspecialchars($_SESSION['status'], ENT_QUOTES, 'UTF-8'); ?>",
                     icon: "<?php echo htmlspecialchars($_SESSION['status_code'], ENT_QUOTES, 'UTF-8'); ?>",
                     button: "ठीक आहे",
                 });
             } else {
                 alert("<?php echo htmlspecialchars($_SESSION['status'], ENT_QUOTES, 'UTF-8'); ?>");
             }
         </script>
    <?php
         unset($_SESSION['status']);
         unset($_SESSION['status_code']);
    }

    // Close DB connection
    if (isset($conn) && $conn instanceof mysqli) {
       $conn->close();
    }
    ?>
</body>
</html>