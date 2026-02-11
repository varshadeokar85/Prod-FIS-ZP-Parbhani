<!DOCTYPE html>
<?php
session_start();
include("include/conn.php");
include("include/sweetAlert.php");

// --- START: Fetch Data for Update Mode ---
$id = $_GET['id'] ?? 0;
$id = intval($id);
$isUpdate = ($id > 0);
$schoolData = []; // Initialize an empty array to hold fetched data
$phcName = "N/A (नवीन नोंद)";
$upakendraName = "N/A (नवीन नोंद)";
$inspectionDate = date('d-m-Y'); // Default to today for new entries

if ($isUpdate) {
    if (isset($conn) && $conn) {
        // Fetch ALL data needed for pre-filling, including image filenames, lat, lon etc.
        $sql_all = "SELECT * FROM health_subcenter_inspection WHERE id = ?";
        $stmt_all = $conn->prepare($sql_all);
        if ($stmt_all) {
            $stmt_all->bind_param("i", $id);
            $stmt_all->execute();
            $result_all = $stmt_all->get_result();
            if ($result_all && $result_all->num_rows > 0) {
                $schoolData = $result_all->fetch_assoc(); // Fetch all data into $schoolData

                // Now set specific variables from $schoolData for display
                $phcName = htmlspecialchars($schoolData['phc_name'] ?? 'N/A');
                $upakendraName = htmlspecialchars($schoolData['upakendra_name'] ?? 'N/A');
                $inspectionDate = !empty($schoolData['inspection_date']) ? date('d-m-Y', strtotime($schoolData['inspection_date'])) : 'N/A';

            } else {
                // Handle case where ID is provided but not found
                echo "<script>console.warn('No record found for ID: " . htmlspecialchars($id) . ". Treating as new entry.');</script>";
                $id = 0; // Reset ID
                $isUpdate = false; // Treat as new entry
                $phcName = "N/A (नवीन नोंद)";
                $upakendraName = "N/A (नवीन नोंद)";
                $inspectionDate = date('d-m-Y');
            }
            $stmt_all->close();
        } else {
            // Handle prepare statement error
             echo "<script>console.error('Error preparing statement to fetch data: " . $conn->error . "');</script>";
             $id = 0; $isUpdate = false; // Fallback to new entry
        }
    } else {
        // Handle DB connection error during update data fetch
        echo "<script>console.error('Database Connection Error during data fetch.');</script>";
        $id = 0; $isUpdate = false; // Fallback to new entry
    }
} else {
    // It's a new entry, defaults are already set
}
// --- END: Fetch Data for Update Mode ---

?>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and icons -->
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


    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <style>
      /* --- Base Styles --- */
       .page-inner { padding-left: 20px; padding-right: 20px; }
       .form-row { display: flex; gap: 20px; margin-bottom: 15px; align-items: flex-start; position: relative; }
       .form-row.textarea-row > div{ align-self: stretch; }
       .form-row.textarea-row { gap: 20px; margin-bottom: 1rem; align-items: flex-start; } /* Reduced margin slightly */
       .form-row > div { flex: 1; position: relative; } /* Add relative positioning here too */
       .form-row label { display: block; margin-bottom: 5px; font-weight: 500; }
       .form-control { width: 100%; padding: 0.375rem 0.75rem; font-size: 1rem; line-height: 1.5; color: #495057; background-color: #fff; background-clip: padding-box; border: 1px solid #ced4da; border-radius: 0.25rem; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
       .form-control:focus{ border-color: #80bdff; box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); outline: 0; }
       .radio-group { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; margin-top: 5px; }
       .radio-group label{ margin-bottom: 0px; white-space: nowrap; display: flex; align-items: center; font-weight: normal; cursor: pointer; }
       .radio-group input[type="radio"] { margin-right: 5px; vertical-align: middle; appearance: none; -webkit-appearance: none; width: 16px; height: 16px; border-radius: 50%; border: 2px solid #888; outline: none; cursor: pointer; position: relative; top: -1px; }
       .radio-group input[type="radio"]:checked { background-color: #007bff; border-color: #007bff; }
       .radio-group input[type="radio"]:checked::after { content: ''; display: block; width: 8px; height: 8px; background-color: white; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
       .radio-group input[type="radio"]:hover { border-color: #0056b3; }
       .section-title{ margin-top: 1.5rem; font-weight: bold; cursor: pointer; user-select: none; display: flex; align-items: center; background-color: #f8f9fa; padding: 10px 15px; border: 1px solid #dee2e6; border-radius: 0.25rem; margin-bottom: 0.5rem; }
       .sub-section { margin-top: 1rem; padding-left: 0; font-weight: 600; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 1rem; }
       .sub-section label{ margin-bottom: 0.5rem; }
       textarea.form-control { height: auto; min-height: 80px; resize: vertical; }
       .section-content { display: none; padding-left: 20px; border-left: 3px solid #007bff; margin-left: 5px; padding-top: 10px; }
       .toggle-icon { margin-left: auto; font-weight: bold; padding: 0 5px; font-size: 1.2em; }
       .section-content > .form-group, .section-content > .form-row, .section-content > .sub-section { margin-left: 0; }
       .form-group { margin-bottom: 1rem; position: relative; } /* Ensure relative position */

      /* --- Mobile Styles --- */
       @media (max-width: 767px) {
           .page-inner { padding-left: 5px; padding-right: 5px; }
           .form-row, .form-row.textarea-row { flex-direction: column; gap: 0px; margin-bottom: 1rem; } /* Adjust gap and bottom margin */
           .form-row > div { width: 100%; margin-bottom: 10px; } /* Add bottom margin to divs within column */
           .form-row.textarea-row { gap: 0px; } /* No gap for textarea rows on mobile */
           .form-row.textarea-row > div { margin-bottom: 10px; } /* Add spacing below each textarea div */
           .section-title { padding: 8px 10px; }
           .sub-section { margin-top: 15px; padding-left: 0px; font-size: 0.95em; }
           .section-content{ padding-left: 10px; border-left-width: 2px; }
           .toggle-icon { font-size: 1.1em; }
           .camera-feed-container { text-align: center; }
           .controls-preview-wrapper { flex-direction: column; align-items: center; }
           .camera-controls button { margin: 5px; }
           .photo_preview { margin-top: 10px; }
       }

        /* --- Validation Styles --- */
        .is-invalid { border-color: #dc3545 !important; } /* Red border for invalid inputs */
        .form-control.is-invalid { background-image: none; } /* Remove default BS icons */
        .form-control.is-invalid:focus { box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25); }

        /* Style for radio group container when invalid */
        .form-group.is-invalid .radio-group {
            /* Optional: border: 1px solid #dc3545; padding: 3px; border-radius: 4px; */
        }
        /* Style for textarea container div when invalid */
        .form-row > div.is-invalid .form-control {
             border-color: #dc3545 !important;
        }

        /* Error message styling */
        .error-msg {
            color: #dc3545;
            font-size: 0.8em; /* Smaller font */
            margin-top: 4px;  /* Space above message */
            display: none; /* Hide by default */
            width: 100%;   /* Take full width */
        }
        /* Show error message when container or input is invalid */
        .is-invalid + .error-msg, /* For elements directly following input */
        .form-group.is-invalid > .error-msg, /* For messages inside .form-group */
        .form-row > div.is-invalid > .error-msg { /* For messages inside .form-row > div */
            display: block;
        }

        /* Camera Section Validation */
         .camera_section {
            border: 1px dashed #ccc;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
            border-radius: 0.25rem;
            position: relative; /* Needed for absolute positioning of error */
            transition: border-color 0.15s ease-in-out;
        }
        .camera_section.is-invalid {
            border: 1px solid #dc3545 !important; /* Red border for the whole section */
        }
        .camera_section .error-msg { /* Error message within camera section */
            text-align: left;
            margin-top: 8px;
        }
        .camera_section.is-invalid .error-msg {
            display: block; /* Show when section is invalid */
         }

        /* --- Camera & Other Styles --- */
        .camera-feed-container { margin-bottom: 10px; text-align: center; }
        .camera_feed { width: 320px; max-width: 100%; height: auto; display: none; margin: 0 auto 5px auto; border: 1px solid #ccc; background-color: #eee; }
        .photo_canvas { display: none; }
        .controls-preview-wrapper { display: flex; align-items: flex-start; gap: 15px; margin-top: 5px; flex-wrap: wrap; justify-content: center; }
        .camera-controls { flex-shrink: 0; display: flex; flex-wrap: wrap; gap: 5px; justify-content: center; }
        .camera-controls .btn { margin: 0; }
        .photo_preview { max-width: 160px; max-height: 120px; border: 1px solid #007bff; padding: 3px; display: none; object-fit: contain; background-color: #eee; }
        .existing-image-display img { max-width: 100px; max-height: 100px; border: 1px solid #ddd; display: block; margin-left: 0; margin-top: 5px; }
        .location_status { font-size: 0.9em; margin-top: 5px; min-height: 20px; text-align: left; }
        .btn { margin-top: 5px; margin-left: 8px; }
        .fa, .fas { font-family: 'Font Awesome 5 Solid'; font-weight: 900; }
        .spinner-border-sm { width: 0.8rem; height: 0.8rem; }
        small.form-text { display: block; margin-bottom: 5px; }
        .text-danger { color: #dc3545 !important; }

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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                            <div class="card-header">
                                <?php
                                // PHP code to set $id, $phcName, $upakendraName, $inspectionDate, $isUpdate, $schoolData is at the top
                                if (!isset($conn) || !$conn) {
                                     echo "<div class='card-title text-danger'>Database Connection Error.</div>";
                                 }
                                ?>
                                <style> /* Styles for impf and dt */
                                    .impf { display: flex; flex-direction: row; flex-wrap: wrap; justify-content: space-between; color: #1c1c7a; font-size: medium; font-weight: 600; margin-bottom: 1rem; }
                                    span.dt { font-weight: 400; font-size: medium; color: #1c1c7a; }
                                </style>
                                <div class="card-title">आरोग्य उपकेंद्राची तपसानी सुची <?php echo $isUpdate ? "(ID: ".htmlspecialchars($id).")" : "(नवीन नोंद)"; ?></div>
                            </div>

                                 <div class="card-body">
                                    <div class="impf">
                                        <span class="dt" >भेटीचा दिनांक : <?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?></span>
                                        <span class="dt" >अपेक्षित भेटीचा दिनांक : <?php echo $inspectionDate; ?></span>
                                    </div>
                                    <div class="impf">
                                        <span>प्राथमिक आरोग्य केंद्र : <?php echo $phcName; ?></span>
                                        <span>उपकेंद्र : <?php echo $upakendraName; ?></span>
                                    </div>

                                     <!-- Add novalidate to prevent default browser validation -->
                                     <form id="inspectionForm" action="arogya_upakendra_inspection_db1.php" method="post" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                                         <!-- START: SECTION 1 -->
                                        <div class="section-title" data-section="1">1. आरोग्य उपकेंद्र दिशादर्शक फलक, बाह्य सुशोभीकरण आणि परिसर &nbsp;<span class="text-danger">*</span><span class="toggle-icon">−</span></div>
                                        <div class="section-content" id="section-1" style="display: block;">

                                            <div class="sub-section">१.संरक्षित भिंत <span class="text-danger">*</span></div>
                                            <div class="form-group"> <!-- Wrap radios in form-group for error styling -->
                                                <div class="radio-group">
                                                    <label><input type="radio" name="sanrakshit_bhint_available" value="yes" required <?php echo ($isUpdate && ($schoolData['sanrakshit_bhint_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="sanrakshit_bhint_available" value="no" required <?php echo ($isUpdate && ($schoolData['sanrakshit_bhint_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="error-msg">कृपया एक पर्याय निवडा.</div> <!-- Error Message -->
                                            </div>
                                            <div class="form-row textarea-row" data-controlled-by="sanrakshit_bhint_available" style="display: none;">
                                                <div> <!-- Container for textarea and its error -->
                                                    <label for="sanrakshit_bhint_findings">आढळलेल्या त्रुटी:</label>
                                                    <textarea id="sanrakshit_bhint_findings" name="sanrakshit_bhint_findings" class="form-control"><?php echo htmlspecialchars($schoolData['sanrakshit_bhint_findings'] ?? ''); ?></textarea>
                                                     <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div> <!-- Error Message -->
                                                </div>
                                                <div> <!-- Container for textarea and its error -->
                                                    <label for="sanrakshit_bhint_action_taken">केलेली कार्यवाही:</label>
                                                    <textarea id="sanrakshit_bhint_action_taken" name="sanrakshit_bhint_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['sanrakshit_bhint_action_taken'] ?? ''); ?></textarea>
                                                     <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div> <!-- Error Message -->
                                                </div>
                                            </div>

                                            <div class="sub-section">२. प्रवेशद्वार <span class="text-danger">*</span></div>
                                            <div class="form-group"> <!-- Group for Lokhandi Darwaja -->
                                                <label>लोखंडी दरवाजा: <span class="text-danger">*</span></label>
                                                 <div class="radio-group" >
                                                    <label><input type="radio" name="lokhandi_darwaja_available" value="yes" required <?php echo ($isUpdate && ($schoolData['lokhandi_darwaja_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="lokhandi_darwaja_available" value="no" required <?php echo ($isUpdate && ($schoolData['lokhandi_darwaja_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                                </div>
                                                 <div class="error-msg">कृपया लोखंडी दरवाजासाठी पर्याय निवडा.</div>
                                            </div>
                                             <div class="form-group"> <!-- Group for Kaman -->
                                                <label style="margin-top:10px;">कमान व नामफलक: <span class="text-danger">*</span></label>
                                                 <div class="radio-group" >
                                                    <label><input type="radio" name="kamaan_namphalak_available" value="yes" required <?php echo ($isUpdate && ($schoolData['kamaan_namphalak_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                    <label><input type="radio" name="kamaan_namphalak_available" value="no" required <?php echo ($isUpdate && ($schoolData['kamaan_namphalak_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                                 </div>
                                                 <div class="error-msg">कृपया कमान व नामफलकसाठी पर्याय निवडा.</div>
                                            </div>

                                           <!-- Textarea Row for Praveshdwar (Lokhandi Darwaja) -->
                                           <div class="form-row textarea-row" data-controlled-by="lokhandi_darwaja_available" style="display: none;">
                                            <div>
                                                <label for="praveshdwar_findings">आढळलेल्या त्रुटी (प्रवेशद्वार):</label>
                                                <textarea id="praveshdwar_findings" name="praveshdwar_findings" class="form-control"><?php echo htmlspecialchars($schoolData['praveshdwar_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="praveshdwar_action_taken">केलेली कार्यवाही (प्रवेशद्वार):</label>
                                                 <textarea id="praveshdwar_action_taken" name="praveshdwar_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['praveshdwar_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                           </div>
                                           <!-- Textarea Row for Kamaan controlled by kamaan_namphalak_available -->
                                           <!-- <div class="form-row textarea-row" data-controlled-by="kamaan_namphalak_available" style="display: none;">
                                            <div>
                                                <label for="kamaan_namphalak_findings">आढळलेल्या त्रुटी (कमान व नामफलक):</label>
                                                <textarea id="kamaan_namphalak_findings" name="kamaan_namphalak_findings" class="form-control"><?php echo htmlspecialchars($schoolData['kamaan_namphalak_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="kamaan_namphalak_action_taken">केलेली कार्यवाही (कमान व नामफलक):</label>
                                                 <textarea id="kamaan_namphalak_action_taken" name="kamaan_namphalak_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['kamaan_namphalak_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                           </div> -->


                                         <div class="sub-section">३. दिशादर्शक फलक <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="dishadarshak_phalak_available" value="yes" required <?php echo ($isUpdate && ($schoolData['dishadarshak_phalak_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="dishadarshak_phalak_available" value="no" required <?php echo ($isUpdate && ($schoolData['dishadarshak_phalak_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही </label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                          </div>
                                           <div class="form-row textarea-row" data-controlled-by="dishadarshak_phalak_available" style="display: none;">
                                            <div>
                                                <label for="dishadarshak_phalak_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="dishadarshak_phalak_findings" name="dishadarshak_phalak_findings" class="form-control"><?php echo htmlspecialchars($schoolData['dishadarshak_phalak_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="dishadarshak_phalak_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="dishadarshak_phalak_action_taken" name="dishadarshak_phalak_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['dishadarshak_phalak_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                         <div class="sub-section">४. इमारतीचे प्लास्टर/रंगरंगोटी <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="imarati_plaster_rangoti_available" value="yes" required <?php echo ($isUpdate && ($schoolData['imarati_plaster_rangoti_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="imarati_plaster_rangoti_available" value="no" required <?php echo ($isUpdate && ($schoolData['imarati_plaster_rangoti_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                          </div>
                                           <div class="form-row textarea-row" data-controlled-by="imarati_plaster_rangoti_available" style="display: none;">
                                            <div>
                                                <label for="imarati_plaster_rangoti_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="imarati_plaster_rangoti_findings" name="imarati_plaster_rangoti_findings" class="form-control"><?php echo htmlspecialchars($schoolData['imarati_plaster_rangoti_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="imarati_plaster_rangoti_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="imarati_plaster_rangoti_action_taken" name="imarati_plaster_rangoti_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['imarati_plaster_rangoti_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                     </div>
                                     <!-- END: SECTION 1 -->

                                     <!-- START: SECTION 2 -->
                                     <div class="section-title" data-section="2">2. आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा &nbsp; <span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-2">
                                          <!-- Repeat pattern: .form-group > .radio-group + .error-msg -->
                                          <!-- Repeat pattern: .form-row.textarea-row > div > textarea + .error-msg -->
                                        <div class="sub-section">१. बाह्य रुग्ण विभाग (OPD) <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="bahya_rugna_vibhag_available" value="yes" required <?php echo ($isUpdate && ($schoolData['bahya_rugna_vibhag_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="bahya_rugna_vibhag_available" value="no" required <?php echo ($isUpdate && ($schoolData['bahya_rugna_vibhag_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="bahya_rugna_vibhag_available" style="display: none;">
                                            <div>
                                                <label for="bahya_rugna_vibhag_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="bahya_rugna_vibhag_findings" name="bahya_rugna_vibhag_findings" class="form-control"><?php echo htmlspecialchars($schoolData['bahya_rugna_vibhag_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="bahya_rugna_vibhag_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="bahya_rugna_vibhag_action_taken" name="bahya_rugna_vibhag_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['bahya_rugna_vibhag_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">२. प्रसुती २४*७ <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="prasuti_24x7_available" value="yes" required <?php echo ($isUpdate && ($schoolData['prasuti_24x7_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="prasuti_24x7_available" value="no" required <?php echo ($isUpdate && ($schoolData['prasuti_24x7_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="prasuti_24x7_available" style="display: none;">
                                            <div>
                                                <label for="prasuti_24x7_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="prasuti_24x7_findings" name="prasuti_24x7_findings" class="form-control"><?php echo htmlspecialchars($schoolData['prasuti_24x7_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="prasuti_24x7_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="prasuti_24x7_action_taken" name="prasuti_24x7_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['prasuti_24x7_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">३. मोफत आरोग्य सेवा <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="mofat_arogya_seva_available" value="yes" required <?php echo ($isUpdate && ($schoolData['mofat_arogya_seva_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="mofat_arogya_seva_available" value="no" required <?php echo ($isUpdate && ($schoolData['mofat_arogya_seva_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="mofat_arogya_seva_available" style="display: none;">
                                            <div>
                                                <label for="mofat_arogya_seva_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="mofat_arogya_seva_findings" name="mofat_arogya_seva_findings" class="form-control"><?php echo htmlspecialchars($schoolData['mofat_arogya_seva_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="mofat_arogya_seva_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="mofat_arogya_seva_action_taken" name="mofat_arogya_seva_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['mofat_arogya_seva_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: SECTION 2 -->

                                    <!-- START: SECTION 3 -->
                                    <div class="section-title" data-section="3">3. अंतर्गत व बाह्य स्वच्छता &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-3">
                                        <div class="sub-section">१. अंतर्गत स्वच्छता <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="antargat_swachhata_available" value="yes" required <?php echo ($isUpdate && ($schoolData['antargat_swachhata_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="antargat_swachhata_available" value="no" required <?php echo ($isUpdate && ($schoolData['antargat_swachhata_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="antargat_swachhata_available" style="display: none;">
                                            <div>
                                                <label for="antargat_swachhata_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="antargat_swachhata_findings" name="antargat_swachhata_findings" class="form-control"><?php echo htmlspecialchars($schoolData['antargat_swachhata_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="antargat_swachhata_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="antargat_swachhata_action_taken" name="antargat_swachhata_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['antargat_swachhata_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">२. परिसर स्वच्छता <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="parisar_swachhata_available" value="yes" required <?php echo ($isUpdate && ($schoolData['parisar_swachhata_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="parisar_swachhata_available" value="no" required <?php echo ($isUpdate && ($schoolData['parisar_swachhata_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="parisar_swachhata_available" style="display: none;">
                                            <div>
                                                <label for="parisar_swachhata_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="parisar_swachhata_findings" name="parisar_swachhata_findings" class="form-control"><?php echo htmlspecialchars($schoolData['parisar_swachhata_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="parisar_swachhata_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="parisar_swachhata_action_taken" name="parisar_swachhata_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['parisar_swachhata_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">३. प्रसुती गृहाची दैनंदिन स्वच्छता <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="prasuti_grih_swachhata_available" value="yes" required <?php echo ($isUpdate && ($schoolData['prasuti_grih_swachhata_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="prasuti_grih_swachhata_available" value="no" required <?php echo ($isUpdate && ($schoolData['prasuti_grih_swachhata_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="prasuti_grih_swachhata_available" style="display: none;">
                                            <div>
                                                <label for="prasuti_grih_swachhata_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="prasuti_grih_swachhata_findings" name="prasuti_grih_swachhata_findings" class="form-control"><?php echo htmlspecialchars($schoolData['prasuti_grih_swachhata_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="prasuti_grih_swachhata_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="prasuti_grih_swachhata_action_taken" name="prasuti_grih_swachhata_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['prasuti_grih_swachhata_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">४. स्वच्छता राखण्यासाठी आवश्यक साधनांची उपलब्धता <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="swachhata_sadhane_available" value="yes" required <?php echo ($isUpdate && ($schoolData['swachhata_sadhane_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="swachhata_sadhane_available" value="no" required <?php echo ($isUpdate && ($schoolData['swachhata_sadhane_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="swachhata_sadhane_available" style="display: none;">
                                            <div>
                                                <label for="swachhata_sadhane_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="swachhata_sadhane_findings" name="swachhata_sadhane_findings" class="form-control"><?php echo htmlspecialchars($schoolData['swachhata_sadhane_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="swachhata_sadhane_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="swachhata_sadhane_action_taken" name="swachhata_sadhane_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['swachhata_sadhane_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: SECTION 3 -->

                                     <!-- START: SECTION 4 -->
                                    <div class="section-title" data-section="4">4. व्यवस्थापन &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-4">
                                        <div class="sub-section">१. इलेक्ट्रिक फिटिंग <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="electric_fitting_available" value="yes" required <?php echo ($isUpdate && ($schoolData['electric_fitting_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> व्यवस्थित</label>
                                                <label><input type="radio" name="electric_fitting_available" value="no" required <?php echo ($isUpdate && ($schoolData['electric_fitting_available'] ?? '') === 'no') ? 'checked' : ''; ?>> अव्यवस्थित</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="electric_fitting_available" style="display: none;">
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
                                        </div>

                                        <div class="sub-section">२. तडा गेलेल्या/गळणाऱ्या भिंती <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="tada_galanarya_bhinti_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tada_galanarya_bhinti_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="tada_galanarya_bhinti_available" value="no" required <?php echo ($isUpdate && ($schoolData['tada_galanarya_bhinti_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="tada_galanarya_bhinti_available" style="display: none;">
                                            <div>
                                                <label for="tada_galanarya_bhinti_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tada_galanarya_bhinti_findings" name="tada_galanarya_bhinti_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tada_galanarya_bhinti_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tada_galanarya_bhinti_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tada_galanarya_bhinti_action_taken" name="tada_galanarya_bhinti_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tada_galanarya_bhinti_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">३. दरवाजे व खिडक्यांची अवस्था <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="darwaje_khidkya_avastha_available" value="yes" required <?php echo ($isUpdate && ($schoolData['darwaje_khidkya_avastha_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> चांगली</label>
                                                <label><input type="radio" name="darwaje_khidkya_avastha_available" value="no" required <?php echo ($isUpdate && ($schoolData['darwaje_khidkya_avastha_available'] ?? '') === 'no') ? 'checked' : ''; ?>> खराब</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="darwaje_khidkya_avastha_available" style="display: none;">
                                            <div>
                                                <label for="darwaje_khidkya_avastha_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="darwaje_khidkya_avastha_findings" name="darwaje_khidkya_avastha_findings" class="form-control"><?php echo htmlspecialchars($schoolData['darwaje_khidkya_avastha_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="darwaje_khidkya_avastha_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="darwaje_khidkya_avastha_action_taken" name="darwaje_khidkya_avastha_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['darwaje_khidkya_avastha_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>


                                        <div class="sub-section">४. छतावरील साफसफाई <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="chhat_safsafai_available" value="yes" required <?php echo ($isUpdate && ($schoolData['chhat_safsafai_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> केलेली</label>
                                                <label><input type="radio" name="chhat_safsafai_available" value="no" required <?php echo ($isUpdate && ($schoolData['chhat_safsafai_available'] ?? '') === 'no') ? 'checked' : ''; ?>> केलेली नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                          <div class="form-row textarea-row" data-controlled-by="chhat_safsafai_available" style="display: none;">
                                            <div>
                                                <label for="chhat_safsafai_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="chhat_safsafai_findings" name="chhat_safsafai_findings" class="form-control"><?php echo htmlspecialchars($schoolData['chhat_safsafai_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="chhat_safsafai_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="chhat_safsafai_action_taken" name="chhat_safsafai_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['chhat_safsafai_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">५. पाण्याच्या नळ/पाईप फिटिंगची अवस्था <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="pani_pipe_fitting_avastha_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pani_pipe_fitting_avastha_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> चांगली</label>
                                                <label><input type="radio" name="pani_pipe_fitting_avastha_available" value="no" required <?php echo ($isUpdate && ($schoolData['pani_pipe_fitting_avastha_available'] ?? '') === 'no') ? 'checked' : ''; ?>> खराब</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="pani_pipe_fitting_avastha_available" style="display: none;">
                                            <div>
                                                <label for="pani_pipe_fitting_avastha_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="pani_pipe_fitting_avastha_findings" name="pani_pipe_fitting_avastha_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pani_pipe_fitting_avastha_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="pani_pipe_fitting_avastha_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="pani_pipe_fitting_avastha_action_taken" name="pani_pipe_fitting_avastha_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pani_pipe_fitting_avastha_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: SECTION 4 -->

                                     <!-- START: SECTION 5 -->
                                     <div class="section-title" data-section="5">5. रुग्ण तपासणी कक्ष &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-5">
                                        <div class="sub-section">१. खुर्ची आणि टेबल <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="khurchi_table_available" value="yes" required <?php echo ($isUpdate && ($schoolData['khurchi_table_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="khurchi_table_available" value="no" required <?php echo ($isUpdate && ($schoolData['khurchi_table_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="khurchi_table_available" style="display: none;">
                                            <div>
                                                <label for="khurchi_table_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="khurchi_table_findings" name="khurchi_table_findings" class="form-control"><?php echo htmlspecialchars($schoolData['khurchi_table_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="khurchi_table_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="khurchi_table_action_taken" name="khurchi_table_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['khurchi_table_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">२. रुग्ण तपासणी टेबल, स्टूल व पडदा <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="tapasani_table_stool_parda_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tapasani_table_stool_parda_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="tapasani_table_stool_parda_available" value="no" required <?php echo ($isUpdate && ($schoolData['tapasani_table_stool_parda_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="tapasani_table_stool_parda_available" style="display: none;">
                                            <div>
                                                <label for="tapasani_table_stool_parda_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tapasani_table_stool_parda_findings" name="tapasani_table_stool_parda_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tapasani_table_stool_parda_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tapasani_table_stool_parda_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tapasani_table_stool_parda_action_taken" name="tapasani_table_stool_parda_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tapasani_table_stool_parda_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                         <div class="sub-section">३. संस्थेचा नकाशा <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="sansthecha_nakasha_available" value="yes" required <?php echo ($isUpdate && ($schoolData['sansthecha_nakasha_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="sansthecha_nakasha_available" value="no" required <?php echo ($isUpdate && ($schoolData['sansthecha_nakasha_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="sansthecha_nakasha_available" style="display: none;">
                                             <div>
                                                 <label for="sansthecha_nakasha_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="sansthecha_nakasha_findings" name="sansthecha_nakasha_findings" class="form-control"><?php echo htmlspecialchars($schoolData['sansthecha_nakasha_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="sansthecha_nakasha_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="sansthecha_nakasha_action_taken" name="sansthecha_nakasha_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['sansthecha_nakasha_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">४. आरोग्य निदर्शकांतील प्रगती दर्शविणारे चार्ट <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="arogya_pragati_chart_available" value="yes" required <?php echo ($isUpdate && ($schoolData['arogya_pragati_chart_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="arogya_pragati_chart_available" value="no" required <?php echo ($isUpdate && ($schoolData['arogya_pragati_chart_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="arogya_pragati_chart_available" style="display: none;">
                                             <div>
                                                 <label for="arogya_pragati_chart_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="arogya_pragati_chart_findings" name="arogya_pragati_chart_findings" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_pragati_chart_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="arogya_pragati_chart_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="arogya_pragati_chart_action_taken" name="arogya_pragati_chart_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_pragati_chart_action_taken'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">५. आरोग्य विषयक सेवा क्षेत्राचे वेळापत्रक <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="seva_velapatrak_available" value="yes" required <?php echo ($isUpdate && ($schoolData['seva_velapatrak_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="seva_velapatrak_available" value="no" required <?php echo ($isUpdate && ($schoolData['seva_velapatrak_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="seva_velapatrak_available" style="display: none;">
                                             <div>
                                                 <label for="seva_velapatrak_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="seva_velapatrak_findings" name="seva_velapatrak_findings" class="form-control"><?php echo htmlspecialchars($schoolData['seva_velapatrak_findings'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="seva_velapatrak_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="seva_velapatrak_action_taken" name="seva_velapatrak_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['seva_velapatrak_action_taken'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">६. Updated EDD & EPD चार्ट <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="updated_edd_epd_chart_available" value="yes" required <?php echo ($isUpdate && ($schoolData['updated_edd_epd_chart_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="updated_edd_epd_chart_available" value="no" required <?php echo ($isUpdate && ($schoolData['updated_edd_epd_chart_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="updated_edd_epd_chart_available" style="display: none;">
                                             <div>
                                                 <label for="updated_edd_epd_chart_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="updated_edd_epd_chart_findings" name="updated_edd_epd_chart_findings" class="form-control"><?php echo htmlspecialchars($schoolData['updated_edd_epd_chart_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="updated_edd_epd_chart_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="updated_edd_epd_chart_action_taken" name="updated_edd_epd_chart_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['updated_edd_epd_chart_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">७. न्युमोनिया/सेप्सिस/अतिसार बाबत प्रोटोकॉल्स <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="pneumonia_sepsis_atisar_protocols_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pneumonia_sepsis_atisar_protocols_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="pneumonia_sepsis_atisar_protocols_available" value="no" required <?php echo ($isUpdate && ($schoolData['pneumonia_sepsis_atisar_protocols_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="pneumonia_sepsis_atisar_protocols_available" style="display: none;">
                                             <div>
                                                 <label for="pneumonia_sepsis_atisar_protocols_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="pneumonia_sepsis_atisar_protocols_findings" name="pneumonia_sepsis_atisar_protocols_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pneumonia_sepsis_atisar_protocols_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="pneumonia_sepsis_atisar_protocols_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="pneumonia_sepsis_atisar_protocols_action_taken" name="pneumonia_sepsis_atisar_protocols_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pneumonia_sepsis_atisar_protocols_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">८. न्युमोनिया/सेप्सिस/अतिसार बाबत औषधी उपलब्धता <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="pneumonia_sepsis_atisar_aushadhi_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pneumonia_sepsis_atisar_aushadhi_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="pneumonia_sepsis_atisar_aushadhi_available" value="no" required <?php echo ($isUpdate && ($schoolData['pneumonia_sepsis_atisar_aushadhi_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="pneumonia_sepsis_atisar_aushadhi_available" style="display: none;">
                                             <div>
                                                 <label for="pneumonia_sepsis_atisar_aushadhi_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="pneumonia_sepsis_atisar_aushadhi_findings" name="pneumonia_sepsis_atisar_aushadhi_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pneumonia_sepsis_atisar_aushadhi_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="pneumonia_sepsis_atisar_aushadhi_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="pneumonia_sepsis_atisar_aushadhi_action_taken" name="pneumonia_sepsis_atisar_aushadhi_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pneumonia_sepsis_atisar_aushadhi_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>
                                     </div>
                                     <!-- END: SECTION 5 -->

                                     <!-- START: SECTION 6 -->
                                     <div class="section-title" data-section="6">6. मनुष्यबळ उपलब्धता &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-6">
                                        <div class="sub-section">आरोग्य सेविका (नियमित व कंत्राटी) <span class="text-danger">*</span></div>
                                        <div class="form-group"> <!-- Combined group for radio and number -->
                                            <div class="radio-group">
                                                <label><input type="radio" name="arogya_sevika_available" value="yes" required <?php echo ($isUpdate && ($schoolData['arogya_sevika_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="arogya_sevika_available" value="no" required <?php echo ($isUpdate && ($schoolData['arogya_sevika_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>

                                            <label for="arogya_sevika_count" style="margin-top:10px;">संख्या: <span class="text-danger">*</span></label>
                                            <input type="number" id="arogya_sevika_count" name="arogya_sevika_count" class="form-control" placeholder="संख्या" required min="0" value="<?php echo htmlspecialchars($schoolData['arogya_sevika_count'] ?? '0'); ?>">
                                             <div class="error-msg">कृपया संख्या (0 किंवा अधिक) नमूद करा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="arogya_sevika_available" style="display: none;">
                                            <div>
                                                <label for="arogya_sevika_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="arogya_sevika_findings" name="arogya_sevika_findings" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_sevika_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="arogya_sevika_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="arogya_sevika_action_taken" name="arogya_sevika_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_sevika_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">आरोग्य सेवक <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="arogya_sevak_available" value="yes" required <?php echo ($isUpdate && ($schoolData['arogya_sevak_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="arogya_sevak_available" value="no" required <?php echo ($isUpdate && ($schoolData['arogya_sevak_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>

                                            <label for="arogya_sevak_count" style="margin-top:10px;">संख्या: <span class="text-danger">*</span></label>
                                            <input type="number" id="arogya_sevak_count" name="arogya_sevak_count" class="form-control" placeholder="संख्या" required min="0" value="<?php echo htmlspecialchars($schoolData['arogya_sevak_count'] ?? '0'); ?>">
                                             <div class="error-msg">कृपया संख्या (0 किंवा अधिक) नमूद करा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="arogya_sevak_available" style="display: none;">
                                            <div>
                                                <label for="arogya_sevak_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="arogya_sevak_findings" name="arogya_sevak_findings" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_sevak_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="arogya_sevak_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="arogya_sevak_action_taken" name="arogya_sevak_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['arogya_sevak_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">पार्ट टाईम कर्मचारी <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="part_time_staff_available" value="yes" required <?php echo ($isUpdate && ($schoolData['part_time_staff_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="part_time_staff_available" value="no" required <?php echo ($isUpdate && ($schoolData['part_time_staff_available'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>

                                            <label for="part_time_staff_count" style="margin-top:10px;">संख्या: <span class="text-danger">*</span></label>
                                            <input type="number" id="part_time_staff_count" name="part_time_staff_count" class="form-control" placeholder="संख्या" required min="0" value="<?php echo htmlspecialchars($schoolData['part_time_staff_count'] ?? '0'); ?>">
                                            <div class="error-msg">कृपया संख्या (0 किंवा अधिक) नमूद करा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="part_time_staff_available" style="display: none;">
                                            <div>
                                                <label for="part_time_staff_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="part_time_staff_findings" name="part_time_staff_findings" class="form-control"><?php echo htmlspecialchars($schoolData['part_time_staff_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="part_time_staff_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="part_time_staff_action_taken" name="part_time_staff_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['part_time_staff_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                   </div>
                                   <!-- END: SECTION 6 -->

                                    <!-- START: SECTION 7 -->
                                     <div class="section-title" data-section="7">7. औषधी व्यवस्थापन &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-7">
                                        <div class="sub-section">१. औषधांची मांडणी <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="aushadh_mandani_status" value="yes" required <?php echo ($isUpdate && ($schoolData['aushadh_mandani_status'] ?? '') === 'yes') ? 'checked' : ''; ?>> व्यवस्थित</label>
                                                <label><input type="radio" name="aushadh_mandani_status" value="no" required <?php echo ($isUpdate && ($schoolData['aushadh_mandani_status'] ?? '') === 'no') ? 'checked' : ''; ?>> अव्यवस्थित</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="aushadh_mandani_status" style="display: none;">
                                            <div>
                                                <label for="aushadh_mandani_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="aushadh_mandani_findings" name="aushadh_mandani_findings" class="form-control"><?php echo htmlspecialchars($schoolData['aushadh_mandani_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="aushadh_mandani_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="aushadh_mandani_action_taken" name="aushadh_mandani_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['aushadh_mandani_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">२. साठा/उपलब्ध औषधांची नोंद वही <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="aushadh_nond_vahi_available" value="yes" required <?php echo ($isUpdate && ($schoolData['aushadh_nond_vahi_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध</label>
                                                <label><input type="radio" name="aushadh_nond_vahi_available" value="no" required <?php echo ($isUpdate && ($schoolData['aushadh_nond_vahi_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="aushadh_nond_vahi_available" style="display: none;">
                                            <div>
                                                <label for="aushadh_nond_vahi_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="aushadh_nond_vahi_findings" name="aushadh_nond_vahi_findings" class="form-control"><?php echo htmlspecialchars($schoolData['aushadh_nond_vahi_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="aushadh_nond_vahi_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="aushadh_nond_vahi_action_taken" name="aushadh_nond_vahi_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['aushadh_nond_vahi_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">३. एईएफआय किट <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="aefi_kit_available" value="yes" required <?php echo ($isUpdate && ($schoolData['aefi_kit_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध</label>
                                                <label><input type="radio" name="aefi_kit_available" value="no" required <?php echo ($isUpdate && ($schoolData['aefi_kit_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="aefi_kit_available" style="display: none;">
                                            <div>
                                                <label for="aefi_kit_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="aefi_kit_findings" name="aefi_kit_findings" class="form-control"><?php echo htmlspecialchars($schoolData['aefi_kit_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="aefi_kit_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="aefi_kit_action_taken" name="aefi_kit_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['aefi_kit_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">४. मुदत बाह्य साठा नोंद <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="mudat_bahya_nond_available" value="yes" required <?php echo ($isUpdate && ($schoolData['mudat_bahya_nond_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध</label>
                                                <label><input type="radio" name="mudat_bahya_nond_available" value="no" required <?php echo ($isUpdate && ($schoolData['mudat_bahya_nond_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="mudat_bahya_nond_available" style="display: none;">
                                            <div>
                                                <label for="mudat_bahya_nond_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="mudat_bahya_nond_findings" name="mudat_bahya_nond_findings" class="form-control"><?php echo htmlspecialchars($schoolData['mudat_bahya_nond_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="mudat_bahya_nond_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="mudat_bahya_nond_action_taken" name="mudat_bahya_nond_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['mudat_bahya_nond_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">तपासणी दरम्यान मुदतबाह्य औषधी आढळून आली काय? <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="mudatbahya_aushadhi_found" value="yes" required <?php echo ($isUpdate && ($schoolData['mudatbahya_aushadhi_found'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="mudatbahya_aushadhi_found" value="no" required <?php echo ($isUpdate && ($schoolData['mudatbahya_aushadhi_found'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                          <div class="form-row textarea-row" data-controlled-by="mudatbahya_aushadhi_found" style="display: none;">
                                            <div>
                                                <label for="mudatbahya_aushadhi_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="mudatbahya_aushadhi_findings" name="mudatbahya_aushadhi_findings" class="form-control"><?php echo htmlspecialchars($schoolData['mudatbahya_aushadhi_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="mudatbahya_aushadhi_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="mudatbahya_aushadhi_action_taken" name="mudatbahya_aushadhi_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['mudatbahya_aushadhi_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                   </div>
                                   <!-- END: SECTION 7 -->

                                     <!-- START: SECTION 8 -->
                                     <div class="section-title" data-section="8">8. साथरोग विभाग &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-8">
                                        <div class="sub-section">१. लाल/पिवळे/हिरवे कार्ड वाटप (गाव निहाय व वर्ष निहाय माहिती) <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                             <div class="radio-group">
                                                <label><input type="radio" name="card_distribution_info_available" value="yes" required <?php echo ($isUpdate && ($schoolData['card_distribution_info_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="card_distribution_info_available" value="no" required <?php echo ($isUpdate && ($schoolData['card_distribution_info_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="card_distribution_info_available" style="display: none;">
                                            <div>
                                                <label for="card_distribution_info_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="card_distribution_info_findings" name="card_distribution_info_findings" class="form-control"><?php echo htmlspecialchars($schoolData['card_distribution_info_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="card_distribution_info_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="card_distribution_info_action_taken" name="card_distribution_info_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['card_distribution_info_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">२. लाल व पिवळे कार्ड रूपांतर (माहिती) <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="card_conversion_info_available" value="yes" required <?php echo ($isUpdate && ($schoolData['card_conversion_info_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="card_conversion_info_available" value="no" required <?php echo ($isUpdate && ($schoolData['card_conversion_info_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                              </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                          <div class="form-row textarea-row" data-controlled-by="card_conversion_info_available" style="display: none;">
                                            <div>
                                                <label for="card_conversion_info_findings">आढळलेल्या त्रुटी (रूपांतर):</label>
                                                <textarea id="card_conversion_info_findings" name="card_conversion_info_findings" class="form-control"><?php echo htmlspecialchars($schoolData['card_conversion_info_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="card_conversion_info_action_taken">केलेली कार्यवाही (रूपांतर):</label>
                                                <textarea id="card_conversion_info_action_taken" name="card_conversion_info_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['card_conversion_info_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>
                                        <!-- These textareas are ALWAYS required if Section 8 is relevant -->
                                        <div class="form-group">
                                             <label for="card_conversion_action_details">२.१) केलेली कार्यवाही (तपशील): <span class="text-danger">*</span></label>
                                             <textarea id="card_conversion_action_details" name="card_conversion_action_details" class="form-control" required><?php echo htmlspecialchars($schoolData['card_conversion_action_details'] ?? ''); ?></textarea>
                                             <div class="error-msg">कृपया कार्यवाहीचा तपशील नमूद करा.</div>
                                        </div>
                                         <div class="form-group">
                                            <label for="card_conversion_correspondence">२.२) पत्रव्यवहार (तपशील): <span class="text-danger">*</span></label>
                                            <textarea id="card_conversion_correspondence" name="card_conversion_correspondence" class="form-control" required><?php echo htmlspecialchars($schoolData['card_conversion_correspondence'] ?? ''); ?></textarea>
                                             <div class="error-msg">कृपया पत्रव्यवहाराचा तपशील नमूद करा.</div>
                                         </div>


                                        <div class="sub-section">३. वर्ष निहाय साथरोग उद्रेक माहिती (लागण व मृत्यू) - मागील ५ वर्षे <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="sathrog_udrek_mahit_5yr_available" value="yes" required <?php echo ($isUpdate && ($schoolData['sathrog_udrek_mahit_5yr_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="sathrog_udrek_mahit_5yr_available" value="no" required <?php echo ($isUpdate && ($schoolData['sathrog_udrek_mahit_5yr_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="sathrog_udrek_mahit_5yr_available" style="display: none;">
                                            <div>
                                                <label for="sathrog_udrek_mahit_5yr_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="sathrog_udrek_mahit_5yr_findings" name="sathrog_udrek_mahit_5yr_findings" class="form-control"><?php echo htmlspecialchars($schoolData['sathrog_udrek_mahit_5yr_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="sathrog_udrek_mahit_5yr_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="sathrog_udrek_mahit_5yr_action_taken" name="sathrog_udrek_mahit_5yr_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['sathrog_udrek_mahit_5yr_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                         <div class="sub-section">४. गॅस्ट्रो, कॉलरा, कावीळ, डेंग्यू, चिकुनगुनिया बाबत गाव/वर्ष निहाय माहिती <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="specific_sathrog_mahit_available" value="yes" required <?php echo ($isUpdate && ($schoolData['specific_sathrog_mahit_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="specific_sathrog_mahit_available" value="no" required <?php echo ($isUpdate && ($schoolData['specific_sathrog_mahit_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="specific_sathrog_mahit_available" style="display: none;">
                                            <div>
                                                <label for="specific_sathrog_mahit_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="specific_sathrog_mahit_findings" name="specific_sathrog_mahit_findings" class="form-control"><?php echo htmlspecialchars($schoolData['specific_sathrog_mahit_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="specific_sathrog_mahit_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="specific_sathrog_mahit_action_taken" name="specific_sathrog_mahit_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['specific_sathrog_mahit_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">५. पाणी स्रोता बाबत माहिती (सद्यस्थिती) <span class="text-danger">*</span></div>
                                        <div class="form-group"> <!-- Group for 5.1 -->
                                            <label>५.१) स्रोत निहाय (आड, विहीर, बोअरवेल, नळयोजना) अद्ययावत (चालू/बंद) माहिती: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="pani_srot_mahit_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pani_srot_mahit_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="pani_srot_mahit_available" value="no" required <?php echo ($isUpdate && ($schoolData['pani_srot_mahit_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया माहिती उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="pani_srot_mahit_available" style="display: none;">
                                            <div>
                                                <label for="pani_srot_mahit_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="pani_srot_mahit_findings" name="pani_srot_mahit_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pani_srot_mahit_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="pani_srot_mahit_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="pani_srot_mahit_action_taken" name="pani_srot_mahit_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pani_srot_mahit_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 5.2 -->
                                            <label>५.२) पाणी शुद्धीकरणाबाबत रजिस्टर, दूषित पाणी पुरवठा पत्रव्यवहार: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="pani_shuddhikaran_register_patra_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pani_shuddhikaran_register_patra_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="pani_shuddhikaran_register_patra_available" value="no" required <?php echo ($isUpdate && ($schoolData['pani_shuddhikaran_register_patra_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया रजिस्टर/पत्रव्यवहार उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="pani_shuddhikaran_register_patra_available" style="display: none;">
                                            <div>
                                                <label for="pani_shuddhikaran_register_patra_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="pani_shuddhikaran_register_patra_findings" name="pani_shuddhikaran_register_patra_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pani_shuddhikaran_register_patra_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="pani_shuddhikaran_register_patra_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="pani_shuddhikaran_register_patra_action_taken" name="pani_shuddhikaran_register_patra_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pani_shuddhikaran_register_patra_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 5.3 -->
                                            <label>५.३) पाणी नमुने पाठवण्याचे रजिस्टर (उपकेंद्र व गाव स्तर): <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="pani_namune_register_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pani_namune_register_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="pani_namune_register_available" value="no" required <?php echo ($isUpdate && ($schoolData['pani_namune_register_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया नमुना रजिस्टर उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="pani_namune_register_available" style="display: none;">
                                            <div>
                                                <label for="pani_namune_register_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="pani_namune_register_findings" name="pani_namune_register_findings" class="form-control"><?php echo htmlspecialchars($schoolData['pani_namune_register_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="pani_namune_register_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="pani_namune_register_action_taken" name="pani_namune_register_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['pani_namune_register_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 5.4 -->
                                            <label>५.४) मुख्यालयातील पाणी नमुने पाठवलेबाबतचे रेकॉर्ड: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="hq_pani_namune_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['hq_pani_namune_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="hq_pani_namune_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['hq_pani_namune_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया मुख्यालय रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="hq_pani_namune_record_available" style="display: none;">
                                            <div>
                                                <label for="hq_pani_namune_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="hq_pani_namune_record_findings" name="hq_pani_namune_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['hq_pani_namune_record_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="hq_pani_namune_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="hq_pani_namune_record_action_taken" name="hq_pani_namune_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['hq_pani_namune_record_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">६. पाणी पुरवठा टँकर बाबत <span class="text-danger">*</span></div>
                                         <div class="form-group"> <!-- Group for 6.1 -->
                                            <label>६.१) टंचाईग्रस्त गावे, टँकर पुरवठा, शुद्धीकरण रेकॉर्ड (माहे एप्रिल २०१७ पासून): <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="tanker_purification_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tanker_purification_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="tanker_purification_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['tanker_purification_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया टँकर रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="tanker_purification_record_available" style="display: none;">
                                            <div>
                                                <label for="tanker_purification_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tanker_purification_record_findings" name="tanker_purification_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tanker_purification_record_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tanker_purification_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tanker_purification_record_action_taken" name="tanker_purification_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tanker_purification_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                         <div class="form-group"> <!-- Group for 6.2 -->
                                            <label>६.२) गाव निहाय टी.सी.एल. उपलब्धता: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="tcl_availability_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tcl_availability_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="tcl_availability_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['tcl_availability_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया टी.सी.एल. उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="tcl_availability_record_available" style="display: none;">
                                            <div>
                                                <label for="tcl_availability_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tcl_availability_record_findings" name="tcl_availability_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tcl_availability_record_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tcl_availability_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tcl_availability_record_action_taken" name="tcl_availability_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tcl_availability_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 6.3 -->
                                            <label>६.३) खरेदी रेकॉर्ड (टी.सी.एल. इत्यादी): <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="tcl_purchase_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tcl_purchase_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="tcl_purchase_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['tcl_purchase_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया खरेदी रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="tcl_purchase_record_available" style="display: none;">
                                            <div>
                                                <label for="tcl_purchase_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tcl_purchase_record_findings" name="tcl_purchase_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tcl_purchase_record_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tcl_purchase_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tcl_purchase_record_action_taken" name="tcl_purchase_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tcl_purchase_record_action_taken'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 6.4 -->
                                            <label>६.४) नमुना पाठवण्याचे रेकॉर्ड (टँकर संबंधित): <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="tanker_sample_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['tanker_sample_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="tanker_sample_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['tanker_sample_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया टँकर नमुना रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="tanker_sample_record_available" style="display: none;">
                                            <div>
                                                <label for="tanker_sample_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="tanker_sample_record_findings" name="tanker_sample_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['tanker_sample_record_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="tanker_sample_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="tanker_sample_record_action_taken" name="tanker_sample_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['tanker_sample_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                         <div class="form-group"> <!-- Group for 6.5 -->
                                            <label>६.५) २०% पेक्षा कमी क्लोरीन असलेली गावे (माहिती): <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="low_chlorine_villages_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['low_chlorine_villages_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="low_chlorine_villages_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['low_chlorine_villages_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया कमी क्लोरीन असलेल्या गावांच्या माहितीसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="low_chlorine_villages_record_available" style="display: none;">
                                            <div>
                                                <label for="low_chlorine_villages_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="low_chlorine_villages_record_findings" name="low_chlorine_villages_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['low_chlorine_villages_record_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="low_chlorine_villages_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="low_chlorine_villages_record_action_taken" name="low_chlorine_villages_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['low_chlorine_villages_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">७. दंश माहिती <span class="text-danger">*</span></div>
                                         <div class="form-group"> <!-- Group for 7.1 -->
                                            <label>७.१) श्वान दंश, सर्प दंश, विंचू व इतर दंश अहवाल: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="dansh_report_available" value="yes" required <?php echo ($isUpdate && ($schoolData['dansh_report_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="dansh_report_available" value="no" required <?php echo ($isUpdate && ($schoolData['dansh_report_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया दंश अहवाल उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="dansh_report_available" style="display: none;">
                                            <div>
                                                <label for="dansh_report_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="dansh_report_findings" name="dansh_report_findings" class="form-control"><?php echo htmlspecialchars($schoolData['dansh_report_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="dansh_report_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="dansh_report_action_taken" name="dansh_report_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['dansh_report_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="sub-section">८. इतर नोंदी <span class="text-danger">*</span></div>
                                          <div class="form-group"> <!-- Group for 8.1 -->
                                            <label>८.१) मीठ नमुना, शौच नमुना बाबत रेकॉर्ड: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="salt_stool_sample_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['salt_stool_sample_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="salt_stool_sample_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['salt_stool_sample_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                             <div class="error-msg">कृपया मीठ/शौच नमुना रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="salt_stool_sample_record_available" style="display: none;">
                                            <div>
                                                <label for="salt_stool_sample_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="salt_stool_sample_record_findings" name="salt_stool_sample_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['salt_stool_sample_record_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="salt_stool_sample_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="salt_stool_sample_record_action_taken" name="salt_stool_sample_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['salt_stool_sample_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 8.2 -->
                                            <label>८.२) ग्राम आरोग्य, पाणी पुरवठा व स्वच्छता समिती बैठक रेकॉर्ड: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="vhsnc_meeting_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['vhsnc_meeting_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="vhsnc_meeting_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['vhsnc_meeting_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया VHSNC बैठक रेकॉर्ड उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="vhsnc_meeting_record_available" style="display: none;">
                                            <div>
                                                <label for="vhsnc_meeting_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="vhsnc_meeting_record_findings" name="vhsnc_meeting_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['vhsnc_meeting_record_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="vhsnc_meeting_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="vhsnc_meeting_record_action_taken" name="vhsnc_meeting_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['vhsnc_meeting_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 8.3 -->
                                            <label>८.३) शुद्धीकरणाबाबत असलेले औषधी उपलब्धता: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="purification_chemicals_available" value="yes" required <?php echo ($isUpdate && ($schoolData['purification_chemicals_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="purification_chemicals_available" value="no" required <?php echo ($isUpdate && ($schoolData['purification_chemicals_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया शुद्धीकरण औषधी उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="purification_chemicals_available" style="display: none;">
                                            <div>
                                                <label for="purification_chemicals_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="purification_chemicals_findings" name="purification_chemicals_findings" class="form-control"><?php echo htmlspecialchars($schoolData['purification_chemicals_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="purification_chemicals_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="purification_chemicals_action_taken" name="purification_chemicals_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['purification_chemicals_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 8.4 -->
                                            <label>८.४) साथरोग किट व झिंक व ओ.आर.टी कॉर्नर: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="sathrog_kit_ort_corner_available" value="yes" required <?php echo ($isUpdate && ($schoolData['sathrog_kit_ort_corner_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="sathrog_kit_ort_corner_available" value="no" required <?php echo ($isUpdate && ($schoolData['sathrog_kit_ort_corner_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया साथरोग किट/ORT कॉर्नर उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                        <div class="form-row textarea-row" data-controlled-by="sathrog_kit_ort_corner_available" style="display: none;">
                                            <div>
                                                <label for="sathrog_kit_ort_corner_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="sathrog_kit_ort_corner_findings" name="sathrog_kit_ort_corner_findings" class="form-control"><?php echo htmlspecialchars($schoolData['sathrog_kit_ort_corner_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="sathrog_kit_ort_corner_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="sathrog_kit_ort_corner_action_taken" name="sathrog_kit_ort_corner_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['sathrog_kit_ort_corner_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                        <div class="form-group"> <!-- Group for 8.5 -->
                                            <label>८.५) पाणी शुद्धीकरण बाबत प्रशिक्षण इतिवृत्त: <span class="text-danger">*</span></label>
                                            <div class="radio-group">
                                                <label><input type="radio" name="water_purification_training_record_available" value="yes" required <?php echo ($isUpdate && ($schoolData['water_purification_training_record_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                <label><input type="radio" name="water_purification_training_record_available" value="no" required <?php echo ($isUpdate && ($schoolData['water_purification_training_record_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                            </div>
                                            <div class="error-msg">कृपया प्रशिक्षण इतिवृत्त उपलब्धतेसाठी पर्याय निवडा.</div>
                                        </div>
                                         <div class="form-row textarea-row" data-controlled-by="water_purification_training_record_available" style="display: none;">
                                            <div>
                                                <label for="water_purification_training_record_findings">आढळलेल्या त्रुटी:</label>
                                                <textarea id="water_purification_training_record_findings" name="water_purification_training_record_findings" class="form-control"><?php echo htmlspecialchars($schoolData['water_purification_training_record_findings'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                            </div>
                                            <div>
                                                <label for="water_purification_training_record_action_taken">केलेली कार्यवाही:</label>
                                                <textarea id="water_purification_training_record_action_taken" name="water_purification_training_record_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['water_purification_training_record_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                            </div>
                                        </div>

                                          <div class="sub-section">९. इतर निरीक्षणे (डीएलएस कडील) <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                               <textarea id="other_observations_dls" name="other_observations_dls" class="form-control" placeholder="इतर निरीक्षणे..." required><?php echo htmlspecialchars($schoolData['other_observations_dls'] ?? ''); ?></textarea>
                                                <div class="error-msg">कृपया इतर निरीक्षणे नमूद करा.</div>
                                           </div>

                                     </div>
                                     <!-- END: SECTION 8 -->

                                     <!-- START: SECTION 9 -->
                                     <div class="section-title" data-section="9">9. आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-9">
                                         <div class="sub-section">१. OPD रजिस्टर <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="opd_register_available" value="yes" required <?php echo ($isUpdate && ($schoolData['opd_register_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="opd_register_available" value="no" required <?php echo ($isUpdate && ($schoolData['opd_register_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="opd_register_available" style="display: none;">
                                             <div>
                                                 <label for="opd_register_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="opd_register_findings" name="opd_register_findings" class="form-control"><?php echo htmlspecialchars($schoolData['opd_register_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="opd_register_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="opd_register_action_taken" name="opd_register_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['opd_register_action_taken'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">२. IPD रजिस्टर <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="ipd_register_available" value="yes" required <?php echo ($isUpdate && ($schoolData['ipd_register_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="ipd_register_available" value="no" required <?php echo ($isUpdate && ($schoolData['ipd_register_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="ipd_register_available" style="display: none;">
                                             <div>
                                                 <label for="ipd_register_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="ipd_register_findings" name="ipd_register_findings" class="form-control"><?php echo htmlspecialchars($schoolData['ipd_register_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="ipd_register_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="ipd_register_action_taken" name="ipd_register_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['ipd_register_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">३. Refer Register (In/Out) <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="refer_register_available" value="yes" required <?php echo ($isUpdate && ($schoolData['refer_register_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="refer_register_available" value="no" required <?php echo ($isUpdate && ($schoolData['refer_register_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="refer_register_available" style="display: none;">
                                             <div>
                                                 <label for="refer_register_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="refer_register_findings" name="refer_register_findings" class="form-control"><?php echo htmlspecialchars($schoolData['refer_register_findings'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="refer_register_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="refer_register_action_taken" name="refer_register_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['refer_register_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">४. Visit Book <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="visit_book_available" value="yes" required <?php echo ($isUpdate && ($schoolData['visit_book_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="visit_book_available" value="no" required <?php echo ($isUpdate && ($schoolData['visit_book_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="visit_book_available" style="display: none;">
                                             <div>
                                                 <label for="visit_book_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="visit_book_findings" name="visit_book_findings" class="form-control"><?php echo htmlspecialchars($schoolData['visit_book_findings'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="visit_book_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="visit_book_action_taken" name="visit_book_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['visit_book_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">६. Muster Roll <span class="text-danger">*</span></div> <!-- Note: Number 5 is missing -->
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="muster_roll_available" value="yes" required <?php echo ($isUpdate && ($schoolData['muster_roll_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="muster_roll_available" value="no" required <?php echo ($isUpdate && ($schoolData['muster_roll_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="muster_roll_available" style="display: none;">
                                             <div>
                                                 <label for="muster_roll_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="muster_roll_findings" name="muster_roll_findings" class="form-control"><?php echo htmlspecialchars($schoolData['muster_roll_findings'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="muster_roll_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="muster_roll_action_taken" name="muster_roll_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['muster_roll_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                         <div class="sub-section">७. Movement Register <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="movement_register_available" value="yes" required <?php echo ($isUpdate && ($schoolData['movement_register_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="movement_register_available" value="no" required <?php echo ($isUpdate && ($schoolData['movement_register_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                             <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="movement_register_available" style="display: none;">
                                             <div>
                                                 <label for="movement_register_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="movement_register_findings" name="movement_register_findings" class="form-control"><?php echo htmlspecialchars($schoolData['movement_register_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="movement_register_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="movement_register_action_taken" name="movement_register_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['movement_register_action_taken'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                          <div class="sub-section">८. मास्टर फाईल (Soft & Hard Copy) <span class="text-danger">*</span></div>
                                         <div class="form-group">
                                             <div class="radio-group">
                                                 <label><input type="radio" name="master_file_available" value="yes" required <?php echo ($isUpdate && ($schoolData['master_file_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> उपलब्ध आहे</label>
                                                 <label><input type="radio" name="master_file_available" value="no" required <?php echo ($isUpdate && ($schoolData['master_file_available'] ?? '') === 'no') ? 'checked' : ''; ?>> उपलब्ध नाही</label>
                                             </div>
                                              <div class="error-msg">कृपया एक पर्याय निवडा.</div>
                                         </div>
                                         <div class="form-row textarea-row" data-controlled-by="master_file_available" style="display: none;">
                                             <div>
                                                 <label for="master_file_findings">आढळलेल्या त्रुटी:</label>
                                                 <textarea id="master_file_findings" name="master_file_findings" class="form-control"><?php echo htmlspecialchars($schoolData['master_file_findings'] ?? ''); ?></textarea>
                                                 <div class="error-msg">कृपया आढळलेल्या त्रुटी नमूद करा.</div>
                                             </div>
                                             <div>
                                                 <label for="master_file_action_taken">केलेली कार्यवाही:</label>
                                                 <textarea id="master_file_action_taken" name="master_file_action_taken" class="form-control"><?php echo htmlspecialchars($schoolData['master_file_action_taken'] ?? ''); ?></textarea>
                                                  <div class="error-msg">कृपया केलेली कार्यवाही नमूद करा.</div>
                                             </div>
                                         </div>

                                     </div>
                                     <!-- END: SECTION 9 -->

                                     <!-- Multiple Live Camera Sections (2x2 Grid) -->
                                      <!-- <style>
                                        .is-invalid {
                                            border: 2px solid red !important;
                                            border-radius: 8px;
                                        }
                                      </style> -->
                                     <div class="col-md-12">
                                        <hr>
                                        <h5 class="text-center mb-3">भेटीचे थेट फोटो आणि लोकेशन</h5>
                                        <small class="form-text text-muted d-block text-center mb-3">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>

                                        <div class="row">
                                            <?php for ($i = 1; $i <= 4; $i++):
                                                $existingImageVar = 'image_filename_' . $i;
                                                $existingLatVar = 'latitude_' . $i;
                                                $existingLonVar = 'longitude_' . $i;
                                                $existingImagePath = ($isUpdate && isset($schoolData[$existingImageVar]) && !empty($schoolData[$existingImageVar]))
                                                                    ? "." . htmlspecialchars($schoolData[$existingImageVar]) // Adjust path as needed
                                                                    : null; 
                                                $isPhoto1Required = ($i === 1 && !$isUpdate);
                                            ?>
                                            <div class="col-md-6 col-lg-6 mb-3">
                                                <div class="camera_section" id="camera_section_<?php echo $i; ?>">
                                                    <label class="font-weight-bold d-block mb-2"> भेटीचा थेट फोटो <?php echo $i; ?>
                                                        <?php if ($isPhoto1Required): ?><span class="text-danger">* (अनिवार्य)</span><?php endif; ?>
                                                        <?php if ($isUpdate && !empty($existingImagePath)) echo '<small class="text-info">(नवीन घेतल्यास जुना फोटो '.$i.' बदलेल)</small>'; ?>
                                                    </label>

                                                    <div class="camera-feed-container">
                                                        <video class="camera_feed" id="camera_feed_<?php echo $i; ?>" playsinline></video>
                                                        <canvas class="photo_canvas" id="photo_canvas_<?php echo $i; ?>"></canvas>
                                                    </div>

                                                    <div class="controls-preview-wrapper">
                                                        <div class="camera-controls">
                                                             <button type="button" class="btn btn-info btn-sm start_camera" data-index="<?php echo $i; ?>" id="start_camera_<?php echo $i; ?>"> <i class="fas fa-camera"></i> कॅमेरा सुरू</button>
                                                             <button type="button" class="btn btn-success btn-sm capture_photo" data-index="<?php echo $i; ?>" id="capture_photo_<?php echo $i; ?>" style="display: none;" disabled> <i class="fas fa-camera-retro"></i> फोटो कॅप्चर</button>
                                                             <button type="button" class="btn btn-secondary btn-sm switch_camera" data-index="<?php echo $i; ?>" id="switch_camera_<?php echo $i; ?>" style="display: none;"><i class="fas fa-sync-alt"></i> कॅमेरा बदला</button>
                                                             <button type="button" class="btn btn-warning btn-sm stop_camera" data-index="<?php echo $i; ?>" id="stop_camera_<?php echo $i; ?>" style="display: none;"> <i class="fas fa-stop-circle"></i> कॅमेरा बंद</button>
                                                        </div>
                                                        <img class="photo_preview" id="photo_preview_<?php echo $i; ?>" src="#" alt="फोटो <?php echo $i; ?> प्रिव्ह्यू" />
                                                    </div>

                                                    <div class="location_status mt-2" id="location_status_<?php echo $i; ?>"></div>

                                                     <?php if ($isUpdate && $existingImagePath): ?>
                                                        <div class="mt-2 existing-image-display">
                                                            <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                                                            <img src="<?php echo $existingImagePath; ?>" alt="Current Image <?php echo $i; ?>">
                                                            <input type="hidden" name="keep_existing_image_<?php echo $i; ?>" id="keep_existing_image_<?php echo $i; ?>" value="1">
                                                        </div>
                                                     <?php else: ?>
                                                        <input type="hidden" name="keep_existing_image_<?php echo $i; ?>" id="keep_existing_image_<?php echo $i; ?>" value="0">
                                                     <?php endif; ?>

                                                    <!-- Hidden fields - REMOVED 'required' -->
                                                    <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>">
                                                    <input type="hidden" class="latitude" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo ($isUpdate && isset($schoolData[$existingLatVar])) ? htmlspecialchars($schoolData[$existingLatVar]) : ''; ?>">
                                                    <input type="hidden" class="longitude" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo ($isUpdate && isset($schoolData[$existingLonVar])) ? htmlspecialchars($schoolData[$existingLonVar]) : ''; ?>">

                                                    <!-- Error Message Container -->
                                                    <div class="error-msg photo-location-error">
                                                        <!-- Populated by JS -->
                                                    </div>
                                                </div> <!-- End camera_section -->
                                            </div> <!-- End col -->
                                            <?php endfor; ?>
                                        </div><!-- /row -->
                                    </div> <!-- /col-md-12 -->

                                       <hr>
                                       <div class="card-action" style="text-align: center;" >
                                            <button type="submit" name="submit_health_inspection" id="submit_health_inspection" class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);"> <i class="fas fa-save"></i> सबमिट</button>
                                     </div>
                                </form>
                            </div> <!-- End Card Body -->
                           </div> <!-- End Card -->
                        </div>
                    </div>
                </div>
            </div>
            <!--Footer-->
            <?php include('include/footer.php'); ?>
        </div>
    </div>

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>
<script>

    // --- Camera and Geolocation Logic (largely unchanged) ---
    const submitButton = document.getElementById('submit_health_inspection');
    const inspectionForm = document.getElementById('inspectionForm');
    const NUM_CAMERAS = 4;
    const isUpdateMode = <?php echo $isUpdate ? 'true' : 'false'; ?>;
    let cameraStates = {};
    let locationCaptured = {};
    let capturedCoords = {};

    function showPosition(position, index) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        capturedCoords[index] = { lat: lat, lon: lon };
        const latInput = document.getElementById(`latitude_${index}`);
        const lonInput = document.getElementById(`longitude_${index}`);
        if(latInput) latInput.value = lat.toFixed(8);
        if(lonInput) lonInput.value = lon.toFixed(8);

        const locationStatusDiv = document.getElementById(`location_status_${index}`);
        if(locationStatusDiv) locationStatusDiv.innerHTML = `<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त: ${lat.toFixed(5)}, ${lon.toFixed(5)}</span>`;
        locationCaptured[index] = true;

        const captureButton = document.getElementById(`capture_photo_${index}`);
        if (captureButton) captureButton.disabled = false;

        clearError(latInput); // Clear potential location errors on success
        clearError(lonInput);
        const cameraSection = document.getElementById(`camera_section_${index}`);
        if(cameraSection) cameraSection.classList.remove('is-invalid');
        const errorDiv = cameraSection.querySelector('.error-msg');
        if(errorDiv) errorDiv.style.display = 'none';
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
         if(locationStatusDiv) locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी ${index}: ${message}</span>`;

         const latInput = document.getElementById(`latitude_${index}`);
         const lonInput = document.getElementById(`longitude_${index}`);
         if(latInput) latInput.value = '';
         if(lonInput) lonInput.value = '';

         locationCaptured[index] = false;
         delete capturedCoords[index];
         const captureButton = document.getElementById(`capture_photo_${index}`);
         if (captureButton) captureButton.disabled = true;
         // Don't show Swal here, handle in validation
    }

     function getGeoLocation(index) {
         const locationStatusDiv = document.getElementById(`location_status_${index}`);
         if(!locationStatusDiv) return;
         locationStatusDiv.innerHTML = `<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन ${index} मिळवत आहे...</span>`;
         const captureButton = document.getElementById(`capture_photo_${index}`);
         if (captureButton) captureButton.disabled = true;
         locationCaptured[index] = false;
         delete capturedCoords[index];
         if (navigator.geolocation) {
             navigator.geolocation.getCurrentPosition(
                 pos => showPosition(pos, index),
                 err => showError(err, index),
                 { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 }
             );
         } else {
              locationStatusDiv.innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`;
              locationCaptured[index] = false;
         }
     }

    function startCamera(index) {
        console.log(`Starting camera for index: ${index}`);
        Object.keys(cameraStates).forEach(keyIndex => {
            if (keyIndex != index && cameraStates[keyIndex] && cameraStates[keyIndex].stream) {
                stopCamera(keyIndex);
            }
        });

        if (!cameraStates[index]) {
            cameraStates[index] = { stream: null, facingMode: 'environment' };
        }
        resetCaptureState(index); // Clear previous capture/location

        const videoElement = document.getElementById(`camera_feed_${index}`);
        const startButton = document.getElementById(`start_camera_${index}`);
        const stopButton = document.getElementById(`stop_camera_${index}`);
        const captureButton = document.getElementById(`capture_photo_${index}`);
        const switchButton = document.getElementById(`switch_camera_${index}`);
        const locationStatusDiv = document.getElementById(`location_status_${index}`);

        if(locationStatusDiv) locationStatusDiv.innerHTML = '';
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
             Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर कॅमेरा अॅक्सेसला सपोर्ट करत नाही.' }); return;
        }
        if(startButton) startButton.style.display = 'none';
        if(stopButton) stopButton.style.display = 'inline-block';
        if(captureButton) { captureButton.style.display = 'inline-block'; captureButton.disabled = true; }
        if(switchButton) switchButton.style.display = 'inline-block';
        if(videoElement) videoElement.style.display = 'block';
        startStreamWithFacingMode(index);
    }

    function startStreamWithFacingMode(index) {
        const state = cameraStates[index];
        if (!state) return;
        const videoElement = document.getElementById(`camera_feed_${index}`);
        if (!videoElement) return;

        if (state.stream) { state.stream.getTracks().forEach(track => track.stop()); state.stream = null; }
        videoElement.style.backgroundColor = '#ddd';
        const constraints = { video: { facingMode: state.facingMode }, audio: false };

        navigator.mediaDevices.getUserMedia(constraints)
            .then(stream => {
                state.stream = stream;
                videoElement.srcObject = stream;
                videoElement.style.backgroundColor = 'transparent';
                videoElement.play().then(() => getGeoLocation(index)).catch(playError => {
                    console.error(`Error playing video ${index}:`, playError); stopCamera(index);
                });
            })
            .catch(err => {
                console.error(`getUserMedia error ${index}:`, err); stopCamera(index);
                // Basic error reporting
                Swal.fire({ icon: 'error', title: 'कॅमेरा त्रुटी', text: `कॅमेरा ${index} सुरू करण्यात अयशस्वी.` });
            });
    }

    function stopCamera(index) {
        const state = cameraStates[index];
        if (state && state.stream) { state.stream.getTracks().forEach(track => track.stop()); state.stream = null; }
        const videoElement = document.getElementById(`camera_feed_${index}`);
        const startButton = document.getElementById(`start_camera_${index}`);
        const stopButton = document.getElementById(`stop_camera_${index}`);
        const captureButton = document.getElementById(`capture_photo_${index}`);
        const switchButton = document.getElementById(`switch_camera_${index}`);
        if(videoElement) { videoElement.srcObject = null; videoElement.style.display = 'none'; videoElement.style.backgroundColor = '#eee'; }
        if(startButton) startButton.style.display = 'inline-block';
        if(stopButton) stopButton.style.display = 'none';
        if(captureButton) { captureButton.style.display = 'none'; captureButton.disabled = true; }
        if(switchButton) switchButton.style.display = 'none';
     }

    function switchCamera(index) {
         const state = cameraStates[index];
         if (!state || !state.stream) return;
         state.facingMode = (state.facingMode === 'environment') ? 'user' : 'environment';
         resetCaptureState(index);
         startStreamWithFacingMode(index);
     }

    function capturePhoto(index) {
         const state = cameraStates[index];
         const videoElement = document.getElementById(`camera_feed_${index}`);
         const canvasElement = document.getElementById(`photo_canvas_${index}`);
         if (!state || !state.stream || !videoElement || videoElement.readyState < videoElement.HAVE_ENOUGH_DATA) {
              Swal.fire({ icon: 'warning', title: 'त्रुटी', text: `कॅमेरा ${index} तयार नाही.` }); return;
         }
         if (!locationCaptured[index]) {
              Swal.fire({ icon: 'warning', title: 'लोकेशन आवश्यक', text: `फोटो ${index} साठी लोकेशन आवश्यक आहे.`}); getGeoLocation(index); return;
         }
         canvasElement.width = videoElement.videoWidth;
         canvasElement.height = videoElement.videoHeight;
         canvasElement.getContext('2d').drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
         const dataUrl = canvasElement.toDataURL('image/jpeg', 0.85);
         const photoPreview = document.getElementById(`photo_preview_${index}`);
         const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
         const locationStatusDiv = document.getElementById(`location_status_${index}`);
         if(photoPreview) { photoPreview.src = dataUrl; photoPreview.style.display = 'block'; }
         if(capturedImageDataInput) capturedImageDataInput.value = dataUrl;
         const keepExistingInput = document.getElementById(`keep_existing_image_${index}`);
         if (keepExistingInput) keepExistingInput.value = "0";
         if(locationStatusDiv) {
             let currentStatus = locationStatusDiv.innerHTML;
             if (currentStatus.includes("लोकेशन") && !currentStatus.includes("फोटो कॅप्चर")) {
                  locationStatusDiv.innerHTML += ` <span class="text-primary"><i class="fas fa-check-circle"></i> फोटो ${index} कॅप्चर झाला.</span>`;
             } else if (!currentStatus.includes("लोकेशन")) {
                 locationStatusDiv.innerHTML = `<span class="text-primary"><i class="fas fa-check-circle"></i> फोटो ${index} कॅप्चर झाला.</span>`;
             }
         }
         clearError(capturedImageDataInput); // Clear validation on successful capture
         const cameraSection = document.getElementById(`camera_section_${index}`);
         if(cameraSection) cameraSection.classList.remove('is-invalid');
         const errorDiv = cameraSection.querySelector('.error-msg');
         if(errorDiv) errorDiv.style.display = 'none';

         stopCamera(index); // Stop after capture
     }

    function resetCaptureState(index) {
         if (index === null) return;
         const photoPreview = document.getElementById(`photo_preview_${index}`);
         const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
         const locationStatusDiv = document.getElementById(`location_status_${index}`);
         const latitudeInput = document.getElementById(`latitude_${index}`);
         const longitudeInput = document.getElementById(`longitude_${index}`);
         const keepExistingInput = document.getElementById(`keep_existing_image_${index}`);
         const cameraSection = document.getElementById(`camera_section_${index}`);
         if (photoPreview) { photoPreview.style.display = 'none'; photoPreview.src = '#'; }
         if (capturedImageDataInput) capturedImageDataInput.value = '';
         if (locationStatusDiv) locationStatusDiv.innerHTML = '';
         locationCaptured[index] = false;
         delete capturedCoords[index];
         if (isUpdateMode && document.querySelector(`#camera_section_${index} .existing-image-display img`)) {
             if (keepExistingInput) keepExistingInput.value = "1";
         } else {
             if (keepExistingInput) keepExistingInput.value = "0";
         }
         if(cameraSection) cameraSection.classList.remove('is-invalid');
         const errorDiv = cameraSection.querySelector('.error-msg');
         if(errorDiv) errorDiv.style.display = 'none';
         if(latitudeInput) latitudeInput.classList.remove('is-invalid');
         if(longitudeInput) longitudeInput.classList.remove('is-invalid');
    }

    function setupCameraListeners() {
        for (let i = 1; i <= NUM_CAMERAS; i++) {
            const startBtn = document.getElementById(`start_camera_${i}`);
            const stopBtn = document.getElementById(`stop_camera_${i}`);
            const captureBtn = document.getElementById(`capture_photo_${i}`);
            const switchBtn = document.getElementById(`switch_camera_${i}`);
            if(startBtn) startBtn.addEventListener('click', () => startCamera(i));
            if(stopBtn) stopBtn.addEventListener('click', () => stopCamera(i));
            if(captureBtn) captureBtn.addEventListener('click', () => capturePhoto(i));
            if(switchBtn) switchBtn.addEventListener('click', () => switchCamera(i));
        }
    }
    // --- End Camera Logic ---


    // --- Validation Helper Functions ---
    function showErrorMsg(element, message) {
        if (!element) return;
        let container = element.closest('.form-group') || element.closest('.form-row > div') || element.closest('.camera_section');
        if (!container) container = element.parentElement; // Fallback

        let errorDiv = container.querySelector('.error-msg');
        if (!errorDiv) {
            // Find where to insert: after the input or radio group if possible
            let insertAfter = element.type === 'radio' ? container.querySelector('.radio-group') : element;
             if(!insertAfter && element.classList.contains('camera_section')) { // Special case for camera
                 insertAfter = container.querySelector('.location_status'); // Insert after status div
             }
             if (!insertAfter) insertAfter = element; // Fallback

            errorDiv = document.createElement('div');
            errorDiv.className = 'error-msg';
            insertAfter.parentNode.insertBefore(errorDiv, insertAfter.nextSibling);
        }

        errorDiv.textContent = message;
        errorDiv.style.display = 'block';

        // Add invalid class to the input/textarea or the container for radios/camera
        if (element.type === 'radio') {
            container?.classList.add('is-invalid');
        } else if (element.classList.contains('camera_section')) {
             element.classList.add('is-invalid');
        }
        else {
             element.classList.add('is-invalid');
             container?.classList.add('is-invalid'); // Also mark container for textareas in rows
        }
    }

    function clearError(element) {
        if (!element) return;
         let container = element.closest('.form-group') || element.closest('.form-row > div') || element.closest('.camera_section');
        if (!container) container = element.parentElement;

        const errorDiv = container?.querySelector('.error-msg');
        if (errorDiv) {
            errorDiv.style.display = 'none';
            errorDiv.textContent = ''; // Clear text
        }

        // Remove invalid class
         if (element.type === 'radio') {
            // Check if ANY radio in the group is now checked before clearing container
            const groupName = element.name;
            const isAnyChecked = inspectionForm.querySelector(`input[name="${groupName}"]:checked`);
             if(isAnyChecked) {
                container?.classList.remove('is-invalid');
             }
        } else if (element.classList.contains('camera_section')) {
             element.classList.remove('is-invalid'); // Remove from section itself
        } else {
             element.classList.remove('is-invalid');
             // Remove from container only if the element is valid (useful for textareas in rows)
             container?.classList.remove('is-invalid');
        }
    }
    // --- End Validation Helpers ---
        function showErrorMsg1(container, message) {
            const errorDiv = container.querySelector('.photo-location-error');
            
            if (errorDiv) {
                errorDiv.textContent = message;
                errorDiv.style.color = 'red';
            }
            container.classList.add('border', 'border-danger', 'rounded', 'p-2');
        }
        function clearErrorMsg1(container) {
            const errorDiv = container.querySelector('.photo-location-error');
            if (errorDiv) errorDiv.textContent = '';
            container.classList.remove('border', 'border-danger');
        }

    // --- Form Validation on Submit ---
     inspectionForm.addEventListener('submit', function(event) {
         let isValid = true;
         let firstErrorElement = null;

         // --- Reset ALL previous errors ---
         inspectionForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
         inspectionForm.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');
         // --- End Reset ---

         // 1. Check Required Radio Buttons
         const radioGroups = {};
         inspectionForm.querySelectorAll('input[type="radio"][required]').forEach(radio => {
             const groupName = radio.name;
            //  const isVisible = radio.offsetParent !== null; // Check if visible
            //  if (isVisible) { // Only validate visible radios
                if (!radioGroups[groupName]) {
                    radioGroups[groupName] = { elements: [], isChecked: false, firstRadio: radio };
                }
                radioGroups[groupName].elements.push(radio);
                if (radio.checked) {
                    radioGroups[groupName].isChecked = true;
                }
            //  }
         });

         for (const name in radioGroups) {
             if (!radioGroups[name].isChecked) {
                 isValid = false;
                 const firstRadio = radioGroups[name].firstRadio;
                 showErrorMsg(firstRadio, 'कृपया एक पर्याय निवडा.');
                 if (!firstErrorElement) firstErrorElement = firstRadio.closest('.form-group'); // Scroll to container
             }
         }

        // 2. Check Required Textareas (Skip those in hidden sections)
        inspectionForm.querySelectorAll('textarea[required]').forEach(textarea => {
            const sectionContent = textarea.closest('.section-content');
            const isSectionVisible = !sectionContent || sectionContent.style.display !== 'none';
            
            if (isSectionVisible && !textarea.value.trim()) {
                isValid = false;
                showErrorMsg(textarea, 'हे फील्ड आवश्यक आहे.');
                if (!firstErrorElement) firstErrorElement = textarea;
            }
        });

         // 3. Check Required Number Inputs
         inspectionForm.querySelectorAll('input[type="number"][required]').forEach(input => {
             const isVisible = input.offsetParent !== null;
             if (isVisible && (input.value === '' || input.value === null || parseFloat(input.value) < 0)) {
                 isValid = false;
                 showErrorMsg(input, 'कृपया वैध संख्या (0 किंवा अधिक) नमूद करा.');
                 if (!firstErrorElement) firstErrorElement = input;
             }
         });

         // 4. Check Camera/Location Fields
         for (let i = 1; i <= NUM_CAMERAS; i++) {
    const imageDataInput = document.getElementById(`captured_image_data_${i}`);
    const latitudeInput = document.getElementById(`latitude_${i}`);
    const longitudeInput = document.getElementById(`longitude_${i}`);
    const cameraSection = document.getElementById(`camera_section_${i}`);
    const keepExistingInput = document.getElementById(`keep_existing_image_${i}`);
    const hasExistingImage = keepExistingInput && keepExistingInput.value === "1";
    const hasNewImage = imageDataInput && imageDataInput.value;
    const hasLat = latitudeInput && latitudeInput.value;
    const hasLon = longitudeInput && longitudeInput.value;

    let errorMsgText = '';

    // NEW: For all 4 photos, either new image + location or existing image must be present
    if (!hasNewImage && !hasExistingImage) {
        isValid = false;
        errorMsgText = `फोटो ${i} आवश्यक आहे. कृपया फोटो कॅप्चर करा.`;
    } else if (hasNewImage && (!hasLat || !hasLon)) {
        isValid = false;
        errorMsgText = `फोटो ${i} साठी लोकेशन आवश्यक आहे.`;
    }

    if (errorMsgText) {
        showErrorMsg1(cameraSection, errorMsgText); // Show error on the section
        if (!firstErrorElement) firstErrorElement = cameraSection;
        cameraSection.classList.add('is-invalid'); // Optional: Add red border class
    } else {
        clearErrorMsg1(cameraSection); // Optional: if you want to clear old errors
        cameraSection.classList.remove('is-invalid');
    }
}
         // --- Final Actions ---
         if (!isValid) {
             event.preventDefault();
             Swal.fire({
                 icon: 'error',
                 title: 'फॉर्म अपूर्ण आहे',
                 text: 'कृपया लाल रंगात दर्शविलेली सर्व अनिवार्य (*) फील्ड तपासा आणि भरा.',
             });
             if (firstErrorElement) {
                 const closedSectionContent = firstErrorElement.closest('.section-content');
                 if (closedSectionContent && closedSectionContent.style.display === 'none') {
                     const sectionId = closedSectionContent.id.split('-')[1];
                     const title = document.querySelector(`.section-title[data-section="${sectionId}"]`);
                     if (title && title.querySelector('.toggle-icon').textContent === '+') {
                        title.click();
                     }
                 }
                 setTimeout(() => {
                    firstErrorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(firstErrorElement.tagName)) {
                         firstErrorElement.focus({ preventScroll: true });
                     } else { // Try focusing the first invalid input *within* the container
                         const firstInputInside = firstErrorElement.querySelector('.is-invalid');
                         firstInputInside?.focus({ preventScroll: true });
                     }
                 }, 150);
             }
             submitButton.disabled = false;
             submitButton.innerHTML = '<i class="fas fa-save"></i> सबमिट';
         } else {
             submitButton.disabled = true;
             submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> सबमिट करत आहे...';
         }
     });


    // --- Textarea Toggle and Dropdown Logic ---
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('inspectionForm');
        if (!form) return;

        // Radio button change listener for dynamic textareas
        const radioButtons = form.querySelectorAll('input[type="radio"]');
        // Values that trigger showing the textarea (usually 'yes' or similar positive confirmation)
        const positiveValues = ['yes', 'व्यवस्थित', 'चांगली', 'केलेली', 'उपलब्ध आहे', 'उपलब्ध', 'होय'];

        const handleRadioChange = (event) => {
            const radio = event.target;
            const radioGroupName = radio.name;
            // Find the checked radio *within the specific group that changed*
            const selectedRadio = form.querySelector(`input[name="${radioGroupName}"]:checked`);
            const selectedValue = selectedRadio ? selectedRadio.value : null;

            const textareaRows = form.querySelectorAll(`.form-row.textarea-row[data-controlled-by="${radioGroupName}"]`);

            textareaRows.forEach(textareaRow => {
                const textareas = textareaRow.querySelectorAll('textarea');
                // Show if a radio *is selected* in this group AND its value is in positiveValues
                const shouldShow = selectedValue && positiveValues.includes(selectedValue);

                textareaRow.style.display = shouldShow ? 'flex' : 'none';

                textareas.forEach(ta => {
                    if (shouldShow) {
                        ta.setAttribute('required', 'required');
                    } else {
                        ta.removeAttribute('required');
                        // --- Crucially: Clear errors when hiding ---
                        clearError(ta);
                        // ta.value = ''; // Optionally clear value
                    }
                });
                 // Also clear potential errors on the row container itself when hiding
                if (!shouldShow) {
                    textareaRow.classList.remove('is-invalid');
                }
            });

            // Also clear the error message for the radio group itself when a selection is made
             clearError(radio);
        };

        radioButtons.forEach(radio => {
            radio.addEventListener('change', handleRadioChange);
             // Trigger on load ONLY if it controls textareas AND is checked
            if (radio.checked && form.querySelector(`.form-row.textarea-row[data-controlled-by="${radio.name}"]`)) {
                 handleRadioChange({ target: radio });
            }
        });

        // Clear errors on input/textarea change
        form.querySelectorAll('input[required], textarea[required]').forEach(input => {
             if(input.type !== 'radio') { // Radios handled in their change listener
                 input.addEventListener('input', () => clearError(input));
                 input.addEventListener('change', () => clearError(input)); // For number inputs sometimes
             }
        });


        // Section Dropdown Toggle Logic
        const sectionTitles = document.querySelectorAll('.section-title');
        sectionTitles.forEach(title => {
            const sectionId = title.dataset.section;
            const content = document.getElementById('section-' + sectionId);
            if (!content) return;
            const icon = title.querySelector('.toggle-icon');
            const isInitiallyOpen = sectionId === '1';
            content.style.display = isInitiallyOpen ? 'block' : 'none';
            icon.textContent = isInitiallyOpen ? '−' : '+';
            title.addEventListener('click', function () {
                const isCurrentlyOpen = content.style.display === 'block';
                content.style.display = isCurrentlyOpen ? 'none' : 'block';
                icon.textContent = isCurrentlyOpen ? '+' : '−';
            });
        });

        // Initialize Camera Listeners
        setupCameraListeners();

    }); // End DOMContentLoaded

</script>

</body>
</html>