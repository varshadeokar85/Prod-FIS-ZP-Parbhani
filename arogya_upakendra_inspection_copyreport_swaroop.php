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
        $sql_all = "SELECT * FROM health_subcenter_inspection_new WHERE id = ?";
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
                                <div class="card-title">Sub Centre level Monitoring Checklist <?php echo $isUpdate ? "(ID: ".htmlspecialchars($id).")" : "(नवीन नोंद)"; ?></div>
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
                                     <form id="inspectionForm" action="arogya_upakendra_inspection_save.php" method="post" enctype="multipart/form-data" novalidate>
                                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                                         <!-- START: SECTION 1 -->
                                        <div class="section-title" data-section="1">1. Physical  Infrastructure &nbsp;<span class="text-danger">*</span><span class="toggle-icon">−</span></div>
                                        <div class="section-content" id="section-1" style="display: block;">

                                            <div class="sub-section">1.Subcentre located near the main habitation<span class="text-danger">*</span></div>
                                            <div class="form-group">
                                                <div class="radio-group">
                                                    <!-- NAME CHANGED to match database column -->
                                                    <label><input type="radio" name="subcentre_location" value="yes" ...> Yes</label>
                                                    <label><input type="radio" name="subcentre_location" value="no" ...> No</label>
                                                </div>
                                                 <div class="error-msg">Please chose option.</div> <!-- Error Message -->
                                            </div>
                                           

                                            <div class="sub-section">2.Functioning in Govt building: <span class="text-danger">*</span></div>
                                            <div class="form-group"> <!-- Group for Lokhandi Darwaja -->
                                                
                                                 <div class="radio-group" >
                                                    <label><input type="radio" name="govt_building" value="yes" required <?php echo ($isUpdate && ($schoolData['govt_building'] ?? '') === 'yes') ? 'checked' : ''; ?>>Yes</label>
                                                    <label><input type="radio" name="govt_building" value="no" required <?php echo ($isUpdate && ($schoolData['govt_building'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                                </div>
                                                   <div class="error-msg">choose option.</div>
                                            </div>
                                             

                                           <!-- Textarea Row for Praveshdwar (Lokhandi Darwaja) -->
                                           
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


                                         <div class="sub-section">3. Building in good physical condition <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="building_condition" value="yes" required <?php echo ($isUpdate && ($schoolData['building_condition'] ?? '') === 'yes') ? 'checked' : ''; ?>> होय</label>
                                                <label><input type="radio" name="building_condition" value="no" required <?php echo ($isUpdate && ($schoolData['building_condition'] ?? '') === 'no') ? 'checked' : ''; ?>> नाही </label>
                                            </div>
                                             <div class="error-msg">Choose option.</div>
                                          </div>
                                           

                                         <div class="sub-section">4.Electricity with power back up <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="electricity_backup" value="yes" required <?php echo ($isUpdate && ($schoolData['electricity_backup'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="electricity_backup" value="no" required <?php echo ($isUpdate && ($schoolData['electricity_backup'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                           

                                        
                                         <div class="sub-section">5.Running 24*7  water supply <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="water_supply_24x7" value="yes" required <?php echo ($isUpdate && ($schoolData['water_supply_24x7'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="water_supply_24x7" value="no" required <?php echo ($isUpdate && ($schoolData['water_supply_24x7'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">6.ANM quarter available <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="anm_quarter_available" value="yes" required <?php echo ($isUpdate && ($schoolData['anm_quarter_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="anm_quarter_available" value="no" required <?php echo ($isUpdate && ($schoolData['anm_quarter_available'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">7.ANM residing at SC <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="anm_residing_at_sc" value="yes" required <?php echo ($isUpdate && ($schoolData['anm_residing_at_sc'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="anm_residing_at_sc" value="no" required <?php echo ($isUpdate && ($schoolData['anm_residing_at_sc'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">8.Functional labour room <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="functional_labour_room" value="yes" required <?php echo ($isUpdate && ($schoolData['functional_labour_room'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="functional_labour_room" value="no" required <?php echo ($isUpdate && ($schoolData['functional_labour_room'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">9.Functional and clean toilet attached to labour room <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="functional_clean_toilet" value="yes" required <?php echo ($isUpdate && ($schoolData['functional_clean_toilet'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="functional_clean_toilet" value="no" required <?php echo ($isUpdate && ($schoolData['functional_clean_toilet'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">10.Functional New Born Care Corner (functional radiant warmer with neo-natal ambu bag) <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="functional_nbcc" value="yes" required <?php echo ($isUpdate && ($schoolData['functional_nbcc'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="functional_nbcc" value="no" required <?php echo ($isUpdate && ($schoolData['functional_nbcc'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">11.General  cleanliness in the facility  <span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="general_cleanliness" value="yes" required <?php echo ($isUpdate && ($schoolData['general_cleanliness'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="general_cleanliness" value="no" required <?php echo ($isUpdate && ($schoolData['general_cleanliness'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">12.Availability of complaint/ suggestion box<span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="complaint_box_available" value="yes" required <?php echo ($isUpdate && ($schoolData['complaint_box_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="complaint_box_available" value="no" required <?php echo ($isUpdate && ($schoolData['complaint_box_available'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>
                                          <div class="sub-section">13.Availability of deep burial pit for biomedical waste management / any other mechanism<span class="text-danger">*</span></div>
                                           <div class="form-group">
                                            <div class="radio-group" >
                                                <label><input type="radio" name="deep_burial_pit_available" value="yes" required <?php echo ($isUpdate && ($schoolData['deep_burial_pit_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="deep_burial_pit_available" value="no" required <?php echo ($isUpdate && ($schoolData['deep_burial_pit_available'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                            </div>
                                            <div class="error-msg">Choose option.</div>
                                          </div>

                                     </div>
                                     
                                     <!-- END: SECTION 1 -->

                                     <!-- START: SECTION 2 -->
                                     <div class="section-title" data-section="2">2. Essential Supplies&nbsp; <span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                     <div class="section-content" id="section-2">
                                          <!-- Repeat pattern: .form-group > .radio-group + .error-msg -->
                                          <!-- Repeat pattern: .form-row.textarea-row > div > textarea + .error-msg -->
                                        <div class="sub-section">1. Pregnancy testing Kits <span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="pregnancy_kits_available" value="yes" required <?php echo ($isUpdate && ($schoolData['pregnancy_kits_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="pregnancy_kits_available" value="no" required <?php echo ($isUpdate && ($schoolData['pregnancy_kits_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option.</div>
                                        </div>
                                        

                                        <div class="sub-section">2. Urine albumin and sugar testing kit<span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="urine_testing_kit_available" value="yes" required <?php echo ($isUpdate && ($schoolData['urine_testing_kit_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="urine_testing_kit_available" value="no" required <?php echo ($isUpdate && ($schoolData['urine_testing_kit_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option</div>
                                        </div>
                                     

                                        <div class="sub-section">3.OCPs<span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="ocps_available" value="yes" required <?php echo ($isUpdate && ($schoolData['ocps_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="ocps_available" value="no" required <?php echo ($isUpdate && ($schoolData['ocps_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option.</div>
                                        </div>
                                        
                                        <div class="sub-section">4.EC pills<span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="ec_pills_available" value="yes" required <?php echo ($isUpdate && ($schoolData['ec_pills_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="ec_pills_available" value="no" required <?php echo ($isUpdate && ($schoolData['ec_pills_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option.</div>
                                        </div>
                                        
                                        <div class="sub-section">5.IUCDs<span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="iucds_available" value="yes" required <?php echo ($isUpdate && ($schoolData['iucds_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="iucds_available" value="no" required <?php echo ($isUpdate && ($schoolData['iucds_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option.</div>
                                        </div>
                                        
                                        <div class="sub-section">6.Sanitary napkins<span class="text-danger">*</span></div>
                                        <div class="form-group">
                                            <div class="radio-group">
                                                <label><input type="radio" name="sanitary_napkins_available" value="yes" required <?php echo ($isUpdate && ($schoolData['sanitary_napkins_available'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                                <label><input type="radio" name="sanitary_napkins_available" value="no" required <?php echo ($isUpdate && ($schoolData['sanitary_napkins_available'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                            </div>
                                            <div class="error-msg">choose option.</div>
                                        </div>
                                        
                                    </div>
                                    <!-- END: SECTION 2 -->

                                   <!-- START: SECTION 3 -->
                                <div class="section-title" data-section="3">3. Quality parameters of the facility: &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                <div class="section-content" id="section-3">
                                    <div class="sub-section">1. Correctly measure BP<span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_measure_bp" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_measure_bp'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_measure_bp" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_measure_bp'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">2. Correctly measure hemoglobin <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_measure_hemoglobin" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_measure_hemoglobin'] ?? '') === 'yes') ? 'checked' : ''; ?>>Yes</label>
                                            <label><input type="radio" name="qpf_measure_hemoglobin" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_measure_hemoglobin'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">3.Correctly measure urine albumin and protein <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_measure_urine" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_measure_urine'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_measure_urine" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_measure_urine'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">4. Identify high risk pregnancy<span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_identify_high_risk_pregnancy" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_identify_high_risk_pregnancy'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_identify_high_risk_pregnancy" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_identify_high_risk_pregnancy'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">5. Awareness on referral PHC and FRU <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_awareness_referral_phc" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_referral_phc'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_awareness_referral_phc" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_referral_phc'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">6.Correct use of partograph <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_use_of_partograph" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_use_of_partograph'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_use_of_partograph" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_use_of_partograph'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">7. Provide essential newborn care(thermoregulation, breastfeeding and asepsis) <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_newborn_care" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_newborn_care'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_newborn_care" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_newborn_care'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">8.Correctly insert IUCD<span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_insert_iucd" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_insert_iucd'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_insert_iucd" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_insert_iucd'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">9. Correctly administer vaccine <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_administer_vaccine" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_administer_vaccine'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_administer_vaccine" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_administer_vaccine'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">10.Adherence to IMEP protocols <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_adherence_imep" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_adherence_imep'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_adherence_imep" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_adherence_imep'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">11. Segregation of waste in colour coded bins <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_waste_segregation" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_waste_segregation'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_waste_segregation" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_waste_segregation'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">12. Guidance/ Support for breast feeding method <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_breastfeeding_guidance" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_breastfeeding_guidance'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_breastfeeding_guidance" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_breastfeeding_guidance'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">13. Correctly identifies signs of Pneumonia and dehydration <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_identify_pneumonia" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_identify_pneumonia'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_identify_pneumonia" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_identify_pneumonia'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">14. Awareness on Immunization Schedule <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_awareness_immunization_schedule" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_immunization_schedule'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_awareness_immunization_schedule" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_immunization_schedule'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">15. Awareness on site of administration of vaccine <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_awareness_vaccine_site" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_vaccine_site'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_awareness_vaccine_site" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_awareness_vaccine_site'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                    
                                    <div class="sub-section">16. Functionality of AVD system <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="qpf_functionality_avd_system" value="yes" required <?php echo ($isUpdate && ($schoolData['qpf_functionality_avd_system'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="qpf_functionality_avd_system" value="no" required <?php echo ($isUpdate && ($schoolData['qpf_functionality_avd_system'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                </div>
                                <!-- END: SECTION 3 -->

                                                                    <!-- START: SECTION 4 -->
                                <div class="section-title" data-section="4">4.IEC display &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
                                <div class="section-content" id="section-4">
                                    <div class="sub-section">1. Approach roads have directions to the sub centre <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_approach_roads_directions" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_approach_roads_directions'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_approach_roads_directions" value="no" required <?php echo ($isUpdate && ($schoolData['iec_approach_roads_directions'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">2. Citizen Charter <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_citizen_charter" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_citizen_charter'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_citizen_charter" value="no" required <?php echo ($isUpdate && ($schoolData['iec_citizen_charter'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">3. Timings of the Sub Centre <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_timings_display" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_timings_display'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_timings_display" value="no" required <?php echo ($isUpdate && ($schoolData['iec_timings_display'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">4. Visit schedule of “ANMs” <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_anm_visit_schedule" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_anm_visit_schedule'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_anm_visit_schedule" value="no" required <?php echo ($isUpdate && ($schoolData['iec_anm_visit_schedule'] ?? '') === 'no') ? 'checked' : ''; ?>> NO</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">5.Area distribution of the ANMs/ VHND plan <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_anm_area_distribution" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_anm_area_distribution'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_anm_area_distribution" value="no" required <?php echo ($isUpdate && ($schoolData['iec_anm_area_distribution'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">6.SBA Protocol Posters <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_sba_protocol_posters" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_sba_protocol_posters'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_sba_protocol_posters" value="no" required <?php echo ($isUpdate && ($schoolData['iec_sba_protocol_posters'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">7.JSSK entitlements <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_jssk_entitlements" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_jssk_entitlements'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_jssk_entitlements" value="no" required <?php echo ($isUpdate && ($schoolData['iec_jssk_entitlements'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">8.Immunization Schedule <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_immunization_schedule_display" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_immunization_schedule_display'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_immunization_schedule_display" value="no" required <?php echo ($isUpdate && ($schoolData['iec_immunization_schedule_display'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">9.JSY entitlements <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_jsy_entitlements" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_jsy_entitlements'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_jsy_entitlements" value="no" required <?php echo ($isUpdate && ($schoolData['iec_jsy_entitlements'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>

                                    <div class="sub-section">10.Other related IEC material <span class="text-danger">*</span></div>
                                    <div class="form-group">
                                        <div class="radio-group">
                                            <label><input type="radio" name="iec_other_material" value="yes" required <?php echo ($isUpdate && ($schoolData['iec_other_material'] ?? '') === 'yes') ? 'checked' : ''; ?>> Yes</label>
                                            <label><input type="radio" name="iec_other_material" value="no" required <?php echo ($isUpdate && ($schoolData['iec_other_material'] ?? '') === 'no') ? 'checked' : ''; ?>> No</label>
                                        </div>
                                        <div class="error-msg">Please choose an option.</div>
                                    </div>
                                </div>
                                <!-- END: SECTION 4 -->

                                                                   <!-- START: SECTION 5 (FULLY CORRECTED) -->
<div class="section-title" data-section="5">5. Human Resource: &nbsp;<span class="text-danger">*</span><span class="toggle-icon">+</span></div>
<div class="section-content" id="section-5">
    <div class="table-responsive">
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
                border: 2px solid black;
            }
            table th, table td {
                border: 1px solid black;
                padding: 8px;
                text-align: center;
            }
        </style>
        <table>
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Human resource</th>
                    <th>Numbers</th>
                    <th>Trainings received</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>ANM</td>
                    <td><input type="text" class="form-control" name="hr_anm_number" value="<?php echo htmlspecialchars($schoolData['hr_anm_number'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="hr_anm_training" value="<?php echo htmlspecialchars($schoolData['hr_anm_training'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>2nd ANM</td>
                    <td><input type="text" class="form-control" name="hr_2nd_anm_number" value="<?php echo htmlspecialchars($schoolData['hr_2nd_anm_number'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="hr_2nd_anm_training" value="<?php echo htmlspecialchars($schoolData['hr_2nd_anm_training'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>MPW - Male</td>
                    <td><input type="text" class="form-control" name="hr_mpw_male_number" value="<?php echo htmlspecialchars($schoolData['hr_mpw_male_number'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="hr_mpw_male_training" value="<?php echo htmlspecialchars($schoolData['hr_mpw_male_training'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Others, specify</td>
                    <td><input type="text" class="form-control" name="hr_others_number" value="<?php echo htmlspecialchars($schoolData['hr_others_number'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="hr_others_training" value="<?php echo htmlspecialchars($schoolData['hr_others_training'] ?? ''); ?>"></td>
                </tr>
            </tbody>
        </table>
        <br>
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <label>Remark</label>
                    <textarea class="form-control" name="hr_remark"><?php echo htmlspecialchars($schoolData['hr_remark'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- END: SECTION 5 -->

                                     <!-- START: SECTION 6 -->
<div class="section-title" data-section="6">
    6. Equipment &nbsp;<span class="text-danger">*</span>
    <span class="toggle-icon">+</span>
</div>

<div class="section-content" id="section-6">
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
                <th>Sr.No</th>
                <th>Equipment</th>
                <th>Available and Functional</th>
                <th>Available but non-functional</th>
                <th>Not Available</th>
            </tr>
        </thead>



        <tbody>
            <tr>
                <td>1</td>
                <td>Haemoglobinometer</td>
                <td><input type="text" class="form-control" name="eq_hb_meter_functional" value="<?php echo htmlspecialchars($schoolData['eq_hb_meter_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_hb_meter_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_hb_meter_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_hb_meter_na" value="<?php echo htmlspecialchars($schoolData['eq_hb_meter_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Any other method for Hemoglobin Estimation</td>
                <td><input type="text" class="form-control" name="eq_other_hb_method_functional" value="<?php echo htmlspecialchars($schoolData['eq_other_hb_method_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_other_hb_method_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_other_hb_method_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_other_hb_method_na" value="<?php echo htmlspecialchars($schoolData['eq_other_hb_method_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Blood sugar testing kits</td>
                <td><input type="text" class="form-control" name="eq_sugar_kits_functional" value="<?php echo htmlspecialchars($schoolData['eq_sugar_kits_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_sugar_kits_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_sugar_kits_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_sugar_kits_na" value="<?php echo htmlspecialchars($schoolData['eq_sugar_kits_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>4</td>
                <td>BP Instrument and Stethoscope</td>
                <td><input type="text" class="form-control" name="eq_bp_instrument_functional" value="<?php echo htmlspecialchars($schoolData['eq_bp_instrument_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_bp_instrument_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_bp_instrument_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_bp_instrument_na" value="<?php echo htmlspecialchars($schoolData['eq_bp_instrument_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Delivery equipment</td>
                <td><input type="text" class="form-control" name="eq_delivery_equip_functional" value="<?php echo htmlspecialchars($schoolData['eq_delivery_equip_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_delivery_equip_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_delivery_equip_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_delivery_equip_na" value="<?php echo htmlspecialchars($schoolData['eq_delivery_equip_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>6</td>
                <td>Neonatal ambu bag</td>
                <td><input type="text" class="form-control" name="eq_neonatal_ambu_bag_functional" value="<?php echo htmlspecialchars($schoolData['eq_neonatal_ambu_bag_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_neonatal_ambu_bag_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_neonatal_ambu_bag_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_neonatal_ambu_bag_na" value="<?php echo htmlspecialchars($schoolData['eq_neonatal_ambu_bag_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>7</td>
                <td>Adult weighing machine</td>
                <td><input type="text" class="form-control" name="eq_adult_weighing_machine_functional" value="<?php echo htmlspecialchars($schoolData['eq_adult_weighing_machine_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_adult_weighing_machine_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_adult_weighing_machine_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_adult_weighing_machine_na" value="<?php echo htmlspecialchars($schoolData['eq_adult_weighing_machine_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>8</td>
                <td>Infant/New born weighing machine</td>
                <td><input type="text" class="form-control" name="eq_infant_weighing_machine_functional" value="<?php echo htmlspecialchars($schoolData['eq_infant_weighing_machine_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_infant_weighing_machine_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_infant_weighing_machine_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_infant_weighing_machine_na" value="<?php echo htmlspecialchars($schoolData['eq_infant_weighing_machine_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>9</td>
                <td>Needle & Hub Cutter</td>
                <td><input type="text" class="form-control" name="eq_needle_cutter_functional" value="<?php echo htmlspecialchars($schoolData['eq_needle_cutter_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_needle_cutter_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_needle_cutter_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_needle_cutter_na" value="<?php echo htmlspecialchars($schoolData['eq_needle_cutter_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>10</td>
                <td>Color coded bins</td>
                <td><input type="text" class="form-control" name="eq_color_bins_functional" value="<?php echo htmlspecialchars($schoolData['eq_color_bins_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_color_bins_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_color_bins_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_color_bins_na" value="<?php echo htmlspecialchars($schoolData['eq_color_bins_na'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>11</td>
                <td>RBSK pictorial tool kit</td>
                <td><input type="text" class="form-control" name="eq_rbsk_toolkit_functional" value="<?php echo htmlspecialchars($schoolData['eq_rbsk_toolkit_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_rbsk_toolkit_non_functional" value="<?php echo htmlspecialchars($schoolData['eq_rbsk_toolkit_non_functional'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="eq_rbsk_toolkit_na" value="<?php echo htmlspecialchars($schoolData['eq_rbsk_toolkit_na'] ?? ''); ?>"></td>
            </tr>
        </tbody>


    </table>

    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <textarea class="form-control" name="eq_remark"><?php echo htmlspecialchars($schoolData['eq_remark'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
</div>

                                    

                                   <!-- START: SECTION 7 -->
                                  <div class="section-title" data-section="7">
    7. VI: Service Delivery in the last two quarters &nbsp;<span class="text-danger">*</span>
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

    <!-- START: Fully Corrected Table for Section 7 -->
    <table>
        <thead>
            <tr>
                <th>Sr.No</th>
                <th>Service Utilization Parameter</th>
                <th>Q1</th>
                <th>Q2</th> <!-- Corrected Header -->
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Number of estimated pregnancies</td>
                <td><input type="text" class="form-control" name="sd_est_pregnancies_q1" value="<?php echo htmlspecialchars($schoolData['sd_est_pregnancies_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_est_pregnancies_q2" value="<?php echo htmlspecialchars($schoolData['sd_est_pregnancies_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>2</td>
                <td>AMCTS entry on percentage of women registered in the first trimester</td>
                <td><input type="text" class="form-control" name="sd_women_reg_first_tri_q1" value="<?php echo htmlspecialchars($schoolData['sd_women_reg_first_tri_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_women_reg_first_tri_q2" value="<?php echo htmlspecialchars($schoolData['sd_women_reg_first_tri_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>3</td>
                <td>No. of pregnant women given IFA</td>
                <td><input type="text" class="form-control" name="sd_pw_given_ifa_q1" value="<?php echo htmlspecialchars($schoolData['sd_pw_given_ifa_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_pw_given_ifa_q2" value="<?php echo htmlspecialchars($schoolData['sd_pw_given_ifa_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Number of deliveries conducted at SC</td>
                <td><input type="text" class="form-control" name="sd_deliveries_at_sc_q1" value="<?php echo htmlspecialchars($schoolData['sd_deliveries_at_sc_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_deliveries_at_sc_q2" value="<?php echo htmlspecialchars($schoolData['sd_deliveries_at_sc_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Number of deliveries conducted at home</td>
                <td><input type="text" class="form-control" name="sd_deliveries_at_home_q1" value="<?php echo htmlspecialchars($schoolData['sd_deliveries_at_home_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_deliveries_at_home_q2" value="<?php echo htmlspecialchars($schoolData['sd_deliveries_at_home_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>6</td>
                <td>No. of neonates initiated breast feeding within one hour</td>
                <td><input type="text" class="form-control" name="sd_neonates_breastfeeding_1hr_q1" value="<?php echo htmlspecialchars($schoolData['sd_neonates_breastfeeding_1hr_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_neonates_breastfeeding_1hr_q2" value="<?php echo htmlspecialchars($schoolData['sd_neonates_breastfeeding_1hr_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>7</td>
                <td>Number of children screened for Defects at birth under RBSK</td>
                <td><input type="text" class="form-control" name="sd_children_screened_rbsk_q1" value="<?php echo htmlspecialchars($schoolData['sd_children_screened_rbsk_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_children_screened_rbsk_q2" value="<?php echo htmlspecialchars($schoolData['sd_children_screened_rbsk_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>8</td>
                <td>No. of sick children referred</td>
                <td><input type="text" class="form-control" name="sd_sick_children_referred_q1" value="<?php echo htmlspecialchars($schoolData['sd_sick_children_referred_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_sick_children_referred_q2" value="<?php echo htmlspecialchars($schoolData['sd_sick_children_referred_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>9</td>
                <td>No. of pregnant women referred</td>
                <td><input type="text" class="form-control" name="sd_pw_referred_q1" value="<?php echo htmlspecialchars($schoolData['sd_pw_referred_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_pw_referred_q2" value="<?php echo htmlspecialchars($schoolData['sd_pw_referred_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>10</td>
                <td>ANC1 registration</td>
                <td><input type="text" class="form-control" name="sd_anc1_registration_q1" value="<?php echo htmlspecialchars($schoolData['sd_anc1_registration_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_anc1_registration_q2" value="<?php echo htmlspecialchars($schoolData['sd_anc1_registration_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>11</td>
                <td>ANC3 coverage</td>
                <td><input type="text" class="form-control" name="sd_anc3_coverage_q1" value="<?php echo htmlspecialchars($schoolData['sd_anc3_coverage_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_anc3_coverage_q2" value="<?php echo htmlspecialchars($schoolData['sd_anc3_coverage_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>12</td>
                <td>ANC4 Coverage</td>
                <td><input type="text" class="form-control" name="sd_anc4_coverage_q1" value="<?php echo htmlspecialchars($schoolData['sd_anc4_coverage_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_anc4_coverage_q2" value="<?php echo htmlspecialchars($schoolData['sd_anc4_coverage_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>13</td>
                <td>No. of IUCD insertions</td>
                <td><input type="text" class="form-control" name="sd_iucd_insertions_q1" value="<?php echo htmlspecialchars($schoolData['sd_iucd_insertions_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_iucd_insertions_q2" value="<?php echo htmlspecialchars($schoolData['sd_iucd_insertions_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>14</td>
                <td>No. of children fully immunized</td>
                <td><input type="text" class="form-control" name="sd_children_fully_immunized_q1" value="<?php echo htmlspecialchars($schoolData['sd_children_fully_immunized_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_children_fully_immunized_q2" value="<?php echo htmlspecialchars($schoolData['sd_children_fully_immunized_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>15</td>
                <td>Measles coverage</td>
                <td><input type="text" class="form-control" name="sd_measles_coverage_q1" value="<?php echo htmlspecialchars($schoolData['sd_measles_coverage_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_measles_coverage_q2" value="<?php echo htmlspecialchars($schoolData['sd_measles_coverage_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>16</td>
                <td>No. of children given ORS + Zinc</td>
                <td><input type="text" class="form-control" name="sd_children_ors_zinc_q1" value="<?php echo htmlspecialchars($schoolData['sd_children_ors_zinc_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_children_ors_zinc_q2" value="<?php echo htmlspecialchars($schoolData['sd_children_ors_zinc_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>17</td>
                <td>No. of children given Vitamin A</td>
                <td><input type="text" class="form-control" name="sd_children_vitamin_a_q1" value="<?php echo htmlspecialchars($schoolData['sd_children_vitamin_a_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_children_vitamin_a_q2" value="<?php echo htmlspecialchars($schoolData['sd_children_vitamin_a_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>18</td>
                <td>No. of children given IFA Syrup</td>
                <td><input type="text" class="form-control" name="sd_children_ifa_syrup_q1" value="<?php echo htmlspecialchars($schoolData['sd_children_ifa_syrup_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_children_ifa_syrup_q2" value="<?php echo htmlspecialchars($schoolData['sd_children_ifa_syrup_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>19</td>
                <td>No. of Maternal deaths recorded, if any</td>
                <td><input type="text" class="form-control" name="sd_maternal_deaths_q1" value="<?php echo htmlspecialchars($schoolData['sd_maternal_deaths_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_maternal_deaths_q2" value="<?php echo htmlspecialchars($schoolData['sd_maternal_deaths_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>20</td>
                <td>No. of still birth recorded, if any</td>
                <td><input type="text" class="form-control" name="sd_still_births_q1" value="<?php echo htmlspecialchars($schoolData['sd_still_births_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_still_births_q2" value="<?php echo htmlspecialchars($schoolData['sd_still_births_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>21</td>
                <td>Neonatal deaths recorded, if any</td>
                <td><input type="text" class="form-control" name="sd_neonatal_deaths_q1" value="<?php echo htmlspecialchars($schoolData['sd_neonatal_deaths_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_neonatal_deaths_q2" value="<?php echo htmlspecialchars($schoolData['sd_neonatal_deaths_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>22</td>
                <td>Number of VHNSC meeting attended</td>
                <td><input type="text" class="form-control" name="sd_vhnsc_meetings_attended_q1" value="<?php echo htmlspecialchars($schoolData['sd_vhnsc_meetings_attended_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_vhnsc_meetings_attended_q2" value="<?php echo htmlspecialchars($schoolData['sd_vhnsc_meetings_attended_q2'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>23</td>
                <td>Service delivery data submitted for MCTS updation</td>
                <td><input type="text" class="form-control" name="sd_data_submitted_mcts_q1" value="<?php echo htmlspecialchars($schoolData['sd_data_submitted_mcts_q1'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sd_data_submitted_mcts_q2" value="<?php echo htmlspecialchars($schoolData['sd_data_submitted_mcts_q2'] ?? ''); ?>"></td>
            </tr>
        </tbody>
    </table>

    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <!-- Corrected Remark Field -->
                <textarea class="form-control" name="sd_remark"><?php echo htmlspecialchars($schoolData['sd_remark'] ?? ''); ?></textarea>
            </div>
        </div>
    </div> 
    <!-- END: Fully Corrected Table for Section 7 -->
</div>  





    <!-- START: SECTION 8 -->
    <div class="section-title" data-section="8">
        8.VIII: Record Maintenance &nbsp;<span class="text-danger">*</span>
        <span class="toggle-icon">+</span>
    </div>
    <div class="section-content" id="section-8">
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
                border: 2px solid black;
            }
            table th, table td {
                border: 1px solid black;
                padding: 8px;
                text-align: center;
            }
        </style>

        <table>
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Record</th>
                    <th>Available and Upto-date and correctly</th>
                    <th>Available but non-maintained</th>
                    <th>Not Available</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Untied funds expenditure (Rs 10,000-Check % expenditure)</td>
                    <td><input type="text" class="form-control" name="rm_untied_funds_exp_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_untied_funds_exp_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_untied_funds_exp_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_untied_funds_exp_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_untied_funds_exp_na" value="<?php echo htmlspecialchars($schoolData['rm_untied_funds_exp_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Annual maintenance grant (Rs 10,000-Check % expenditure)</td>
                    <td><input type="text" class="form-control" name="rm_annual_maint_grant_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_annual_maint_grant_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_annual_maint_grant_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_annual_maint_grant_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_annual_maint_grant_na" value="<?php echo htmlspecialchars($schoolData['rm_annual_maint_grant_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Payments under JSY</td>
                    <td><input type="text" class="form-control" name="rm_jsy_payments_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_jsy_payments_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_jsy_payments_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_jsy_payments_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_jsy_payments_na" value="<?php echo htmlspecialchars($schoolData['rm_jsy_payments_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>VHND plan</td>
                    <td><input type="text" class="form-control" name="rm_vhnd_plan_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_vhnd_plan_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vhnd_plan_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_vhnd_plan_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vhnd_plan_na" value="<?php echo htmlspecialchars($schoolData['rm_vhnd_plan_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>VHSNC meeting minutes and action taken</td>
                    <td><input type="text" class="form-control" name="rm_vhsns_minutes_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_vhsns_minutes_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vhsns_minutes_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_vhsns_minutes_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vhsns_minutes_na" value="<?php echo htmlspecialchars($schoolData['rm_vhsns_minutes_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Eligible couple register</td>
                    <td><input type="text" class="form-control" name="rm_eligible_couple_register_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_eligible_couple_register_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_eligible_couple_register_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_eligible_couple_register_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_eligible_couple_register_na" value="<?php echo htmlspecialchars($schoolData['rm_eligible_couple_register_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>MCH register (as per GOI)</td>
                    <td><input type="text" class="form-control" name="rm_mch_register_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_mch_register_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_mch_register_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_mch_register_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_mch_register_na" value="<?php echo htmlspecialchars($schoolData['rm_mch_register_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Delivery Register as per GOI format</td>
                    <td><input type="text" class="form-control" name="rm_delivery_register_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_delivery_register_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_delivery_register_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_delivery_register_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_delivery_register_na" value="<?php echo htmlspecialchars($schoolData['rm_delivery_register_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Stock register</td>
                    <td><input type="text" class="form-control" name="rm_stock_register_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_stock_register_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_stock_register_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_stock_register_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_stock_register_na" value="<?php echo htmlspecialchars($schoolData['rm_stock_register_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Due lists</td>
                    <td><input type="text" class="form-control" name="rm_due_lists_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_due_lists_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_due_lists_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_due_lists_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_due_lists_na" value="<?php echo htmlspecialchars($schoolData['rm_due_lists_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>MCP cards</td>
                    <td><input type="text" class="form-control" name="rm_mcp_cards_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_mcp_cards_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_mcp_cards_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_mcp_cards_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_mcp_cards_na" value="<?php echo htmlspecialchars($schoolData['rm_mcp_cards_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Village register</td>
                    <td><input type="text" class="form-control" name="rm_village_register_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_village_register_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_village_register_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_village_register_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_village_register_na" value="<?php echo htmlspecialchars($schoolData['rm_village_register_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Referral Registers (In and Out)</td>
                    <td><input type="text" class="form-control" name="rm_referral_registers_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_referral_registers_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_referral_registers_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_referral_registers_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_referral_registers_na" value="<?php echo htmlspecialchars($schoolData['rm_referral_registers_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>List of families with 0-6 years children under RBSK</td>
                    <td><input type="text" class="form-control" name="rm_rbsk_children_list_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_rbsk_children_list_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_rbsk_children_list_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_rbsk_children_list_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_rbsk_children_list_na" value="<?php echo htmlspecialchars($schoolData['rm_rbsk_children_list_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Line listing of severely anemic pregnant women</td>
                    <td><input type="text" class="form-control" name="rm_anemic_pw_list_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_anemic_pw_list_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_anemic_pw_list_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_anemic_pw_list_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_anemic_pw_list_na" value="<?php echo htmlspecialchars($schoolData['rm_anemic_pw_list_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Updated Microplan</td>
                    <td><input type="text" class="form-control" name="rm_updated_microplan_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_updated_microplan_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_updated_microplan_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_updated_microplan_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_updated_microplan_na" value="<?php echo htmlspecialchars($schoolData['rm_updated_microplan_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Vaccine supply for each session day (check availability of all vaccines)</td>
                    <td><input type="text" class="form-control" name="rm_vaccine_supply_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_vaccine_supply_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vaccine_supply_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_vaccine_supply_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_vaccine_supply_na" value="<?php echo htmlspecialchars($schoolData['rm_vaccine_supply_na'] ?? ''); ?>"></td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Due list and work plan received from MCTS Portal through Mobile/ Physically</td>
                    <td><input type="text" class="form-control" name="rm_due_list_from_mcts_uptodate" value="<?php echo htmlspecialchars($schoolData['rm_due_list_from_mcts_uptodate'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_due_list_from_mcts_not_maintained" value="<?php echo htmlspecialchars($schoolData['rm_due_list_from_mcts_not_maintained'] ?? ''); ?>"></td>
                    <td><input type="text" class="form-control" name="rm_due_list_from_mcts_na" value="<?php echo htmlspecialchars($schoolData['rm_due_list_from_mcts_na'] ?? ''); ?>"></td>
                </tr>
            </tbody>
        </table>

        <br>
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <label>Remark</label>
                    <!-- Corrected Remark Field -->
                    <textarea class="form-control" name="rm_remark"><?php echo htmlspecialchars($schoolData['rm_remark'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>
    </div>
    <!-- END: SECTION 8 -->

    
    
    <!-- START: SECTION 9 -->
<div class="section-title" data-section="9">
    9. Referral Linkages in last two quarters&nbsp;<span class="text-danger">*</span>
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
                <th>Sr.No</th>
                <th>Record</th>
                <th>Mode of Transport (Specify Govt./ Pvt)</th>
                <th>No. of women transported during ANC/INC/PNC</th>
                <th>No. of sick infants transported</th>
                <th>Free/Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Home to facility</td>
                <td><input type="text" class="form-control" name="ref_home_to_facility_transport" value="<?php echo htmlspecialchars($schoolData['ref_home_to_facility_transport'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_home_to_facility_women" value="<?php echo htmlspecialchars($schoolData['ref_home_to_facility_women'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_home_to_facility_infants" value="<?php echo htmlspecialchars($schoolData['ref_home_to_facility_infants'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_home_to_facility_payment" value="<?php echo htmlspecialchars($schoolData['ref_home_to_facility_payment'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Inter facility</td>
                <td><input type="text" class="form-control" name="ref_inter_facility_transport" value="<?php echo htmlspecialchars($schoolData['ref_inter_facility_transport'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_inter_facility_women" value="<?php echo htmlspecialchars($schoolData['ref_inter_facility_women'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_inter_facility_infants" value="<?php echo htmlspecialchars($schoolData['ref_inter_facility_infants'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_inter_facility_payment" value="<?php echo htmlspecialchars($schoolData['ref_inter_facility_payment'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Facility to Home (drop back)</td>
                <td><input type="text" class="form-control" name="ref_facility_to_home_transport" value="<?php echo htmlspecialchars($schoolData['ref_facility_to_home_transport'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_facility_to_home_women" value="<?php echo htmlspecialchars($schoolData['ref_facility_to_home_women'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_facility_to_home_infants" value="<?php echo htmlspecialchars($schoolData['ref_facility_to_home_infants'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="ref_facility_to_home_payment" value="<?php echo htmlspecialchars($schoolData['ref_facility_to_home_payment'] ?? ''); ?>"></td>
            </tr>
        </tbody>
    </table>

    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <!-- Corrected Remark Field -->
                <textarea class="form-control" name="ref_remark"><?php echo htmlspecialchars($schoolData['ref_remark'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
</div>
<!-- END: SECTION 9 -->

<!-- START: SECTION 10 -->
<div class="section-title" data-section="10"> <!-- Corrected data-section to "10" -->
    10. Previous supervisory visits&nbsp;<span class="text-danger">*</span>
    <span class="toggle-icon">+</span>
</div>

<div class="section-content" id="section-10" style="display: none;"> <!-- Corrected id to "section-10" -->
    <style>
        #section-10 table { /* Corrected CSS selector */
            border-collapse: collapse;
            width: 100%;
            border: 2px solid black; /* Outer border */
        }
        #section-10 th, 
        #section-10 td {
            border: 1px solid black; /* Cell border */
            padding: 8px;
            text-align: center;
        }
    </style>

    <table>
        <thead>
            <tr>
                <th>Sr.No</th>
                <th>Name and Designation of the Supervisor</th>
                <th>Place of Posting</th>
                <th>Date of Visit</th>
            </tr>
        </thead>
        <!-- The entire tbody below is corrected -->
        <tbody>
            <tr>
                <td>1</td>
                <td><input type="text" class="form-control" name="sv1_name_designation" value="<?php echo htmlspecialchars($schoolData['sv1_name_designation'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv1_posting_place" value="<?php echo htmlspecialchars($schoolData['sv1_posting_place'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv1_visit_date" value="<?php echo htmlspecialchars($schoolData['sv1_visit_date'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>2</td>
                <td><input type="text" class="form-control" name="sv2_name_designation" value="<?php echo htmlspecialchars($schoolData['sv2_name_designation'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv2_posting_place" value="<?php echo htmlspecialchars($schoolData['sv2_posting_place'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv2_visit_date" value="<?php echo htmlspecialchars($schoolData['sv2_visit_date'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>3</td>
                <td><input type="text" class="form-control" name="sv3_name_designation" value="<?php echo htmlspecialchars($schoolData['sv3_name_designation'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv3_posting_place" value="<?php echo htmlspecialchars($schoolData['sv3_posting_place'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv3_visit_date" value="<?php echo htmlspecialchars($schoolData['sv3_visit_date'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>4</td>
                <td><input type="text" class="form-control" name="sv4_name_designation" value="<?php echo htmlspecialchars($schoolData['sv4_name_designation'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv4_posting_place" value="<?php echo htmlspecialchars($schoolData['sv4_posting_place'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv4_visit_date" value="<?php echo htmlspecialchars($schoolData['sv4_visit_date'] ?? ''); ?>"></td>
            </tr>
            <tr>
                <td>5</td>
                <td><input type="text" class="form-control" name="sv5_name_designation" value="<?php echo htmlspecialchars($schoolData['sv5_name_designation'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv5_posting_place" value="<?php echo htmlspecialchars($schoolData['sv5_posting_place'] ?? ''); ?>"></td>
                <td><input type="text" class="form-control" name="sv5_visit_date" value="<?php echo htmlspecialchars($schoolData['sv5_visit_date'] ?? ''); ?>"></td>
            </tr>
        </tbody>
    </table>

    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <label>Remark</label>
                <!-- Corrected Remark Field -->
                <textarea class="form-control" name="sv_remark"><?php echo htmlspecialchars($schoolData['sv_remark'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
</div>
<!-- END: SECTION 10 -->

            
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
                                            <button type="submit" name="submit_health_inspection" id="submit_health_inspection" class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);">
                                                <i class="fas fa-save"></i> सबमिट
                                            </button>                                     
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