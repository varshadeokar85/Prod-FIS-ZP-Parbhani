<!DOCTYPE html>
<?php
session_start();
include("include/title.php");
include('include/conn.php');
include("include/sweatAlert.php"); // Assuming this initializes SweetAlert JS/CSS

$arogyaData = [];
$isUpdate = false; // Flag to check if we are updating

// --- Input Validation and Data Fetching ---
if (isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $id = (int)$_GET['id'];
    $isUpdate = true; // Set flag for update mode

    // Use prepared statement to prevent SQL injection
    $query = "SELECT * FROM arogya_kendra_visit WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $arogyaData = mysqli_fetch_assoc($result);
    } else {
        mysqli_stmt_close($stmt);
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'त्रुटी',
                    text: 'ID: $id साठी डेटा आढळला नाही.',
                    showConfirmButton: true
                }).then(function() {
                    window.location.href='arogyaform_report.php';
                });
              </script>";
        exit;
    }
    mysqli_stmt_close($stmt);
} else {
    $message = isset($_GET['id']) ? 'अवैध ID प्रदान केले.' : 'कोणताही ID प्रदान केलेला नाही.';
    echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'आवश्यक माहिती',
                text: '$message',
                showConfirmButton: true
            }).then(function() {
                window.location.href='arogyaform_report.php';
            });
          </script>";
    exit;
}



// --- Image Saving Function ---
function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (empty($base64Data) || strpos($base64Data, 'base64,') === false) {
        error_log("Invalid or empty base64 data provided.");
        return false;
    }

    // Ensure directory exists and is writable
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            error_log("Failed to create directory: " . $uploadDir);
            return false;
        }
    } elseif (!is_writable($uploadDir)) {
        error_log("Directory not writable: " . $uploadDir);
        // Attempt to make it writable (use with caution, might be a security risk)
        // if (!chmod($uploadDir, 0777)) {
        //     error_log("Failed to set directory permissions: " . $uploadDir);
        //     return false;
        // }
        return false;
    }
    // ... (Keep existing validation for base64 data, directory check, writability check) ...
    if (empty($base64Data) || strpos($base64Data, 'base64,') === false) {
        error_log("Invalid or empty base64 data provided.");
        return false;
    }

    // Ensure directory exists and is writable
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) { // Use 0755 or stricter if possible
            error_log("Failed to create directory: " . $uploadDir);
            return false;
        }
        // Add chmod after creation if needed, though mkdir mode should suffice
        // chmod($uploadDir, 0777);
    } elseif (!is_writable($uploadDir)) {
        error_log("Directory not writable: " . $uploadDir);
        return false; // Fail if not writable
    }

    // Extract image data and type
    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) {
        error_log("Invalid base64 string format.");
        return false;
    }
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'jpeg'; // Default to jpeg
    $allowed_types = ['jpeg', 'jpg', 'png', 'gif'];
    $image_type_lower = strtolower($image_type);
    if (!in_array($image_type_lower, $allowed_types)) {
        error_log("Invalid image type: " . $image_type);
        return false;
    }
    // Use the detected type for the extension
    $image_ext = ($image_type_lower === 'jpeg') ? 'jpg' : $image_type_lower;


    // Decode base64 string
    $image_base64 = base64_decode($image_parts[1], true); // Use strict mode
    if ($image_base64 === false) {
        error_log("Failed to decode base64 string.");
        return false;
    }

    // Generate unique filename
    $fileName = uniqid('img_') . '.' . $image_ext; // Use correct extension
    $filePath = rtrim($uploadDir, '/') . '/' . $fileName; // Filesystem path for saving

    // Save the image file
    if (file_put_contents($filePath, $image_base64) === false) {
        error_log("Failed to save image file: " . $filePath . " Error: " . print_r(error_get_last(), true));
        return false;
    }

    // Optional: Set permissions
    chmod($filePath, 0644);

    // *** CHANGE: Return the RELATIVE WEB PATH ***
    // Assuming $uploadDir is relative from the web root (or adjust accordingly)
    $relativeWebPath = '/' . ltrim($uploadDir, '/') . $fileName; // Ensure leading slash, remove any extra from $uploadDir
    $relativeWebPath = str_replace('//', '/', $relativeWebPath); // Avoid double slashes

    return $relativeWebPath; // Return e.g., /uploads/visit_images/img_xxxxx.jpg
}

// --- Form Submission Processing ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Sanitize all POST data ---
    function sanitize($conn, $data) {
        // Allow empty strings, but trim others
        return is_string($data) ? mysqli_real_escape_string($conn, trim($data)) : $data;
    }

    // Sanitize all expected POST fields (using loop or manually as before)
    $sanitized_post = [];
    foreach ($_POST as $key => $value) {
        // Skip image data here, handle separately
        if (strpos($key, 'image_filename_') === 0) {
            continue;
        }
        $sanitized_post[$key] = sanitize($conn, $value);
    }

    // Extract sanitized values (makes code slightly cleaner)
    $upkendra_sankhya = $sanitized_post["upkendra_sankhya"] ?? '';
    $gavanchi_sankhya = $sanitized_post["gavanchi_sankhya"] ?? '';
    $HealthCenterAvailability247 = $sanitized_post["HealthCenterAvailability247"] ?? '';
    $HealthCenterAvailabilityIPHS = $sanitized_post["HealthCenterAvailabilityIPHS"] ?? '';
    $RKS_Sthapan = $sanitized_post["RKS_Sthapan"] ?? '';
    $RKS_Nondani = $sanitized_post["RKS_Nondani"] ?? '';
    $RKS_Sabha_Niyamit = $sanitized_post["RKS_Sabha_Niyamit"] ?? '';
    $RKS_Ekun_Sabha = $sanitized_post["RKS_Ekun_Sabha"] ?? '';
    $Executive_Meetings = $sanitized_post["Executive_Meetings"] ?? '';
    $Government_Meetings = $sanitized_post["Government_Meetings"] ?? '';
    $bahya_parisara_swachata = $sanitized_post["bahya_parisara_swachata"] ?? '';
    $vruksharopan = $sanitized_post["vruksharopan"] ?? '';
    $biomedical_waste_vyavastha = $sanitized_post["biomedical_waste_vyavastha"] ?? '';
    $pani_purvatha = $sanitized_post["pani_purvatha"] ?? '';
    $vidyut_purvatha = $sanitized_post["vidyut_purvatha"] ?? '';
    $vahan_chalu = $sanitized_post["vahan_chalu"] ?? '';
    $aushadhancha_satha = $sanitized_post["aushadhancha_satha"] ?? '';
    $vaidyakiya_adhikari_opd = $sanitized_post["vaidyakiya_adhikari_opd"] ?? '';
    $lasikaran_divas = $sanitized_post["lasikaran_divas"] ?? '';
    $mahiti_adhikar_board = $sanitized_post["mahiti_adhikar_board"] ?? '';
    $sanrakshak_bhint = $sanitized_post["sanrakshak_bhint"] ?? '';
    $lokseva_hakk_board = $sanitized_post["lokseva_hakk_board"] ?? '';
    $vai_opd_diwas = $sanitized_post["vai_opd_diwas"] ?? '';
    $saha_rashtriya_aarogya = $sanitized_post["saha_rashtriya_aarogya"] ?? '';
    $rugnansathi_waiting = $sanitized_post["rugnansathi_waiting"] ?? '';
    $delivery_kit = $sanitized_post["delivery_kit"] ?? '';
    $baby_weight_machine = $sanitized_post["baby_weight_machine"] ?? '';
    $cot_bed = $sanitized_post["cot_bed"] ?? '';
    $prasuti_kakshat_protocol = $sanitized_post["prasuti_kakshat_protocol"] ?? '';
    $emergency_tray = $sanitized_post["emergency_tray"] ?? '';
    $adi_sirinj = $sanitized_post["adi_sirinj"] ?? '';
    $rugnana_kespaper = $sanitized_post["rugnana_kespaper"] ?? '';
    $baherun_aushadhi = $sanitized_post["baherun_aushadhi"] ?? '';
    $daily_expenditure = $sanitized_post["daily_expenditure"] ?? '';
    $kespaper_opd_fee = $sanitized_post["kespaper_opd_fee"] ?? '';
    $weight_machine_bp = $sanitized_post["weight_machine_bp"] ?? '';
    $delivery_room_swachata = $sanitized_post["delivery_room_swachata"] ?? '';
    $karmachari_ganveshat = $sanitized_post["karmachari_ganveshat"] ?? '';
    $iec_material = $sanitized_post["iec_material"] ?? '';
    $arv_asv_satha = $sanitized_post["arv_asv_satha"] ?? '';
    $ort_corner = $sanitized_post["ort_corner"] ?? '';
    $pani_namune_tapasani = $sanitized_post["pani_namune_tapasani"] ?? '';
    $opd_sankhya = $sanitized_post["opd_sankhya"] ?? '0'; // Default to 0 if empty
    $ipd_sankhya = $sanitized_post["ipd_sankhya"] ?? '0';
    $delivery_sankhya = $sanitized_post["delivery_sankhya"] ?? '0';
    $kutumb_kalyan_shasrkriya = $sanitized_post["kutumb_kalyan_shasrkriya"] ?? '0';
    $referral_sankhya = $sanitized_post["referral_sankhya"] ?? '0';
    $takraar_pustika = $sanitized_post["takraar_pustika"] ?? '';
    $rugnanchya_natewaikansathi_suvidha = $sanitized_post["rugnanchya_natewaikansathi_suvidha"] ?? '';
    $parisarat_sathichya_aajarancha_pradurbhav = $sanitized_post["parisarat_sathichya_aajarancha_pradurbhav"] ?? '';
    $mata_mrutyu_sandarbh = $sanitized_post["mata_mrutyu_sandarbh"] ?? '';
    $taas_atyavashyak_seva = $sanitized_post["24_taas_atyavashyak_seva"] ?? ''; // Corrected name used in form
    $paa_kendra_adiadchani = $sanitized_post["paa_kendra_adiadchani"] ?? '';
    $paa_kendramadhye_nikami_vastu = $sanitized_post["paa_kendramadhye_nikami_vastu"] ?? '';
    $vaia_karmachari_atyavashyak_seva = $sanitized_post["vaia_karmachari_atyavashyak_seva"] ?? '';
    $prashikshan_aavashyak_karmcharyache_naav = $sanitized_post["prashikshan_aavashyak_karmcharyache_naav"] ?? '';
    $drinking_water = $sanitized_post["drinking_water"] ?? '';
    $telephone = $sanitized_post["telephone"] ?? '';
    $generator_inverter = $sanitized_post["generator_inverter"] ?? '';
    $vehicle = $sanitized_post["vehicle"] ?? '';
    $computer_internet = $sanitized_post["computer_internet"] ?? '';
    $solar_water_heater = $sanitized_post["solar_water_heater"] ?? '';

    $current_id = $id; // Use the ID fetched earlier from GET

    // Define the base path ONCE for file operations
    // Adjust this if your uploads folder is outside the document root
    $baseUploadPath = $_SERVER['DOCUMENT_ROOT'] . ''; // Or your specific base filesystem path

    // --- Process Images and Locations ---
    $imagePathsToStore = []; // Array to hold final paths for DB [1 => path, 2 => path, ...]
    $latitudesToStore = [];
    $longitudesToStore = [];

    for ($i = 1; $i <= 2; $i++) {
        $imgKey = "image_filename_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";

        // Get sanitized POST coordinates or fallback to existing
        $latitude = $sanitized_post[$latKey] ?? ($arogyaData['latitude_'.$i] ?? null);
        $longitude = $sanitized_post[$lonKey] ?? ($arogyaData['longitude_'.$i] ?? null);

        $newRelativePath = null; // Will hold the path if a new image is saved

        // Check if NEW base64 data was submitted for this image
        if (!empty($_POST[$imgKey])) { // Use raw POST data for base64 check
            // Attempt to save the new image
            $savedRelativePath = saveBase64Image($_POST[$imgKey], 'uploads/visit_images/'); // Get relative web path

            if ($savedRelativePath) {
                $newRelativePath = $savedRelativePath; // Store the new path
                error_log("Image $i saved successfully. Relative Path: " . $newRelativePath);

                // --- Delete old image if it exists AND a new one was successfully saved ---
                $oldRelativePath = $arogyaData['image_filename_'.$i] ?? null;
                if ($oldRelativePath) {
                    // Construct the full filesystem path for the OLD image
                    // Important: Assumes stored path starts with '/' and is relative to doc root
                    $oldFileSystemPath = rtrim($baseUploadPath, '') . ltrim($oldRelativePath, '/');
                    $oldFileSystemPath = str_replace('//', '/', $oldFileSystemPath); // Clean up slashes

                    if (file_exists($oldFileSystemPath)) {
                        if (unlink($oldFileSystemPath)) {
                            error_log("Old image deleted: " . $oldFileSystemPath);
                        } else {
                            error_log("Failed to delete old image: " . $oldFileSystemPath);
                        }
                    } else {
                         error_log("Old image file not found for deletion: " . $oldFileSystemPath);
                    }
                }
            } else {
                // Handle image save failure gracefully (prevents data loss if only image fails)
                 $error_message = "फोटो $i जतन करण्यात अयशस्वी. डेटा जतन केला गेला नाही.";
                 error_log("Image $i Save Failed during update process.");
                 // Set session message and redirect back to edit page
                 $_SESSION['message'] = $error_message;
                 $_SESSION['icon'] = 'error';
                 header("Location: arogya_edit.php?id=$current_id");
                 exit(); // Stop execution completely if a required image save fails
            }
        } // End if new image data submitted

        // Determine the final relative path to store in the database
        // Use the newly saved path if available, otherwise fallback to the existing path from DB data
        $imagePathsToStore[$i] = $newRelativePath ?? ($arogyaData['image_filename_'.$i] ?? null);

        // Store sanitized coordinates
        $latitudesToStore[$i] = sanitize($conn, $latitude); // Sanitize just before use
        $longitudesToStore[$i] = sanitize($conn, $longitude);

    } 
    // --- Form Submission Processing --- च्या आधी हा query लिहा
$sql = "UPDATE arogya_kendra_visit SET 
    upkendra_sankhya = ?, gavanchi_sankhya = ?, 
    HealthCenterAvailability247 = ?, HealthCenterAvailabilityIPHS = ?,
    RKS_Sthapan = ?, RKS_Nondani = ?, RKS_Sabha_Niyamit = ?, RKS_Ekun_Sabha = ?,
    Executive_Meetings = ?, Government_Meetings = ?, bahya_parisara_swachata = ?, vruksharopan = ?,
    biomedical_waste_vyavastha = ?, pani_purvatha = ?, vidyut_purvatha = ?, vahan_chalu = ?,
    aushadhancha_satha = ?, vaidyakiya_adhikari_opd = ?, lasikaran_divas = ?, mahiti_adhikar_board = ?,
    sanrakshak_bhint = ?, lokseva_hakk_board = ?, vai_opd_diwas = ?, saha_rashtriya_aarogya = ?,
    rugnansathi_waiting = ?, delivery_kit = ?, baby_weight_machine = ?, cot_bed = ?,
    prasuti_kakshat_protocol = ?, emergency_tray = ?, adi_sirinj = ?, rugnana_kespaper = ?,
    baherun_aushadhi = ?, daily_expenditure = ?, kespaper_opd_fee = ?, weight_machine_bp = ?,
    delivery_room_swachata = ?, karmachari_ganveshat = ?, iec_material = ?, arv_asv_satha = ?,
    ort_corner = ?, pani_namune_tapasani = ?, opd_sankhya = ?, ipd_sankhya = ?, delivery_sankhya = ?,
    kutumb_kalyan_shasrkriya = ?, referral_sankhya = ?, takraar_pustika = ?, rugnanchya_natewaikansathi_suvidha = ?,
    parisarat_sathichya_aajarancha_pradurbhav = ?, mata_mrutyu_sandarbh = ?, 24_taas_atyavashyak_seva = ?,
    paa_kendra_adiadchani = ?, paa_kendramadhye_nikami_vastu = ?, vaia_karmachari_atyavashyak_seva = ?,
    prashikshan_aavashyak_karmcharyache_naav = ?, drinking_water = ?, telephone = ?, generator_inverter = ?,
    vehicle = ?, computer_internet = ?, solar_water_heater = ?,
    image_filename_1 = ?, latitude_1 = ?, longitude_1 = ?,
    image_filename_2 = ?, latitude_2 = ?, longitude_2 = ?,
    image_filename_3 = ?, latitude_3 = ?, longitude_3 = ?,
    image_filename_4 = ?, latitude_4 = ?, longitude_4 = ?
    WHERE id = ?";

    $stmt_update = mysqli_prepare($conn, $sql);

    if ($stmt_update) {
        // --- Bind Parameters ---
        $types = str_repeat('s', 62); // Text fields
        $types .= 'sss'; // img1, lat1, lon1 (treat lat/lon as strings for simplicity here, DB will handle type)
        $types .= 'sss'; // img2, lat2, lon2
        $types .= 'sss'; // img3, lat3, lon3
        $types .= 'sss'; // img4, lat4, lon4
        $types .= 'i';   // Where ID

        // Bind using the arrays we prepared
        mysqli_stmt_bind_param($stmt_update, $types,
            // Bind all 62 text fields from $sanitized_post or variables...
             $upkendra_sankhya, $gavanchi_sankhya, $HealthCenterAvailability247, $HealthCenterAvailabilityIPHS,
             $RKS_Sthapan, $RKS_Nondani, $RKS_Sabha_Niyamit, $RKS_Ekun_Sabha, $Executive_Meetings,
             $Government_Meetings, $bahya_parisara_swachata, $vruksharopan, $biomedical_waste_vyavastha,
             $pani_purvatha, $vidyut_purvatha, $vahan_chalu, $aushadhancha_satha, $vaidyakiya_adhikari_opd,
             $lasikaran_divas, $mahiti_adhikar_board, $sanrakshak_bhint, $lokseva_hakk_board,
             $vai_opd_diwas, $saha_rashtriya_aarogya, $rugnansathi_waiting, $delivery_kit,
             $baby_weight_machine, $cot_bed, $prasuti_kakshat_protocol, $emergency_tray, $adi_sirinj,
             $rugnana_kespaper, $baherun_aushadhi, $daily_expenditure, $kespaper_opd_fee,
             $weight_machine_bp, $delivery_room_swachata, $karmachari_ganveshat, $iec_material,
             $arv_asv_satha, $ort_corner, $pani_namune_tapasani, $opd_sankhya, $ipd_sankhya,
             $delivery_sankhya, $kutumb_kalyan_shasrkriya, $referral_sankhya, $takraar_pustika,
             $rugnanchya_natewaikansathi_suvidha, $parisarat_sathichya_aajarancha_pradurbhav,
             $mata_mrutyu_sandarbh, $taas_atyavashyak_seva, $paa_kendra_adiadchani,
             $paa_kendramadhye_nikami_vastu, $vaia_karmachari_atyavashyak_seva,
             $prashikshan_aavashyak_karmcharyache_naav, $drinking_water, $telephone,
             $generator_inverter, $vehicle, $computer_internet, $solar_water_heater,

            // Bind Image and Location data from arrays
            $imagePathsToStore[1], $latitudesToStore[1], $longitudesToStore[1],
            $imagePathsToStore[2], $latitudesToStore[2], $longitudesToStore[2],
            $imagePathsToStore[3], $latitudesToStore[3], $longitudesToStore[3],
            $imagePathsToStore[4], $latitudesToStore[4], $longitudesToStore[4],

            // Bind the WHERE clause ID
            $current_id
        );

        // Execute the update
        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'यशस्वी',
                        text: 'माहिती यशस्वीरित्या अपडेट केली आहे.',
                        showConfirmButton: false, // Hide OK button
                        timer: 2000 // Auto close after 2 seconds
                    }).then(function() {
                        window.location.href = 'arogyaform_report.php'; // Redirect after timer
                    });
                  </script>";
        } else {
            $error_message = mysqli_stmt_error($stmt_update);
            mysqli_stmt_close($stmt_update);
            error_log("MySQL Update Error: " . $error_message); // Log error for debugging
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'त्रुटी',
                    text: 'माहिती अपडेट करू शकत नाही, कृपया पुन्हा प्रयत्न करा. त्रुटी: " . addslashes($error_message) . "',
                    showConfirmButton: true
                }).then(function() {
                    window.location.href = 'arogya_edit.php?id=$current_id'; // Stay on edit page
                });
              </script>";
        }
    } else {
        // Error preparing statement
        $error_message = mysqli_error($conn);
        error_log("MySQL Prepare Error: " . $error_message);
         echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Database त्रुटी',
                text: 'डेटाबेस क्वेरी तयार करताना त्रुटी आली. कृपया प्रशासकाशी संपर्क साधा.',
                showConfirmButton: true
            }).then(function() {
                window.location.href = 'arogya_edit.php?id=$current_id'; // Stay on edit page
            });
          </script>";
    }

}
?>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली - आरोग्य केंद्र भेट संपादन</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>

    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Public+Sans:300,400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <link rel="stylesheet" href="assets/css/fonts.min.css"> <!-- Font Awesome -->
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


    <style>
        /* Center the submit button */
        .card-action { text-align: center; }
        .form-check-label { margin-right: 15px; }
        .required-label::after { content: " *"; color: red; }
        .error-message { color: red; font-size: 0.8em; display: none; } /* Ensure it's hidden initially */
         /* --- Basic Validation Styles --- */
        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback { display: none; width: 100%; margin-top: 0.25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback,
        .form-group .invalid-feedback { /* Ensure feedback shows */
             display: block;
        }
        /* Make sure error message for radios appears */
        .form-group .invalid-feedback.radio-feedback {
             display: none; /* Hide initially */
             width: 100%;
             margin-top: 0.25rem;
             font-size: 80%;
             color: #dc3545;
         }
         .form-group.is-invalid .invalid-feedback.radio-feedback {
             display: block; /* Show when group has error */
         }

        /* --- Camera Styles --- */
        .location_status { font-size: 0.9em; margin-top: 5px; min-height: 20px; text-align: left; }
        .form-group label { margin-bottom: 0.5rem; }

        .camera_section {
            border: 1px dashed #ccc;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9; /* Slightly different background */
            border-radius: 0.25rem;
            position: relative; /* For absolute positioning if needed */
        }
        .camera_feed {
            width: 100%; /* Make video responsive */
            max-width: 320px; /* Limit max width */
            height: auto;
            display: none; /* Initially hidden */
            margin: 10px auto; /* Center horizontally */
            border: 1px solid #ccc;
            background-color: #eee; /* Placeholder bg */
            transform: scaleX(-1); /* Flip front camera horizontally */
        }
        /* Unflip back camera */
        .camera_feed.environment {
             transform: scaleX(1);
        }
        .photo_canvas { display: none; } /* Canvases are always hidden */

        .controls-preview-wrapper {
            display: flex;
            align-items: flex-start; /* Align items to top */
            gap: 10px; /* Space between controls and preview */
            margin-top: 5px;
            flex-wrap: wrap; /* Allow wrapping on small screens */
        }
        .camera-controls {
            flex-shrink: 0;
            display: flex;
            flex-wrap: wrap; /* Allow buttons to wrap */
            gap: 5px; /* Space between buttons */
        }
        .camera-controls .btn {
            margin-bottom: 5px; /* Ensure spacing when wrapped */
        }

        .photo_preview {
            max-width: 120px; /* Smaller preview */
            max-height: 90px;
            border: 1px solid #007bff;
            padding: 2px;
            display: none; /* Hidden initially */
            object-fit: contain;
            background-color: #eee;
            margin-top: 5px; /* Align with buttons */
        }

        .existing-image-display img {
            max-width: 100px;
            max-height: 100px;
            border: 1px solid #ddd;
            display: block;
            margin-left: 0;
            margin-top: 5px;
        }
         /* Mobile adjustments */
        @media (max-width: 767px) {
            .col-md-4, .col-md-6 { margin-bottom: 15px; }
            .form-check-inline { display: block; margin-bottom: 5px; }
            .controls-preview-wrapper { flex-direction: column; align-items: center; } /* Stack controls and preview */
            .camera-controls { justify-content: center; } /* Center buttons */
            .photo_preview { margin-top: 10px; }
            .camera_feed { max-width: 100%; } /* Make video full width on mobile */
        }
        .section-title .text-danger,
.section-title .toggle-icon {
    margin-left: 0;   /* कोई extra gap नहीं */
}
.form-check, .form-group {
    margin-bottom: 0;
    padding: 0px;
}

    </style>

</head>

<body>
    <div class="wrapper">

        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!-- Header-->
            <?php include('include/header.php'); ?>
            <!-- End Header-->
            <div class="container">
                <div class="page-inner">
                    <!-- <div class="page-header">
                        <h3 class="fw-bold mb-3">प्राथमिक आरोग्य केंद्र भेट संपादन</h3>
                          <ul class="breadcrumbs mb-3">
                            <li class="nav-home"><a href="index.php"><i class="icon-home"></i></a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item"><a href="arogyaform_report.php">आरोग्य केंद्र भेट अहवाल</a></li>
                             <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item">भेट संपादन (ID: <?php //echo htmlspecialchars($id); ?>)</li>
                         </ul> 
                    </div> -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">

                            <div class="back-button-container pt-3" style="padding-left: 20px;">
                                    <a href="<?php echo 'arogyaform_report.php'; ?>"
                                        class="btn btn-outline-primary d-flex align-items-center"
                                        style="max-width: 100px;">
                                        <i class="fas fa-arrow-left me-2"></i> मागे जा
                                    </a>
                                <div class="d-flex justify-content-center">
                                <div class="card-header">
                                    <div class="card-title heading-dot">प्राथमिक आरोग्य केंद्र भेट तपशील संपादित करा</div>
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
                                    
                                <div class="card-body">
                                    <!-- <form id="inspectionForm" action="arogya_upakendra_inspection_copydb1.php" method="post" enctype="multipart/form-data" novalidate> -->
                                        <form id="inspectionForm" action="" method="post" enctype="multipart/form-data" >
                                          <input type="hidden" name="form_id" value="<?php echo htmlspecialchars($id); ?>">
                                          
                                        <!-- Basic Info Section (Readonly) -->
                                        <div class="row">
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                   
                                                    <?php
                                                    $queryName  = mysqli_query($conn,"SELECT name,role FROM users WHERE user_id='{$arogyaData['inspection_officer']}'");
                                                    $fethName = mysqli_fetch_assoc($queryName);
                                                    ?>
                                                    <p class="form-control-static"> <label><b>अधिकारी/कर्मचाऱ्याचे नाव :</b> </label><?php echo htmlspecialchars($fethName ['name'] ?? 'N/A');?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                   
                                                     <p class="form-control-static"><label><b>पदनाम:</b></label>&nbsp;<?php echo htmlspecialchars($fethName['role'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    
                                                     <p class="form-control-static"><label><b>तालुका:</b></label>&nbsp;<?php echo htmlspecialchars($arogyaData['taluka'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    
                                                     <p class="form-control-static"> <label><b>प्रकार :</b></label>&nbsp;<?php echo htmlspecialchars($arogyaData['kendra_type'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    
                                                     <p class="form-control-static"> <label><b>आरोग्य केंद्र:</b></label>&nbsp;<?php echo htmlspecialchars($arogyaData['arogya_kendra_name'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    
                                                    <p class="form-control-static"><label><b>भेटीचा दिनांक:</b></label>&nbsp;<?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    
                                                    <p class="form-control-static"><label><b>अपेक्षित भेटीचा दिनांक:</b></label>&nbsp;<?php echo isset($arogyaData['inspection_date']) ? htmlspecialchars(date('d-m-Y', strtotime($arogyaData['inspection_date']))) : 'N/A'; ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Editable Fields Section -->
                                         <hr>
                                         <h4 class="mt-3 mb-3 text-primary">भेट तपशील संपादित करा</h4>
                                         
                                      

                                         <!-- START: SECTION 1 -->
                                        <style>
    /* Card styling */
    .card {
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .section-title {
        padding: 12px;
        font-weight: bold;
        cursor: pointer;
        background: #f4f4f4;
        border-radius: 8px 8px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .toggle-icon {
        font-weight: bold;
        font-size: 20px;
    }
    .section-content {
        padding: 15px;
        display: none; /* hide by default */
    }
    
</style>

<div class="card">
    <div class="section-title" data-section="1">
    
        <div class="sub-section">1. Physical Infrastructure.</div>
        <span class="toggle-icon">+</span>
    </div>
    <div class="section-content" id="section-1">
        <div class="sub-section">1 Health facility easily accessible from nearestroad head <span class="text-danger"><b>*</b></span></div>
        <div class="form-group">
            <div class="radio-group">
                <label><input type="radio" name="healthFacility" value="yes" required> Yes</label>
                <label><input type="radio" name="healthFacility" value="no" required> No</label>
            </div>
             <div class="sub-section">2.Functioning in Govt building. <span class="text-danger"><b>*</b></span></div>
                                            <div class="form-group"> <!-- Group for Lokhandi Darwaja -->
                                                
                                                 <div class="radio-group" >
                                                    <label><input type="radio" name="Functioning" value="yes" required <?php echo ($isUpdate && ($schoolData['Functioning'] ?? '') === 'yes') ? 'checked' : ''; ?>>Yes</label>
                                                    <label><input type="radio" name="Functioning" value="no" required <?php echo ($isUpdate && ($schoolData['Functioning'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                                </div>
                                            </div>
                                             

                                         

                                         <div class="sub-section">3. Building in good condition. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Builiding" value="yes" required <?php echo ($isUpdate && ($schoolData['Builiding'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Builiding" value="no" required <?php echo ($isUpdate && ($schoolData['Builiding'] ?? '') === 'no') ? 'checked' : ''; ?>> No </label>
                                            </div>
                                          </div>
                                           

                                         <div class="sub-section">4.Staff Quarters for MOs available. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Staff" value="yes" required <?php echo ($isUpdate && ($schoolData['Staff'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Staff" value="no" required <?php echo ($isUpdate && ($schoolData['Staff'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                           

                                        
                                         <div class="sub-section">5.Staff Quarters for SNs available. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Quarters" value="yes" required <?php echo ($isUpdate && ($schoolData['Quarters'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Quarters" value="no" required <?php echo ($isUpdate && ($schoolData['Quarters'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">6.Staff Quarters for other categories. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="categories" value="yes" required <?php echo ($isUpdate && ($schoolData['categories'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="categories" value="no" required <?php echo ($isUpdate && ($schoolData['categories'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">7.Electricity with power back up. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Electricity" value="yes" required <?php echo ($isUpdate && ($schoolData['Electricity'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Electricity" value="no" required <?php echo ($isUpdate && ($schoolData['Electricity'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">8.Running 24*7 water supply. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Running" value="yes" required <?php echo ($isUpdate && ($schoolData['Running'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Running" value="no" required <?php echo ($isUpdate && ($schoolData['Running'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">9. Clean Toilets separate for Male/Female.<span class="text-danger"><b>*</b></span> </div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Clean" value="yes" required <?php echo ($isUpdate && ($schoolData['Clean'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Clean" value="no" required <?php echo ($isUpdate && ($schoolData['Clean'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">10.Functional and clean labour Room.<span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="labour" value="yes" required <?php echo ($isUpdate && ($schoolData['labour'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="labour" value="no" required <?php echo ($isUpdate && ($schoolData['labour'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">11.Functional and clean toilet attached to labourroom.<span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="labourroom" value="yes" required <?php echo ($isUpdate && ($schoolData['labourroom'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="labourroom" value="no" required <?php echo ($isUpdate && ($schoolData['labourroom'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">12.Clean wards.<span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="wards" value="yes" required <?php echo ($isUpdate && ($schoolData['wards'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="wards" value="no" required <?php echo ($isUpdate && ($schoolData['wards'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">13.Separate Male and Female wards (at least byPartitions).<span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="Separate" value="yes" required <?php echo ($isUpdate && ($schoolData['Separate'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Separate" value="no" required <?php echo ($isUpdate && ($schoolData['Separate'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">14.Availability of complaint/suggestion box.<span class="text-danger"><b>*</b></span> </div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="box" value="yes" required <?php echo ($isUpdate && ($schoolData['box'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="box" value="no" required <?php echo ($isUpdate && ($schoolData['box'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>
                                          <div class="sub-section">15.Availability of mechanisms for wastemanagement. <span class="text-danger"><b>*</b></span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="mechanisms" value="yes" required <?php echo ($isUpdate && ($schoolData['mechanisms'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="mechanisms" value="no" required <?php echo ($isUpdate && ($schoolData['mechanisms'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                          </div>

           
        </div>
        <!-- add your remaining questions here... -->
    </div>
</div>


                                     <!-- END: SECTION 1 -->
                 <div class="card">
                                     <!-- START: SECTION 2 -->
<div class="section-title" data-section="2">
 <div class="sub-section">2. Essential Supplies.</div>

    <span class="toggle-icon">+</span>
</div>

                                     <div class="section-content" id="section-2">
                                          <!-- Repeat pattern: .form-group > .radio-group + .error-msg -->
                                          <!-- Repeat pattern: .form-row.textarea-row > div > textarea + .error-msg -->
                                        <div class="sub-section">1. Pregnancy testing Kits. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="testing" value="yes" required <?php echo ($isUpdate && ($schoolData['testing'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="testing" value="no" required <?php echo ($isUpdate && ($schoolData['testing'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        

                                        <div class="sub-section">2. Urine albumin and sugar testing kit. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="albumin" value="yes" required <?php echo ($isUpdate && ($schoolData['albumin'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="albumin" value="no" required <?php echo ($isUpdate && ($schoolData['albumin'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                     

                                        <div class="sub-section">3.OCPs. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="OCPs" value="yes" required <?php echo ($isUpdate && ($schoolData['OCPs'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="OCPs" value="no" required <?php echo ($isUpdate && ($schoolData['OCPs'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        <div class="sub-section">4.EC pills. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="pills" value="yes" required <?php echo ($isUpdate && ($schoolData['pills '] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="pills" value="no" required <?php echo ($isUpdate && ($schoolData['pills'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        <div class="sub-section">5.IUCDs. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="IUCDs" value="yes" required <?php echo ($isUpdate && ($schoolData['IUCDs'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="IUCDs" value="no" required <?php echo ($isUpdate && ($schoolData['IUCDs'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        <div class="sub-section">6.Sanitary napkins. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="napkins" value="yes" required <?php echo ($isUpdate && ($schoolData['napkins'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="napkins" value="no" required <?php echo ($isUpdate && ($schoolData['napkins'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                    </div>
                 </div>
                                    <!-- END: SECTION 2 -->

                                    <!-- START: SECTION 3 -->
                                     <div class="card">
                                    <div class="section-title" data-section="3"   style= "margin-left: 3px;">3. Essential Drugs and Supplies.<span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-3">
                                        <div class="sub-section">1.  Essential Drugs availability. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="availability" value="yes" required <?php echo ($isUpdate && ($schoolData['availability'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="availability" value="no" required <?php echo ($isUpdate && ($schoolData['availability'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        

                                        <div class="sub-section">2.IFA tablets. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="IFA" value="yes" required <?php echo ($isUpdate && ($schoolData['IFA'] ?? '') === 'yes') ? 'checked' : ''; ?>>Yes</label>
                                                <label><input type="radio" name="IFA" value="no" required <?php echo ($isUpdate && ($schoolData['IFA'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        

                                        <div class="sub-section">3.IFA tablets (blue). <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="blue" value="yes" required <?php echo ($isUpdate && ($schoolData['blue'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="blue" value="no" required <?php echo ($isUpdate && ($schoolData['blue'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                            
                                        <div class="sub-section">4. IFA syrup with dispenser. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="syrup" value="yes" required <?php echo ($isUpdate && ($schoolData['syrup'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="syrup" value="no" required <?php echo ($isUpdate && ($schoolData['syrup'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="sub-section">5.Vit A syrup . <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="swachhata_sadhane_available" value="yes" required <?php echo ($isUpdate && ($schoolData['swachhata_sadhane_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="swachhata_sadhane_available" value="no" required <?php echo ($isUpdate && ($schoolData['swachhata_sadhane_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="sub-section">6.ORS packets. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="ORS" value="yes" required <?php echo ($isUpdate && ($schoolData['ORS'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="ORS" value="no" required <?php echo ($isUpdate && ($schoolData['ORS'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                      
                                        
                                        <div class="sub-section">7. Inj Magnesium Sulphate. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Sulphate" value="yes" required <?php echo ($isUpdate && ($schoolData['Sulphate'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Sulphate" value="no" required <?php echo ($isUpdate && ($schoolData['Sulphate'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                       
                                        
                                        <div class="sub-section">8.Inj Oxytocin. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Oxytocin" value="yes" required <?php echo ($isUpdate && ($schoolData['Oxytocin'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Oxytocin" value="no" required <?php echo ($isUpdate && ($schoolData['Oxytocin'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="sub-section">9. Availability of antibiotics. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="antibiotics" value="yes" required <?php echo ($isUpdate && ($schoolData['antibiotics'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="antibiotics" value="no" required <?php echo ($isUpdate && ($schoolData['antibiotics'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                       
                                        
                                        <div class="sub-section">10..Drugs for hypertension, Diabetes,common ailments e.g PCM,metronidazole, anti-allergic drugs etc. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Diabetes" value="yes" required <?php echo ($isUpdate && ($schoolData['Diabetes'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Diabetes" value="no" required <?php echo ($isUpdate && ($schoolData['Diabetes'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="sub-section">11.Adequate Vaccine Stock available. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Vaccine" value="yes" required <?php echo ($isUpdate && ($schoolData['Vaccine'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Vaccine" value="no" required <?php echo ($isUpdate && ($schoolData['Vaccine'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        <div class="sub-section">12. Pregnancy testing kits. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="testingkit" value="yes" required <?php echo ($isUpdate && ($schoolData['testingkit'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="testingkit" value="no" required <?php echo ($isUpdate && ($schoolData['testingkit'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="sub-section">13. Urine albumin and sugar testing kit. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="sugar" value="yes" required <?php echo ($isUpdate && ($schoolData['sugar'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="sugar" value="no" required <?php echo ($isUpdate && ($schoolData['sugar'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                       
                                        
                                        <div class="sub-section">14. OCPs. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="ocps1" value="yes" required <?php echo ($isUpdate && ($schoolData['ocps1'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="ocps1" value="no" required <?php echo ($isUpdate && ($schoolData['ocps1'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="sub-section">15. EC pills. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="pills1" value="yes" required <?php echo ($isUpdate && ($schoolData['pills1'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="pills1" value="no" required <?php echo ($isUpdate && ($schoolData['pills1'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                      
                                        
                                        <div class="sub-section">16. IUCDs. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="IUCDs1" value="yes" required <?php echo ($isUpdate && ($schoolData['IUCDs1'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="IUCDs1" value="no" required <?php echo ($isUpdate && ($schoolData['IUCDs1'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                                     <div class="sub-section">17. Sanitary napkins. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="napkins1" value="yes" required <?php echo ($isUpdate && ($schoolData['napkins1'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="napkins1" value="no" required <?php echo ($isUpdate && ($schoolData['napkins1'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        </div>
                                     </div>

                                  
                        
                                    <!-- END: SECTION 3 -->

                                     <!-- START: SECTION 4 -->
                                      <div class="card">
                                    <div class="section-title" data-section="4">4.IEC display &nbsp;.<span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-4">
                                        <div class="sub-section">1. Approach roads have directions tothe health facility. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="roads" value="yes" required <?php echo ($isUpdate && ($schoolData['roads'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="roads" value="no" required <?php echo ($isUpdate && ($schoolData['roads'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                       

                                        <div class="sub-section">2. Citizen Charter. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Citizen" value="yes" required <?php echo ($isUpdate && ($schoolData['Citizen'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Citizen" value="no" required <?php echo ($isUpdate && ($schoolData['Citizen'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>


                                        <div class="sub-section">3. Timings of the Health Facility. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Timings" value="yes" required <?php echo ($isUpdate && ($schoolData['Timings'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Timings" value="no" required <?php echo ($isUpdate && ($schoolData['Timings'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                       


                                        <div class="sub-section">4. List of services available. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="services" value="yes" required <?php echo ($isUpdate && ($schoolData['services'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="services" value="no" required <?php echo ($isUpdate && ($schoolData['services'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                         
                                      

                                        <div class="sub-section">5.Protocol Posters. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Posters" value="yes" required <?php echo ($isUpdate && ($schoolData['Posters'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Posters" value="no" required <?php echo ($isUpdate && ($schoolData['Posters'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                         
                                        <div class="sub-section">6.JSSK entitlements. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="JSSK" value="yes" required <?php echo ($isUpdate && ($schoolData['JSSK'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="JSSK" value="no" required <?php echo ($isUpdate && ($schoolData['JSSK'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        <div class="sub-section">7.Immunization Schedule. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Schedule" value="yes" required <?php echo ($isUpdate && ($schoolData['Schedule'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Schedule" value="no" required <?php echo ($isUpdate && ($schoolData['Schedule'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        <div class="sub-section">8.JSY entitlements. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="entitlements" value="yes" required <?php echo ($isUpdate && ($schoolData['entitlements'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="entitlements" value="no" required <?php echo ($isUpdate && ($schoolData['pani_pipe_fitting_avastha_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                       
                                        <div class="sub-section">9.Other related IEC material. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Other" value="yes" required <?php echo ($isUpdate && ($schoolData['Other'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Other" value="no" required <?php echo ($isUpdate && ($schoolData['Other'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        
                     
                                        
                                    </div>
                                      </div>

                                               
                                    <!-- END: SECTION 4 -->

                                     <!-- START: SECTION 5 -->
                                      <div class="card">
                                     <div class="section-title" data-section="5">5. Human Resource.<span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-5">
                                        <div class="table-responsive">
                                 <style>
table {    
    border-collapse: collapse;
    width: 100%;
    border: 2px solid black; /* बाहेरील बॉर्डर */
}
table th, table td {
    border: 1px solid black; /* सेल बॉर्डर */
    padding: 8px;
    text-align: center;
}
.input-group input {
    text-align: center;   /* text inside input center */
    width: 120px;         /* fixed width */
    border-radius: 4px;
    display: block;       /* block बनाओ */
    margin: 0 auto;       /* horizontally center */
}


</style>
<table>
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>Category</th>
            <th>Numbers</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>MO<span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="anmNumber" id="anmNumber" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>SNs/ GNMs <span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="twoanmNumber" id="twoanmNumber" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>ANM <span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="mpwmale" id="mpwmale" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>LTs<span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="otherai" id="otherai" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td>Pharmacist<span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="pharmacist" id="pharmacist" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                </div>
            </td>
        </tr>
        <tr>
            <td>6</td>
            <td>LHV/PHN <span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="PHN" id="PHN" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
        <tr>
            <td>7</td>
            <td>Others <span class="text-danger"><b>*</b></span></td>
            <td>
                <div class="input-group">
                    <input type="number" name="others1" id="others1" min="0" 
                           oninput="this.value=this.value.replace(/[^0-9]/g,'');" required>
                </div>
            </td>
        </tr>
    </tbody>
</table>

</table>
<br>
<div class="row">
    <div class="col-md-6">
<div class="input-group">
<lable>Remark</lable>
<textarea class="form-control" name="humanShera"></textarea>
</div>
</div>
</div>

                                    </div>
                                    
                                     </div>
                                      </div>
                                     <!-- END: SECTION 5 -->

                                     <!-- START: SECTION 6 -->
                                      <div class="card">

    <div class="section-title" data-section="6">6.Equipment &nbsp;.<span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-6">
                                        <div class="sub-section">1. Functional BP Instrument and Stethoscope.<span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="BP" value="yes" required <?php echo ($isUpdate && ($schoolData['BP'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="BP" value="no" required <?php echo ($isUpdate && ($schoolData['BP'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                        <!-- <div class="form-row textarea-row" data-controlled-by="electric_fitting_available" style="display: none;">
                                            <div>
                                                <label for="electric_fitting_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="electric_fitting_findings" name="electric_fitting_findings" class="form-control"><?php echo htmlspecialchars($schoolData['electric_fitting_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="electric_fitting_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="electric_fitting_action_taken" name="electric_fitting_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['electric_fitting_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div> -->

                                        <div class="sub-section">2. Functional ILR and Deep Freezer. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="ILR" value="yes" required <?php echo ($isUpdate && ($schoolData['ILR'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="ILR" value="no" required <?php echo ($isUpdate && ($schoolData['ILR'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                      

                                        <div class="sub-section">3. Functional Deep Freezer. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="Freezer1" value="yes" required <?php echo ($isUpdate && ($schoolData['Freezer1'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="Freezer1" value="no" required <?php echo ($isUpdate && ($schoolData['Freezer1'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>
                                         <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <textarea class="form-control" name="remark1"></textarea>
            </div>
        </div>
    </div>
   
    
</div>
                                      </div>



                                    

                                    <!-- START: SECTION 7 -->
                                     <div class="card">
                                  <div class="section-title" data-section="7">7. VI: Service Delivery in the last two quarters &nbsp;.
    <span class="toggle-icon">+</span>
</div>

<div class="section-content" id="section-7"> <!-- FIXED ID -->
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            border: 2px solid black; /* बाहेरील बॉर्डर */
        }
        table th, table td {
            border: 1px solid black; /* सेल बॉर्डर */
            padding: 8px;
            text-align: center;
        }
    </style>

  <table>
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>Service Utilization Parameter</th>
            <th>Q1</th>
            <th>Q2</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>1</td><td>OPD <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="OPD1" min="0" step="1" required></td>
            <td><input type="number" name="OPD2" min="0" step="1" required></td>
            <td><input type="text" name="OPD3" maxlength="200" required></td>
        </tr>
        <tr><td>2</td><td>OPD <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="OPD4" min="0" step="1" required></td>
            <td><input type="number" name="OPD5" min="0" step="1" required></td>
            <td><input type="text" name="OPD6" maxlength="200" required></td>
        </tr>
        <tr><td>3</td><td>Total ANC Registration <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="Registration1" min="0" step="1" required></td>
            <td><input type="number" name="Registration2" min="0" step="1" required></td>
            <td><input type="text" name="Registration3" maxlength="200" required></td>
        </tr>
        <tr><td>4</td><td>ANC Registration 12 Weeks <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="ANC1" min="0" step="1" required></td>
            <td><input type="number" name="ANC2" min="0" step="1" required></td>
            <td><input type="text" name="ANC3" maxlength="200" required></td>
        </tr>
        <tr><td>5</td><td>No. of pregnant women given IFA <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="delivery1" min="0" step="1" required></td>
            <td><input type="number" name="delivery2" min="0" step="1" required></td>
            <td><input type="text" name="delivery3" maxlength="200" required></td>
        </tr>
        <tr><td>6</td><td>Total Deliveries conducted <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="conducted1" min="0" step="1" required></td>
            <td><input type="number" name="conducted2" min="0" step="1" required></td>
            <td><input type="text" name="conducted3" maxlength="200" required></td>
        </tr>
        <tr><td>7</td><td>No. of pregnant women referred <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="weighadult1" min="0" step="1" required></td>
            <td><input type="number" name="weighadult2" min="0" step="1" required></td>
            <td><input type="text" name="weighadult3" maxlength="200" required></td>
        </tr>
        <tr><td>8</td><td>No. of IUCD Insertions <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="Insertions1" min="0" step="1" required></td>
            <td><input type="number" name="Insertions2" min="0" step="1" required></td>
            <td><input type="text" name="Insertions3" maxlength="200" required></td>
        </tr>
        <tr><td>9</td><td>No. of Tubectomy <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="Tubectomy1" min="0" step="1" required></td>
            <td><input type="number" name="Tubectomy2" min="0" step="1" required></td>
            <td><input type="text" name="Tubectomy3" maxlength="200" required></td>
        </tr>
        <tr><td>10</td><td>No. of Vasectomy <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="Vasectomy1" min="0" step="1" required></td>
            <td><input type="number" name="Vasectomy2" min="0" step="1" required></td>
            <td><input type="text" name="Vasectomy3" maxlength="200" required></td>
        </tr>
        <tr><td>11</td><td>No. of Minilap <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="Minilap1" min="0" step="1" required></td>
            <td><input type="number" name="Minilap2" min="0" step="1" required></td>
            <td><input type="text" name="Minilap3" maxlength="200" required></td>
        </tr>
        <tr><td>12</td><td>No. of children fully immunized <span class="text-danger"><b>*</b></span></td>
            <td><input type="number" name="rbsk1" min="0" step="1" required></td>
            <td><input type="number" name="rbsk2" min="0" step="1" required></td>
            <td><input type="text" name="rbsk3" maxlength="200" required></td>
        </tr>

        <!-- YES/NO type questions -->
        <tr><td>13</td><td>All mothers initiated breast feeding within one hr of normal delivery <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q13" value="Yes" required>Yes</td>
            <td><input type="radio" name="q13" value="No" required>No</td>
            <td><input type="text" name="feeding" maxlength="200" required></td>
        </tr>
        <tr><td>14</td><td>Zero dose BCG, Hepatitis B and OPV given<span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q14" value="Yes" required>Yes</td>
            <td><input type="radio" name="q14" value="No" required>No</td>
            <td><input type="text" name="Hepatitis" maxlength="200" required></td>
        </tr>
        <tr><td>15</td><td>Counselling on IYCF done <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q15" value="Yes" required>Yes</td>
            <td><input type="radio" name="q15" value="No" required>No</td>
            <td><input type="text" name="IYCF" maxlength="200" required></td>
        </tr>
        <tr><td>16</td><td>Counselling on Family Planning done <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q16" value="Yes" required>Yes</td>
            <td><input type="radio" name="q16" value="No" required>No</td>
            <td><input type="text" name="Family" maxlength="200" required></td>
        </tr>
        <tr><td>17</td><td>Mothers asked to stay for 48 hrs <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q17" value="Yes" required>Yes</td>
            <td><input type="radio" name="q17" value="No" required>No</td>
            <td><input type="text" name="stay" maxlength="200" required></td>
        </tr>
        <tr><td>18</td><td>JSY payment being given before discharge<span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q18" value="Yes" required>Yes</td>
            <td><input type="radio" name="q18" value="No" required>No</td>
            <td><input type="text" name="discharge" maxlength="200" required></td>
        </tr>
        <tr><td>19</td><td>Mode of JSY payment (Cash / Cheque / Transfer) <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q19" value="Yes" required>Yes</td>
            <td><input type="radio" name="q19" value="No" required>No</td>
            <td><input type="text" name="Transfer" maxlength="200" required></td>
        </tr>
        <tr><td>20</td><td>Diet being provided free of charge <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q20" value="Yes" required>Yes</td>
            <td><input type="radio" name="q20" value="No" required>No</td>
            <td><input type="text" name="provided" maxlength="200" required></td>
        </tr>
        <tr><td>21</td><td>Maternal deaths, if any <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q21" value="Yes" required>Yes</td>
            <td><input type="radio" name="q21" value="No" required>No</td>
            <td><input type="text" name="Maternal" maxlength="200" required></td>
        </tr>
        <tr><td>22</td><td>Still births, if any <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q22" value="Yes" required>Yes</td>
            <td><input type="radio" name="q22" value="No" required>No</td>
            <td><input type="text" name="Still" maxlength="200" required></td>
        </tr>
        <tr><td>23</td><td>Neonatal deaths, if any <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q23" value="Yes" required>Yes</td>
            <td><input type="radio" name="q23" value="No" required>No</td>
            <td><input type="text" name="port" maxlength="200" required></td>
        </tr>
        <tr><td>24</td><td>Infant deaths, if any <span class="text-danger"><b>*</b></span></td>
            <td><input type="radio" name="q24" value="Yes" required>Yes</td>
            <td><input type="radio" name="q24" value="No" required>No</td>
            <td><input type="text" name="Infant" maxlength="200" required></td>
        </tr>
    </tbody>
</table>


    <br>
    
</div>
                                     </div>


                                   <!-- END: SECTION 7 -->

                                     <!-- START: SECTION 8 -->
<!-- SECTION 8 -->
    <div class="card">
    <div class="section-title" data-section="8">
        8.VIII: Record Maintenance &nbsp;.
        <span class="toggle-icon">+</span>
    </div>
    <div class="section-content" id="section-8">
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
                border: 2px solid black; /* बाहेरील बॉर्डर */
            }
            table th, table td {
                border: 1px solid black; /* सेल बॉर्डर */
                padding: 8px;
                text-align: center;
            }
        </style>

        <table>
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Record</th>
                    <th>Available,Updatedandcorrectlyfilled </th>
                    <th>Available but non-maintained</th> <!-- Changed duplicate Q1 -->
                    <th>Not Available</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>OPD Register <span class="text-danger"><b>*</b></span></td><td><input type="text" name="OPDRegister1"></td><td><input type="text" name="OPDRegister2" required></td><td><input type="text" name="OPDRegister3" required></td></tr>
                <tr><td>2</td><td>IPD Register <span class="text-danger"><b>*</b></span></td><td><input type="text" name="IPDRegister1"></td><td><input type="text" name="IPDRegister2" required></td><td><input type="text" name="IPDRegister3" required></td></tr>
                <tr><td>3</td><td>ANC Register <span class="text-danger"><b>*</b></span></td><td><input type="text" name="ANCRegister1"></td><td><input type="text" name="ANCRegister2" required></td><td><input type="text" name="ANCRegister3" required></td></tr>
                <tr><td>4</td><td>PNC Register <span class="text-danger"><b>*</b></span></td><td><input type="text" name="PNCRegister1"></td><td><input type="text" name="PNCRegister2" required></td><td><input type="text" name="PNCRegister3" required></td></tr>
                <tr><td>5</td><td>Line listing of severely anaemic pregnantwomen<span class="text-danger"><b>*</b></span></td><td><input type="text" name="pregnantwomen1" required></td><td><input type="text" name="pregnantwomen2" required></td><td><input type="text" name="pregnantwomen3" required></td></tr>
                <tr><td>6</td><td>Labour room register (DeliveryRegister)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="DeliveryRegister1" required></td><td><input type="text" name="DeliveryRegister2" required></td><td><input type="text" name="DeliveryRegister3" required></td></tr>
                <tr><td>7</td><td>Partographs <span class="text-danger"><b>*</b></span></td><td><input type="text" name="Partographs1" required></td><td><input type="text" name="Partographs2" required></td><td><input type="text" name="Partographs3" required></td></tr>
                <tr><td>8</td><td>OT Register<span class="text-danger"><b>*</b></span></td><td><input type="text" name="OTRegister1" required></td><td><input type="text" name="OTRegister2" required></td><td><input type="text" name="OTRegister3" required></td></tr>
                <tr><td>9</td><td>FP Register (R-3 Register)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="FPRegister1" required></td><td><input type="text" name="FPRegister2" required></td><td><input type="text" name="FPRegister3" required></td></tr>

                <tr><td>10</td><td>Updated Microplan (प्रपत्र-४)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="Microplan1" required></td><td><input type="text" name="Microplan2" required></td><td><input type="text" name="Microplan3" required></td></tr>
                <tr><td>11</td><td>Drug Stock Register<span class="text-danger"><b>*</b></span></td><td><input type="text" name="Stock1" required></td><td><input type="text" name="Stock2" required></td><td><input type="text" name="Stock3" required></td></tr>
                <tr><td>12</td><td>Referral Registers (In and Out)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="ReferralRegisters1" required></td><td><input type="text" name="ReferralRegisters2" required></td><td><input type="text" name="ReferralRegisters3" required></td></tr>
                <tr><td>13</td><td>Payments under JSY<span class="text-danger"><b>*</b></span></td><td><input type="text" name="underJSY1" required></td><td><input type="text" name="underJSY2" required></td><td><input type="text" name="underJSY3" required></td></tr>
                <tr><td>14</td><td>Untied funds expenditure (Check %expenditure)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="expenditure1" required></td><td><input type="text" name="expenditure2" required></td><td><input type="text" name="expenditure3" required></td></tr>
                <tr><td>15</td><td>Line listing of severely anemic pregnant women<span class="text-danger"><b>*</b></span></td><td><input type="text" name="severely1" required></td><td><input type="text" name="severely2" required></td><td><input type="text" name="severely3" required></td></tr>
                <tr><td>16</td><td>RKS expenditure (Check %expenditure)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="RKSexpenditure1" required></td><td><input type="text" name="RKSexpenditure2" required></td><td><input type="text" name="RKSexpenditure3" required></td></tr>
            
            </tbody>
        </table>

        <br>
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <label>Remark</label>
                    <textarea class="form-control" name="control1"></textarea>
                </div>
            </div>
        </div>
    </div>
    </div>
         
<!-- END: SECTION 8 -->

                                     <!-- START: SECTION 9 -->
<!-- SECTION 9 -->
 <div class="card">
<div class="section-title" data-section="9">
    9. Referral Linkages in last two quarters&nbsp;.
    <span class="toggle-icon">+</span>
</div>

<div class="section-content" id="section-9" style="display: none;">
    <style>
        #section-9 table {
            border-collapse: collapse;
            width: 100%;
            border: 2px solid black; /* Outer border */
        }
        #section-9 th, 
        #section-9 td {
            border: 1px solid black; /* Cell border */
            padding: 8px;
            text-align: center;
        }
    </style>

    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Record</th>
                <th>Mode of Transport (Specify Govt./ Pvt)</th>
                <th>No. of women transported during ANC/INC/PNC</th>
                <th>No. of sick infants transported</th>
                <th>Free/Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>Home to facility<span class="text-danger"><b>*</b></span></td><td><input type="text" name="facility1" required></td><td><input type="text" name="facility2" required></td><td><input type="text" name="facility3" required></td><td><input type="text" name="facility4" required></td></tr>
            <tr><td>2</td><td>Inter facility<span class="text-danger"><b>*</b></span></td><td><input type="text" name="Inter1" required></td><td><input type="text" name="Inter2" required></td><td><input type="text" name="Inter3" required></td><td><input type="text" name="Inter4" required></td></tr>
            <tr><td>3</td><td>Facility to Home (drop back)<span class="text-danger"><b>*</b></span></td><td><input type="text" name="dropback1" required></td><td><input type="text" name="dropback2" required></td><td><input type="text" name="dropback3" required></td><td><input type="text" name="dropback4" required></td></tr>
        
        </tbody>
    </table>

    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <textarea class="form-control" name="sec9_remark"></textarea>
            </div>
        </div>
    </div>
</div>
 </div>
<div class="section-title" data-section="10"> 10 .Other Services &nbsp;.<span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-10">
                                        <div class="sub-section">1. Lab Services availability. <span class="text-danger"><b>*</b></span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="LabServices" value="yes" required <?php echo ($isUpdate && ($schoolData['LabServices'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="LabServices" value="no" required <?php echo ($isUpdate && ($schoolData['LabServices'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                        </div>

                                 
                                    <div>
                                         <!-- Camera Sections -->
                                         <hr>
                                         <h4 class="mt-3 mb-3 text-primary">भेटीचे थेट फोटो <small>(नवीन फोटो घेतल्यास जुना फोटो बदलेल)</small></h4>
                                         <small class="form-text text-muted d-block text-center mb-3">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>

                                        <div class="row">
                                             <?php for ($i = 1; $i <= 2; $i++):
                                                 $existingImageVar = 'image_filename_' . $i;
                                                 $existingLatVar = 'latitude_' . $i;
                                                 $existingLonVar = 'longitude_' . $i;
                                                 $existingImagePath = isset($arogyaData[$existingImageVar]) && !empty($arogyaData[$existingImageVar])
                                                                         ? "uploads/visit_images/" . htmlspecialchars($arogyaData[$existingImageVar])
                                                                         : null;
                                                 $existingLat = $arogyaData[$existingLatVar] ?? '';
                                                 $existingLon = $arogyaData[$existingLonVar] ?? '';
                                                 $hasExistingImage = $existingImagePath ? true : false;
                                                 $hasExistingLocation = !empty($existingLat) && !empty($existingLon);
                                             ?>
                                             <div class="col-md-6 mb-3">
                                                 <div class="camera_section" id="camera_section_<?php echo $i; ?>">
                                                     <label class="font-weight-bold d-block mb-2">
                                                        फोटो <?php echo $i; ?>
                                                        <!-- <?php // Only require photo 1 if it doesn't already exist
                                                            $isRequired = ($i == 1 && !$hasExistingImage);
                                                        ?> -->
                                                         <span style="color: red;">*</span>
                                                     </label>

                                                     <!-- Individual Video and Canvas -->
                                                     <video id="camera_feed_<?php echo $i; ?>" class="camera_feed" playsinline muted></video>
                                                     <canvas id="photo_canvas_<?php echo $i; ?>" class="photo_canvas"></canvas>

                                                      <div class="controls-preview-wrapper" style="flex-direction: column">
                                                         <div class="camera-controls">
                                                              <button type="button" class="btn btn-info btn-sm start_camera" data-index="<?php echo $i; ?>" id="start_camera_<?php echo $i; ?>"> <i class="fas fa-camera"></i> कॅमेरा <?php echo $i; ?> सुरू</button>
                                                              <button type="button" class="btn btn-secondary btn-sm switch_camera" data-index="<?php echo $i; ?>" id="switch_camera_<?php echo $i; ?>" style="display: none;" title="कॅमेरा बदला (पुढील/मागील)"> <i class="fas fa-sync-alt"></i> बदला</button>
                                                              <button type="button" class="btn btn-success btn-sm capture_photo" data-index="<?php echo $i; ?>" id="capture_photo_<?php echo $i; ?>" style="display: none;" disabled> <i class="fas fa-camera-retro"></i> फोटो <?php echo $i; ?> कॅप्चर</button>
                                                              <button type="button" class="btn btn-warning btn-sm stop_camera" data-index="<?php echo $i; ?>" id="stop_camera_<?php echo $i; ?>" style="display: none;"> <i class="fas fa-stop-circle"></i> बंद</button>
                                                         </div>
                                                         <!-- Preview Image -->
                                                          <img class="photo_preview" id="photo_preview_<?php echo $i; ?>" src="#" alt="फोटो <?php echo $i; ?> प्रिव्ह्यू" />
                                                     </div>

                                                     <div class="location_status mt-2" id="location_status_<?php echo $i; ?>">
                                                        <?php if ($hasExistingLocation): ?>
                                                            <span class="text-muted"><i class="fas fa-map-marker-alt"></i> पूर्वीचे लोकेशन: <?php echo htmlspecialchars(number_format((float)$existingLat, 5)) . ', ' . htmlspecialchars(number_format((float)$existingLon, 5)); ?></span>
                                                        <?php endif; ?>
                                                     </div>

                                                     <!-- Show existing image -->
                                                      <?php if ($hasExistingImage): ?>
                                                         <div class="mt-2 existing-image-display">
                                                             <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                                                             <a href="<?php echo $existingImagePath; ?>" target="_blank" title="पूर्ण आकारात पहा">
                                                                <img src="<?php echo $existingImagePath; ?>" alt="Current Image <?php echo $i; ?>">
                                                             </a>
                                                         </div>
                                                      <?php endif; ?>

                                                     <!-- Hidden inputs -->
                                                     <input type="hidden" class="captured_image_data" id="image_filename_<?php echo $i; ?>" name="image_filename_<?php echo $i; ?>" required>
                                                     <input type="hidden" class="latitude <?php echo ($hasExistingLocation ? '' : 'location-required'); // Add class if location needed ?>" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($existingLat); ?>" required>
                                                     <input type="hidden" class="longitude <?php echo ($hasExistingLocation ? '' : 'location-required'); ?>" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($existingLon); ?>" required>

                                                     <!-- Validation Feedback -->
                                                     <div class="invalid-feedback photo-feedback" id="photo-feedback_<?php echo $i; ?>">कृपया फोटो <?php echo $i; ?> फोटो आवश्यक आहे..</div>
                                                     <div class="invalid-feedback location-feedback" id="location-feedback_<?php echo $i; ?>">फोटो <?php echo $i; ?> साठी लोकेशन आवश्यक आहे.</div>
                                                 </div>
                                             </div>
                                             <?php endfor; ?>
                                        </div> <!-- End Camera Row -->
   </div>
</div>

<div class="card-action mt-4">
                                            <button class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);" type="submit" id="submitBtn"><i class="fas fa-save"></i> बदल जतन करा</button>
                                            <a href="arogyaform_report.php" class="btn btn-danger"><i class="fas fa-times"></i> रद्द करा</a>
                                        </div>
                                    </form>
                                    
                                        
                                    </form>
                                </div>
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
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <!-- <script src="assets/js/core/popper.min.js"></script> -->
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <!-- Datepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.mr.min.js"></script> <!-- Marathi locale -->

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // --- Radio buttons validation ---
document.querySelectorAll('input[type="radio"][required]').forEach(radio => {
    radio.closest('.form-group').classList.add('radio-required-group');
});

// Form submit वर radio validation
$('#inspectionForm').on('submit', function(e) {
    let isValid = true;

    // Clear previous radio errors
    $('.radio-error').hide();
    $('.form-group').removeClass('is-invalid');

    // Check each radio group
    $('.form-group').each(function() {
        const radios = $(this).find('input[type="radio"][required]');
        if (radios.length > 0) {
            const name = radios.attr('name');
            if ($(`input[name="${name}"]:checked`).length === 0) {
                isValid = false;
                $(this).addClass('is-invalid');
                $(this).find('.radio-error').show();
            }
        }
    });

    if (!isValid) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'अपूर्ण माहिती',
            text: 'कृपया सर्व लाल (*) चिन्ह असलेल्या प्रश्नांची उत्तरे द्या.',
        });
        // Scroll to first error
        $('.is-invalid').first().get(0)?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
    // --- Form Validation for Number Fields ---
    document.addEventListener("DOMContentLoaded", function () {
        const numberFields = [
            { id: "upkendra_sankhya", errorMsg: "उपकेंद्रांची संख्या ऋणात्मक असू शकत नाही." },
            { id: "gavanchi_sankhya", errorMsg: "गावांची संख्या ऋणात्मक असू शकत नाही." },
            { id: "opd_sankhya", errorMsg: "ओपीडी संख्या ऋणात्मक असू शकत नाही." },
            { id: "ipd_sankhya", errorMsg: "आयपीडी संख्या ऋणात्मक असू शकत नाही." },
            { id: "delivery_sankhya", errorMsg: "डिलिव्हरी संख्या ऋणात्मक असू शकत नाही." },
            { id: "kutumb_kalyan_shasrkriya", errorMsg: "कुटुंब कल्याण शस्त्रक्रियेची संख्या ऋणात्मक असू शकत नाही." },
            { id: "referral_sankhya", errorMsg: "रेफरल संख्या ऋणात्मक असू शकत नाही." }
        ];

        numberFields.forEach(field => {
            const input = document.getElementById(field.id);
            if (!input) return; // Skip if element not found

             const errorSpan = input.parentNode.querySelector(".error-message.invalid-feedback"); // Target the correct feedback span

            input.addEventListener("input", function () {
                const value = parseFloat(input.value);
                 // Validate only if not empty
                if (input.value !== '' && value < 0) {
                    input.classList.add("is-invalid");
                    if (errorSpan) {
                        errorSpan.textContent = field.errorMsg;
                        errorSpan.style.display = "block"; // Show error
                    }
                    // Optionally clear or set to 0
                    // input.value = '';
                } else {
                    input.classList.remove("is-invalid");
                     if (errorSpan) {
                        // Reset to default message if input is empty and required
                         if (input.value === '' && input.hasAttribute('required')) {
                             errorSpan.textContent = input.labels[0]?.textContent + ' आवश्यक आहे.'; // Default required message
                             // Don't hide if required and empty
                         } else {
                              errorSpan.style.display = "none"; // Hide if valid or not required and empty
                         }
                    }
                }
            });
             // Initial check on load for potentially invalid pre-filled values
             if (input.value !== '' && parseFloat(input.value) < 0) {
                 input.classList.add("is-invalid");
                  if (errorSpan) {
                     errorSpan.textContent = field.errorMsg;
                     errorSpan.style.display = "block";
                  }
             }

        });

         // --- Initialize Datepicker ---
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd', // Standard format
            autoclose: true,
            todayHighlight: true,
            // language: 'mr' // Enable Marathi locale if needed and included
        });

        // --- Initialize Select2 ---
        $('.searchable').select2({
             theme: "bootstrap" // Optional: Use Bootstrap theme for Select2
        });

    }); // End DOMContentLoaded


    // --- Camera and Geolocation Logic (Individual Cameras) ---
    const NUM_CAMERAS = 2;
    let activeStream = null;
    let activeStreamIndex = null; // Tracks which index's camera is active (1, 2, 3, or 4)
    let locationCaptured = {}; // Tracks location status per index: {1: true, 2: false, ...}
    let capturedCoords = {};   // Stores captured coords per index: {1: {lat:..., lon:...}, ...}
    let desiredFacingMode = {}; // Stores desired mode ('user' or 'environment') per index

    // Initialize desired facing mode on load
    for (let i = 1; i <= NUM_CAMERAS; i++) {
        desiredFacingMode[i] = 'environment'; // Default to back camera
    }

    // --- Geolocation Functions ---
    function showPosition(position, index) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        capturedCoords[index] = { lat: lat, lon: lon };

        $(`#latitude_${index}`).val(lat.toFixed(8));
        $(`#longitude_${index}`).val(lon.toFixed(8));

        const locationStatusDiv = $(`#location_status_${index}`);
        locationStatusDiv.html(`<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त: ${lat.toFixed(5)}, ${lon.toFixed(5)}</span>`);
        locationCaptured[index] = true;

        $(`#capture_photo_${index}`).prop('disabled', false); // Enable capture button

        // Clear validation state for location
        $(`#latitude_${index}, #longitude_${index}`).removeClass('is-invalid');
        $(`#location-feedback_${index}`).hide();
         // Remove helper class if present
        $(`#latitude_${index}, #longitude_${index}`).removeClass('location-required');
    }

    function showError(error, index) {
         let message = "लोकेशन मिळवताना अज्ञात त्रुटी.";
         switch(error.code) {
            case error.PERMISSION_DENIED: message = "लोकेशन परवानगी नाकारली."; break;
            case error.POSITION_UNAVAILABLE: message = "लोकेशन माहिती उपलब्ध नाही."; break;
            case error.TIMEOUT: message = "लोकेशन मिळण्यास जास्त वेळ लागत आहे."; break;
         }
         const locationStatusDiv = $(`#location_status_${index}`);
         locationStatusDiv.html(`<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी ${index}: ${message}</span>`);

         // Clear coords, mark as not captured, disable capture
         $(`#latitude_${index}`).val('');
         $(`#longitude_${index}`).val('');
         locationCaptured[index] = false;
         delete capturedCoords[index];
         $(`#capture_photo_${index}`).prop('disabled', true);
         // Add helper class back if needed
         $(`#latitude_${index}, #longitude_${index}`).addClass('location-required');


         Swal.fire({ icon: 'error', title: 'लोकेशन त्रुटी', text: message + ' फोटो ' + index + ' कॅप्चर करण्यासाठी लोकेशन आवश्यक आहे.' });
    }

    function getGeoLocation(index) {
        const locationStatusDiv = $(`#location_status_${index}`);
        locationStatusDiv.html(`<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन ${index} मिळवत आहे...</span>`);

        $(`#capture_photo_${index}`).prop('disabled', true); // Disable capture until location fetched
        locationCaptured[index] = false; // Reset status
        delete capturedCoords[index]; // Clear previous coords

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                pos => showPosition(pos, index),
                err => showError(err, index),
                { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 } // Increased timeout
            );
        } else {
             locationStatusDiv.html(`<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`);
             Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.' });
             locationCaptured[index] = false;
        }
    }

    // --- Camera Control Functions ---
    async function startCamera(index) {
        // 1. Stop any currently active camera stream first
        await stopCamera(); // Ensure previous stop completes

        // 2. Get elements specific to this index
        const videoElement = document.getElementById(`camera_feed_${index}`);
        const canvasElement = document.getElementById(`photo_canvas_${index}`);
        const switchButton = $(`#switch_camera_${index}`);
        const captureButton = $(`#capture_photo_${index}`);
        const stopButton = $(`#stop_camera_${index}`);
        const startButton = $(`#start_camera_${index}`);

        if (!videoElement) {
            console.error(`Video element for index ${index} not found!`);
            return;
        }

        // 3. Update button states for this index
        startButton.hide();
        captureButton.show().prop('disabled', true); // Show but disable until location
        stopButton.show();
        switchButton.show().prop('disabled', true); // Show switch button, disable initially

        // 4. Clear previous status/preview for this specific index
        $(`#location_status_${index}`).html(''); // Clear location status
        $(`#photo_preview_${index}`).hide().attr('src', '#'); // Hide preview
        // Don't clear existing image data here unless specifically intended
        // $(`#image_filename_${index}`).val('');

        // 5. Check browser support
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर कॅमेरा अॅक्सेसला सपोर्ट करत नाही.' });
            resetCameraButtons(index); // Reset buttons if support fails
            return;
        }

        // 6. Request camera stream using the desired facing mode
        const currentFacingMode = desiredFacingMode[index];
        videoElement.style.backgroundColor = '#ddd'; // Show loading bg
        videoElement.classList.toggle('environment', currentFacingMode === 'environment'); // Toggle class for CSS flip

        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: currentFacingMode },
                audio: false
            });

            activeStream = stream;
            activeStreamIndex = index; // Track which camera is active
            videoElement.srcObject = stream;
            videoElement.style.display = 'block'; // Show the video element
            videoElement.style.backgroundColor = 'transparent';
            await videoElement.play(); // Start playback and wait for it

            // 7. Check for multiple cameras *after* stream starts
            checkCameraCapabilities(index);

            // 8. Get Geolocation for this index
            getGeoLocation(index);

        } catch (err) {
            console.error(`Camera Error (Index ${index}, Mode: ${currentFacingMode}):`, err);
            let errorMsg = `कॅमेरा ${index} सुरू करण्यात अयशस्वी. `;
            if (err.name === 'NotAllowedError') {
                 errorMsg += 'कृपया कॅमेरा परवानगी तपासा.';
            } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                 errorMsg += 'या डिव्हाइसवर निर्दिष्ट कॅमेरा (पुढील/मागील) आढळला नाही.';
                 // Try switching mode automatically if one fails? (More complex)
            } else if (err.name === 'NotReadableError') {
                 errorMsg += 'हार्डवेअर त्रुटी किंवा दुसरा अनुप्रयोग कॅमेरा वापरत आहे.';
            } else {
                 errorMsg += err.message;
            }
            Swal.fire({ icon: 'error', title: 'कॅमेरा त्रुटी', text: errorMsg });
            await stopCamera(); // Clean up fully on error
        }
    } // End startCamera

    async function stopCamera() {
        return new Promise((resolve) => {
            if (activeStream) {
                 activeStream.getTracks().forEach(track => track.stop());
                 console.log("Stream stopped for index:", activeStreamIndex);
            }
            if (activeStreamIndex !== null) {
                 const videoElement = document.getElementById(`camera_feed_${activeStreamIndex}`);
                 if (videoElement) {
                    videoElement.style.display = 'none'; // Hide the video feed
                    videoElement.srcObject = null;
                    videoElement.style.backgroundColor = '#eee'; // Reset background
                 }
                 resetCameraButtons(activeStreamIndex); // Reset buttons for the stopped camera
            }
            // Reset global state
            activeStream = null;
            activeStreamIndex = null;
            resolve(); // Indicate completion
        });
    } // End stopCamera


   function capturePhoto(index) {
    const video = document.getElementById(`camera_feed_${index}`);
    const canvasElement = document.getElementById(`photo_canvas_${index}`);
    const preview = document.getElementById(`photo_preview_${index}`);
    const dataInput = document.getElementById(`image_filename_${index}`);

    const lat = document.getElementById(`latitude_${index}`).value;
    const lon = document.getElementById(`longitude_${index}`).value;

    // Set canvas size same as video feed
    canvasElement.width = video.videoWidth;
    canvasElement.height = video.videoHeight;

    const context = canvasElement.getContext("2d");

    // Draw camera frame on canvas
    context.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);

    // -------- START WATERMARK CODE --------

    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const dateStr = `${year}-${month}-${day}`;

    const timeStr = now.toLocaleTimeString('en-GB', {
        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
    });

    const lines = [
        "ZP Parbhani",
        `Date: ${dateStr}`,
        `Time: ${timeStr}`,
        `Lat: ${lat || 'N/A'}`,
        `Lon: ${lon || 'N/A'}`
    ];

    let fontSize = Math.round(canvasElement.height / 35);
    fontSize = Math.max(10, Math.min(fontSize, 18));

    context.font = `bold ${fontSize}px 'Lucida Console', Monaco, monospace`;
    context.textBaseline = "top";

    const padding = fontSize * 0.4;
    const margin = fontSize * 0.4;
    const lineHeight = fontSize * 1.25;

    let maxTextWidth = 0;
    lines.forEach(line => {
        const metrics = context.measureText(line);
        maxTextWidth = Math.max(maxTextWidth, metrics.width);
    });

    const boxWidth = maxTextWidth + padding * 2;
    const boxHeight = (lines.length * lineHeight) - (lineHeight - fontSize) + padding;

    const boxX = margin;
    const boxY = canvasElement.height - boxHeight - margin;

    context.fillStyle = "rgba(0,0,0,0.6)";
    context.fillRect(boxX, boxY, boxWidth, boxHeight);

    context.fillStyle = "white";
    let y = boxY + padding / 2;
    lines.forEach(line => {
        context.fillText(line, boxX + padding, y);
        y += lineHeight;
    });

    // -------- END WATERMARK CODE --------

    // Export final watermarked image
    const finalImage = canvasElement.toDataURL("image/jpeg", 0.9);
    preview.src = finalImage;
    preview.style.display = "block";
    dataInput.value = finalImage;

    // Mark form changed & close camera
    // document.getElementById(`keep_existing_image_${index}`).value = "0";
    // alert('plpl');
// resetCameraButtons

    stopCamera();
    // alert('index');
}

    function resetCameraButtons(index) {
        // Resets buttons for a specific index to the initial 'Start' state
        $(`#start_camera_${index}`).show();
        $(`#capture_photo_${index}`).hide().prop('disabled', true);
        $(`#stop_camera_${index}`).hide();
        $(`#switch_camera_${index}`).hide().prop('disabled', true); // Also hide and disable switch
    } // End resetCameraButtons

    async function checkCameraCapabilities(index) {
         const switchButton = $(`#switch_camera_${index}`);
         switchButton.prop('disabled', true); // Disable until check complete

         if (!navigator.mediaDevices || !navigator.mediaDevices.enumerateDevices) {
             console.warn("enumerateDevices not supported.");
             return; // Can't check, leave disabled or enable cautiously
         }

         try {
             const devices = await navigator.mediaDevices.enumerateDevices();
             const videoInputDevices = devices.filter(device => device.kind === 'videoinput');

             if (videoInputDevices.length > 1) {
                 console.log(`Index ${index}: Multiple cameras detected (${videoInputDevices.length}). Enabling switch.`);
                 switchButton.prop('disabled', false); // Enable switching
             } else {
                 console.log(`Index ${index}: Only one camera detected. Disabling switch.`);
                 switchButton.prop('disabled', true); // Keep disabled
             }
         } catch (err) {
             console.error("Error enumerating devices:", err);
             // Leave disabled on error
         }
    } // End checkCameraCapabilities

     // --- Event Listeners ---
    $(document).ready(function() {
        // Start Camera Button
        $('.start_camera').on('click', function() {
            const index = $(this).data('index');
            startCamera(index);
        });

        // Capture Photo Button
        $('.capture_photo').on('click', function() {
            const index = $(this).data('index');
            capturePhoto(index);
        });

        // Stop Camera Button
        $('.stop_camera').on('click', function() {
             // Stop button now directly calls stopCamera, which handles the active index
             stopCamera();
        });

        // Switch Camera Button
        $('.switch_camera').on('click', async function() {
            const index = $(this).data('index');

            // Ensure the correct camera is active before switching
            if (activeStreamIndex !== index || !activeStream) {
                 console.warn("Switch attempt on inactive camera section:", index);
                 return;
            }

            // Toggle desired mode
            desiredFacingMode[index] = (desiredFacingMode[index] === 'environment') ? 'user' : 'environment';
            console.log(`Index ${index}: Switched desired mode to ${desiredFacingMode[index]}`);

            // Stop current stream and restart with new mode
            // await stopCamera(); // stopCamera is called within startCamera now
            await startCamera(index);
        });


        // --- Form Submission Validation ---
        $('#inspectionForm').on('submit', function(e) {
            let isValid = true;
            let firstErrorElement = null;

            console.log("Form submission triggered. Starting validation...");

            // --- Helper Function to Mark Invalid ---
            function markInvalid(element, message, feedbackSelector) {
                isValid = false;
                $(element).addClass('is-invalid');
                const feedback = $(element).closest('.form-group, .camera_section').find(feedbackSelector);
                 if (feedback.length) {
                    feedback.text(message).show();
                 } else {
                      console.warn("Feedback element not found for:", element);
                 }
                if (!firstErrorElement) {
                     // Find the first visible element to scroll to (input, button, etc.)
                    if ($(element).is(':visible')) {
                        firstErrorElement = element;
                    } else {
                        // If element itself is hidden (like radio), find its label or group
                        firstErrorElement = $(element).closest('.form-group, .camera_section')[0];
                    }
                }
            }

            // --- Clear Previous Errors ---
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').hide();
            $('.camera_section').css('border-color', '#ccc'); // Reset border

             // --- Validate required text/number/select/textarea fields ---
             $('input[required], textarea[required], select[required]', this).each(function() {
                 const value = $(this).val();
                 const isEmpty = !value || (typeof value === 'string' && value.trim() === '') || ($(this).is('select') && value === '');
                 const isNegativeNumber = $(this).is('input[type="number"]') && parseFloat(value) < 0;

                if (isEmpty) {
                    markInvalid(this, (this.labels[0]?.textContent || 'हे क्षेत्र') + ' आवश्यक आहे.', '.invalid-feedback');
                 } else if (isNegativeNumber) {
                     markInvalid(this, (this.labels[0]?.textContent || 'हे क्षेत्र') + ' ऋणात्मक असू शकत नाही.', '.invalid-feedback.error-message');
                 }
            });

            // --- Validate required radio button groups ---
             $('.form-group').each(function() {
                const radios = $(this).find('input[type="radio"][required]');
                if (radios.length > 0) {
                    const groupName = radios.first().attr('name');
                    if ($(`input[name="${groupName}"]:checked`, this).length === 0) {
                        isValid = false; // Mark group as invalid
                        $(this).addClass('is-invalid'); // Add class to group
                        const feedback = $(this).find('.invalid-feedback.radio-feedback');
                        if (feedback.length) {
                            feedback.show();
                        } else {
                            console.warn("Radio feedback element missing for group:", groupName);
                        }
                         if (!firstErrorElement) firstErrorElement = $(this).find('label').first()[0]; // Target label for scroll
                    }
                }
            });


            // --- Validate Photos and Locations ---
             for (let i = 1; i <= NUM_CAMERAS; i++) {
                const imageDataInput = $(`#image_filename_${i}`);
                const latitudeInput = $(`#latitude_${i}`);
                const longitudeInput = $(`#longitude_${i}`);
                const cameraSection = $(`#camera_section_${i}`);
                const existingImage = cameraSection.find('.existing-image-display img').length > 0;

                const hasImageData = imageDataInput.val() !== '';
                const hasCoords = latitudeInput.val() !== '' && longitudeInput.val() !== '';

                // Requirement logic:
                // Photo 1 is required if no existing image exists.
                // Any photo *if captured* (hasImageData is true) requires location.
                // Any photo *if has existing image* requires location (unless location already exists).


                if (!hasImageData && !existingImage) {
                    markInvalid(imageDataInput[0], `फोटो ${i} आवश्यक आहे.`, '.photo-feedback');
                    cameraSection.css('border-color', 'red');
                }

                // Require location if photo exists (captured or previously uploaded)
                if ((hasImageData || existingImage) && !hasCoords) {
                    markInvalid(latitudeInput[0], `फोटो ${i} साठी लोकेशन आवश्यक आहे.`, '.location-feedback');
                    cameraSection.css('border-color', 'red');
                }


                // Check if location is missing WHEN there IS image data (new or existing)
                if (hasImageData || existingImage) {
                    if (!hasCoords) {
                         markInvalid(latitudeInput[0], `फोटो ${i} साठी लोकेशन आवश्यक आहे.`, '.location-feedback'); // Target lat input for marking
                         cameraSection.css('border-color', 'red');
                    }
                }
             }


            // --- Final Decision ---
            if (!isValid) {
                e.preventDefault(); // Prevent form submission
                console.log("Validation failed. First error element:", firstErrorElement);
                Swal.fire({
                    icon: 'error',
                    title: 'अपूर्ण माहिती',
                    text: 'कृपया सर्व आवश्यक (*) फील्ड भरा आणि आवश्यक फोटो व लोकेशन तपासा.',
                    confirmButtonText: 'ठीक आहे'
                });
                // Scroll to the first error element
                if (firstErrorElement) {
                    firstErrorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Optionally focus the element if it's an input/select
                    if ($(firstErrorElement).is('input, select, textarea')) {
                         $(firstErrorElement).focus();
                    } else if ($(firstErrorElement).hasClass('form-group')) {
                        // Focus the first input/radio inside the group
                        $(firstErrorElement).find('input, select, textarea').first().focus();
                    }
                }
            } else {
                console.log("Validation successful. Submitting form...");
                // Optional: Show a loading indicator
                $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> बदल जतन करत आहे...');
            }
        });

    }); // End $(document).ready

</script>
<script>
    document.querySelectorAll('.section-title').forEach(title => {
        title.addEventListener('click', function () {
            const content = this.nextElementSibling;
            const icon = this.querySelector('.toggle-icon');

            if (content.style.display === "block") {
                content.style.display = "none";
                icon.textContent = "+";
            } else {
                content.style.display = "block";
                icon.textContent = "−";
            }
        });
    });
</script>



</body>
</html>