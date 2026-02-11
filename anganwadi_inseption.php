<?php
if (session_status() == PHP_SESSION_NONE){
    session_start();
}
include("include/title.php");
include('include/conn.php');


if(empty($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
// --- Data Fetching Logic ---
$anganwadiData = [];
$isUpdate = false; // Flag to indicate if we are updating
$id = null; // Initialize id

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id']; // Cast to integer
    $isUpdate = true;
    // Using original query method as requested
    $query = "SELECT * FROM anganwadi_inspection WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $anganwadiData = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['message'] = "Data not found for ID: $id";
        $_SESSION['icon'] = "error";
        header("Location: anganwadi_report.php");
        exit;
    }
} else {
    // Redirect if ID is missing or invalid
    if (isset($_GET['id'])) {
         $_SESSION['message'] = "Invalid ID provided.";
         $_SESSION['icon'] = "error";
    } else {
         $_SESSION['message'] = "No ID provided for editing.";
         $_SESSION['icon'] = "error";
    }
    header("Location: anganwadi_report.php");
    exit;
}

// --- Image Saving Function ---
function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (empty($base64Data) || strpos($base64Data, 'base64') === false) return false;
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
             error_log("Failed to create upload directory: " . $uploadDir);
             return false;
        }
    }
    // Extract image type and base64 data
    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) {
        error_log("Invalid base64 image data format.");
        return false;
    }
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'jpeg'; // Default to jpeg
    $image_type = strtolower($image_type);
    if (!in_array($image_type, ['jpeg', 'jpg', 'png', 'gif'])) {
        $image_type = 'jpeg';
    }
    $extension = ($image_type == 'jpeg') ? 'jpg' : $image_type;
    $image_base64 = base64_decode($image_parts[1], true);
    if ($image_base64 === false) {
        error_log("Failed to decode base64 image data.");
        return false;
    }
    $fileName = uniqid() . '.' . $extension;
    $filePath = $uploadDir . $fileName;
    if (file_put_contents($filePath, $image_base64) === false) {
         error_log("Failed to save image file: " . $filePath);
         return false;
    }
    return $fileName;
}

// --- Fetch Related Anganwadi Info ---
$anganwadiName = '';
$villageName = '';
$workerName = '';
if (isset($anganwadiData['angwandi_number'])) {
    $anganwadi_number = mysqli_real_escape_string($conn, $anganwadiData['angwandi_number']);
    $anganwadiQuery = "SELECT anganwadi_name, village, sevika_name FROM anganwadi WHERE anganwadi_number = '$anganwadi_number'";
    $anganwadiResult = mysqli_query($conn, $anganwadiQuery);

    if ($anganwadiResult && mysqli_num_rows($anganwadiResult) > 0) {
        $row = mysqli_fetch_assoc($anganwadiResult);
        $anganwadiName = $row['anganwadi_name'];
        $villageName = $row['village'];
        $workerName = $row['sevika_name'];
    } else {
        error_log("Anganwadi details not found for anganwadi_number: " . $anganwadi_number);
    }
} else {
    error_log("Key 'angwandi_number' not found in fetched anganwadiData for ID: " . $id);
}

// --- Handle Form Submission (Update) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_id']) && is_numeric($_POST['update_id']) && $_POST['update_id'] == $id) {
    
    $update_id = (int)$_POST['update_id'];
    $helper_name = mysqli_real_escape_string($conn, $_POST['helper_name']);
    $worker_helper_present = mysqli_real_escape_string($conn, $_POST['attendance']);
    $center_surroundings_clean = mysqli_real_escape_string($conn, $_POST['cleanliness']);
    $building_type = mysqli_real_escape_string($conn, $_POST['building_type']);
    $toilet_available = mysqli_real_escape_string($conn, $_POST['toilet_available']);
    $toilet_usage = mysqli_real_escape_string($conn, $_POST['toilet_used']);
    $electricity_supply = mysqli_real_escape_string($conn, $_POST['electricity']);
    $drinking_water_supply = mysqli_real_escape_string($conn, $_POST['drinking_water']);
    $total_enrollment = mysqli_real_escape_string($conn, $_POST['total_enrollment']);
    $children_present = mysqli_real_escape_string($conn, $_POST['present_children']);
    $children_weight_measured = mysqli_real_escape_string($conn, $_POST['weighed_children']);
    $normal_weight_children = mysqli_real_escape_string($conn, $_POST['normal_children']);
    $suw_muw_children = mysqli_real_escape_string($conn, $_POST['suw_muw_children']);
    $sam_children = mysqli_real_escape_string($conn, $_POST['sam_children']);
    $mam_children = mysqli_real_escape_string($conn, $_POST['mam_children']);
    $expbreakfast_meal = mysqli_real_escape_string($conn, $_POST['expdiet']);
    $breakfast_meal = mysqli_real_escape_string($conn, $_POST['diet']);
    $taste_quality = mysqli_real_escape_string($conn, $_POST['diet_quality']);
    $anganwadi_feedback_suggestions = mysqli_real_escape_string($conn, $_POST['feedback']);
    $shera = mysqli_real_escape_string($conn, $_POST['shera']);

    // Casting numeric values
    $total_enrollment_int = (int)$total_enrollment;
    $children_present_int = (int)$children_present;
    $children_weight_measured_int = (int)$children_weight_measured;
    $normal_weight_children_int = (int)$normal_weight_children;
    $suw_muw_children_int = (int)$suw_muw_children;
    $sam_children_int = (int)$sam_children;
    $mam_children_int = (int)$mam_children;

    $imageFilenames = [];
    $latitudes = [];
    $longitudes = [];
    $uploadError = false;
    $uploadDir = 'uploads/visit_images/';

    for ($i = 1; $i <= 2; $i++) {
        $imgKey = "captured_image_data_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";
        $existingImageVar = 'image_filename_' . $i;
        $existingLatVar = 'latitude_' . $i;
        $existingLonVar = 'longitude_' . $i;

        $lat_post = isset($_POST[$latKey]) ? filter_var($_POST[$latKey], FILTER_VALIDATE_FLOAT) : null;
        $lon_post = isset($_POST[$lonKey]) ? filter_var($_POST[$lonKey], FILTER_VALIDATE_FLOAT) : null;

        $latitudes[$i] = ($lat_post !== false && $lat_post !== null) ? $lat_post : ($anganwadiData[$existingLatVar] ?? null);
        $longitudes[$i] = ($lon_post !== false && $lon_post !== null) ? $lon_post : ($anganwadiData[$existingLonVar] ?? null);

        if (!empty($_POST[$imgKey]) && strpos($_POST[$imgKey], 'base64') !== false) {
            $savedFilename = saveBase64Image($_POST[$imgKey], $uploadDir);
            if ($savedFilename) {
                $imageFilenames[$i] = $uploadDir . $savedFilename;
                // Delete old image only if new one is saved
                if (!empty($anganwadiData[$existingImageVar])) {
                    $oldImagePath = $uploadDir . $anganwadiData[$existingImageVar];
                    if (file_exists($oldImagePath)) {
                         if (@unlink($oldImagePath)) {
                              error_log("Deleted old image: " . $oldImagePath);
                         } else {
                              error_log("Failed to delete old image: " . $oldImagePath);
                         }
                    }
                }
            } else {
                $uploadError = true;
                $_SESSION['message'] = "नवीन फोटो $i जतन करण्यात अयशस्वी. कृपया पुन्हा प्रयत्न करा.";
                $_SESSION['icon'] = "error";
                $imageFilenames[$i] = $anganwadiData[$existingImageVar] ?? null;
                $latitudes[$i] = $anganwadiData[$existingLatVar] ?? null;
                $longitudes[$i] = $anganwadiData[$existingLonVar] ?? null;
                error_log("Image upload failed for index $i, ID $update_id.");
                break;
            }
        } else {
             // No new image submitted, keep existing filename
             $imageFilenames[$i] = $anganwadiData[$existingImageVar] ?? null;
        }
        // Ensure proper NULL assignment
        if ($latitudes[$i] === '' || $latitudes[$i] === false) $latitudes[$i] = null;
        if ($longitudes[$i] === '' || $longitudes[$i] === false) $longitudes[$i] = null;
        if ($imageFilenames[$i] === '') $imageFilenames[$i] = null;
    }

    if (!$uploadError) {
       // Build the query
echo $update_query = "
UPDATE anganwadi_inspection SET
    anganwadi_helper_name = '$helper_name',
    worker_helper_present = '$worker_helper_present',
    center_surroundings_clean = '$center_surroundings_clean',
    building_type = '$building_type',
    toilet_available = '$toilet_available',
    toilet_usage = '$toilet_usage',
    electricity_supply = '$electricity_supply',
    drinking_water_supply = '$drinking_water_supply',
    total_enrollment = $total_enrollment_int,
    children_present = $children_present_int,
    children_weight_measured = $children_weight_measured_int,
    normal_weight_children = $normal_weight_children_int,
    suw_muw_children = $suw_muw_children_int,
    sam_children = $sam_children_int,
    mam_children = $mam_children_int,
    expbreakfast_meal = '$expbreakfast_meal',
    breakfast_meal = '$breakfast_meal',
    taste_quality = '$taste_quality',
    anganwadi_feedback_suggestions = '$anganwadi_feedback_suggestions',
    shera = '$shera',
    image_filename_1 = '{$imageFilenames[1]}',
    latitude_1 = '{$latitudes[1]}',
    longitude_1 = '{$longitudes[1]}',
    image_filename_2 = '{$imageFilenames[2]}',
    latitude_2 = '{$latitudes[2]}',
    longitude_2 = '{$longitudes[2]}',
    image_filename_3 = '{$imageFilenames[3]}',
    latitude_3 = '{$latitudes[3]}',
    longitude_3 = '{$longitudes[3]}',
    image_filename_4 = '{$imageFilenames[4]}',
    latitude_4 = '{$latitudes[4]}',
    longitude_4 = '{$longitudes[4]}',
    status = 'Completed'
WHERE id = $update_id
";

// Run Query
if (mysqli_query($conn, $update_query)) {
    $_SESSION['message'] = "अंगणवाडीची माहिती यशस्वीरित्या अपडेट करण्यात आली.";
    $_SESSION['icon'] = "success";
    header("Location: anganwadi_report.php");
    exit;
} else {
    error_log("Update failed: " . mysqli_error($conn));
    $_SESSION['message'] = "अपडेट करताना त्रुटी आली!";
    $_SESSION['icon'] = "error";
    header("Location: anganwadi_report.php");
    exit;
}
    } else {
        $_SESSION['message'] = "छायाचित्र अपलोड करताना त्रुटी आली.";
        $_SESSION['icon'] = "error";
        header("Location: anganwadi_report.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>अंगणवाडी तपासणी अहवाल संपादन</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    
    <style>
        /* --- Basic Styles --- */
        .alert-secondary { display: none !important; }
        .form-row { display: flex; gap: 20px; margin-bottom: 15px; align-items: flex-start; flex-wrap: wrap; }
        .form-row>div { flex: 1; min-width: 250px; }
        .form-row label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; }
        .radio-group { display: flex; flex-wrap: wrap; gap: 10px 15px; }
        .radio-group label { margin-bottom: 0px; white-space: nowrap; display: flex; align-items: center; font-weight: normal; }
        .radio-group input[type="radio"] { margin-right: 5px; }
        textarea.form-control { min-height: 80px; }
        .card-title { font-size: 1.3rem; font-weight: bold; }
        .card-action { text-align: center; margin-top: 20px; }
        .text-danger { color: #dc3545 !important; }
        .error-message { color: red; font-size: 0.9em; display: none; margin-top: 4px; }
        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback { display: none; width: 100%; margin-top: 0.25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback, .is-invalid + .select2-container + .invalid-feedback { display: block; }
        .is-invalid + .select2-container .select2-selection { border-color: #dc3545 !important; }
        small.form-text { display: block; margin-bottom: 5px; font-size: 0.85em; }

        /* --- Camera Section Styles --- */
        .camera_section { border: 1px dashed #ccc; padding: 15px; margin-bottom: 20px; background-color: #f8f9fa; border-radius: 0.25rem; position: relative; }
        .camera_feed { width: 100%; max-width: 400px; height: auto; display: none; margin: 0 auto 10px auto; border: 1px solid #ccc; background-color: #eee; border-radius: 4px; transform: scaleX(1); /* Default */ }
        .camera_feed.mirrored { transform: scaleX(-1); /* Mirror effect for front camera */ }
        .photo_canvas { display: none; }
        .controls-preview-wrapper { display: flex; flex-direction: column; align-items: center; gap: 10px; margin-top: 10px; }
        .camera-controls { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; }
        .camera-controls .btn { margin: 0; }
        .photo_preview { max-width: 160px; max-height: 120px; border: 2px solid #007bff; padding: 3px; display: none; object-fit: contain; background-color: #eee; border-radius: 4px; margin-top: 5px; }
        .location_status { font-size: 0.9em; margin-top: 10px; min-height: 20px; text-align: center; width: 100%; }
        .existing-image-display { margin-top: 15px; text-align: center; }
        .existing-image-display img { max-width: 120px; max-height: 100px; border: 1px solid #ddd; padding: 2px; background-color: #fff; border-radius: 4px; display: inline-block; margin-top: 5px; }
        .existing-image-display small { font-weight: bold; }
        .fa, .fas { font-family: 'Font Awesome 5 Solid'; font-weight: 900; }
        .spinner-border-sm { width: 0.8rem; height: 0.8rem; }

        /* Responsive */
        @media (max-width: 768px) {
          @media (max-width: 768px) {
    .form-row { flex-direction: column; gap: 15px; }
    .form-row > div { width: 100%; min-width: unset; }
    .radio-group { flex-direction: column; align-items: flex-start; }
    .camera_feed { max-width: 100%; }
    .photo_preview { max-width: 140px; max-height: 105px; }
    .existing-image-display img { max-width: 100px; max-height: 80px; }
    .dt {
        flex-direction: column; /* Stack items vertically */
        align-items: flex-start; /* Align to the left on mobile */
    }
}
.dt {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-content: flex-end;
    flex-wrap: wrap; /* This allows wrapping on smaller screens */
    gap: 10px; /* Optional: adds space between elements */
    font-size: medium;
    font-weight: 500;
    color: #080868;
}

.dat {
    white-space: nowrap; /* Prevents line break within the date text */
}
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

                                 <div class="back-button-container pt-3" style="padding-left: 20px;">
                                    <a href="<?php echo 'anganwadi_report.php'; ?>"
                                        class="btn btn-outline-primary d-flex align-items-center"
                                        style="max-width: 100px;">
                                        <i class="fas fa-arrow-left me-2"></i> मागे जा
                                    </a>

                                   <div class="d-flex justify-content-center">
    <div class="card-title heading-dot text-center w-100">
        अंगणवाडी तपासणी अहवाल संपादन
    </div>
</div>

                          <!-- Header title style -->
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
                                        0% {
                                            transform: translateX(-50%) translateX(-60px);
                                        }

                                        50% {
                                            transform: translateX(-50%) translateX(60px);
                                        }

                                        100% {
                                            transform: translateX(-50%) translateX(-60px);
                                        }
                                    }
                                </style>
                           
                                       <hr> 
                                    <div class="row">
    <div class="col-md-4">
       <b> <span>भेटीचा दिनांक : <?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?></span></b>
    </div>
    <div class="col-md-4"></div>
    <div class="col-md-4 text-end">
        <b><span>अपेक्षित भेटीचा दिनांक: <?php echo isset($anganwadiData['inspection_date']) ? htmlspecialchars(date('d-m-Y', strtotime($anganwadiData['inspection_date']))) : 'N/A'; ?></span></b>
    </div>
</div>

<hr>
                                <div class="card-body">
                                    <?php
                                        // Display session messages (Original logic)
                                        // if (isset($_SESSION['message'])) {
                                            // $icon = $_SESSION['icon'] ?? 'info';
                                            // echo "<script>
                                                // Swal.fire({
                                                    // icon: '{$icon}',
                                                    // title: `" . addslashes($_SESSION['message']) . "`, // Use addslashes for safety
                                                    // showConfirmButton: true,
                                                    // timer: 3500 // Auto close timer
                                                // });
                                            // </script>";
                                            // unset($_SESSION['message'], $_SESSION['icon']);
                                        // }
                                    ?>
                                   
                                    <form id="anganwadiUpdateForm" method="POST" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($id); ?>">

                                        
                                        <fieldset class="mb-3" disabled>
                                            <legend class="text-primary" style="font-size: 1rem;">मूलभूत माहिती</legend>
                                            <div class="form-row">
                                                <div>
                                                    <label>अंगणवाडी नाव:</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($anganwadiName); ?>">
                                                </div>
                                                <div>
                                                    <label>तालुका:</label>
                                                    <input type="text" class="form-control" value="<?php echo isset($anganwadiData['taluka']) ? htmlspecialchars($anganwadiData['taluka']) : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="form-row">
                                            <div>
                                                    <label>अंगणवाडी क्रमांक:</label>
                                                    <input type="text" class="form-control" value="<?php echo isset($anganwadiData['angwandi_number']) ? htmlspecialchars($anganwadiData['angwandi_number']) : ''; ?>">
                                                </div>
                                                <div>
                                                    <label>गावाचे नाव:</label>
                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($villageName); ?>">
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <!--<div>-->
                                                <!--    <label>अंगणवाडी सेविकेचे नाव:</label>-->
                                                <!--    <input type="text" class="form-control" value="<?php echo htmlspecialchars($workerName); ?>">-->
                                                <!--</div>-->
                                            </div>
                                        </fieldset>
                                         
                                         <input type="hidden" name="anganwadi_number" value="<?php echo isset($anganwadiData['anganwadi_number']) ? htmlspecialchars($anganwadiData['anganwadi_number']) : ''; ?>">
                                         <input type="hidden" name="worker_name" value="<?php echo htmlspecialchars($workerName); ?>">

                                        <hr> 

                                        <legend class="text-primary" style="font-size: 1rem;">तपासणी तपशील</legend>
                                        <div class="form-row">
                                            <div>
                                                <label for="helper_name">अंगणवाडी मदतनीस नाव: <span class="text-danger">*</span></label>
                                                <input type="text" id="helper_name" name="helper_name" class="form-control" required placeholder="मदतनीस नाव" value="<?php echo isset($anganwadiData['anganwadi_helper_name']) ? htmlspecialchars($anganwadiData['anganwadi_helper_name']) : ''; ?>">
                                                <div class="invalid-feedback">कृपया मदतनीस नाव प्रविष्ट करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>भेटीच्या वेळी सेविका/मदतनीस उपस्थित होत्या का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="attendance" value="yes" required <?php echo (isset($anganwadiData['worker_helper_present']) && $anganwadiData['worker_helper_present'] == 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="attendance" value="no" required <?php echo (isset($anganwadiData['worker_helper_present']) && $anganwadiData['worker_helper_present'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                            <div class="form-group">
                                                <label>भेटीच्या वेळी अंगणवाडी आणि परिसर स्वच्छ होता का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="cleanliness" value="yes" required <?php echo (isset($anganwadiData['center_surroundings_clean']) && $anganwadiData['center_surroundings_clean'] == 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="cleanliness" value="no" required <?php echo (isset($anganwadiData['center_surroundings_clean']) && $anganwadiData['center_surroundings_clean'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div>
                                                <label for="building_type">अंगणवाडी इमारत प्रकार: <span class="text-danger">*</span></label>
                                                <select id="building_type" name="building_type" class="form-control" style="width: 100%;" required>
                                                    <option value="" disabled <?php echo empty($anganwadiData['building_type']) ? 'selected' : ''; ?>>-- निवडा --</option>
                                                    <option value="own" <?php echo (isset($anganwadiData['building_type']) && $anganwadiData['building_type'] == 'own') ? 'selected' : ''; ?>>स्वतःची</option>
                                                    <option value="rented" <?php echo (isset($anganwadiData['building_type']) && $anganwadiData['building_type'] == 'rented') ? 'selected' : ''; ?>>भाड्याची</option>
                                                    <option value="other" <?php echo (isset($anganwadiData['building_type']) && $anganwadiData['building_type'] == 'other') ? 'selected' : ''; ?>>इतर</option>
                                                </select>
                                                <div class="invalid-feedback">कृपया इमारत प्रकार निवडा.</div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                             <div class="form-group">
                                                <label>शौचालय आहे का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="toilet_available" value="yes" required <?php echo (isset($anganwadiData['toilet_available']) && $anganwadiData['toilet_available'] == 'yes') ? 'checked' : ''; ?>> आहे</label>
                                                    <label><input type="radio" name="toilet_available" value="no" required <?php echo (isset($anganwadiData['toilet_available']) && $anganwadiData['toilet_available'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                            <div class="form-group">
                                                <label>शौचालय वापरला जातो का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="toilet_used" value="yes" required <?php echo (isset($anganwadiData['toilet_usage']) && $anganwadiData['toilet_usage'] == 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="toilet_used" value="no" required <?php echo (isset($anganwadiData['toilet_usage']) && $anganwadiData['toilet_usage'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>वीजपुरवठा आहे का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="electricity" value="yes" required <?php echo (isset($anganwadiData['electricity_supply']) && $anganwadiData['electricity_supply'] == 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="electricity" value="no" required <?php echo (isset($anganwadiData['electricity_supply']) && $anganwadiData['electricity_supply'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                            <div class="form-group">
                                                <label>पिण्याच्या पाण्याची सोय आहे का? <span class="text-danger">*</span></label>
                                                <div class="radio-group">
                                                    <label><input type="radio" name="drinking_water" value="yes" required <?php echo (isset($anganwadiData['drinking_water_supply']) && $anganwadiData['drinking_water_supply'] == 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="drinking_water" value="no"  required <?php echo (isset($anganwadiData['drinking_water_supply']) && $anganwadiData['drinking_water_supply'] == 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                            </div>
                                        </div>

                                        
                                        <div class="form-row">
                                            <div>
                                                <label for="total_enrollment">एकूण पटसंख्या: <span class="text-danger">*</span></label>
                                                <input type="number" id="total_enrollment" name="total_enrollment" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['total_enrollment']) ? htmlspecialchars($anganwadiData['total_enrollment']) : ''; ?>">
                                                <div class="error-message" id="enrollment-error"></div>
                                                <div class="invalid-feedback">कृपया एकूण पटसंख्या प्रविष्ट करा.</div>
                                            </div>
                                            <div>
                                                <label for="present_children">उपस्थित बालक संख्या: <span class="text-danger">*</span></label>
                                                <input type="number" id="present_children" name="present_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['children_present']) ? htmlspecialchars($anganwadiData['children_present']) : ''; ?>">
                                                <div class="error-message" id="present-error"></div>
                                                <div class="invalid-feedback">कृपया उपस्थित बालक संख्या प्रविष्ट करा.</div>
                                            </div>
                                            <div>
                                                <label for="weighed_children">वजन घेतलेल्या बालकांची संख्या: <span class="text-danger">*</span></label>
                                                <input type="number" id="weighed_children" name="weighed_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['children_weight_measured']) ? htmlspecialchars($anganwadiData['children_weight_measured']) : ''; ?>">
                                                <div class="error-message" id="weighed-error"></div>
                                                <div class="invalid-feedback">कृपया वजन घेतलेल्या बालकांची संख्या प्रविष्ट करा.</div>
                                            </div>
                                        </div>

                                        
                                        <div class="form-row">
                                            <div>
                                                <label for="normal_children">सर्वसाधारण: <span class="text-danger">*</span></label>
                                                <input type="number" id="normal_children" name="normal_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['normal_weight_children']) ? htmlspecialchars($anganwadiData['normal_weight_children']) : ''; ?>">
                                                <div class="invalid-feedback">संख्या आवश्यक.</div>
                                            </div>
                                            <div>
                                                <label for="suw_muw_children">मध्यम कमी वजन (MUW): <span class="text-danger">*</span></label>
                                                <input type="number" id="suw_muw_children" name="suw_muw_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['suw_muw_children']) ? htmlspecialchars($anganwadiData['suw_muw_children']) : ''; ?>">
                                                <div class="invalid-feedback">संख्या आवश्यक.</div>
                                            </div>
                                            <div>
                                                <label for="sam_children">तीव्र कमी वजन (SUW/SAM): <span class="text-danger">*</span></label>
                                                <input type="number" id="sam_children" name="sam_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['sam_children']) ? htmlspecialchars($anganwadiData['sam_children']) : ''; ?>">
                                                <div class="invalid-feedback">संख्या आवश्यक.</div>
                                            </div>
                                            <div>
                                                <label for="mam_children">मध्यम तीव्र कमी पोषण (MAM): <span class="text-danger">*</span></label>
                                                <input type="number" id="mam_children" name="mam_children" min="0" class="form-control" placeholder="संख्या" required value="<?php echo isset($anganwadiData['mam_children']) ? htmlspecialchars($anganwadiData['mam_children']) : ''; ?>">
                                                <div class="error-message" id="children-sum-error"></div>
                                                <div class="invalid-feedback">संख्या आवश्यक.</div>
                                            </div>
                                        </div>

                                     
                                        <div class="form-row">
                                            <div>
                                                <label for="diet">नियोजित आहार: <span class="text-danger">*</span></label>
                                                <input type="text" id="expdiet" name="expdiet" class="form-control" placeholder="आहार प्रविष्ट करा" required value="<?php echo isset($anganwadiData['expbreakfast_meal']) ? htmlspecialchars($anganwadiData['expbreakfast_meal']) : ''; ?>">
                                                <div class="invalid-feedback">कृपया आहार प्रविष्ट करा.</div>
                                            </div>
                                        
                                        
                                            <div>
                                                <label for="diet">भेटीच्या दिवशी आहार: <span class="text-danger">*</span></label>
                                                <input type="text" id="diet" name="diet" class="form-control" placeholder="आहार प्रविष्ट करा" required value="<?php echo isset($anganwadiData['breakfast_meal']) ? htmlspecialchars($anganwadiData['breakfast_meal']) : ''; ?>">
                                                <div class="invalid-feedback">कृपया आहार प्रविष्ट करा.</div>
                                            
                                        </div>
                                     </div>
                                    

                                        <div class="form-row">
                                            <div>
                                                <label for="diet_quality">आहाराची चव आणि दर्जा: <span class="text-danger">*</span></label>
                                                <textarea id="diet_quality" name="diet_quality" class="form-control" rows="2" placeholder="चव व दर्जा" required><?php echo isset($anganwadiData['taste_quality']) ? htmlspecialchars($anganwadiData['taste_quality']) : ''; ?></textarea>
                                                <div class="invalid-feedback">कृपया चव व दर्जा प्रविष्ट करा.</div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div>
                                                <label for="feedback">अभिप्राय व सूचना: <span class="text-danger">*</span></label>
                                                <textarea id="feedback" name="feedback" class="form-control" rows="3" placeholder="अभिप्राय व सूचना लिहा" required><?php echo isset($anganwadiData['anganwadi_feedback_suggestions']) ? htmlspecialchars($anganwadiData['anganwadi_feedback_suggestions']) : ''; ?></textarea>
                                                 <div class="invalid-feedback">कृपया अभिप्राय व सूचना लिहा.</div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div>
                                                <label for="shera">शेरा: <span class="text-danger">*</span></label>
                                                <textarea id="shera" name="shera" class="form-control" rows="3" placeholder="शेरा लिहा" required><?php echo isset($anganwadiData['shera']) ? htmlspecialchars($anganwadiData['shera']) : ''; ?></textarea>
                                                <div class="invalid-feedback">कृपया शेरा लिहा.</div>
                                            </div>
                                        </div>

                                        <hr>
                                        <h5 class="mt-4 mb-3 text-center">भेटीचे थेट फोटो आणि लोकेशन</h5>
                                        <p class="text-center text-muted mb-4">प्रत्येक फोटोसाठी कॅमेरा सुरू करा, लोकेशन मिळवा आणि फोटो कॅप्चर करा.</p>

                                        
                                        <div class="row">
                                            <?php for ($i = 1; $i <= 2; $i++):
                                                $existingImageVar = 'image_filename_' . $i;
                                                $existingLatVar = 'latitude_' . $i;
                                                $existingLonVar = 'longitude_' . $i;
                                                $existingImagePath = null;
                                                $hasExistingImage = false; // Track if valid image exists
                                                if ($isUpdate && !empty($anganwadiData[$existingImageVar])) {
                                                    $imgPath = "uploads/visit_images/" . htmlspecialchars($anganwadiData[$existingImageVar]);
                                                    if(file_exists($imgPath)) {
                                                        $existingImagePath = $imgPath;
                                                        $hasExistingImage = true;
                                                    } else {
                                                        error_log("Existing image file not found: " . $imgPath);
                                                    }
                                                }
                                            ?>
                                            <div class="col-md-6 mb-4">
                                                <div class="camera_section" id="camera_section_<?php echo $i; ?>">
                                                    <label class="font-weight-bold d-block text-center mb-2"> भेटीचा थेट फोटो <?php echo $i; ?>
                                                    <span class="text-danger">*</span>
                                                    </label>
                                                     <video class="camera_feed" id="camera_feed_<?php echo $i; ?>" playsinline></video>
                                                     <canvas class="photo_canvas" id="photo_canvas_<?php echo $i; ?>"></canvas>

                                                    <div class="controls-preview-wrapper">
                                                        <div class="camera-controls">
                                                            
                                                             <button type="button" class="btn btn-info btn-sm start_camera" data-index="<?php echo $i; ?>" id="start_camera_<?php echo $i; ?>"> <i class="fas fa-camera"></i> <?php echo $hasExistingImage ? 'फोटो बदला' : 'सुरू'; ?></button>
                                                             <button type="button" class="btn btn-secondary btn-sm switch_camera" data-index="<?php echo $i; ?>" id="switch_camera_<?php echo $i; ?>" style="display: none;" title="कॅमेरा बदला"> <i class="fas fa-sync-alt"></i></button>
                                                             <button type="button" class="btn btn-success btn-sm capture_photo" data-index="<?php echo $i; ?>" id="capture_photo_<?php echo $i; ?>" style="display: none;" disabled> <i class="fas fa-camera-retro"></i> फोटो काढा </button>
                                                             <button type="button" class="btn btn-warning btn-sm stop_camera" data-index="<?php echo $i; ?>" id="stop_camera_<?php echo $i; ?>" style="display: none;"> <i class="fas fa-stop-circle"></i> बंद</button>
                                                        </div>
                                                        <img class="photo_preview" id="photo_preview_<?php echo $i; ?>" src="#" alt="फोटो <?php echo $i; ?> प्रिव्ह्यू" />
                                                    </div>

                                                    <div class="location_status" id="location_status_<?php echo $i; ?>"></div>

                                                     <?php if ($existingImagePath): ?>
                                                        <div class="mt-2 existing-image-display" id="existing_image_display_<?php echo $i; ?>"> /* Added ID */
                                                            <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                                                            <img src="<?php echo $existingImagePath; ?>?t=<?php echo time(); ?>" alt="Current Image <?php echo $i; ?>">
                                                        </div>
                                                     <?php endif; ?>

                                                    <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>" required>
                                                    <input type="hidden" class="latitude" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo isset($anganwadiData[$existingLatVar]) ? htmlspecialchars($anganwadiData[$existingLatVar]) : ''; ?>" required>
                                                    <input type="hidden" class="longitude" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo isset($anganwadiData[$existingLonVar]) ? htmlspecialchars($anganwadiData[$existingLonVar]) : ''; ?>" required>

                                                   
                                                    <div class="invalid-feedback photo-feedback" id="photo-feedback_<?php echo $i; ?>">कृपया फोटो <?php echo $i; ?> कॅप्चर करा.</div>
                                                    <div class="invalid-feedback location-feedback" id="location-feedback_<?php echo $i; ?>">फोटो <?php echo $i; ?> साठी लोकेशन आवश्यक आहे.</div>
                                                </div>
                                            </div>
                                            <?php endfor; ?>
                                        </div>

                                        <div class="card-action">
                                            <button type="submit" id="submitBtn" class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);"><i class="fas fa-save"></i> अपडेट करा</button>
                                            <a href="anganwadi_report.php" class="btn btn-danger"><i class="fas fa-times-circle"></i> रद्द करा</a>
                                        </div>
                                    </form>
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
    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- SweetAlert included via sweatAlert.php -->

    /* --- Original JavaScript from user --- */
    <script>
        // --- Global Variables ---
        const NUM_CAMERAS = 4;
        let activeStreams = {};     // Stores active MediaStream objects { index: stream }
        let currentFacingMode = {}; // Stores current facing mode { index: 'user' | 'environment' }
        let locationCaptured = {};  // Tracks location status { index: true | false }
        let capturedCoords = {};    // Stores captured coordinates { index: { lat: ..., lon: ... } }

        // --- Geolocation Functions ---
        function showPosition(position, index) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            capturedCoords[index] = { lat: lat, lon: lon };

            const latInput = document.getElementById(`latitude_${index}`);
            const lonInput = document.getElementById(`longitude_${index}`);
            const locationStatusDiv = document.getElementById(`location_status_${index}`);
            const captureButton = document.getElementById(`capture_photo_${index}`);

            if(latInput) latInput.value = lat.toFixed(8);
            if(lonInput) lonInput.value = lon.toFixed(8);

            if(locationStatusDiv) {
                locationStatusDiv.innerHTML = `<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त <i class="fas fa-check-circle"></i></span>`;
            }
            locationCaptured[index] = true;

            if (captureButton) captureButton.disabled = false; // Enable capture

            // Clear validation state
            $(`#latitude_${index}, #longitude_${index}`).removeClass('is-invalid');
            $(`#location-feedback_${index}`).hide();
            $(`#camera_section_${index}`).css('border-color', '#ccc');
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
             const captureButton = document.getElementById(`capture_photo_${index}`);

             if(locationStatusDiv) locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी ${index}: ${message}</span>`;

             $(`#latitude_${index}, #longitude_${index}`).val('');
             locationCaptured[index] = false;
             delete capturedCoords[index];
             if (captureButton) captureButton.disabled = true;

             $(`#location-feedback_${index}`).text(message).show();
             $(`#camera_section_${index}`).css('border-color', 'red');
        }

         function getGeoLocation(index) {
             const locationStatusDiv = document.getElementById(`location_status_${index}`);
             const captureButton = document.getElementById(`capture_photo_${index}`);

             if(locationStatusDiv) locationStatusDiv.innerHTML = `<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन ${index} मिळवत आहे...</span>`;
             if (captureButton) captureButton.disabled = true;
             locationCaptured[index] = false;
             delete capturedCoords[index];
             $(`#camera_section_${index}`).css('border-color', '#ffc107'); // Yellow border while loading

             if (navigator.geolocation) {
                 navigator.geolocation.getCurrentPosition(
                     pos => showPosition(pos, index),
                     err => showError(err, index),
                     { enableHighAccuracy: true, timeout: 25000, maximumAge: 0 }
                 );
             } else {
                  if(locationStatusDiv) locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`;
                  locationCaptured[index] = false;
                  $(`#camera_section_${index}`).css('border-color', 'red');
             }
         }

        // --- Camera Control Functions ---
        async function startCamera(index, desiredFacingMode = 'environment') {
            if (activeStreams[index]) {
                console.log(`Camera ${index} stopping before restart.`);
                await stopCamera(index); // Ensure previous stream is stopped
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर कॅमेरा अॅक्सेसला सपोर्ट करत नाही.' });
                return;
            }

            const videoElement = document.getElementById(`camera_feed_${index}`);
            const startButton = document.getElementById(`start_camera_${index}`);
            const captureButton = document.getElementById(`capture_photo_${index}`);
            const stopButton = document.getElementById(`stop_camera_${index}`);
            const switchButton = document.getElementById(`switch_camera_${index}`);
            const locationStatusDiv = document.getElementById(`location_status_${index}`);
            const photoPreview = document.getElementById(`photo_preview_${index}`);
            const imageDataInput = document.getElementById(`captured_image_data_${index}`);
            const existingImageDisplay = document.getElementById(`existing_image_display_${index}`); // Get existing image div

            // Reset UI elements for this section
            if(locationStatusDiv) locationStatusDiv.innerHTML = '';
            if(photoPreview) { photoPreview.style.display = 'none'; photoPreview.src = '#'; } // Reset preview
            if(imageDataInput) imageDataInput.value = ''; // Clear hidden input
            if(existingImageDisplay) existingImageDisplay.style.display = 'none'; // Hide existing image when camera starts
            $(`#camera_section_${index}`).css('border-color', '#ffc107'); // Yellow border
            if(videoElement) {
                videoElement.style.display = 'none';
                videoElement.classList.remove('mirrored');
            }

            // Update button states
            if(startButton) startButton.style.display = 'none';
            if(captureButton) { captureButton.style.display = 'inline-block'; captureButton.disabled = true; }
            if(stopButton) stopButton.style.display = 'inline-block';
            if(switchButton) switchButton.style.display = 'inline-block';

            console.log(`Attempting to start camera ${index} with facing mode: ${desiredFacingMode}`);

            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: desiredFacingMode },
                    audio: false
                });

                activeStreams[index] = stream;
                currentFacingMode[index] = desiredFacingMode;

                if (videoElement) {
                    videoElement.srcObject = stream;
                    videoElement.style.display = 'block';
                    if (desiredFacingMode === 'user') {
                        videoElement.classList.add('mirrored');
                    } else {
                        videoElement.classList.remove('mirrored');
                    }
                    await videoElement.play();
                    console.log(`Camera ${index} started successfully (${desiredFacingMode}).`);
                    getGeoLocation(index);
                    updateSwitchButtonText(index);
                } else {
                    throw new Error(`Video element camera_feed_${index} not found.`);
                }

            } catch (err) {
                console.error(`Camera ${index} Error (${desiredFacingMode}):`, err);
                let errorMsg = 'कॅमेरा सुरू करण्यात अयशस्वी: ' + err.message;
                 if (err.name === "OverconstrainedError" || err.name === "ConstraintNotSatisfiedError") {
                    errorMsg = `निवडलेला (${desiredFacingMode === 'user' ? 'पुढील' : 'मागील'}) कॅमेरा उपलब्ध नाही किंवा वापरता येत नाही.`;
                 } else if (err.name === "NotAllowedError" || err.name === "PermissionDeniedError") {
                     errorMsg = "कॅमेरा वापरण्याची परवानगी नाकारली.";
                 } else if (err.name === "NotFoundError" || err.name === "DevicesNotFoundError") {
                    errorMsg = "कोणताही कॅमेरा आढळला नाही.";
                 } else if (err.name === "NotReadableError" || err.name === "TrackStartError") {
                    errorMsg = "कॅमेरा हार्डवेअर त्रुटीमुळे सुरू होऊ शकला नाही.";
                 }
                Swal.fire({ icon: 'error', title: `कॅमेरा ${index} त्रुटी`, text: errorMsg });
                await stopCamera(index); // Clean up fully
                // resetCameraButtons is called inside stopCamera
                if(videoElement) videoElement.style.backgroundColor = '#eee';
                $(`#camera_section_${index}`).css('border-color', 'red');
                 // Show existing image again if camera failed to start
                 if(existingImageDisplay) existingImageDisplay.style.display = 'block';
            }
        }

        async function stopCamera(index) {
            const stream = activeStreams[index];
            if (stream) {
                stream.getTracks().forEach(track => {
                    track.stop();
                });
                delete activeStreams[index];
                delete currentFacingMode[index];
                console.log(`Camera ${index} stopped.`);
            }

            const videoElement = document.getElementById(`camera_feed_${index}`);
            if (videoElement) {
                videoElement.srcObject = null;
                videoElement.style.display = 'none';
                videoElement.classList.remove('mirrored');
            }

            const existingImageDisplay = document.getElementById(`existing_image_display_${index}`);
             const imageDataInput = document.getElementById(`captured_image_data_${index}`);

             // Show existing image if no new photo was captured
             if (existingImageDisplay && (!imageDataInput || !imageDataInput.value)) {
                  existingImageDisplay.style.display = 'block';
             }

            resetCameraButtons(index);
             // Reset border only if no photo was successfully captured for this session
             if (!imageDataInput || !imageDataInput.value) {
                 $(`#camera_section_${index}`).css('border-color', '#ccc');
             } else {
                  $(`#camera_section_${index}`).css('border-color', '#198754'); // Keep green if captured
             }

             // Don't clear location status on stop
        }

        async function switchCamera(index) {
             if (!activeStreams[index]) {
                  console.warn(`Cannot switch camera ${index}, stream not active.`);
                  return;
             }
             const currentMode = currentFacingMode[index] || 'environment';
             const newFacingMode = (currentMode === 'environment') ? 'user' : 'environment';
             console.log(`Switching camera ${index} from ${currentMode} to ${newFacingMode}`);

             // Stop current stream *before* starting new one
             await stopCamera(index); // stopCamera now handles button reset etc.

             // Small delay might be needed
             await new Promise(resolve => setTimeout(resolve, 100));

             // Start with the new facing mode
             await startCamera(index, newFacingMode);
        }

       function capturePhoto(index) {
            const videoElement = document.getElementById(`camera_feed_${index}`);
            const canvasElement = document.getElementById(`photo_canvas_${index}`);
            const photoPreview = document.getElementById(`photo_preview_${index}`);
            const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
            const locationStatusDiv = document.getElementById(`location_status_${index}`);
            const existingImageDisplay = document.getElementById(`existing_image_display_${index}`);

            // 1. Check if camera stream is active and ready for *this* index
            if (!activeStreams[index] || !videoElement || videoElement.readyState < videoElement.HAVE_ENOUGH_DATA || videoElement.videoWidth === 0 || videoElement.videoHeight === 0) {
                Swal.fire({ icon: 'warning', title: 'त्रुटी', text: `कॅमेरा ${index} तयार नाही किंवा व्हिडिओ डायमेन्शन उपलब्ध नाहीत.` });
                return;
            }

            // 2. Check if location was captured for *this* index
            if (!locationCaptured[index] || !capturedCoords[index]) {
                Swal.fire({ icon: 'warning', title: 'लोकेशन आवश्यक', text: `फोटो ${index} कॅप्चर करण्यापूर्वी लोकेशन आवश्यक आहे.` });
                getGeoLocation(index); // Re-trigger location fetch
                return;
            }

            // 3. Check for other necessary elements
            if (!canvasElement || !photoPreview || !capturedImageDataInput) {
                console.error(`Required elements missing for capture ${index}`);
                Swal.fire({ icon: 'error', title: 'त्रुटी', text: `फोटो ${index} साठी आवश्यक घटक सापडले नाहीत.` });
                return;
            }

            // 4. Prepare canvas
            canvasElement.width = videoElement.videoWidth;
            canvasElement.height = videoElement.videoHeight;
            const context = canvasElement.getContext('2d');

            try {
                // --- Draw video to canvas FIRST, handling transformations ---
                context.save(); // Save the default (untransformed) state

                if (currentFacingMode[index] === 'user') {
                    // For front camera (user-facing), flip the context horizontally to un-mirror the video
                    context.translate(canvasElement.width, 0);
                    context.scale(-1, 1);
                    context.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
                } else {
                    // For back camera (environment-facing), draw as is
                    context.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
                }
                context.restore(); // Restore the canvas to its default state (transformations removed)
                                   // NOW, the video image is on the canvas, correctly oriented.

                // --- START WATERMARKING (Logic from your reference) ---
                const now = new Date();
                const year = now.getFullYear();
                const month = (now.getMonth() + 1).toString().padStart(2, '0');
                const day = now.getDate().toString().padStart(2, '0');
                const dateStr = `${year}-${month}-${day}`;

                const timeStr = now.toLocaleTimeString('en-GB', { // 'en-GB' for HH:MM:SS format
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });

                const latVal = capturedCoords[index] ? parseFloat(capturedCoords[index].lat) : null;
                const lonVal = capturedCoords[index] ? parseFloat(capturedCoords[index].lon) : null;

                const latStr = (latVal !== null && !isNaN(latVal)) ? latVal.toFixed(5) : 'N/A'; // Using 5 decimal places for lat/lon
                const lonStr = (lonVal !== null && !isNaN(lonVal)) ? lonVal.toFixed(5) : 'N/A';

                const lines = [
                    "ZP Parbhani", // As per your image example
                    `Date: ${dateStr}`,
                    `Time: ${timeStr}`,
                    `Lat: ${latStr}`,
                    `Lon: ${lonStr}`
                ];

                // Watermark Styling
                let fontSize = Math.round(canvasElement.height / 35); // Dynamic font size based on image height
                fontSize = Math.max(8, Math.min(fontSize, 16)); // Clamp font size between 8px and 16px

                context.font = `bold ${fontSize}px "Lucida Console", Monaco, monospace`;
                context.textBaseline = 'top'; // Align text from the top

                const padding = fontSize * 0.4; // Padding inside the watermark box
                const margin = fontSize * 0.4;  // Margin from the edge of the image
                const lineHeight = fontSize * 1.25; // Line height for multi-line text
                let maxTextWidth = 0;
                lines.forEach(line => {
                    const metrics = context.measureText(line);
                    if (metrics.width > maxTextWidth) {
                        maxTextWidth = metrics.width;
                    }
                });

                const boxWidth = maxTextWidth + (padding * 2);
                // Calculate box height more precisely
                const boxHeight = (lines.length * lineHeight) - (lineHeight - fontSize) + (padding);


                const boxX = margin; // Position box from left edge
                const boxY = canvasElement.height - boxHeight - margin; // Position box from bottom edge

                context.fillStyle = 'rgba(0, 0, 0, 0.65)'; // Semi-transparent black background for readability
                context.fillRect(boxX, boxY, boxWidth, boxHeight);

                context.fillStyle = 'white'; // White text color
                let currentTextY = boxY + (padding / 2); // Start drawing text with some top padding inside the box
                lines.forEach(line => {
                    context.fillText(line, boxX + padding, currentTextY);
                    currentTextY += lineHeight;
                });
                // --- END WATERMARKING ---

                const dataUrl = canvasElement.toDataURL('image/jpeg', 0.85); // JPEG format, 85% quality

                // 5. Update UI
                if (photoPreview) {
                    photoPreview.src = dataUrl;
                    photoPreview.style.display = 'block';
                }
                if (capturedImageDataInput) {
                    capturedImageDataInput.value = dataUrl;
                }
                if (existingImageDisplay) {
                    existingImageDisplay.style.display = 'none'; // Hide existing image placeholder
                }

                // Update location and capture status message
                if (locationStatusDiv) {
                    let statusText = `<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त <i class="fas fa-check-circle"></i></span>`;
                    statusText += ` <span class="text-primary"><i class="fas fa-check-circle"></i> फोटो ${index} कॅप्चर झाला.</span>`;
                    locationStatusDiv.innerHTML = statusText;
                }

                // Clear validation errors for photo and set success styling
                if (capturedImageDataInput) {
                    capturedImageDataInput.classList.remove('is-invalid');
                }
                document.getElementById(`photo-feedback_${index}`).style.display = 'none';
                document.getElementById(`camera_section_${index}`).style.borderColor = '#198754'; // Green border for success

                // 6. Stop the camera for this index after successful capture
                stopCamera(index);

            } catch (e) {
                console.error(`Error capturing photo ${index}:`, e);
                Swal.fire({ icon: 'error', title: 'फोटो कॅप्चर त्रुटी', text: `फोटो ${index} कॅप्चर करताना त्रुटी आली: ${e.message}` });
                document.getElementById(`camera_section_${index}`).style.borderColor = 'red';
                // Attempt to stop camera even on error
                stopCamera(index);
            }
        }
        function resetCameraButtons(index) {
            const startButton = document.getElementById(`start_camera_${index}`);
            const captureButton = document.getElementById(`capture_photo_${index}`);
            const stopButton = document.getElementById(`stop_camera_${index}`);
            const switchButton = document.getElementById(`switch_camera_${index}`);
            const existingImageDisplay = document.getElementById(`existing_image_display_${index}`);
             // Check if the existing image div contains an actual image source
             const hasExistingImage = existingImageDisplay && existingImageDisplay.querySelector('img')?.getAttribute('src') && existingImageDisplay.style.display !== 'none';

            if (startButton) {
                startButton.style.display = 'inline-block';
                 startButton.innerHTML = `<i class="fas fa-camera"></i> ${hasExistingImage ? 'फोटो बदला' : 'सुरू'}`; // Update text
            }
            if (captureButton) { captureButton.style.display = 'none'; captureButton.disabled = true; }
            if (stopButton) stopButton.style.display = 'none';
            if (switchButton) switchButton.style.display = 'none';
        }


         function updateSwitchButtonText(index) {
            const switchButton = document.getElementById(`switch_camera_${index}`);
            if (!switchButton) return;

            const currentMode = currentFacingMode[index];
            if (currentMode === 'environment') {
                 switchButton.title = "पुढील कॅमेरावर स्विच करा"; // Switch to Front
            } else if (currentMode === 'user') {
                 switchButton.title = "मागील कॅमेरावर स्विच करा"; // Switch to Back
            } else {
                 switchButton.title = "कॅमेरा बदला"; // Default
            }
         }


        // --- Event Listeners & Initialization ---
        document.addEventListener('DOMContentLoaded', () => {
             // Stop streams on page unload
             window.addEventListener('beforeunload', () => {
                 Object.keys(activeStreams).forEach(index => {
                     stopCamera(parseInt(index));
                 });
             });

            for (let i = 1; i <= NUM_CAMERAS; i++) {
                const startButton = document.getElementById(`start_camera_${i}`);
                const captureButton = document.getElementById(`capture_photo_${i}`);
                const stopButton = document.getElementById(`stop_camera_${i}`);
                const switchButton = document.getElementById(`switch_camera_${i}`);

                 if (startButton) startButton.addEventListener('click', (e) => { e.preventDefault(); startCamera(i); });
                 if (captureButton) captureButton.addEventListener('click', (e) => { e.preventDefault(); capturePhoto(i); });
                 if (stopButton) stopButton.addEventListener('click', (e) => { e.preventDefault(); stopCamera(i); });
                 if (switchButton) switchButton.addEventListener('click', (e) => { e.preventDefault(); switchCamera(i); });

                // Check initial location state
                const latInput = document.getElementById(`latitude_${i}`);
                const lonInput = document.getElementById(`longitude_${i}`);
                 const locationStatusDiv = document.getElementById(`location_status_${i}`);
                if (latInput?.value && lonInput?.value) {
                    locationCaptured[i] = true;
                    capturedCoords[i] = { lat: latInput.value, lon: lonInput.value };
                    if(locationStatusDiv) {
                       locationStatusDiv.innerHTML = `<span class="text-muted"><i class="fas fa-map-marker-alt"></i> पूर्वीचे लोकेशन (${i}) उपलब्ध.</span>`;
                    }
                } else {
                     locationCaptured[i] = false;
                }
                 // Reset buttons to reflect initial state (e.g., "फोटो बदला" if image exists)
                 resetCameraButtons(i);
            }

             // Initialize Select2 (Original)
             $('#building_type').select2({ theme: "bootstrap-5", placeholder: "-- निवडा --", allowClear: false });

             // Form Validation (Original)
             const form = document.getElementById('anganwadiUpdateForm');
             if(form) {
                 form.addEventListener('submit', function(event) {
                     // Add was-validated for Bootstrap styles
                     form.classList.add('was-validated');

                     let isFormValid = true; // Track overall validity

                     // Use Bootstrap's checkValidity
                     if (!form.checkValidity()) {
                          isFormValid = false;
                     }

                     // Custom number validation
                     if (!validateAnganwadiNumbers()) { // This function adds is-invalid class
                         isFormValid = false;
                     }

                     for (let i = 1; i <= 2; i++) {
                        const imgInput = document.getElementById(`captured_image_data_${i}`);
                        const latInput = document.getElementById(`latitude_${i}`);
                        const lonInput = document.getElementById(`longitude_${i}`);

                        // Existing image check using PHP
                        const photoExisting = <?php echo json_encode(array_map(function($j) use ($anganwadiData) {
                            $imgVar = 'image_filename_' . $j;
                            $imgPath = isset($anganwadiData[$imgVar]) ? "uploads/visit_images/" . $anganwadiData[$imgVar] : null;
                            return $imgPath && file_exists($imgPath);
                        }, range(1, 2))); ?>[i - 1];

                        const section = $(`#camera_section_${i}`);
                        const photoFeedback = $(`#photo-feedback_${i}`);
                        const locationFeedback = $(`#location-feedback_${i}`);

                        if (!imgInput.value && !photoExisting) {
                            isFormValid = false;
                            photoFeedback.text(`कृपया भेटीचा थेट फोटो ${i} कॅप्चर करा.`).show();
                            section.css('border-color', 'red');
                        } else {
                            photoFeedback.hide();
                            if (section.css('border-color') === 'rgb(220, 53, 69)') {
                                section.css('border-color', imgInput.value ? '#198754' : '#ccc');
                            }

                            // Location must be present if photo exists (new or old)
                            if (!latInput.value || !lonInput.value) {
                                isFormValid = false;
                                locationFeedback.text(`फोटो ${i} साठी लोकेशन आवश्यक आहे.`).show();
                                section.css('border-color', 'red');
                            } else {
                                locationFeedback.hide();
                                if (section.css('border-color') !== 'rgb(220, 53, 69)') {
                                    section.css('border-color', imgInput.value ? '#198754' : '#ccc');
                                }
                            }
                        }
                    }


                     // Location validation for any *captured* or *existing* photo
                      for (let i = 1; i <= 2; i++) {
                           const imgInput = document.getElementById(`captured_image_data_${i}`);
                           const latInput = document.getElementById(`latitude_${i}`);
                           const lonInput = document.getElementById(`longitude_${i}`);
                           const photoExisting = <?php
                                $imgVar = 'image_filename_' . $i;
                                $imgPath = isset($anganwadiData[$imgVar]) ? "uploads/visit_images/" . $anganwadiData[$imgVar] : null;
                                echo json_encode($imgPath && file_exists($imgPath));
                            ?>;

                           if (imgInput.value || photoExisting) { // If photo exists (new or old)
                               if (!latInput.value || !lonInput.value) { // Check for location
                                   isFormValid = false;
                                   $(`#location-feedback_${i}`).text(`फोटो ${i} साठी लोकेशन आवश्यक आहे.`).show();
                                   $(`#camera_section_${i}`).css('border-color', 'red');
                               } else {
                                    $(`#location-feedback_${i}`).hide();
                                    // Don't override red border if another validation failed for this section
                                    if ($(`#camera_section_${i}`).css('border-color') !== 'rgb(220, 53, 69)') {
                                         $(`#camera_section_${i}`).css('border-color', imgInput.value ? '#198754' : '#ccc'); // Green if new, default if existing+loc ok
                                    }
                               }
                           } else {
                                // No photo (new or old), no location needed, clear validation
                                $(`#location-feedback_${i}`).hide();
                                if ($(`#camera_section_${i}`).css('border-color') === 'rgb(220, 53, 69)') { // Only reset if red due to location error previously
                                     $(`#camera_section_${i}`).css('border-color', '#ccc');
                                }
                           }
                      }


                     // Final decision based on combined validity
                     if (!isFormValid) {
                         event.preventDefault();
                         event.stopPropagation();
                         Swal.fire({ icon: 'warning', title: 'अपूर्ण माहिती', text: 'कृपया सर्व आवश्यक (*) फील्ड तपासा आणि त्रुटी (लाल रंगात) दुरुस्त करा.' });
                         // Find first invalid field/section and scroll to it
                          const firstInvalid = form.querySelector(':invalid, .camera_section[style*="border-color: red"], .camera_section[style*="border-color: rgb(220, 53, 69)"]');
                          if (firstInvalid) {
                               firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                               // Try focusing if it's an input/select/textarea
                               if (firstInvalid.matches('input, select, textarea')) {
                                   firstInvalid.focus({ preventScroll: true });
                               } else {
                                   // If it's the section div, maybe focus the start button inside?
                                   const startBtn = firstInvalid.querySelector('.start_camera');
                                   if(startBtn) startBtn.focus({ preventScroll: true });
                               }
                          }
                     } else {
                           // Optional: Show submitting state
                           const submitBtn = document.getElementById('submitBtn');
                           if(submitBtn) {
                                submitBtn.disabled = true;
                                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> अपडेट करत आहे...';
                            }
                           console.log("Validation passed, submitting form...");
                     }


                 }, false); // Use bubble phase
             }

             // Number Validation Listener Setup (Original)
             const idsToWatch = [
                'total_enrollment', 'present_children', 'weighed_children',
                'normal_children', 'suw_muw_children', 'sam_children', 'mam_children'
             ];
             idsToWatch.forEach(id => {
                const element = document.getElementById(id);
                if(element) {
                    element.addEventListener('input', () => {
                        validateAnganwadiNumbers(); // Validate on input
                         // Remove Bootstrap's was-validated class from the specific input
                         // to allow its state to be re-evaluated correctly on submit
                         element.classList.remove('was-validated');
                    });
                 }
             });
             validateAnganwadiNumbers(); // Initial check
        });

        // --- Number Validation Logic (Original) ---
        function validateAnganwadiNumbers() {
            let isValid = true;
            const inputs = {
                total: document.getElementById('total_enrollment'),
                present: document.getElementById('present_children'),
                weighed: document.getElementById('weighed_children'),
                normal: document.getElementById('normal_children'),
                muw: document.getElementById('suw_muw_children'),
                sam: document.getElementById('sam_children'),
                mam: document.getElementById('mam_children')
            };

             // Basic check if elements exist
             if (Object.values(inputs).some(el => !el)) {
                 console.error("One or more number input elements not found in DOM.");
                 return false; // Cannot validate if elements are missing
             }


            const values = {
                total: parseInt(inputs.total.value) || 0,
                present: parseInt(inputs.present.value) || 0,
                weighed: parseInt(inputs.weighed.value) || 0,
                normal: parseInt(inputs.normal.value) || 0,
                muw: parseInt(inputs.muw.value) || 0,
                sam: parseInt(inputs.sam.value) || 0,
                mam: parseInt(inputs.mam.value) || 0
            };
            const childrenSum = values.normal + values.muw + values.sam + values.mam;

            // Clear previous custom errors and is-invalid classes from number fields
            document.querySelectorAll('.error-message').forEach(el => { el.style.display = 'none'; el.textContent = ''; });
             Object.values(inputs).forEach(input => {
                if(input) input.classList.remove('is-invalid');
             });


            // Validation 1: Present <= Total (only if both have values)
            if (inputs.total.value !== '' && inputs.present.value !== '' && values.present > values.total) {
                const errorDiv = document.getElementById('present-error');
                if(errorDiv) { errorDiv.textContent = "उपस्थित संख्या एकूण पटसंख्येपेक्षा जास्त नसावी."; errorDiv.style.display = 'block'; }
                inputs.present.classList.add('is-invalid');
                inputs.total.classList.add('is-invalid'); // Mark both involved
                isValid = false;
            }

            // Validation 2: Weighed <= Present (only if both have values)
            if (inputs.present.value !== '' && inputs.weighed.value !== '' && values.weighed > values.present) {
                const errorDiv = document.getElementById('weighed-error');
                if(errorDiv) { errorDiv.textContent = "वजन घेतलेली संख्या उपस्थितीपेक्षा जास्त नसावी."; errorDiv.style.display = 'block'; }
                 inputs.weighed.classList.add('is-invalid');
                 inputs.present.classList.add('is-invalid'); // Mark both involved
                 isValid = false;
            }

            // Validation 3: Category Sum <= Weighed (only if weighed has value and sum > 0)
            const categoryInputs = [inputs.normal, inputs.muw, inputs.sam, inputs.mam];
            if (inputs.weighed.value !== '' && childrenSum > 0 && childrenSum > values.weighed) {
                const errorDiv = document.getElementById('children-sum-error');
                if(errorDiv) { errorDiv.textContent = "वर्गवारीची बेरीज वजन घेतलेल्या संख्येपेक्षा जास्त नसावी."; errorDiv.style.display = 'block'; }
                inputs.weighed.classList.add('is-invalid'); // Highlight the total being compared against
                categoryInputs.forEach(input => { if(input) input.classList.add('is-invalid') }); // Highlight all category inputs
                isValid = false;
            }

            return isValid;
        }
    
    </script>
<?php  ?>
</body>
</html>