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
// function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
//     if (empty($base64Data) || strpos($base64Data, 'base64,') === false) {
//         error_log("Invalid or empty base64 data provided.");
//         return false;
//     }

//     // Ensure directory exists and is writable
//     if (!file_exists($uploadDir)) {
//         if (!mkdir($uploadDir, 0777, true)) {
//             error_log("Failed to create directory: " . $uploadDir);
//             return false;
//         }
//     } elseif (!is_writable($uploadDir)) {
//         error_log("Directory not writable: " . $uploadDir);
//         // Attempt to make it writable (use with caution, might be a security risk)
//         // if (!chmod($uploadDir, 0777)) {
//         //     error_log("Failed to set directory permissions: " . $uploadDir);
//         //     return false;
//         // }
//         return false; // Fail if not writable for security
//     }

//     // Extract image data and type
//     $image_parts = explode(";base64,", $base64Data);
//     if (count($image_parts) !== 2) {
//         error_log("Invalid base64 string format.");
//         return false;
//     }
//     $image_type_aux = explode("image/", $image_parts[0]);
//     $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'jpeg'; // Default to jpeg
//     $allowed_types = ['jpeg', 'jpg', 'png', 'gif'];
//     $image_type_lower = strtolower($image_type);
//     if (!in_array($image_type_lower, $allowed_types)) {
//         error_log("Invalid image type: " . $image_type);
//         return false;
//     }
//     // Use the detected type for the extension
//     $image_ext = ($image_type_lower === 'jpeg') ? 'jpg' : $image_type_lower;


//     // Decode base64 string
//     $image_base64 = base64_decode($image_parts[1], true); // Use strict mode
//     if ($image_base64 === false) {
//         error_log("Failed to decode base64 string.");
//         return false;
//     }

//     // Generate unique filename
//     $fileName = uniqid('img_') . '.' . $image_ext; // Use correct extension
//     $filePath = rtrim($uploadDir, '/') . '/' . $fileName; // Ensure single slash

//     // Save the image file
//     if (file_put_contents($filePath, $image_base64) === false) {
//         error_log("Failed to save image file: " . $filePath . " Error: " . print_r(error_get_last(), true));
//         return false;
//     }

//     // Optional: Set permissions (safer than 777 on the directory)
//     chmod($filePath, 0644); // Read/Write for owner, Read for others

//     // Return the FULL PATH of the image, not just the filename
//     return realpath($filePath); // Key change here!  Get the absolute path.
// }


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
        if (strpos($key, 'captured_image_data_') === 0) {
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

    for ($i = 1; $i <= 4; $i++) {
        $imgKey = "captured_image_data_$i";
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

    } // End loop for images 1 to 4

    // --- Construct the SQL Query using prepared statements ---
    // The SQL string remains the same as your previous version
    $sql = "UPDATE `arogya_kendra_visit` SET
                `upkendra_sankhya` = ?, `gavanchi_sankhya` = ?, `HealthCenterAvailability247` = ?,
                `HealthCenterAvailabilityIPHS` = ?, `RKS_Sthapan` = ?, `RKS_Nondani` = ?,
                `RKS_Sabha_Niyamit` = ?, `RKS_Ekun_Sabha` = ?, `Executive_Meetings` = ?,
                `Government_Meetings` = ?, `bahya_parisara_swachata` = ?, `vruksharopan` = ?,
                `biomedical_waste_vyavastha` = ?, `pani_purvatha` = ?, `vidyut_purvatha` = ?,
                `vahan_chalu` = ?, `aushadhancha_satha` = ?, `vaidyakiya_adhikari_opd` = ?,
                `lasikaran_divas` = ?, `mahiti_adhikar_board` = ?, `sanrakshak_bhint` = ?,
                `lokseva_hakk_board` = ?, `vai_opd_diwas` = ?, `saha_rashtriya_aarogya` = ?,
                `rugnansathi_waiting` = ?, `delivery_kit` = ?, `baby_weight_machine` = ?,
                `cot_bed` = ?, `prasuti_kakshat_protocol` = ?, `emergency_tray` = ?,
                `adi_sirinj` = ?, `rugnana_kespaper` = ?, `baherun_aushadhi` = ?,
                `daily_expenditure` = ?, `kespaper_opd_fee` = ?, `weight_machine_bp` = ?,
                `delivery_room_swachata` = ?, `karmachari_ganveshat` = ?, `iec_material` = ?,
                `arv_asv_satha` = ?, `ort_corner` = ?, `pani_namune_tapasani` = ?,
                `opd_sankhya` = ?, `ipd_sankhya` = ?, `delivery_sankhya` = ?,
                `kutumb_kalyan_shasrkriya` = ?, `referral_sankhya` = ?, `takraar_pustika` = ?,
                `rugnanchya_natewaikansathi_suvidha` = ?, `parisarat_sathichya_aajarancha_pradurbhav` = ?,
                `mata_mrutyu_sandarbh` = ?, `24_taas_atyavashyak_seva` = ?, `paa_kendra_adiadchani` = ?,
                `paa_kendramadhye_nikami_vastu` = ?, `vaia_karmachari_atyavashyak_seva` = ?,
                `prashikshan_aavashyak_karmcharyache_naav` = ?, `drinking_water` = ?,
                `telephone` = ?, `generator_inverter` = ?, `vehicle` = ?, `computer_internet` = ?,
                `solar_water_heater` = ?,
                `image_filename_1` = ?, `latitude_1` = ?, `longitude_1` = ?,
                `image_filename_2` = ?, `latitude_2` = ?, `longitude_2` = ?,
                `image_filename_3` = ?, `latitude_3` = ?, `longitude_3` = ?,
                `image_filename_4` = ?, `latitude_4` = ?, `longitude_4` = ?,
                `status`='Completed'
            WHERE id = ?";

    // Prepare statement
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

    //     // --- Execute the update ---
    //     if (mysqli_stmt_execute($stmt_update)) {
    //          mysqli_stmt_close($stmt_update);
    //          // Set session message for success
    //          $_SESSION['message'] = 'माहिती यशस्वीरित्या अपडेट केली आहे.';
    //          $_SESSION['icon'] = 'success';
    //          header("Location: arogyaform_report.php"); // Redirect on success
    //          exit;
    //     } else {
    //         // Handle statement execution error
    //         $error_message = mysqli_stmt_error($stmt_update);
    //         mysqli_stmt_close($stmt_update);
    //         error_log("MySQL Update Execute Error: " . $error_message);
    //         $_SESSION['message'] = "माहिती अपडेट करताना त्रुटी आली: " . $error_message;
    //         $_SESSION['icon'] = 'error';
    //         header("Location: arogya_edit.php?id=$current_id"); // Redirect back to edit
    //         exit;
    //     }
    // } else {
    //     // Handle statement preparation error
    //     $error_message = mysqli_error($conn);
    //     error_log("MySQL Prepare Error: " . $error_message);
    //     $_SESSION['message'] = "डेटाबेस क्वेरी तयार करताना त्रुटी आली.";
    //     $_SESSION['icon'] = 'error';
    //     header("Location: arogya_edit.php?id=$current_id"); // Redirect back to edit
    //     exit;
    // }
} // --- End of POST processing ---

// --- HTML Form Display (Keep your existing HTML form code here) ---

// // --- Form Submission Processing ---
// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     // --- Sanitize all POST data ---
//     function sanitize($conn, $data) {
//         // Allow empty strings, but trim others
//         return is_string($data) ? mysqli_real_escape_string($conn, trim($data)) : $data;
//     }

//     // Sanitize all expected POST fields (using loop or manually as before)
//     $sanitized_post = [];
//     foreach ($_POST as $key => $value) {
//         // Skip image data here, handle separately
//         if (strpos($key, 'captured_image_data_') === 0) {
//             continue;
//         }
//         $sanitized_post[$key] = sanitize($conn, $value);
//     }

//     // Extract sanitized values (makes code slightly cleaner)
//     $upkendra_sankhya = $sanitized_post["upkendra_sankhya"] ?? '';
//     $gavanchi_sankhya = $sanitized_post["gavanchi_sankhya"] ?? '';
//     $HealthCenterAvailability247 = $sanitized_post["HealthCenterAvailability247"] ?? '';
//     $HealthCenterAvailabilityIPHS = $sanitized_post["HealthCenterAvailabilityIPHS"] ?? '';
//     $RKS_Sthapan = $sanitized_post["RKS_Sthapan"] ?? '';
//     $RKS_Nondani = $sanitized_post["RKS_Nondani"] ?? '';
//     $RKS_Sabha_Niyamit = $sanitized_post["RKS_Sabha_Niyamit"] ?? '';
//     $RKS_Ekun_Sabha = $sanitized_post["RKS_Ekun_Sabha"] ?? '';
//     $Executive_Meetings = $sanitized_post["Executive_Meetings"] ?? '';
//     $Government_Meetings = $sanitized_post["Government_Meetings"] ?? '';
//     $bahya_parisara_swachata = $sanitized_post["bahya_parisara_swachata"] ?? '';
//     $vruksharopan = $sanitized_post["vruksharopan"] ?? '';
//     $biomedical_waste_vyavastha = $sanitized_post["biomedical_waste_vyavastha"] ?? '';
//     $pani_purvatha = $sanitized_post["pani_purvatha"] ?? '';
//     $vidyut_purvatha = $sanitized_post["vidyut_purvatha"] ?? '';
//     $vahan_chalu = $sanitized_post["vahan_chalu"] ?? '';
//     $aushadhancha_satha = $sanitized_post["aushadhancha_satha"] ?? '';
//     $vaidyakiya_adhikari_opd = $sanitized_post["vaidyakiya_adhikari_opd"] ?? '';
//     $lasikaran_divas = $sanitized_post["lasikaran_divas"] ?? '';
//     $mahiti_adhikar_board = $sanitized_post["mahiti_adhikar_board"] ?? '';
//     $sanrakshak_bhint = $sanitized_post["sanrakshak_bhint"] ?? '';
//     $lokseva_hakk_board = $sanitized_post["lokseva_hakk_board"] ?? '';
//     $vai_opd_diwas = $sanitized_post["vai_opd_diwas"] ?? '';
//     $saha_rashtriya_aarogya = $sanitized_post["saha_rashtriya_aarogya"] ?? '';
//     $rugnansathi_waiting = $sanitized_post["rugnansathi_waiting"] ?? '';
//     $delivery_kit = $sanitized_post["delivery_kit"] ?? '';
//     $baby_weight_machine = $sanitized_post["baby_weight_machine"] ?? '';
//     $cot_bed = $sanitized_post["cot_bed"] ?? '';
//     $prasuti_kakshat_protocol = $sanitized_post["prasuti_kakshat_protocol"] ?? '';
//     $emergency_tray = $sanitized_post["emergency_tray"] ?? '';
//     $adi_sirinj = $sanitized_post["adi_sirinj"] ?? '';
//     $rugnana_kespaper = $sanitized_post["rugnana_kespaper"] ?? '';
//     $baherun_aushadhi = $sanitized_post["baherun_aushadhi"] ?? '';
//     $daily_expenditure = $sanitized_post["daily_expenditure"] ?? '';
//     $kespaper_opd_fee = $sanitized_post["kespaper_opd_fee"] ?? '';
//     $weight_machine_bp = $sanitized_post["weight_machine_bp"] ?? '';
//     $delivery_room_swachata = $sanitized_post["delivery_room_swachata"] ?? '';
//     $karmachari_ganveshat = $sanitized_post["karmachari_ganveshat"] ?? '';
//     $iec_material = $sanitized_post["iec_material"] ?? '';
//     $arv_asv_satha = $sanitized_post["arv_asv_satha"] ?? '';
//     $ort_corner = $sanitized_post["ort_corner"] ?? '';
//     $pani_namune_tapasani = $sanitized_post["pani_namune_tapasani"] ?? '';
//     $opd_sankhya = $sanitized_post["opd_sankhya"] ?? '0'; // Default to 0 if empty
//     $ipd_sankhya = $sanitized_post["ipd_sankhya"] ?? '0';
//     $delivery_sankhya = $sanitized_post["delivery_sankhya"] ?? '0';
//     $kutumb_kalyan_shasrkriya = $sanitized_post["kutumb_kalyan_shasrkriya"] ?? '0';
//     $referral_sankhya = $sanitized_post["referral_sankhya"] ?? '0';
//     $takraar_pustika = $sanitized_post["takraar_pustika"] ?? '';
//     $rugnanchya_natewaikansathi_suvidha = $sanitized_post["rugnanchya_natewaikansathi_suvidha"] ?? '';
//     $parisarat_sathichya_aajarancha_pradurbhav = $sanitized_post["parisarat_sathichya_aajarancha_pradurbhav"] ?? '';
//     $mata_mrutyu_sandarbh = $sanitized_post["mata_mrutyu_sandarbh"] ?? '';
//     $taas_atyavashyak_seva = $sanitized_post["24_taas_atyavashyak_seva"] ?? ''; // Corrected name used in form
//     $paa_kendra_adiadchani = $sanitized_post["paa_kendra_adiadchani"] ?? '';
//     $paa_kendramadhye_nikami_vastu = $sanitized_post["paa_kendramadhye_nikami_vastu"] ?? '';
//     $vaia_karmachari_atyavashyak_seva = $sanitized_post["vaia_karmachari_atyavashyak_seva"] ?? '';
//     $prashikshan_aavashyak_karmcharyache_naav = $sanitized_post["prashikshan_aavashyak_karmcharyache_naav"] ?? '';
//     $drinking_water = $sanitized_post["drinking_water"] ?? '';
//     $telephone = $sanitized_post["telephone"] ?? '';
//     $generator_inverter = $sanitized_post["generator_inverter"] ?? '';
//     $vehicle = $sanitized_post["vehicle"] ?? '';
//     $computer_internet = $sanitized_post["computer_internet"] ?? '';
//     $solar_water_heater = $sanitized_post["solar_water_heater"] ?? '';

//     $current_id = $id; // Use the ID fetched earlier from GET

//     $updateImageClauses = []; // To build the SET clause for images/locations

//     for ($i = 1; $i <= 4; $i++) {
//         $imgKey = "captured_image_data_$i";
//         $latKey = "latitude_$i";
//         $lonKey = "longitude_$i";

//         // Sanitize location data (already done via loop)
//         $latitude = $sanitized_post[$latKey] ?? ($arogyaData['latitude_'.$i] ?? null);
//         $longitude = $sanitized_post[$lonKey] ?? ($arogyaData['longitude_'.$i] ?? null);

//         $newFilename = null;
//         // Check if NEW base64 data was submitted for this image
//         if (!empty($_POST[$imgKey])) { // Use raw POST data for base64
//             $savedFilename = saveBase64Image($_POST[$imgKey]); // Pass raw base64 data
//             if ($savedFilename) {
//                 $newFilename = $savedFilename;  // This will now be the full path
//                 // Optional: Delete old image if it exists and a new one is uploaded
//                 $oldImage = $arogyaData['image_filename_'.$i] ?? null;
//                 if ($oldImage && file_exists($oldImage)) {  //Use the path for unlink
//                     unlink($oldImage);
//                 }
//             } else {
//                 // Handle image save failure
//                  $error_message = "फोटो $i जतन करण्यात अयशस्वी. कृपया फाइल परवानग्या आणि फोल्डर तपासा.";
//                  error_log("Image Save Failed: " . $error_message); // Log detailed error
//                  echo "<script>
//                     Swal.fire({
//                         icon: 'error',
//                         title: 'फोटो त्रुटी',
//                         text: '$error_message',
//                         showConfirmButton: true
//                     }).then(function() {
//                          window.location.href='arogya_edit.php?id=$current_id'; // Stay on edit page
//                     });
//                   </script>";
//                  exit(); // Stop execution if image fails
//             }
//         }

//         // Determine the filename to store in the database
//         $finalFilename = $newFilename ?? ($arogyaData['image_filename_'.$i] ?? ''); // Use new, fallback to existing

//         // Add to SQL update clauses only if there's a change or initial value
//         // Sanitize filenames and coordinates just before adding to SQL
//         $updateImageClauses[] = "`image_filename_$i`='" . sanitize($conn, $finalFilename) . "'"; // Store FULL PATH
//         $updateImageClauses[] = "`latitude_$i`='" . sanitize($conn, $latitude) . "'";
//         $updateImageClauses[] = "`longitude_$i`='" . sanitize($conn, $longitude) . "'";
//     }

//     // Construct the SQL Query using prepared statements for security
//     $sql = "UPDATE `arogya_kendra_visit` SET
//                 `upkendra_sankhya` = ?, `gavanchi_sankhya` = ?, `HealthCenterAvailability247` = ?,
//                 `HealthCenterAvailabilityIPHS` = ?, `RKS_Sthapan` = ?, `RKS_Nondani` = ?,
//                 `RKS_Sabha_Niyamit` = ?, `RKS_Ekun_Sabha` = ?, `Executive_Meetings` = ?,
//                 `Government_Meetings` = ?, `bahya_parisara_swachata` = ?, `vruksharopan` = ?,
//                 `biomedical_waste_vyavastha` = ?, `pani_purvatha` = ?, `vidyut_purvatha` = ?,
//                 `vahan_chalu` = ?, `aushadhancha_satha` = ?, `vaidyakiya_adhikari_opd` = ?,
//                 `lasikaran_divas` = ?, `mahiti_adhikar_board` = ?, `sanrakshak_bhint` = ?,
//                 `lokseva_hakk_board` = ?, `vai_opd_diwas` = ?, `saha_rashtriya_aarogya` = ?,
//                 `rugnansathi_waiting` = ?, `delivery_kit` = ?, `baby_weight_machine` = ?,
//                 `cot_bed` = ?, `prasuti_kakshat_protocol` = ?, `emergency_tray` = ?,
//                 `adi_sirinj` = ?, `rugnana_kespaper` = ?, `baherun_aushadhi` = ?,
//                 `daily_expenditure` = ?, `kespaper_opd_fee` = ?, `weight_machine_bp` = ?,
//                 `delivery_room_swachata` = ?, `karmachari_ganveshat` = ?, `iec_material` = ?,
//                 `arv_asv_satha` = ?, `ort_corner` = ?, `pani_namune_tapasani` = ?,
//                 `opd_sankhya` = ?, `ipd_sankhya` = ?, `delivery_sankhya` = ?,
//                 `kutumb_kalyan_shasrkriya` = ?, `referral_sankhya` = ?, `takraar_pustika` = ?,
//                 `rugnanchya_natewaikansathi_suvidha` = ?, `parisarat_sathichya_aajarancha_pradurbhav` = ?,
//                 `mata_mrutyu_sandarbh` = ?, `24_taas_atyavashyak_seva` = ?, `paa_kendra_adiadchani` = ?,
//                 `paa_kendramadhye_nikami_vastu` = ?, `vaia_karmachari_atyavashyak_seva` = ?,
//                 `prashikshan_aavashyak_karmcharyache_naav` = ?, `drinking_water` = ?,
//                 `telephone` = ?, `generator_inverter` = ?, `vehicle` = ?, `computer_internet` = ?,
//                 `solar_water_heater` = ?,
//                 `image_filename_1` = ?, `latitude_1` = ?, `longitude_1` = ?,
//                 `image_filename_2` = ?, `latitude_2` = ?, `longitude_2` = ?,
//                 `image_filename_3` = ?, `latitude_3` = ?, `longitude_3` = ?,
//                 `image_filename_4` = ?, `latitude_4` = ?, `longitude_4` = ?,
//                 `status`='Completed'
//             WHERE id = ?";

//     // Prepare statement
//     $stmt_update = mysqli_prepare($conn, $sql);

//     if ($stmt_update) {
//         // Dynamically build the types string and bind parameters
//         $types = str_repeat('s', 62); // 62 string/text fields initially
//         $types .= 'sds'; // img1, lat1, lon1
//         $types .= 'sds'; // img2, lat2, lon2
//         $types .= 'sds'; // img3, lat3, lon3
//         $types .= 'sds'; // img4, lat4, lon4
//         $types .= 'i'; // Where ID (integer)

//         // Extract image/location data again, ensuring order matches SQL
//         $img1 = sanitize($conn, $newFilename_1 ?? ($arogyaData['image_filename_1'] ?? ''));
//         $lat1 = sanitize($conn, $sanitized_post['latitude_1'] ?? ($arogyaData['latitude_1'] ?? null));
//         $lon1 = sanitize($conn, $sanitized_post['longitude_1'] ?? ($arogyaData['longitude_1'] ?? null));
//         $img2 = sanitize($conn, $newFilename_2 ?? ($arogyaData['image_filename_2'] ?? ''));
//         $lat2 = sanitize($conn, $sanitized_post['latitude_2'] ?? ($arogyaData['latitude_2'] ?? null));
//         $lon2 = sanitize($conn, $sanitized_post['longitude_2'] ?? ($arogyaData['longitude_2'] ?? null));
//         $img3 = sanitize($conn, $newFilename_3 ?? ($arogyaData['image_filename_3'] ?? ''));
//         $lat3 = sanitize($conn, $sanitized_post['latitude_3'] ?? ($arogyaData['latitude_3'] ?? null));
//         $lon3 = sanitize($conn, $sanitized_post['longitude_3'] ?? ($arogyaData['longitude_3'] ?? null));
//         $img4 = sanitize($conn, $newFilename_4 ?? ($arogyaData['image_filename_4'] ?? ''));
//         $lat4 = sanitize($conn, $sanitized_post['latitude_4'] ?? ($arogyaData['latitude_4'] ?? null));
//         $lon4 = sanitize($conn, $sanitized_post['longitude_4'] ?? ($arogyaData['longitude_4'] ?? null));


//         mysqli_stmt_bind_param($stmt_update, $types,
//             $upkendra_sankhya, $gavanchi_sankhya, $HealthCenterAvailability247, $HealthCenterAvailabilityIPHS,
//             $RKS_Sthapan, $RKS_Nondani, $RKS_Sabha_Niyamit, $RKS_Ekun_Sabha, $Executive_Meetings,
//             $Government_Meetings, $bahya_parisara_swachata, $vruksharopan, $biomedical_waste_vyavastha,
//             $pani_purvatha, $vidyut_purvatha, $vahan_chalu, $aushadhancha_satha, $vaidyakiya_adhikari_opd,
//             $lasikaran_divas, $mahiti_adhikar_board, $sanrakshak_bhint, $lokseva_hakk_board,
//             $vai_opd_diwas, $saha_rashtriya_aarogya, $rugnansathi_waiting, $delivery_kit,
//             $baby_weight_machine, $cot_bed, $prasuti_kakshat_protocol, $emergency_tray, $adi_sirinj,
//             $rugnana_kespaper, $baherun_aushadhi, $daily_expenditure, $kespaper_opd_fee,
//             $weight_machine_bp, $delivery_room_swachata, $karmachari_ganveshat, $iec_material,
//             $arv_asv_satha, $ort_corner, $pani_namune_tapasani, $opd_sankhya, $ipd_sankhya,
//             $delivery_sankhya, $kutumb_kalyan_shasrkriya, $referral_sankhya, $takraar_pustika,
//             $rugnanchya_natewaikansathi_suvidha, $parisarat_sathichya_aajarancha_pradurbhav,
//             $mata_mrutyu_sandarbh, $taas_atyavashyak_seva, $paa_kendra_adiadchani,
//             $paa_kendramadhye_nikami_vastu, $vaia_karmachari_atyavashyak_seva,
//             $prashikshan_aavashyak_karmcharyache_naav, $drinking_water, $telephone,
//             $generator_inverter, $vehicle, $computer_internet, $solar_water_heater,
//             $img1, $lat1, $lon1, // Image/Location 1
//             $img2, $lat2, $lon2, // Image/Location 2
//             $img3, $lat3, $lon3, 
//             $img4, $lat4, $lon4, 
//             $current_id 
//         );

//         // Execute the update
//         if (mysqli_stmt_execute($stmt_update)) {
//             mysqli_stmt_close($stmt_update);
//             echo "<script>
//                     Swal.fire({
//                         icon: 'success',
//                         title: 'यशस्वी',
//                         text: 'माहिती यशस्वीरित्या अपडेट केली आहे.',
//                         showConfirmButton: false, // Hide OK button
//                         timer: 2000 // Auto close after 2 seconds
//                     }).then(function() {
//                         window.location.href = 'arogyaform_report.php'; // Redirect after timer
//                     });
//                   </script>";
//         } else {
//             $error_message = mysqli_stmt_error($stmt_update);
//             mysqli_stmt_close($stmt_update);
//             error_log("MySQL Update Error: " . $error_message); // Log error for debugging
//             echo "<script>
//                 Swal.fire({
//                     icon: 'error',
//                     title: 'त्रुटी',
//                     text: 'माहिती अपडेट करू शकत नाही, कृपया पुन्हा प्रयत्न करा. त्रुटी: " . addslashes($error_message) . "',
//                     showConfirmButton: true
//                 }).then(function() {
//                     window.location.href = 'arogya_edit.php?id=$current_id'; // Stay on edit page
//                 });
//               </script>";
//         }
//     } else {
//         // Error preparing statement
//         $error_message = mysqli_error($conn);
//         error_log("MySQL Prepare Error: " . $error_message);
//          echo "<script>
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Database त्रुटी',
//                 text: 'डेटाबेस क्वेरी तयार करताना त्रुटी आली. कृपया प्रशासकाशी संपर्क साधा.',
//                 showConfirmButton: true
//             }).then(function() {
//                 window.location.href = 'arogya_edit.php?id=$current_id'; // Stay on edit page
//             });
//           </script>";
//     }
//     exit; // Important to prevent further HTML output after processing POST
// } // End of POST processing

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
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">प्राथमिक आरोग्य केंद्र भेट संपादन</h3>
                         <!-- <ul class="breadcrumbs mb-3">
                            <li class="nav-home"><a href="index.php"><i class="icon-home"></i></a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item"><a href="arogyaform_report.php">आरोग्य केंद्र भेट अहवाल</a></li>
                             <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item">भेट संपादन (ID: <?php echo htmlspecialchars($id); ?>)</li>
                         </ul> -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">प्राथमिक आरोग्य केंद्र भेट तपशील संपादित करा</div>
                                </div>
                                <div class="card-body">
                                    <form method="POST" enctype="multipart/form-data" id="tourForm" novalidate>
                                        <!-- Basic Info Section (Readonly) -->
                                        <div class="row">
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>अधिकारी/कर्मचाऱ्याचे नाव:</label>
                                                    <p class="form-control-static"><?php echo htmlspecialchars($arogyaData['inspection_officer'] ?? 'N/A');?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>पदनाम:</label>
                                                     <p class="form-control-static"><?php echo htmlspecialchars($arogyaData['officer_role'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>तालुका:</label>
                                                     <p class="form-control-static"><?php echo htmlspecialchars($arogyaData['taluka'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>आरोग्य केंद्र:</label>
                                                     <p class="form-control-static"><?php echo htmlspecialchars($arogyaData['arogya_kendra_name'] ?? 'N/A'); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>भेटीचा दिनांक:</label>
                                                    <p class="form-control-static"><?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>अपेक्षित भेटीचा दिनांक:</label>
                                                    <p class="form-control-static"><?php echo isset($arogyaData['inspection_date']) ? htmlspecialchars(date('d-m-Y', strtotime($arogyaData['inspection_date']))) : 'N/A'; ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Editable Fields Section -->
                                         <hr>
                                         <h4 class="mt-3 mb-3 text-primary">भेट तपशील संपादित करा</h4>

                                        <!-- Function to check radio buttons based on stored value -->
                                        <?php
                                        function is_checked($fieldName, $value, $data) {
                                            // Ensure the field exists and matches the value
                                            return isset($data[$fieldName]) && $data[$fieldName] === (string)$value ? 'checked' : '';
                                        }
                                        ?>

                                        <div class="row" style="align-items: center">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="upkendra_sankhya" class="required-label">उपकेंद्रांची संख्या</label>
                                                    <input type="number" class="form-control" id="upkendra_sankhya" min="0" name="upkendra_sankhya" placeholder="उपकेंद्रांची संख्या" required value="<?php echo htmlspecialchars($arogyaData['upkendra_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">उपकेंद्रांची संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gavanchi_sankhya" class="required-label">गावांची संख्या</label>
                                                    <input type="number" class="form-control" id="gavanchi_sankhya" min="0" name="gavanchi_sankhya" placeholder="गावांची संख्या" required value="<?php echo htmlspecialchars($arogyaData['gavanchi_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">गावांची संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>

                                            <!-- Function to generate radio groups -->
                                            <?php
                                            function generateRadioGroupEdit($label, $name, $data, $options = ['yes' => 'आहे', 'no' => 'नाही'], $required = true, $colClass = 'col-md-4') {
                                                echo '<div class="' . $colClass . '">';
                                                echo '    <div class="form-group">'; // Add form-group for structure
                                                echo '        <label class="' . ($required ? 'required-label' : '') . ' d-block">' . htmlspecialchars($label) . '</label>';
                                                echo '        <div>'; // Wrapper for radio buttons
                                                foreach ($options as $value => $text) {
                                                    echo '            <div class="form-check form-check-inline">';
                                                    echo '                <input class="form-check-input" type="radio" name="' . htmlspecialchars($name) . '" id="' . htmlspecialchars($name) . '_' . htmlspecialchars($value) . '" value="' . htmlspecialchars($value) . '" ' . ($required ? 'required' : '') . ' ' . is_checked($name, $value, $data) . '>';
                                                    echo '                <label class="form-check-label" for="' . htmlspecialchars($name) . '_' . htmlspecialchars($value) . '">' . htmlspecialchars($text) . '</label>';
                                                    echo '            </div>';
                                                }
                                                echo '        </div>';
                                                // Add a feedback div specific to radio groups
                                                echo '<div class="invalid-feedback radio-feedback">कृपया एक पर्याय निवडा.</div>';
                                                echo '    </div>'; // Close form-group
                                                echo '</div>';
                                            }
                                            ?>

                                            <!-- Radio Groups using the function -->
                                            <?php generateRadioGroupEdit("२४*७ प्राआकेंद्र", "HealthCenterAvailability247", $arogyaData); ?>
                                            <?php generateRadioGroupEdit("IPHS प्राआकेंद्र", "HealthCenterAvailabilityIPHS", $arogyaData); ?>
                                            <?php generateRadioGroupEdit("रुग्ण कल्याण स्थापन", "RKS_Sthapan", $arogyaData); ?>
                                            <?php generateRadioGroupEdit("रुग्ण कल्याण समिती नोंदणी", "RKS_Nondani", $arogyaData); ?>
                                            <?php generateRadioGroupEdit("रुग्ण कल्याण समितीची सभा नियमित होते?", "RKS_Sabha_Niyamit", $arogyaData, ['yes' => 'हो', 'no' => 'नाही']); ?>

                                             <!-- Meeting Counts -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="RKS_Ekun_Sabha" class="required-label">रुग्ण कल्याण समितीच्या एकूण सभा (२०२४-२५)</label>
                                                    <input type="text" class="form-control" id="RKS_Ekun_Sabha" name="RKS_Ekun_Sabha" placeholder="एकूण सभा" required value="<?php echo htmlspecialchars($arogyaData['RKS_Ekun_Sabha'] ?? ''); ?>">
                                                    <div class="invalid-feedback">सभांची संख्या आवश्यक आहे.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="Executive_Meetings" class="required-label">Executive committee Meetings</label>
                                                    <input type="text" class="form-control" id="Executive_Meetings" name="Executive_Meetings" placeholder="Meetings संख्या" required value="<?php echo htmlspecialchars($arogyaData['Executive_Meetings'] ?? ''); ?>">
                                                    <div class="invalid-feedback">Meetings संख्या आवश्यक आहे.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="Government_Meetings" class="required-label">Government Board Meetings</label>
                                                    <input type="text" class="form-control" id="Government_Meetings" name="Government_Meetings" placeholder="Meetings संख्या" required value="<?php echo htmlspecialchars($arogyaData['Government_Meetings'] ?? ''); ?>">
                                                    <div class="invalid-feedback">Meetings संख्या आवश्यक आहे.</div>
                                                </div>
                                            </div>

                                        </div> <!-- End row -->

                                        <!-- Radio Button Groups Section -->
                                        <div class="row">

                                            <h5 class="col-12 mt-3 text-secondary">संपूर्ण स्वच्छता अभियान</h5>
                                            <?php
                                            generateRadioGroupEdit("बाह्य परिसर स्वच्छता", "bahya_parisara_swachata", $arogyaData);
                                            generateRadioGroupEdit("वृक्षारोपण", "vruksharopan", $arogyaData);
                                            generateRadioGroupEdit("बायोमेडीकल वेस्ट व्यवस्था", "biomedical_waste_vyavastha", $arogyaData);
                                            generateRadioGroupEdit("पाणीपुरवठा", "pani_purvatha", $arogyaData);
                                            generateRadioGroupEdit("विध्युत पुरवठा विध्युत देयके प्रलंबीत", "vidyut_purvatha", $arogyaData);
                                            generateRadioGroupEdit("वाहन चालू", "vahan_chalu", $arogyaData);
                                            generateRadioGroupEdit("औषधांचा दैनंदिन साठा लिहला", "aushadhancha_satha", $arogyaData);
                                            generateRadioGroupEdit("वैद्यकिय अधिकाऱ्याचे ओ.पी.डी. चे दिवस लिहलेले", "vaidyakiya_adhikari_opd", $arogyaData);
                                            generateRadioGroupEdit("लसीकरण दिवस लिहलेले", "lasikaran_divas", $arogyaData);
                                            generateRadioGroupEdit("माहिती अधिकाराचा बोर्ड", "mahiti_adhikar_board", $arogyaData);
                                            generateRadioGroupEdit("संरक्षक भिंत", "sanrakshak_bhint", $arogyaData);
                                            generateRadioGroupEdit("लोकसेवा हक्क बोर्ड", "lokseva_hakk_board", $arogyaData);
                                            generateRadioGroupEdit("वै.अ. ओपीडी दिवस फिरतीचा कार्यक्रम/ए.टी.पी. दौरा रजिस्टर", "vai_opd_diwas", $arogyaData);
                                            generateRadioGroupEdit("सहा राष्ट्रीय आरोग्य कार्यक्रम मासिक आढावा बोर्ड", "saha_rashtriya_aarogya", $arogyaData);
                                            generateRadioGroupEdit("रुग्णांसाठी वेटिंगमध्ये बसण्याची सुविधा", "rugnansathi_waiting", $arogyaData);

                                            echo '<h5 class="col-12 mt-3 text-secondary">औषध वाटप कक्ष / प्रसुती कक्ष</h5>';
                                            generateRadioGroupEdit("डिलीव्हरी किट, भिंतीवरील घड्याळ, आहे का ?", "delivery_kit", $arogyaData);
                                            generateRadioGroupEdit("Baby Weight machine आहे का ?", "baby_weight_machine", $arogyaData);
                                            generateRadioGroupEdit("कॉट बेड, बेडशीट व्यवस्थित आहे का ?", "cot_bed", $arogyaData);
                                            generateRadioGroupEdit("प्रसुती कक्षात प्रोटोकॉल लावले आहेत का ?", "prasuti_kakshat_protocol", $arogyaData);
                                            generateRadioGroupEdit("Emergency Tray, O2 Cylender, Suction Machine, ७ Tray, ऑटोक्लेव्ह ग्लोज आहे का ?", "emergency_tray", $arogyaData);
                                            generateRadioGroupEdit("ए.डी. सिरिंज/निडल, ड्रेसिंग मटेरियल,ग्लोव्हज, सुचर ट्रे. इमर्जन्सी ट्रे", "adi_sirinj", $arogyaData);
                                            generateRadioGroupEdit("रुग्णांना केसपेपरवर लिहून दिल्याप्रमाणे औषधी दिली जातात", "rugnana_kespaper", $arogyaData);
                                            generateRadioGroupEdit("बाहेरून औषधी लिहून दिली जातात का ?", "baherun_aushadhi", $arogyaData);
                                            generateRadioGroupEdit("डेली एक्सपेंडीचर रजिस्टर आहे का ?", "daily_expenditure", $arogyaData);
                                            generateRadioGroupEdit("केसपेपर व ओपीडी फी जुळते का ?", "kespaper_opd_fee", $arogyaData);
                                            ?>
                                        </div> <!-- End radio groups row -->

                                        <!-- Other Checks Row -->
                                        <div class="row">
                                            <h5 class="col-12 mt-3 text-secondary">इतर तपासणी</h5>
                                            <?php
                                            generateRadioGroupEdit("Weight machine, BP Apparatus, HB meter, उंची मोजण्याची सुविधा आहे का ?", "weight_machine_bp", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("डिलीव्हरी रूम, शस्त्रक्रिया कक्ष, वार्ड, ओ.पी.डी कक्षात स्वच्छता आहे का ?", "delivery_room_swachata", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("कर्मचारी गणवेशात आहेत का ?", "karmachari_ganveshat", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("आय.ई.सी. मटेरियल व्यवस्थित लावले आहे का ?", "iec_material", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("ARV/ASV चा पुरेसा साठा उपलब्ध आहे का ?", "arv_asv_satha", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("ORT Corner", "ort_corner", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit ("पाणी नमुने तपासणी, टीसीएल नमुने तपासणी, मासिक ह. अहवाल आहेत का ?", "pani_namune_tapasani", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            ?>
                                        </div> <!-- End other checks row -->

                                        <!-- Monthly Averages Row -->
                                        <div class="row">
                                            <h5 class="col-12 mt-3 text-secondary">प्रा.आ.केंद्राची मासिक सरासरी संख्या</h5>
                                             <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="opd_sankhya" class="required-label">ओपीडी</label>
                                                    <input type="number" class="form-control" id="opd_sankhya" name="opd_sankhya" min="0" placeholder="ओपीडी संख्या" required value="<?php echo htmlspecialchars($arogyaData['opd_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">ओपीडी संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="ipd_sankhya" class="required-label">आयपीडी</label>
                                                    <input type="number" class="form-control" id="ipd_sankhya" name="ipd_sankhya" min="0" placeholder="आयपीडी संख्या" required value="<?php echo htmlspecialchars($arogyaData['ipd_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">आयपीडी संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="delivery_sankhya" class="required-label">डिलिव्हरी</label>
                                                    <input type="number" class="form-control" id="delivery_sankhya" name="delivery_sankhya" min="0" placeholder="डिलिव्हरी संख्या" required value="<?php echo htmlspecialchars($arogyaData['delivery_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">डिलिव्हरी संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="kutumb_kalyan_shasrkriya" class="required-label">कुटुंब कल्याण शस्त्रक्रिया</label>
                                                    <input type="number" class="form-control" id="kutumb_kalyan_shasrkriya" name="kutumb_kalyan_shasrkriya" min="0" placeholder="शस्त्रक्रिया संख्या" required value="<?php echo htmlspecialchars($arogyaData['kutumb_kalyan_shasrkriya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">शस्त्रक्रिया संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="referral_sankhya" class="required-label">रेफरल</label>
                                                    <input type="number" class="form-control" id="referral_sankhya" name="referral_sankhya" min="0" placeholder="रेफरल संख्या" required value="<?php echo htmlspecialchars($arogyaData['referral_sankhya'] ?? '0'); ?>">
                                                    <span class="error-message invalid-feedback">रेफरल संख्या आवश्यक आहे आणि ऋणात्मक असू शकत नाही.</span>
                                                </div>
                                            </div>
                                        </div> <!-- End monthly averages row -->

                                        <!-- Other Info Row -->
                                        <div class="row">
                                            <h5 class="col-12 mt-3 text-secondary">इतर माहिती</h5>
                                            <?php
                                            generateRadioGroupEdit("तक्रार पुस्तिका आहे का ?", "takraar_pustika", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("रुग्णांच्या नातेवाईकांसाठी सुविधा ?", "rugnanchya_natewaikansathi_suvidha", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("परिसरात साथीच्या आजारांचा प्रादुर्भाव", "parisarat_sathichya_aajarancha_pradurbhav", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("माता मृत्यू अर्धक मृत्यू संशोधन अहवाल", "mata_mrutyu_sandarbh", $arogyaData, ['yes' => 'आहे', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("२४ तास अत्यावश्यक सेवा मिळतील याची सुविधा केली आहे का ?", "24_taas_atyavashyak_seva", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6'); // Use field name from POST handling
                                            generateRadioGroupEdit("प्रा.आ. केंद्राच्या अडीअडचणी बाबत उपाययोजना केली आहे का?", "paa_kendra_adiadchani", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("प्रा.आ. केंद्रामध्ये निकामी वस्तू आहेत का ?", "paa_kendramadhye_nikami_vastu", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6');
                                            generateRadioGroupEdit("वै.अ/कर्मचारी अत्यावश्यक सेवे करीता प्रशिक्षित आहेत काय ?", "vaia_karmachari_atyavashyak_seva", $arogyaData, ['yes' => 'होय', 'no' => 'नाही'], true, 'col-md-6');
                                            ?>
                                             <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="prashikshan_aavashyak_karmcharyache_naav" class="required-label">प्रशिक्षण आवश्यक असलेल्या कर्मचाऱ्याचे नाव</label>
                                                    <input type="text" class="form-control" id="prashikshan_aavashyak_karmcharyache_naav" name="prashikshan_aavashyak_karmcharyache_naav" placeholder="आवश्यक असल्यास 'नाही' किंवा नाव प्रविष्ट करा" required value="<?php echo htmlspecialchars($arogyaData['prashikshan_aavashyak_karmcharyache_naav'] ?? ''); ?>">
                                                    <div class="invalid-feedback">कृपया आवश्यक असल्यास नाव किंवा 'नाही' प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                        </div> <!-- End other info row -->

                                         <!-- Basic Facilities Row -->
                                        <div class="row">
                                            <h5 class="col-12 mt-3 text-secondary">मूलभूत सुविधा (Remarks)</h5>
                                            <?php
                                            function generateTextField($label, $name, $data, $placeholder = "Remarks", $required = true, $colClass = 'col-md-6') {
                                                echo '<div class="' . $colClass . '">';
                                                echo '    <div class="form-group">';
                                                echo '        <label for="' . htmlspecialchars($name) . '" class="' . ($required ? 'required-label' : '') . '">' . htmlspecialchars($label) . '</label>';
                                                echo '        <input type="text" class="form-control" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" placeholder="' . htmlspecialchars($placeholder) . '" ' . ($required ? 'required' : '') . ' value="' . htmlspecialchars($data[$name] ?? '') . '">';
                                                echo '        <div class="invalid-feedback">हे क्षेत्र आवश्यक आहे.</div>';
                                                echo '    </div>';
                                                echo '</div>';
                                            }
                                            ?>
                                            <?php generateTextField("Drinking Water in OPD and Ward", "drinking_water", $arogyaData); ?>
                                            <?php generateTextField("Telephone", "telephone", $arogyaData); ?>
                                            <?php generateTextField("Generator/ Inverter", "generator_inverter", $arogyaData); ?>
                                            <?php generateTextField("Vehicle", "vehicle", $arogyaData); ?>
                                            <?php generateTextField("Computer and Internet", "computer_internet", $arogyaData); ?>
                                            <?php generateTextField("Solar Water Heater System", "solar_water_heater", $arogyaData); ?>
                                        </div> <!-- End basic facilities row -->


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
                                                     <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>" required>
                                                     <input type="hidden" class="latitude <?php echo ($hasExistingLocation ? '' : 'location-required'); // Add class if location needed ?>" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($existingLat); ?>" required>
                                                     <input type="hidden" class="longitude <?php echo ($hasExistingLocation ? '' : 'location-required'); ?>" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($existingLon); ?>" required>

                                                     <!-- Validation Feedback -->
                                                     <div class="invalid-feedback photo-feedback" id="photo-feedback_<?php echo $i; ?>">कृपया फोटो <?php echo $i; ?> फोटो आवश्यक आहे..</div>
                                                     <div class="invalid-feedback location-feedback" id="location-feedback_<?php echo $i; ?>">फोटो <?php echo $i; ?> साठी लोकेशन आवश्यक आहे.</div>
                                                 </div>
                                             </div>
                                             <?php endfor; ?>
                                        </div> <!-- End Camera Row -->


                                        <div class="card-action mt-4">
                                            <button class="btn text-white" style="background-color: #008000; border-color:rgb(23, 219, 23);" type="submit" id="submitBtn"><i class="fas fa-save"></i> बदल जतन करा</button>
                                            <a href="arogyaform_report.php" class="btn btn-danger"><i class="fas fa-times"></i> रद्द करा</a>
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
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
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
    const NUM_CAMERAS = 4;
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
        // $(`#captured_image_data_${index}`).val('');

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
    const dataInput = document.getElementById(`captured_image_data_${index}`);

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
        $('#tourForm').on('submit', function(e) {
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
                const imageDataInput = $(`#captured_image_data_${i}`);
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

</body>
</html>