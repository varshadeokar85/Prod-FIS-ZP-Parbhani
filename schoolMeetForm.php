<?php
session_start();
// error_reporting(E_ALL); // Enable for debugging
// ini_set('display_errors', 1);

if (empty($_SESSION['user_id'])) {
    header("location: login.php");
    exit();
}
include('include/conn.php');
include("include/sweatAlert.php");
include("include/title.php");

// --- Placeholder for Update Logic ---
$isUpdate = false;
$schoolData = [
    'id' => '', 'taluka' => '', 'udise_code' => '', 'inspection_date' => '','schoolChoice' => '',
    'image_filename' => '', 'latitude' => '', 'longitude' => '', // Still primarily uses the first image/location fields
    // Add fields for image_filename_2, lat_2, lon_2 etc. if your DB supports it and you fetch them
    // Example: 'image_filename_1' => '', 'latitude_1' => '', 'longitude_1' => '', etc.
];

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $idToUpdate = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    // *** IMPORTANT: Update this query if your DB stores multiple images/locations per visit ***
    // Example assuming columns like image_filename_1, lat_1, lon_1, image_filename_2, lat_2, lon_2...
    // $stmt = $conn->prepare("SELECT id, taluka, udise_code, inspection_date,
    //                         image_filename_1, latitude_1, longitude_1,
    //                         image_filename_2, latitude_2, longitude_2,
    //                         image_filename_3, latitude_3, longitude_3,
    //                         image_filename_4, latitude_4, longitude_4
    //                      FROM school_visits WHERE id = ? AND user_id = ?");
    // For now, using the original structure:
     $stmt = $conn->prepare("SELECT id, taluka, udise_code, schoolChoice, inspection_date, image_filename, latitude, longitude FROM school_visit WHERE id = ? AND user_id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $idToUpdate, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $schoolData = $result->fetch_assoc();
            $isUpdate = true;
            // Pre-fill first lat/lon if available (adapt if DB has separate fields)
            // Assuming DB has image_filename, latitude, longitude for the *first* image only
            $schoolData['image_filename_1'] = $schoolData['image_filename']; // Store in indexed keys for consistency
            $schoolData['latitude_1'] = $schoolData['latitude'];
            $schoolData['longitude_1'] = $schoolData['longitude'];
            // If DB had more:
            // $schoolData['image_filename_2'] = $schoolData['db_image_col_2'];
            // $schoolData['latitude_2'] = $schoolData['db_lat_col_2'];
            // ... etc
        } else {
             // Optional feedback
             // echo "<script>alert('Record not found or access denied.'); window.location.href='schoolMeetView.php';</script>";
             // exit();
        }
        $stmt->close();
    } else {
        die("Error preparing statement: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली - थेट फोटो कॅप्चर (4 फोटो)</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
             google: { families: ["Public Sans:300,400,500,600,700"] },
             custom: { families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ["assets/css/fonts.min.css"], },
             active: function() { sessionStorage.fonts = true; }
        });
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php include('include/links.php'); // Include other CSS links ?>

     <!-- Include SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- Basic Styles (Keep yours) --- */
        .error-message { color: red; }
        @media (max-width: 1250px) { .btnsubmit { text-align: center; } }
        .btn { margin-top: 5px; margin-left: 8px; }
        .select2-container--default .select2-selection--single { height: calc(2.25rem + 2px); }
        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback { display: none; width: 100%; margin-top: 0.25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback, .is-invalid + .select2-container + .invalid-feedback { display: block; }
        .is-invalid + .select2-container .select2-selection { border-color: #dc3545 !important; }
        .location_status { font-size: 0.9em; margin-top: 5px; min-height: 20px; text-align: left; }
        .form-group label { margin-bottom: 0.5rem; }

        /* --- Styles for Camera --- */
        #shared_camera_container { /* Container for the single video feed */
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 15px; /* Space below video */
            background-color: #f8f9fa;
            border-radius: 0.25rem;
            text-align: center; /* Center the video element */
        }
        #camera_feed {
            width: 320px; /* Adjust width as needed */
            max-width: 100%;
            height: auto;
            display: none; /* Initially hidden */
            margin: 0 auto 10px auto; /* Center horizontally */
            border: 1px solid #ccc;
            background-color: #eee;
        }
        #photo_canvas { display: none; } /* Canvas is only for processing */

        .camera_section { /* Style for each of the 4 photo sections */
            border: 1px dashed #ccc;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
            border-radius: 0.25rem;
        }

        /* --- NEW --- Flex container for controls and preview */
        .controls-preview-wrapper {
            display: flex;
            align-items: flex-start; /* Align items to the top */
            gap: 15px; /* Space between controls and preview */
            margin-top: 5px; /* Add some space below the label */
            flex-wrap: wrap; /* Allow wrapping on small screens */
        }

        .camera-controls {
            /* Controls take up needed space */
            flex-shrink: 0; /* Don't shrink controls container */
        }
        .camera-controls button {
             margin: 0 5px 5px 0; /* Keep existing button margins */
        }

        .photo_preview {
            /* Preview styling */
            max-width: 160px; /* Adjust size as needed */
            max-height: 120px;
            border: 1px solid #007bff;
            padding: 3px;
            display: none; /* Hidden initially */
            object-fit: contain; /* Scale image nicely */
            background-color: #eee; /* Placeholder bg */
            /* Removed margin-left/right: auto */
        }
        /* --- END NEW --- */


        /* Ensure FontAwesome icons load */
        .fa, .fas { font-family: 'Font Awesome 5 Solid'; font-weight: 900; }
        .spinner-border-sm { width: 0.8rem; height: 0.8rem; }
        small.form-text { display: block; margin-bottom: 5px; }

        /* Style for existing image display */
        .existing-image-display img {
            max-width: 100px;
            max-height: 100px;
            border: 1px solid #ddd;
            display: block;
            margin-left: 0;
        }
        .alert-secondary { display: none !important; }
        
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
                    <?php
                    $designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
                    $redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';
                    ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header text-center">
                                     
                                    <div class="card-title heading-dot">भेटीची नोंद करा
                                        <?php echo $isUpdate ? '(अपडेट करत आहे)' : ''; ?></div>
                                </div>
<!-- Card heading style -->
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

<!-- Card heading style end -->


                                <div class="card-body">
                                    <form action="schoolMeetForm_db.php" method="POST" id="myForm" enctype="multipart/form-data" >
                                        <div class="row" style="align-items: flex-start">
                                            <?php if ($isUpdate) : ?>
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($schoolData['id']); ?>">
                                                <!-- Send existing image names if updating, backend decides whether to replace -->
                                                <!-- Adapt 'existing_image_N' names based on backend expectations -->
                                                <input type="hidden" name="existing_image_1" value="<?php echo htmlspecialchars($schoolData['image_filename_1'] ?? ''); ?>">
                                                <input type="hidden" name="existing_image_2" value="<?php echo htmlspecialchars($schoolData['image_filename_2'] ?? ''); ?>">
                                                <input type="hidden" name="existing_image_3" value="<?php echo htmlspecialchars($schoolData['image_filename_3'] ?? ''); ?>">
                                                <input type="hidden" name="existing_image_4" value="<?php echo htmlspecialchars($schoolData['image_filename_4'] ?? ''); ?>">
                                            <?php endif;

                                            // Fetch Taluka data
                                            $talukaQuery = "SELECT DISTINCT(taluka) as 'taluka' FROM schools ORDER BY taluka ASC";
                                            $talukaResult = $conn->query($talukaQuery);
                                            if (!$talukaResult) { die("Error fetching talukas: " . $conn->error); }
                                            ?>

                                           <!-- Taluka Dropdown -->
<div class="col-md-6 col-lg-4">
    <div class="form-group">
        <label for="taluka-filter">तालुका<span class="text-danger"> * </span></label>
        <select class="form-select select2" id="taluka-filter" name="taluka" require>
            <option value="" disabled <?php echo !$isUpdate || empty($schoolData['taluka']) ? 'selected' : ''; ?>>तालुका निवडा</option>
            <?php
            // DISTINCT taluka fetch करणे
            $talukaQuery = "SELECT DISTINCT block_name as 'taluka' FROM schoolData ORDER BY taluka ASC";
            $talukaResult = $conn->query($talukaQuery);

            if ($talukaResult && $talukaResult->num_rows > 0) {
                while ($row = $talukaResult->fetch_assoc()) {
                    $selected = ($isUpdate && isset($schoolData['taluka']) && $schoolData['taluka'] == $row['taluka']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($row['taluka']) . "' $selected>" . htmlspecialchars($row['taluka']) . "</option>";
                }
            }
            ?>
        </select>
        <div class="invalid-feedback">कृपया तालुका निवडा.</div>
    </div>
</div>


                                            <!-- School Name Dropdown -->
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label for="shala-filter">शाळेचे नाव<span class="text-danger"> * </span></label>
                                                    <select class="form-select select2" id="shala-filter" name="udise_code" required>
                                                         <option value=""  <?php echo !$isUpdate || empty($schoolData['udise_code']) ? 'selected' : ''; ?>>प्रथम तालुका निवडा</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया शाळेचे नाव निवडा.</div>
                                                </div>
                                            </div>
                                            
                                                        <!-- NEW: School Type Dropdown -->
                                                    <div class="col-md-6 col-lg-4">
                                                        <div class="form-group">
                                                            <label for="school_type">शालेय प्रकार<span class="text-danger"> * </span></label>
                                                            <select class="form-select select2" id="schoolChoice" name="schoolChoice" required>
                                                            <option value="" disabled selected>-- शाळेचा प्रकार निवडा --</option>

                                                                <!-- Static Options -->
                                                                <option value="प्राथमिक">प्राथमिक (Primary)</option>
                                                                <option value="उच्च प्राथमिक">उच्च प्राथमिक (Upper Primary)</option>
                                                                <option value="माध्यमिक">माध्यमिक (Secondary)</option>
                                                                <option value="उच्च माध्यमिक">उच्च माध्यमिक (Higher Secondary)</option>
                                                                <option value="एकात्मिक">एकात्मिक (Integrated - Primary/Secondary)</option>
                                                                <option value="आश्रमशाळा">आश्रमशाळा (Ashram Shala)</option>
                                                                <option value="विशेष शाळा">विशेष शाळा (Special School)</option>
                                                                <option value="कस्तुरबा गांधी बालिका विद्यालय">कस्तुरबा गांधी बालिका विद्यालय (KGBV)</option>
                                                                <option value="इतर">इतर (Other)</option>
                                                            </select>
                                                            <div class="invalid-feedback">कृपया शाळेचा प्रकार निवडा.</div>
                                                        </div>
                                                    </div>
                                            <!-- END NEW: School Type Dropdown -->

                                            <!-- Inspection Date Input Field -->
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label for="inspection_date">भेटीचा दिनांक<span class="text-danger"> * </span></label>
                                                    <?php $inspectionDateValue = $isUpdate && !empty($schoolData['inspection_date']) ? $schoolData['inspection_date'] : date('Y-m-d'); ?>
                                                    <input type="date" class="form-control" id="inspection_date" name="inspection_date" placeholder="dd-mm-yyyy" min="<?php echo date('Y-m-d'); ?>" required>
                                                    <div class="invalid-feedback">कृपया भेटीचा दिनांक निवडा.</div>
                                                </div>
                                            </div>
                                            <?php /*
                                            <!-- Shared Camera Feed Area -->
                                             <div class="col-md-12 mb-3">
                                                <small class="form-text text-muted d-block text-center">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>
                                                <div id="shared_camera_container">
                                                     <video id="camera_feed" playsinline></video>
                                                     <canvas id="photo_canvas"></canvas> <!-- Hidden canvas -->
                                                     <button type="button" class="btn btn-warning btn-sm" id="stop_shared_camera" style="display: none;"> <i class="fas fa-stop-circle"></i> कॅमेरा बंद करा</button>
                                                </div>
                                            </div>


                                            <!-- Multiple Live Camera Sections (2x2 Grid) -->
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <?php for ($i = 1; $i <= 4; $i++):
                                                        // Construct variable names for potential existing data
                                                        $existingImageVar = 'image_filename_' . $i;
                                                        $existingLatVar = 'latitude_' . $i;
                                                        $existingLonVar = 'longitude_' . $i;
                                                        $existingImagePath = isset($schoolData[$existingImageVar]) && !empty($schoolData[$existingImageVar]) ? "uploads/visit_images/" . htmlspecialchars($schoolData[$existingImageVar]) : null;
                                                    ?>
                                                    <div class="col-md-6 col-lg-6 mb-3">
                                                        <div class="camera_section" id="camera_section_<?php echo $i; ?>">
                                                        <label class="font-weight-bold d-block"> भेटीचा थेट फोटो <?php echo $i; ?> 
                                                                <span style="color: red;">*</span>
                                                        </label>
                                                                <?php if ($i == 1 && !$isUpdate) echo '<span class="text-danger"></span>'; // Require first photo for new entry ?>
                                                                <?php if ($isUpdate && !empty($schoolData[$existingImageVar])) echo '<small>(नवीन घेतल्यास जुना फोटो '.$i.' बदलेल)</small>'; ?>
                                                            </label>

                                                            <!-- NEW: Wrapper for controls and preview -->
                                                            <div class="controls-preview-wrapper">
                                                                <div class="camera-controls">
                                                                     <button type="button" class="btn btn-info btn-sm start_camera" data-index="<?php echo $i; ?>" id="start_camera_<?php echo $i; ?>"> <i class="fas fa-camera"></i> कॅमेरा <?php echo $i; ?> सुरू</button>
                                                                     <button type="button" class="btn btn-success btn-sm capture_photo" data-index="<?php echo $i; ?>" id="capture_photo_<?php echo $i; ?>" style="display: none;" disabled> <i class="fas fa-camera-retro"></i> फोटो <?php echo $i; ?> कॅप्चर</button>
                                                                     <!-- Stop button is shared -->
                                                                </div>
                                                                <!-- Moved Preview Image Here -->
                                                                <img class="photo_preview" id="photo_preview_<?php echo $i; ?>" src="#" alt="फोटो <?php echo $i; ?> प्रिव्ह्यू" />
                                                            </div>
                                                            <!-- END NEW Wrapper -->

                                                            <div class="location_status mt-2" id="location_status_<?php echo $i; ?>"></div>

                                                            <!-- Show existing image if updating and image exists -->
                                                             <?php if ($isUpdate && $existingImagePath): ?>
                                                                <div class="mt-2 existing-image-display">
                                                                    <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                                                                    <img src="<?php echo $existingImagePath; ?>" alt="Current Image <?php echo $i; ?>">
                                                                </div>
                                                             <?php endif; ?>

                                                            <!-- Hidden input to store Base64 Image Data -->
                                                            <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>">
                                                            <!-- Hidden Latitude and Longitude Fields -->
                                                            <input type="hidden" class="latitude" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($schoolData[$existingLatVar] ?? ''); // Pre-fill if updating and data exists ?>">
                                                            <input type="hidden" class="longitude" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($schoolData[$existingLonVar] ?? ''); // Pre-fill if updating and data exists ?>">
                                                            <div class="invalid-feedback photo-feedback" id="photo-feedback_<?php echo $i; ?>">कृपया फोटो <?php echo $i; ?> कॅप्चर करा.</div>
                                                            <div class="invalid-feedback location-feedback" id="location-feedback_<?php echo $i; ?>">फोटो <?php echo $i; ?> साठी लोकेशन आवश्यक आहे.</div>
                                                        </div>
                                                    </div>
                                                    <?php endfor; ?>
                                                </div><!-- /row -->
                                            </div> <!-- /col-md-12 -->
                                            */ ?>

                                            <!-- Submit/Update Buttons -->
                                            <div class="col-md-12 col-lg-12 btnsubmit text-center mt-3">
                                                <button class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);" id="submitBtn" name="<?php echo $isUpdate ? 'update' : 'submit'; ?>" type="submit">
                                                    <?php echo $isUpdate ? 'माहिती अपडेट करा' : 'माहिती सबमिट करा'; ?>
                                                </button>
                                                <a class="btn btn-danger" href="#" id="resetBtn">रिसेट</a> <!-- Changed href to # -->
                                            </div>
                                        </div>
                                    </form>
                                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                    <?php
session_start();
if (isset($_SESSION['message']) && isset($_SESSION['icon'])) {
?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      Swal.fire({
        title: "<?php echo $_SESSION['message']; ?>",
        icon: "<?php echo $_SESSION['icon']; ?>",
        confirmButtonText: "ठीक आहे"
      });
    });
  </script>
<?php
  unset($_SESSION['message']);
  unset($_SESSION['icon']);
}
?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('include/footer.php'); ?>
        </div>
    </div> <!-- End Wrapper -->

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <?php // include('include/scripts.php'); // If you have other scripts ?>
<!-- End of HTML content -->

<!-- Core JS Files -->
<?php include('include/scripts.php'); ?>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Now include custom scripts -->
<script>
// Custom JavaScript for camera/form
document.addEventListener('DOMContentLoaded', function() {
    // Add sidebar toggle handler
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('toggled');
        document.querySelector('.main-panel').classList.toggle('toggled');
    });
    
    // Rest of your camera code...
});
</script>
<!-- <script>
        $(document).ready(function() {
            // Initialize Select2 for Taluka dropdown
            $('#taluka').select2({
                placeholder: "तालुका निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#udise_code').select2({
                placeholder: "शाळेचे नाव निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#inspection_date').select2({
                placeholder: "भेटीचा दिनांक निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
             $('#inspection_date').select2({
                placeholder: "शालेय प्रकार निवडा",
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
    </script> -->




    <script>
        $(document).ready(function() {
        
            // --- Initialize Select2 ---
            function initSelect2(selector, placeholderText) {
                 $(selector).select2({
                     placeholder: placeholderText,
                     allowClear: false, // Keep false if required
                     width: '100%'
                 }).on('select2:open', () => {
                     // Optional: Focus search field on open
                     // setTimeout(() => { document.querySelector('.select2-search__field').focus(); }, 100);
                 });
             }
            initSelect2('.select2', 'निवडा');
            initSelect2('#taluka-filter', 'तालुका निवडा');
            initSelect2('#shala-filter', 'प्रथम तालुका निवडा');

             // --- Function to fetch schools ---
             function fetchSchools(selectedTaluka, selectedSchoolUdise = null) {
                 var schoolSelect = $("#shala-filter");
                 schoolSelect.empty().append('<option value="" selected disabled>लोड करत आहे...</option>').prop('disabled', true);
                 schoolSelect.select2({ placeholder: 'लोड करत आहे...', width: '100%' }); // Update placeholder

                 $.ajax({
                     url: "get_schools_data.php", type: "POST", data: { taluka: selectedTaluka }, dataType: "json",
                     success: function(response) {
                         schoolSelect.empty(); // Clear loading message
                         schoolSelect.append('<option value="" selected disabled>शाळेचे नाव निवडा</option>'); // Add default placeholder
                         if (response.status === 'success' && response.data && response.data.length > 0) {
                             response.data.forEach(function(row) {
                                 const isSelected = selectedSchoolUdise && row.udise_code == selectedSchoolUdise;
                                 // Use new Option(text, value, defaultSelected, selected)
                                 schoolSelect.append(new Option(row.school_name + ' (' + row.udise_code + ')', row.udise_code, false, isSelected));
                             });
                             schoolSelect.prop('disabled', false);
                         } else {
                             schoolSelect.append('<option value="" disabled>या तालुक्यात शाळा सापडल्या नाहीत</option>');
                             schoolSelect.prop('disabled', true);
                         }
                         // Re-initialize Select2 AFTER options are added
                         initSelect2('#shala-filter', 'शाळेचे नाव निवडा');
                         // Set the value if updating AFTER initializing
                         if (selectedSchoolUdise) {
                             schoolSelect.val(selectedSchoolUdise).trigger('change.select2'); // Ensure UI update
                         } else {
                             schoolSelect.val("").trigger('change.select2'); // Reset value if no pre-selection needed
                         }
                     },
                     error: function(xhr, status, error) {
                         console.error("Error fetching schools:", error);
                         schoolSelect.empty().append('<option value="" disabled selected>शाळा लोड करण्यात त्रुटी</option>').prop('disabled', true);
                         initSelect2('#shala-filter', 'शाळा लोड करण्यात त्रुटी'); // Re-init with error placeholder
                     }
                 });
             }

            // --- Event listener for Taluka change ---
            $("#taluka-filter").on("change", function() {
                var selectedTaluka = $(this).val();
                if (selectedTaluka) {
                     fetchSchools(selectedTaluka);
                } else {
                     // Reset school dropdown if taluka is unselected
                     var schoolSelect = $("#shala-filter");
                     schoolSelect.empty().append('<option value="" selected disabled>प्रथम तालुका निवडा</option>').prop('disabled', true);
                     initSelect2('#shala-filter', 'प्रथम तालुका निवडा');
                }
            });

            // --- Camera and Geolocation Logic ---
            const video = document.getElementById('camera_feed');
            const canvas = document.getElementById('photo_canvas');
            const sharedCameraContainer = document.getElementById('shared_camera_container');
            const stopSharedCameraButton = document.getElementById('stop_shared_camera');
            const submitButton = document.getElementById('submitBtn');
            const NUM_CAMERAS = 4;

            let currentStream = null;
            let activeCameraIndex = null; // 1, 2, 3, or 4
            // Track location captured status *per photo slot*
            let locationCaptured = {}; // Use object for sparse indexes {1: true, 3: true}
            // Store captured coords *per photo slot*
            let capturedCoords = {}; // {1: {lat: ..., lon: ...}, 3: {lat: ..., lon: ...}}


            // --- Geolocation Functions ---
            function showPosition(position, index) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                // Store coordinates associated with this specific index
                capturedCoords[index] = { lat: lat, lon: lon };

                // Update hidden fields for the *active* index
                $(`#latitude_${index}`).val(lat.toFixed(8));
                $(`#longitude_${index}`).val(lon.toFixed(8));

                const locationStatusDiv = document.getElementById(`location_status_${index}`);
                locationStatusDiv.innerHTML = `<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त: ${lat.toFixed(5)}, ${lon.toFixed(5)}</span>`;
                locationCaptured[index] = true; // Mark location as captured for this index

                // Enable the corresponding capture button
                const captureButton = document.getElementById(`capture_photo_${index}`);
                if (captureButton) captureButton.disabled = false;

                // Clear validation state
                $(`#latitude_${index}`).removeClass('is-invalid');
                $(`#longitude_${index}`).removeClass('is-invalid');
                $(`#location-feedback_${index}`).hide();
            }

            function showError(error, index) {
                 let message = "लोकेशन मिळवताना अज्ञात त्रुटी.";
                 switch(error.code) {
                    case error.PERMISSION_DENIED: message = "लोकेशन परवानगी नाकारली."; break;
                    case error.POSITION_UNAVAILABLE: message = "लोकेशन माहिती उपलब्ध नाही."; break;
                    case error.TIMEOUT: message = "लोकेशन मिळण्यास जास्त वेळ लागत आहे."; break;
                    case error.UNKNOWN_ERROR: message = "अज्ञात लोकेशन त्रुटी."; break;
                 }
                 const locationStatusDiv = document.getElementById(`location_status_${index}`);
                 locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी ${index}: ${message}</span>`;

                 // Clear coordinates and disable capture for this index
                 $(`#latitude_${index}`).val('');
                 $(`#longitude_${index}`).val('');
                 locationCaptured[index] = false; // Mark location as NOT captured
                 delete capturedCoords[index]; // Remove coords if fetch failed

                 const captureButton = document.getElementById(`capture_photo_${index}`);
                 if (captureButton) captureButton.disabled = true;

                 Swal.fire({ icon: 'error', title: 'लोकेशन त्रुटी', text: message + ' फोटो ' + index + ' कॅप्चर करण्यासाठी लोकेशन आवश्यक आहे.' });
            }

             function getGeoLocation(index) {
                 const locationStatusDiv = document.getElementById(`location_status_${index}`);
                 locationStatusDiv.innerHTML = `<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन ${index} मिळवत आहे...</span>`;

                 const captureButton = document.getElementById(`capture_photo_${index}`);
                 if (captureButton) captureButton.disabled = true; // Disable capture until location is fetched
                 locationCaptured[index] = false; // Reset status for this index before fetching
                 delete capturedCoords[index]; // Clear previous coords for this index

                 if (navigator.geolocation) {
                     navigator.geolocation.getCurrentPosition(
                         pos => showPosition(pos, index), // Pass index
                         err => showError(err, index),    // Pass index
                         { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 } // Increased timeout
                     );
                 } else {
                      locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`;
                      Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.' });
                      // Mark location as not captured if browser doesn't support it
                      locationCaptured[index] = false;
                 }
             }

            // --- Camera Control Functions ---
            function startCamera(index) {
                // If another camera was active, reset its buttons but keep stream running
                 if (activeCameraIndex !== null && activeCameraIndex !== index) {
                     resetCameraButtons(activeCameraIndex);
                 }

                activeCameraIndex = index; // Set the new active camera index

                 // Don't reset the capture state (preview/data) here unless starting camera explicitly clears previous shot for that slot.
                 // If you WANT to clear the previous photo for slot 'index' when 'start camera index' is clicked:
                 // resetCaptureState(index);

                 const locationStatusDiv = document.getElementById(`location_status_${index}`);
                 locationStatusDiv.innerHTML = ''; // Clear previous status message for this slot

                 // Check browser support
                 if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                     Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर कॅमेरा अॅक्सेसला सपोर्ट करत नाही.' });
                     return;
                 }

                 // Update button states for the *active* camera index
                 const startButton = document.getElementById(`start_camera_${index}`);
                 const captureButton = document.getElementById(`capture_photo_${index}`);
                 if (startButton) startButton.style.display = 'none';
                 if (captureButton) {
                     captureButton.style.display = 'inline-block';
                     captureButton.disabled = true; // Disable until location is acquired for THIS index
                 }
                 stopSharedCameraButton.style.display = 'inline-block'; // Show the shared stop button

                 // Start the stream only if it's not already running
                 if (!currentStream) {
                     // Display loading/info in the shared container maybe?
                     video.style.backgroundColor = '#ddd'; // Show a placeholder bg

                     navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false })
                         .then(stream => {
                             currentStream = stream;
                             video.srcObject = stream;
                             video.style.display = 'block'; // Show the video element
                             video.style.backgroundColor = 'transparent'; // Remove placeholder bg
                             sharedCameraContainer.style.display = 'block'; // Ensure container is visible
                             return video.play();
                         })
                         .then(() => {
                             // Once video is playing, get location for the *currently activated* index
                             getGeoLocation(index);
                         })
                         .catch(err => {
                             console.error("Camera Error:", err);
                             Swal.fire({ icon: 'error', title: 'कॅमेरा त्रुटी', text: 'कॅमेरा सुरू करण्यात अयशस्वी: ' + err.message });
                             stopCamera(); // Clean up if failed
                             resetCameraButtons(index); // Reset buttons for this index
                             activeCameraIndex = null;
                             video.style.backgroundColor = '#eee'; // Restore placeholder bg on error
                         });
                 } else {
                      // If stream already exists, ensure video feed is visible and get location for the new index
                      video.style.display = 'block'; // Ensure video is visible
                      sharedCameraContainer.style.display = 'block';
                      getGeoLocation(index); // Fetch location for the newly activated camera index
                 }
            }

             function stopCamera() {
                 if (currentStream) {
                      currentStream.getTracks().forEach(track => track.stop());
                      currentStream = null;
                 }
                 video.srcObject = null;
                 video.style.display = 'none'; // Hide video feed
                 video.style.backgroundColor = '#eee'; // Restore placeholder bg
                 // Keep shared container visible? Or hide? Hiding might be less confusing.
                 // sharedCameraContainer.style.display = 'none';
                 stopSharedCameraButton.style.display = 'none'; // Hide stop button

                 // Reset buttons for ALL cameras to their initial state ('Start Camera')
                 for (let i = 1; i <= NUM_CAMERAS; i++) {
                     resetCameraButtons(i);
                 }
                 activeCameraIndex = null; // No camera is active
             }

             function capturePhoto(index) {
                 // Ensure the camera stream is ready
                 if (!currentStream || video.readyState < video.HAVE_ENOUGH_DATA) {
                      Swal.fire({ icon: 'warning', title: 'त्रुटी', text: 'कॅमेरा तयार नाही. कृपया क्षणभर थांबा.' });
                      return;
                 }
                 // Check if location was successfully captured *for this specific index*
                 if (!locationCaptured[index]) {
                      Swal.fire({ icon: 'warning', title: 'लोकेशन आवश्यक', text: 'फोटो ' + index + ' कॅप्चर करण्यापूर्वी लोकेशन प्राप्त होणे आवश्यक आहे. कॅमेरा पुन्हा सुरू करण्याचा प्रयत्न करा.'});
                      // Optionally restart location fetch for this index: getGeoLocation(index);
                      return;
                 }
                 // Ensure the currently active camera matches the button pressed
                 if (activeCameraIndex !== index) {
                     Swal.fire({ icon: 'warning', title: 'चुकीचा कॅमेरा', text: 'फोटो ' + index + ' साठी कॅमेरा सक्रिय नाही. कृपया "कॅमेरा ' + index + ' सुरू करा" बटण दाबा.' });
                     return;
                 }

                 // Set canvas dimensions and draw image
                 canvas.width = video.videoWidth;
                 canvas.height = video.videoHeight;
                 const context = canvas.getContext('2d');
                 context.drawImage(video, 0, 0, canvas.width, canvas.height);
                 // Get image data (use JPEG for smaller size)
                 const dataUrl = canvas.toDataURL('image/jpeg', 0.85); // Quality 0.85

                 // Update the specific preview and hidden input for this index
                 const photoPreview = document.getElementById(`photo_preview_${index}`);
                 const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
                 const locationStatusDiv = document.getElementById(`location_status_${index}`);

                 photoPreview.src = dataUrl;
                 photoPreview.style.display = 'block'; // SHOW the preview
                 capturedImageDataInput.value = dataUrl; // Store Base64 data

                 // Update status message to confirm capture, keeping location info
                 let currentStatus = locationStatusDiv.innerHTML;
                 if (currentStatus.includes("लोकेशन") && !currentStatus.includes("फोटो कॅप्चर")) {
                      locationStatusDiv.innerHTML += ' <span class="text-primary"><i class="fas fa-check-circle"></i> फोटो कॅप्चर झाला.</span>';
                 } else if (!currentStatus.includes("लोकेशन")) {
                     // Fallback if location text somehow got cleared
                     locationStatusDiv.innerHTML = `<span class="text-primary"><i class="fas fa-check-circle"></i> फोटो ${index} कॅप्चर झाला.</span>`;
                 }


                 // Clear validation errors for this photo and its location fields
                 $(`#captured_image_data_${index}`).removeClass('is-invalid');
                 $(`#photo-feedback_${index}`).hide();
                 $(`#latitude_${index}`).removeClass('is-invalid'); // Also clear location errors on successful capture
                 $(`#longitude_${index}`).removeClass('is-invalid');
                 $(`#location-feedback_${index}`).hide();

                 // --- Behavior after capture: ---
                 // Option 1: Keep camera running for next shot (current behavior)
                 // Option 2: Stop camera after each shot (uncomment line below)
                 // stopCamera();
                 // Option 3: Deactivate buttons for this slot (user needs to click 'Start' again if they want to retake)
                 // const captureButton = document.getElementById(`capture_photo_${index}`);
                 // if(captureButton) captureButton.disabled = true;
                 // resetCameraButtons(index); // This would revert to 'Start Camera' button

             }

            function resetCameraButtons(index) {
                 // Resets buttons for a specific index to the 'Start Camera' state
                 const startButton = document.getElementById(`start_camera_${index}`);
                 const captureButton = document.getElementById(`capture_photo_${index}`);

                 if (startButton) startButton.style.display = 'inline-block';
                 if (captureButton) {
                     captureButton.style.display = 'none';
                     captureButton.disabled = true; // Ensure it's disabled when hidden
                 }
                 // The shared stop button visibility is handled in startCamera() and stopCamera()
            }

            function resetCaptureState(index) {
                 // Clears the preview, hidden data, and status for a specific index
                 const photoPreview = document.getElementById(`photo_preview_${index}`);
                 const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
                 const locationStatusDiv = document.getElementById(`location_status_${index}`);
                 const latitudeInput = document.getElementById(`latitude_${index}`);
                 const longitudeInput = document.getElementById(`longitude_${index}`);

                 photoPreview.style.display = 'none'; // Hide preview
                 photoPreview.src = '#'; // Clear src
                 capturedImageDataInput.value = ''; // Clear hidden image data
                 locationStatusDiv.innerHTML = ''; // Clear status message

                 // Reset location data for this slot *only if* not pre-filled during update mode
                 // Or always reset if the intention is a full clear for this slot
                 <?php if (!$isUpdate): // Only clear lat/lon on reset if it's a new entry ?>
                    latitudeInput.value = '';
                    longitudeInput.value = '';
                 <?php else: ?>
                     // In update mode, maybe revert to original values? Or just clear? Clearing is simpler.
                     // Reverting requires storing initial values. Let's just clear for now.
                     // latitudeInput.value = ''; // Uncomment to clear pre-filled coords too
                     // longitudeInput.value = '';
                 <?php endif; ?>


                 locationCaptured[index] = false; // Reset location capture status
                 delete capturedCoords[index]; // Remove stored coords

                 // Clear any validation error styles/messages for this slot
                 $(capturedImageDataInput).removeClass('is-invalid');
                 $(`#photo-feedback_${index}`).hide();
                 $(latitudeInput).removeClass('is-invalid');
                 $(longitudeInput).removeClass('is-invalid');
                 $(`#location-feedback_${index}`).hide();
                 $(`#camera_section_${index}`).css('border', '1px dashed #ccc'); // Reset border highlight
            }

            // --- Event Listeners for Camera Buttons (Loop) ---
            for (let i = 1; i <= NUM_CAMERAS; i++) {
                const startButton = document.getElementById(`start_camera_${i}`);
                const captureButton = document.getElementById(`capture_photo_${i}`);

                if (startButton) {
                    startButton.addEventListener('click', () => startCamera(i));
                }
                if (captureButton) {
                    captureButton.addEventListener('click', () => capturePhoto(i));
                }
            }
            // Listener for the shared stop button
            stopSharedCameraButton.addEventListener('click', stopCamera);


            // --- Form Reset Logic ---
             $('#resetBtn').on('click', function(e) {
                 e.preventDefault();
                 Swal.fire({
                    title: 'फॉर्म रिसेट करायचा आहे?',
                    text: "तुम्ही भरलेली सर्व माहिती आणि घेतलेले फोटो क्लियर होतील.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'होय, रिसेट करा!',
                    cancelButtonText: 'नाही'
                 }).then((result) => {
                    if (result.isConfirmed) {
                        stopCamera(); // Stop camera if running

                        // Reset state for all camera slots
                        for (let i = 1; i <= NUM_CAMERAS; i++) {
                             resetCaptureState(i);
                             // Explicitly clear lat/lon even if pre-filled in update mode on full reset
                             $(`#latitude_${i}`).val('');
                             $(`#longitude_${i}`).val('');
                        }
                        activeCameraIndex = null; // Reset active index
                        locationCaptured = {}; // Clear all location statuses
                        capturedCoords = {}; // Clear all captured coordinates

                        document.getElementById('myForm').reset(); // Reset standard form fields

                        // Reset Select2 dropdowns
                        $('#taluka-filter').val(null).trigger('change'); // Will trigger school reset via change handler
                        // Manually ensure school dropdown is reset correctly
                         var schoolSelect = $("#shala-filter");
                         schoolSelect.empty().append('<option value="" selected disabled>प्रथम तालुका निवडा</option>').prop('disabled', true);
                         initSelect2('#shala-filter', 'प्रथम तालुका निवडा');


                         // Clear all validation messages and styles
                         $('#myForm').find('.is-invalid').removeClass('is-invalid');
                         $('#myForm').find('.invalid-feedback').hide();
                         $('.select2-selection.is-invalid').removeClass('is-invalid'); // Select2 border
                         $('.camera_section').css('border', '1px dashed #ccc'); // Reset borders

                         // Set date back to today? Optional.
                         //$('#inspection_date').val('<?php echo date('Y-m-d'); ?>');

                         // Reload initial data if in update mode? Or just clear? Clearing is typical for reset.
                         // If you want to reload initial update data, you'd need JS vars holding initial $schoolData

                         Swal.fire('रिसेट झाले!', 'फॉर्म रिकामा झाला आहे.', 'success');
                    }
                 });
             });

            // --- Form Submission Validation and Fetch ---
            document.getElementById('myForm').addEventListener('submit', function(e) {
                 e.preventDefault();
                 let isValid = true;
                 const form = this;
                 const isNewEntry = ! <?php echo json_encode($isUpdate); ?>;
                 let firstPhotoTaken = false;
                 let photosTakenCount = 0;
                 let photoTakenWithoutLocation = false;
                 let photoIndexWithoutLocation = -1;

                 // --- Clear previous errors ---
                 form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                 form.querySelectorAll('.invalid-feedback').forEach(el => el.style.display = 'none');
                 $('.select2-selection.is-invalid').removeClass('is-invalid'); // Target Select2 wrapper
                 $('.camera_section').css('border', '1px dashed #ccc'); // Reset border highlights


                 // --- Basic Required Field Validation (excluding photo/location for now) ---
                 form.querySelectorAll('input[required], select[required]').forEach(field => {
                     let fieldValid = true;
                     if (!field.value || (field.tagName === 'SELECT' && field.value === "")) {
                         fieldValid = false;
                     }

                     if (!fieldValid) {
                        isValid = false;
                        field.classList.add('is-invalid');
                        // For Select2, add class to the container's selection element
                        if ($(field).hasClass('select2')) {
                             $(field).next('.select2-container').find('.select2-selection').addClass('is-invalid');
                        }
                        // Show feedback message associated with the field
                        let feedback = field.parentNode.querySelector('.invalid-feedback');
                        if (feedback) { feedback.style.display = 'block'; }
                     }
                 });

                 // --- Photo and Location Validation ---
                 for (let i = 1; i <= NUM_CAMERAS; i++) {
                    const imageDataInput = $(`#captured_image_data_${i}`);
                    const imageData = imageDataInput.val();
                    const latInput = $(`#latitude_${i}`);
                    const lonInput = $(`#longitude_${i}`);
                    const lat = latInput.val();
                    const lon = lonInput.val();

                    // Check if a photo has been captured in this slot
                    if (imageData.startsWith('data:image')) {
                        photosTakenCount++;
                        if (i === 1) firstPhotoTaken = true; // Track if the first photo is present

                        // If photo is taken, location MUST be present
                        if (!lat || !lon) {
                            isValid = false;
                            photoTakenWithoutLocation = true; // Flag the error type
                            if(photoIndexWithoutLocation === -1) photoIndexWithoutLocation = i; // Record first index with missing location

                            latInput.addClass('is-invalid'); // Mark fields as invalid
                            lonInput.addClass('is-invalid');
                            $(`#location-feedback_${i}`).show(); // Show location specific error message
                            $(`#camera_section_${i}`).css('border', '2px solid red'); // Highlight section
                        }
                    } else {
                        // Optional: If photo is NOT taken, ensure lat/lon are also clear? Or ignore them? Ignoring is fine.
                    }
                 }

                 // For NEW entries, the first photo is absolutely mandatory
                 if (isNewEntry && !firstPhotoTaken) {
                     isValid = false;
                     // Mark something visible as invalid - maybe the section or the hidden input's feedback
                     $(`#captured_image_data_1`).addClass('is-invalid'); // Technically hidden, but links to feedback
                     $(`#photo-feedback_1`).text('नवीन नोंदीसाठी किमान पहिला फोटो आवश्यक आहे.').show();
                     $(`#camera_section_1`).css('border', '2px solid red'); // Highlight section
                 }


                 // --- Stop submission if invalid ---
                 if (!isValid) {
                     let errorMsg = 'कृपया फॉर्ममधील त्रुटी तपासा.';
                     if(photoTakenWithoutLocation) {
                         errorMsg = `फोटो ${photoIndexWithoutLocation} घेतला आहे पण त्याचे लोकेशन उपलब्ध नाही. कृपया कॅमेरा पुन्हा सुरू करून लोकेशन मिळवा.`;
                     } else if (isNewEntry && !firstPhotoTaken) {
                         errorMsg = 'नवीन भेटीची नोंद करताना किमान पहिला फोटो घेणे आवश्यक आहे.';
                     }
                     Swal.fire({ icon: 'error', title: 'फॉर्म अपूर्ण आहे', text: errorMsg });
                     // Scroll to the first error
                     const firstError = form.querySelector('.is-invalid, .select2-selection.is-invalid');
                      if(firstError) {
                         // Find the closest parent row or section to scroll to
                         const errorSection = $(firstError).closest('.form-group, .camera_section, .col-md-6');
                         if(errorSection.length > 0) {
                             errorSection[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                         } else {
                             firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                         }
                     }
                     return;
                 }

                 // --- Submit Data using Fetch ---
                 const originalButtonText = submitButton.innerHTML;
                 submitButton.innerHTML = 'सबमिट करत आहे... <span class="spinner-border spinner-border-sm"></span>';
                 submitButton.disabled = true;

                 // Create FormData
                 const formData = new FormData(form);

                 // Optional: Log FormData contents for debugging
                 // for (var pair of formData.entries()) { console.log(pair[0]+ ': ' + pair[1].substring(0, 30) + '...'); } // Log truncated data for images

                 fetch(form.action, {
                     method: 'POST',
                     body: formData // Send FormData directly
                 })
                 .then(response => {
                     // Check if response is JSON, otherwise handle as text/error
                     const contentType = response.headers.get("content-type");
                     if (contentType && contentType.indexOf("application/json") !== -1) {
                         return response.json();
                     } else {
                         return response.text().then(text => { throw new Error("Server response was not JSON: " + text); });
                     }
                 })
                 .then(data => {
                     submitButton.innerHTML = originalButtonText;
                     submitButton.disabled = false;

                     if (data.status === 'success') {
                         Swal.fire({
                             icon: 'success',
                             title: 'यशस्वी',
                             text: data.message, // Use message from server
                             timer: 2500, // Auto-close after 2.5 seconds
                             showConfirmButton: false,
                             allowOutsideClick: false // Prevent closing by clicking outside
                         }).then(() => {
                             // Redirect or reset form after success
                             window.location.href = 'schoolMeetView.php'; // Redirect to view page
                         });
                         // Disable form fields after successful submission starts redirect timer
                         $(form).find('input, select, button').prop('disabled', true);
                     } else {
                         Swal.fire({
                             icon: 'error',
                             title: 'त्रुटी',
                             text: data.message || 'माहिती सबमिट करताना त्रुटी आली.'
                         });
                     }
                 })
                 .catch(error => {
                     console.error('Fetch Error:', error);
                     submitButton.innerHTML = originalButtonText;
                     submitButton.disabled = false;
                     Swal.fire({
                         icon: 'error',
                         title: 'कनेक्शन त्रुटी',
                         text: 'सर्व्हरशी संपर्क साधण्यात अयशस्वी. कृपया तुमचे इंटरनेट कनेक्शन तपासा किंवा नंतर प्रयत्न करा. (' + error.message + ')'
                     });
                 });
            });

            // --- Initial population for update scenario ---
            <?php if ($isUpdate && !empty($schoolData['taluka'])): ?>
                 const initialTaluka = '<?php echo addslashes($schoolData['taluka']); // Use addslashes for JS string ?>';
                 const initialUdise = '<?php echo addslashes($schoolData['udise_code']); // Use addslashes for JS string ?>';
                 // Set taluka value first (ensure Select2 handles it)
                 $('#taluka-filter').val(initialTaluka).trigger('change.select2');
                 // Then trigger fetchSchools with both values *after* taluka change might have started fetch
                 // The fetchSchools function needs to handle the case where initialUdise is provided
                 fetchSchools(initialTaluka, initialUdise);

                 // Pre-fill location status if coords exist for update
                 <?php for ($i = 1; $i <= 4; $i++):
                      $latVar = 'latitude_' . $i;
                      $lonVar = 'longitude_' . $i;
                      if (!empty($schoolData[$latVar]) && !empty($schoolData[$lonVar])):
                         $latVal = htmlspecialchars($schoolData[$latVar]);
                         $lonVal = htmlspecialchars($schoolData[$lonVar]);
                 ?>
                     // Simulate location captured state for pre-filled data
                     locationCaptured[<?php echo $i; ?>] = true;
                     capturedCoords[<?php echo $i; ?>] = { lat: <?php echo $latVal; ?>, lon: <?php echo $lonVal; ?> };
                     const locationStatusDiv<?php echo $i; ?> = document.getElementById('location_status_<?php echo $i; ?>');
                     locationStatusDiv<?php echo $i; ?>.innerHTML = `<span class="text-info"><i class="fas fa-map-marker-alt"></i> पूर्वीचे लोकेशन ${<?php echo $i; ?>}: <?php echo number_format((float)$latVal, 5); ?>, <?php echo number_format((float)$lonVal, 5); ?></span>`;
                     // Note: Capture button will still be disabled until 'Start Camera' is clicked for that slot.
                     // This prevents accidental captures before camera is ready, even if old coords exist.
                 <?php
                      endif;
                  endfor;
                 ?>


            <?php else: ?>
                 // Ensure school dropdown is disabled initially if not updating
                 $('#shala-filter').prop('disabled', true);
                 initSelect2('#shala-filter', 'प्रथम तालुका निवडा'); // Ensure placeholder
            <?php endif; ?>

        }); // End document ready
    </script>
   

</body>
</html>
<?php
// Close connection if it was opened
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>