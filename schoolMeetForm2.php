<!DOCTYPE html>
<?php
session_start();

// // Error reporting for debugging (remove or adjust for production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include("include/sweatAlert.php"); // Make sure this includes SweetAlert2 JS/CSS if not included elsewhere
include('include/conn.php'); // Ensure this path is correct

$id = isset($_GET['id']) ? (int)$_GET['id'] : null; // Sanitize ID
$isUpdate = false; // Flag to check if we are updating (We should fetch existing data to set this properly if needed)
$schoolData = []; // To hold existing data for update

// Default values to avoid undefined index errors later
$school_name = '';
$udise_code = '';
$hos_name = '';
$hos_mobile_number = '';
$inspection_date = '';
$schoolChoice = '';
$taluka = '';


if ($id) {
    // --- Fetch data from school_visit table ---
    // NOTE: This example assumes you might be *editing* an existing record.
    // If this form is ONLY for adding NEW data related to the visit ID,
    // you might not need to fetch schoolData details here, just the basic visit info.
    // Adjust the SQL and logic based on whether this is an ADD or EDIT form for form2 details.
    // For now, we fetch the initial visit details.
    // We'll assume $isUpdate will be determined later based on whether details *for form 2* exist.

    $sql_visit = "SELECT school_name, udise_code, hos_name, hos_mobile_number, inspection_date, schoolChoice, taluka
                  FROM school_visit WHERE id = ?";
    $stmt_visit = $conn->prepare($sql_visit);
    if ($stmt_visit) {
        $stmt_visit->bind_param("i", $id);
        $stmt_visit->execute();
        $result_visit = $stmt_visit->get_result();
        if ($result_visit->num_rows > 0) {
            $row_visit = $result_visit->fetch_assoc();
            // Assign fetched values safely
            $school_name = $row_visit['school_name'] ?? '';
            $udise_code = $row_visit['udise_code'] ?? '';
            $hos_name = $row_visit['hos_name'] ?? '';
            $hos_mobile_number = $row_visit['hos_mobile_number'] ?? '';
            $inspection_date = $row_visit['inspection_date'] ?? '';
            $schoolChoice = $row_visit['schoolChoice'] ?? '';
            $taluka = $row_visit['taluka'] ?? '';

            // --- NOW, TRY TO FETCH EXISTING FORM 2 DATA ---
            // Replace 'school_visit_details' with your actual table name for form 2 data
            // Replace 'visit_id_foreign_key' with the foreign key column linking to school_visit.id
            $sql_details = "SELECT * FROM school_visit_details WHERE school_visit_id = ?"; // Adjust table/column name
            $stmt_details = $conn->prepare($sql_details);
            if ($stmt_details) {
                 $stmt_details->bind_param("i", $id);
                 $stmt_details->execute();
                 $result_details = $stmt_details->get_result();
                 if ($result_details->num_rows > 0) {
                    $schoolData = $result_details->fetch_assoc(); // Load existing form 2 data
                    $isUpdate = true; // Data exists, so it's an update
                    // Note: Image filenames etc. would be in $schoolData if fetched correctly
                 }
                 $stmt_details->close();
            } else {
                 error_log("DB Error (school_visit_details prepare): " . $conn->error);
                 // Continue as if it's a new entry, $isUpdate remains false
            }

        } else {
            $_SESSION['message'] = "शालेय भेट रेकॉर्ड आयडी: " . htmlspecialchars($id) . " साठी सापडला नाही.";
            $_SESSION['msg_type'] = "error";
            header("Location: school_report.php");
            exit;
        }
        $stmt_visit->close();
    } else {
        error_log("DB Error (school_visit prepare): " . $conn->error);
        $_SESSION['message'] = "डाटाबेस त्रुटी: माहिती लोड करण्यात अयशस्वी.";
        $_SESSION['msg_type'] = "error";
        header("Location: school_report.php");
        exit;
    }
} else {
    $_SESSION['message'] = "अवैध किंवा गहाळ भेटीचा आयडी.";
    $_SESSION['msg_type'] = "error";
    header("Location: EmpDashboard.php");
    exit;
}

// Keep connection open for the form processing later
?>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली - शालेय भेट पत्र</title>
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
                urls: ["assets/css/fonts.min.css"], // Ensure path is correct
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- CSS Files -->
    <?php include('include/links.php'); // Ensure path is correct ?>
    <style>
        /* --- General Styles --- */
        .action-buttons { display: inline-flex; gap: 10px; margin-left: 95%; }
        .dat { color: #2a2f5b; font-size: 15px; font-weight: 300; }
        .back-button { margin-top: 10px; background-color: #5c55bf; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; text-decoration: none; display: inline-block; position: absolute; top: 10px; right: 10px; padding: 8px 15px; }
        .is-invalid + .invalid-feedback { display: block; }
        .alert-secondary { display: none !important; }
        .error-message { color: red; }
        @media (max-width: 1250px) { .btnsubmit { text-align: center; } }
        .btn { margin-top: 5px; margin-left: 8px; }
        .select2-container--default .select2-selection--single { height: calc(2.25rem + 2px); }
        .is-invalid { border-color: #dc3545 !important; }
        .invalid-feedback { display: none; width: 100%; margin-top: 0.25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback, .is-invalid + .select2-container + .invalid-feedback { display: block; }
        .is-invalid + .select2-container .select2-selection { border-color: #dc3545 !important; }
        .location_status { font-size: 0.9em; margin-top: 5px; min-height: 20px; text-align: left; }
        .form-group label { margin-bottom: 0.5rem; white-space: normal; }
        .sub { display: flex; flex-direction: row; justify-content: center; margin-top: 20px; }
        .remark { width: 100%; }
        .fa, .fas { font-family: 'Font Awesome 5 Solid'; font-weight: 900; }
        .spinner-border-sm { width: 0.8rem; height: 0.8rem; }
        small.form-text { display: block; margin-bottom: 5px; }
        .required-label::after { content: " *"; color: red; }

        /* --- Styles for Individual Camera Sections --- */
        .camera_section {
            border: 1px dashed #ccc;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
            border-radius: 0.25rem;
            position: relative;
        }

        .camera_feed_individual {
            width: 320px;
            max-width: 100%;
            height: auto;
            display: none; /* Initially hidden */
            margin: 10px auto 10px auto;
            border: 1px solid #ccc;
            background-color: #eee;
            transform: scaleX(1); /* Default, no flip */
        }
        .camera_feed_individual.mirrored {
             transform: scaleX(-1); /* Flip horizontally for front camera */
        }


        .photo_canvas_individual { display: none; } /* Hidden canvas for processing */

        .controls-preview-wrapper {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 5px;
        }

        .camera-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .camera-controls button {
            margin: 0 5px 5px 0; /* Reset left margin from .btn, add right/bottom */
        }

        .photo_preview {
            max-width: 160px;
            max-height: 120px;
            border: 1px solid #007bff;
            padding: 3px;
            display: none; /* Hidden initially */
            object-fit: contain;
            background-color: #eee;
            margin-top: 5px;
        }

        .existing-image-display img {
            max-width: 100px;
            max-height: 100px;
            border: 1px solid #ddd;
            display: block;
            margin-top: 5px;
        }

        /* Radio button styling */
         .radio-container { display: flex; gap: 15px; align-items: center; margin-top: 5px; flex-wrap: wrap; }
         .radio-option { margin-right: 5px; }
         .radio-input { margin-right: 5px; transform: scale(1.1); }
         .radio-label { display: block; margin-bottom: 0.25rem; font-weight: 500; }

        /* Highlight invalid radio containers */
        .radio-container.is-invalid {
             border: 1px solid #dc3545;
             border-radius: .25rem;
             padding: 5px;
         }
         .radio-container ~ .invalid-feedback { display: none; }
         .radio-container.is-invalid ~ .invalid-feedback { display: block; }

         /* Style for invalid camera sections */
        .camera_section.is-invalid {
             border: 1px solid #dc3545 !important;
         }
         .invalid-feedback.photo-feedback,
         .invalid-feedback.location-feedback {
             display: none;
         }
         /* JS handles showing feedback within invalid sections */
         .dt{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-content: flex-end;
            margin-top: 21px;
         }
         .dat {
            white-space: nowrap; /* Prevents line break within the date text */
        }
        @media screen and (max-width: 768px) {
            .dt {
                flex-direction: column; /* Stack items vertically */
                align-items: flex-start; /* Align to the left on mobile */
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
                                    <div class="card-title">शालेय भेट पत्र
                                        <div class="dt">
                                            <span class="dat">भेटीचा दिनांक : <span><?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?> </span></span>
                                            <span class="dat">अपेक्षित भेटीचा दिनांक : <span><?php echo !empty($inspection_date) ? date("d-m-Y", strtotime($inspection_date)) : 'N/A'; ?></span></span>
                                        </div>
                                        <!-- Modified button to call JS function -->
                                        <button type="button" onclick="goBack()" class="back-button">
                                            <i class="fas fa-arrow-left"></i> मागे जा
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                     <!-- Display Session Messages -->
                                    <?php
                                    if (isset($_SESSION['message']) && isset($_SESSION['msg_type'])) {
                                        // SweetAlert display logic from sweetAlert.php is expected here
                                    }
                                    unset($_SESSION['message']);
                                    unset($_SESSION['msg_type']);
                                    unset($_SESSION['error_message']);
                                    ?>

                                    <!-- Make sure action points to the correct processing script -->
                                    <form action="schoolMeetForm2_db1.php" method="POST" enctype="multipart/form-data" id="tourForm" class="needs-validation" novalidate>
                                        <input type="hidden" name="school_visit_id" value="<?php echo htmlspecialchars($id); ?>">
                                        <!-- <input type="hidden" name="is_update" value="<?php echo $isUpdate ? '1' : '0'; ?>"> -->

                                        <!-- Basic Info Row -->
                                        <div class="row" style="align-items: center">
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="school_name">शाळेचे नाव</label>
                                                    <input type="text" class="form-control" id="school_name" name="school_name" value="<?php echo htmlspecialchars($school_name ?? ''); ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="approvedTeachers" class="required-label">मंजूर शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="approvedTeachers" name="approvedTeachers" required min="0" placeholder="मंजूर शिक्षक संख्या" value="<?php echo htmlspecialchars($schoolData['approvedTeachers'] ?? ''); ?>">
                                                    <div class="invalid-feedback">कृपया मंजूर शिक्षक संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="workingTeachers" class="required-label">कार्यरत शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="workingTeachers" name="workingTeachers" required min="0" placeholder="कार्यरत शिक्षक संख्या" value="<?php echo htmlspecialchars($schoolData['workingTeachers'] ?? ''); ?>">
                                                    <div class="invalid-feedback" id="workingTeachersError">कृपया कार्यरत शिक्षक संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                             <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="femaleCount" class="required-label">स्त्री शिक्षक</label>
                                                    <input type="number" class="form-control" id="femaleCount" name="femaleCount" required min="0" placeholder="स्त्री शिक्षक संख्या" value="<?php echo htmlspecialchars($schoolData['femaleCount'] ?? ''); ?>">
                                                    <div class="invalid-feedback" id="femaleCountError">कृपया स्त्री शिक्षक संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                           <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="maleCount" class="required-label">पुरुष शिक्षक</label>
                                                    <input type="number" class="form-control" id="maleCount" name="maleCount" required min="0" placeholder="पुरुष शिक्षक संख्या" value="<?php echo htmlspecialchars($schoolData['maleCount'] ?? ''); ?>">
                                                    <div class="invalid-feedback" id="maleCountError">कृपया पुरुष शिक्षक संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="vacantTeachers">रिक्त शिक्षक संख्या</label>
                                                    <input type="number" class="form-control" id="vacantTeachers" name="vacantTeachers" required min="0" placeholder="रिक्त शिक्षक संख्या" readonly value="<?php echo htmlspecialchars($schoolData['vacantTeachers'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                             <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="presentteachers" class="required-label">भेटी दिवशी हजर शिक्षक</label>
                                                    <input type="number" class="form-control" id="presentteachers" name="presentteachers" placeholder="हजर शिक्षक संख्या" required min="0" value="<?php echo htmlspecialchars($schoolData['presentteachers'] ?? ''); ?>">
                                                    <div class="invalid-feedback" id="presentteachersError">भेटी दिवशी हजर शिक्षक संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="visitedClass" class="required-label">भेट दिलेला वर्ग</label>
                                                    <input type="text" class="form-control" id="visitedClass" name="visitedClass" value="<?php echo htmlspecialchars($schoolData['visitedClass'] ?? ''); ?>" required pattern="[^\s]+(\s[^\s]+)*" placeholder="भेट दिलेला वर्ग">
                                                    <div class="invalid-feedback">कृपया भेट दिलेला वर्ग प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                             <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="grade" class="required-label">इयत्ता</label>
                                                    <input type="text" class="form-control" id="grade" name="grade" value="<?php echo htmlspecialchars($schoolData['grade'] ?? ''); ?>" required pattern="[^\s]+(\s[^\s]+)*" placeholder="इयत्ता">
                                                    <div class="invalid-feedback">कृपया इयत्ता प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                             <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="section" class="required-label">तुकडी</label>
                                                    <input type="text" class="form-control" id="section" name="section" value="<?php echo htmlspecialchars($schoolData['section'] ?? ''); ?>" required pattern="[^\s]+(\s[^\s]+)*" placeholder="तुकडी">
                                                    <div class="invalid-feedback">कृपया तुकडी प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                        </div> <!-- End Basic Info Row -->

                                         <!-- Attendance Section -->
                                        <h4 style="margin-top: 20px; margin-bottom: 15px; width: 100%; border-bottom: 1px solid #eee; padding-bottom: 5px;">भेट दिलेल्या वर्गाचा पट व उपस्थिती</h4>
                                        <div class="row">
                                            <!-- Pat Section -->
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="boysCount" class="required-label">मुले (पट)</label>
                                                    <input type="number" class="form-control attendance-calc" id="boysCount" name="boysCount" required pattern="[0-9]+" placeholder="संख्या" min="0" value="<?php echo htmlspecialchars($schoolData['boysCount'] ?? '0'); ?>">
                                                    <div class="invalid-feedback">संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="girlsCount" class="required-label">मुली (पट)</label>
                                                    <input type="number" class="form-control attendance-calc" id="girlsCount" name="girlsCount" required pattern="[0-9]+" placeholder="संख्या" min="0" value="<?php echo htmlspecialchars($schoolData['girlsCount'] ?? '0'); ?>">
                                                    <div class="invalid-feedback">संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="totalCount">एकूण (पट)</label>
                                                    <input type="number" class="form-control" id="totalCount" name="totalCount" readonly placeholder="एकूण" value="<?php echo htmlspecialchars($schoolData['totalCount'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                             <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="attendancePercentage">उपस्थिती टक्केवारी (पट)</label>
                                                    <input type="text" class="form-control" id="attendancePercentage" name="attendancePercentage" readonly placeholder="%" value="100.00">
                                                </div>
                                            </div>

                                            <!-- Present Section -->
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="boysPresent" class="required-label">मुले (हजर)</label>
                                                    <input type="number" class="form-control attendance-calc" id="boysPresent" name="boysPresent" required pattern="[0-9]+" placeholder="संख्या" min="0" value="<?php echo htmlspecialchars($schoolData['boysPresent'] ?? '0'); ?>">
                                                    <div class="invalid-feedback">संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="girlsPresent" class="required-label">मुली (हजर)</label>
                                                    <input type="number" class="form-control attendance-calc" id="girlsPresent" name="girlsPresent" required pattern="[0-9]+" placeholder="संख्या" min="0" value="<?php echo htmlspecialchars($schoolData['girlsPresent'] ?? '0'); ?>">
                                                    <div class="invalid-feedback">संख्या प्रविष्ट करा.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="totalPresent">एकूण (हजर)</label>
                                                    <input type="number" class="form-control" id="totalPresent" name="totalPresent" readonly placeholder="एकूण" value="<?php echo htmlspecialchars($schoolData['totalPresent'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="attendancePercentagePresent">उपस्थिती टक्केवारी (हजर)</label>
                                                    <input type="text" class="form-control" id="attendancePercentagePresent" name="attendancePercentagePresent" readonly placeholder="%" value="<?php echo htmlspecialchars($schoolData['attendancePercentagePresent'] ?? '0.00'); ?>">
                                                </div>
                                            </div>

                                             <!-- Absent Section (Calculated) -->
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="boysAbsent">मुले (गैरहजर)</label>
                                                    <input type="number" class="form-control" id="boysAbsent" name="boysAbsent" readonly placeholder="संख्या" value="<?php echo htmlspecialchars($schoolData['boysAbsent'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="girlsAbsent">मुली (गैरहजर)</label>
                                                    <input type="number" class="form-control" id="girlsAbsent" name="girlsAbsent" readonly placeholder="संख्या" value="<?php echo htmlspecialchars($schoolData['girlsAbsent'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="totalAbsent">एकूण (गैरहजर)</label>
                                                    <input type="number" class="form-control" id="totalAbsent" name="totalAbsent" readonly placeholder="एकूण" value="<?php echo htmlspecialchars($schoolData['totalAbsent'] ?? '0'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="attendancePercentageAbsent">गैरहजर टक्केवारी</label>
                                                    <input type="text" class="form-control" id="attendancePercentageAbsent" name="attendancePercentageAbsent" readonly placeholder="%" value="<?php echo htmlspecialchars($schoolData['attendancePercentageAbsent'] ?? '0.00'); ?>">
                                                </div>
                                            </div>
                                        </div> <!-- End Attendance Row -->


                                        <!-- Physical Facilities Section -->
                                        <h4 style="margin-top: 20px; margin-bottom: 15px; width: 100%; border-bottom: 1px solid #eee; padding-bottom: 5px;">भौतिक सुविधा</h4>
                                        <div class="row">
                                            <?php
                                            $facilities = [
                                                1 => "आनंददायी अभ्यासक्रम अंमलबजावणी", 2 => "सखी सावित्री समिती", 3 => "तक्रार पेटी",
                                                4 => "सी.सी.टी.व्ही.", 5 => "मुलांचे स्वच्छतागृह - मुलांच्या मुतारी", 6 => "मुलींचे स्वच्छता गृह- मुलींच्या मुतारी",
                                                7 => "पिण्याचे पाणी", 8 => "शाळेत रेन वॉटर हार्वेस्टिंग", 9 => "परसबाग",
                                                10 => "प्रधानमंत्री पोषण शक्ती निर्माण योजना", 11 => "शालेय परिसर स्वच्छ आहे का?", 12 => "ग्रामपंचायतीकडून शाळा स्वच्छतेसाठी कर्मचारी आहेत?"
                                            ];

                                            foreach ($facilities as $i => $label):
                                                $fieldName = 'facility' . $i;
                                                $existingValue = $schoolData[$fieldName] ?? '';
                                                $isFacilityCheckedYes = ($existingValue === 'yes');
                                                $isFacilityCheckedNo = ($existingValue === 'no');
                                                $hasFacilityValue = ($isFacilityCheckedYes || $isFacilityCheckedNo);
                                            ?>
                                            <div class="col-md-3 col-lg-3">
                                                <div class="form-group">
                                                    <label for="<?php echo $fieldName; ?>-yes" class="radio-label required-label"><?php echo $label; ?></label>
                                                    <div id="<?php echo $fieldName; ?>-container" class="radio-container <?php echo ($hasFacilityValue && $isUpdate) ? 'was-validated' : ''; ?>">
                                                        <input type="radio" id="<?php echo $fieldName; ?>-yes" name="<?php echo $fieldName; ?>" value="yes" class="radio-input" required <?php echo $isFacilityCheckedYes ? 'checked' : ''; ?>>
                                                        <label for="<?php echo $fieldName; ?>-yes" class="radio-option">होय</label>

                                                        <input type="radio" id="<?php echo $fieldName; ?>-no" name="<?php echo $fieldName; ?>" value="no" class="radio-input" required <?php echo $isFacilityCheckedNo ? 'checked' : ''; ?>>
                                                        <label for="<?php echo $fieldName; ?>-no" class="radio-option">नाही</label>
                                                    </div>
                                                     <div class="invalid-feedback">कृपया एक पर्याय निवडा.</div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div> <!-- End Facilities Row -->


                                        <!-- Feedback Section -->
                                        <h4 style="margin-top: 20px; margin-bottom: 15px; width: 100%; border-bottom: 1px solid #eee; padding-bottom: 5px;">अध्ययन - क्षमता भेट दिलेला वर्ग / इयत्ता</h4>
                                        <div class="row">
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="reading_feedback" class="required-label">वाचन (अभिप्राय)</label>
                                                    <textarea class="form-control" name="reading_feedback" id="reading_feedback" rows="3" required placeholder="वाचनाबद्दल अभिप्राय"><?php echo htmlspecialchars($schoolData['reading_feedback'] ?? ''); ?></textarea>
                                                    <div class="invalid-feedback">कृपया वाचनाबद्दल अभिप्राय द्या.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="writing_feedback" class="required-label">लेखन (अभिप्राय)</label>
                                                    <textarea class="form-control" name="writing_feedback" id="writing_feedback" rows="3" required placeholder="लेखनाबद्दल अभिप्राय"><?php echo htmlspecialchars($schoolData['writing_feedback'] ?? ''); ?></textarea>
                                                    <div class="invalid-feedback">कृपया लेखनाबद्दल अभिप्राय द्या.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="math_feedback" class="required-label">गणितीय क्रिया (अभिप्राय)</label>
                                                    <textarea class="form-control" name="math_feedback" id="math_feedback" rows="3" required placeholder="गणितीय क्रियांबद्दल अभिप्राय"><?php echo htmlspecialchars($schoolData['math_feedback'] ?? ''); ?></textarea>
                                                    <div class="invalid-feedback">कृपया गणितीय क्रियांबद्दल अभिप्राय द्या.</div>
                                                </div>
                                            </div>
                                        </div> <!-- End Feedback Row -->

                                        <!-- Remark Section -->
                                         <div class="row">
                                            <div class="col-md-12 col-lg-12">
                                                <div class="form-group">
                                                    <label for="remark" class="required-label">उल्लेखनीय बाबी/एकंदरीत अभिप्राय</label>
                                                    <textarea class="form-control remark" name="remark" id="remark" rows="4" required placeholder="एकंदरीत अभिप्राय"><?php echo htmlspecialchars($schoolData['remark'] ?? ''); ?></textarea>
                                                    <div class="invalid-feedback">कृपया एकंदरीत अभिप्राय द्या.</div>
                                                </div>
                                            </div>
                                        </div><!-- End Remark Row -->


                                        <!-- Camera Section -->
                                         <h4 style="margin-top: 20px; margin-bottom: 15px; width: 100%; border-bottom: 1px solid #eee; padding-bottom: 5px;">भेटीचे थेट फोटो</h4>
                                         <div class="col-md-12 mb-3">
                                            <small class="form-text text-muted d-block text-center">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>
                                         </div>

                                        <div class="row">
                                            <?php for ($i = 1; $i <= 4; $i++):
                                                // Ensure keys exist before accessing for existing data display
                                                $existingImageVar = 'image_filename_' . $i;
                                                $existingLatVar = 'latitude_' . $i;
                                                $existingLonVar = 'longitude_' . $i;
                                                $hasExistingImage = isset($schoolData[$existingImageVar]) && !empty($schoolData[$existingImageVar]);
                                                $existingImagePath = $hasExistingImage ? "uploads/visit_images/" . htmlspecialchars($schoolData[$existingImageVar]) : null; // Make sure this path is correct
                                                $hasExistingLocation = isset($schoolData[$existingLatVar]) && !empty($schoolData[$existingLatVar]) && isset($schoolData[$existingLonVar]) && !empty($schoolData[$existingLonVar]);
                                                //$isRequired = ($i == 1); // Make the first photo required
                                                $isPhoto1Filled = $isRequired && $isUpdate && $hasExistingImage && $hasExistingLocation;
                                            ?>
                                            <div class="col-md-6 col-lg-6 mb-4">
                                                <div class="camera_section" id="camera_section_<?php echo $i; ?>">
                                                    <label class="font-weight-bold d-block <?php echo 'required-label'; ?>"> भेटीचा थेट फोटो <?php echo $i; ?>
                                                        <?php if ($isUpdate && $existingImagePath) echo '<small>(नवीन घेतल्यास जुना फोटो '.$i.' बदलेल)</small>'; ?>
                                                    </label>

                                                    <video id="camera_feed_<?php echo $i; ?>" class="camera_feed_individual" playsinline></video>
                                                    <canvas id="photo_canvas_<?php echo $i; ?>" class="photo_canvas_individual"></canvas>

                                                    <div class="controls-preview-wrapper">
                                                        <div class="camera-controls">
                                                            <button type="button" class="btn btn-info btn-sm start_camera" data-index="<?php echo $i; ?>" id="start_camera_<?php echo $i; ?>"> <i class="fas fa-camera"></i> कॅमेरा <?php echo $i; ?> सुरू</button>
                                                            <button type="button" class="btn btn-secondary btn-sm switch_camera" data-index="<?php echo $i; ?>" id="switch_camera_<?php echo $i; ?>" style="display: none;"> <i class="fas fa-sync-alt"></i> कॅमेरा बदला </button>
                                                            <button type="button" class="btn btn-success btn-sm capture_photo" data-index="<?php echo $i; ?>" id="capture_photo_<?php echo $i; ?>" style="display: none;" disabled> <i class="fas fa-camera-retro"></i> फोटो <?php echo $i; ?> काढा </button>
                                                            <button type="button" class="btn btn-warning btn-sm stop_camera" data-index="<?php echo $i; ?>" id="stop_camera_<?php echo $i; ?>" style="display: none;"> <i class="fas fa-stop-circle"></i> कॅमेरा <?php echo $i; ?> बंद</button>
                                                        </div>
                                                        <img class="photo_preview" id="photo_preview_<?php echo $i; ?>" src="#" alt="फोटो <?php echo $i; ?> प्रिव्ह्यू" />
                                                    </div>

                                                    <div class="location_status mt-2" id="location_status_<?php echo $i; ?>"></div>

                                                     <?php if ($isUpdate && $existingImagePath): ?>
                                                        <div class="mt-2 existing-image-display">
                                                            <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                                                            <img src="<?php echo $existingImagePath; ?>" alt="Current Image <?php echo $i; ?>">
                                                        </div>
                                                     <?php endif; ?>

                                                    <!-- Hidden Inputs -->
                                                    <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>" <?php if (!$isPhoto1Filled) echo 'required'; ?>>
                                                    <input type="hidden" class="latitude" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($schoolData[$existingLatVar] ?? ''); ?>" <?php if (!$isPhoto1Filled) echo 'required'; ?>>
                                                    <input type="hidden" class="longitude" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo htmlspecialchars($schoolData[$existingLonVar] ?? ''); ?>" <?php if (!$isPhoto1Filled) echo 'required'; ?>>

                                                    <div class="invalid-feedback photo-feedback" id="photo-feedback_<?php echo $i; ?>">कृपया फोटो <?php echo $i; ?> कॅप्चर करा.</div>
                                                    <div class="invalid-feedback location-feedback" id="location-feedback_<?php echo $i; ?>">फोटो <?php echo $i; ?> साठी लोकेशन आवश्यक आहे.</div>
                                                </div>
                                            </div>
                                            <?php endfor; ?>
                                        </div><!-- /row for cameras -->


                                        <!-- Submit Button -->
                                        <div class="sub">
                                            <button class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);" name="submitSchoolVisitDetails" id="submitBtn" type="submit">
                                                 <span class="spinner-border spinner-border-sm mr-2 d-none" role="status" aria-hidden="true"></span>
                                                 <span id="submitBtnText"><?php echo $isUpdate ? 'माहिती अपडेट करा' : 'माहिती सबमिट करा'; ?></span>
                                            </button>
                                        </div>
                                    </form>

                                </div> <!-- End Card Body -->
                            </div> <!-- End Card -->
                        </div> <!-- End Col -->
                    </div> <!-- End Row -->
                </div> <!-- End Page Inner -->
            </div> <!-- End Container -->

            <!--Footer-->
            <?php include('include/footer.php'); // Ensure path is correct ?>
            <!--End Footer-->
        </div> <!-- End Main Panel -->
    </div> <!-- End Wrapper -->

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); // Ensure path is correct ?>
    <!-- Make sure SweetAlert JS is included (usually in scripts.php or sweatAlert.php) -->
    <!-- Example: <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->


    <script>
        let formChanged = false; // Flag to track if the form has been modified
        let isSubmitting = false; // Flag to track if the form is currently submitting

        function markFormChanged() {
            if (!formChanged) {
                console.log("Form marked as changed.");
                formChanged = true;
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('tourForm');
            if (form) {
                form.querySelectorAll('input:not([type="hidden"]):not([readonly]), select, textarea').forEach(element => {
                    const eventType = (element.type === 'select-one' || element.type === 'radio' || element.type === 'checkbox') ? 'change' : 'input';
                    element.addEventListener(eventType, markFormChanged);
                });

                form.querySelectorAll('.radio-container input[type="radio"]').forEach(radio => {
                     radio.addEventListener('change', markFormChanged);
                });
            }
        });

        window.onbeforeunload = function(event) {
            if (formChanged && !isSubmitting) {
                const confirmationMessage = 'तुम्ही केलेले बदल सेव्ह केले जाणार नाहीत. तुम्हाला खात्री आहे की तुम्हाला हे पेज सोडायचे आहे?';
                (event || window.event).returnValue = confirmationMessage; // Standard
                return confirmationMessage; // For older browsers
            }
            return undefined; // No prompt
        };

        function goBack() {
            const targetUrl = "school_report.php"; // Target page

            if (formChanged && !isSubmitting) {
                Swal.fire({
                    title: 'तुम्ही केलेले बदल सेव्ह होणार नाहीत',
                    text: "तुम्हाला खात्री आहे की तुम्हाला मागे जायचे आहे?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'होय, मागे जा',
                    cancelButtonText: 'नाही, इथेच थांबा'
                }).then((result) => {
                    if (result.isConfirmed) {
                        formChanged = false; // Prevent onbeforeunload from firing now
                        window.location.href = targetUrl;
                    }
                });
            } else {
                window.location.href = targetUrl;
            }
        }

        (function () {
          'use strict'
          var forms = document.querySelectorAll('.needs-validation')
          Array.prototype.slice.call(forms)
            .forEach(function (form) {
              form.addEventListener('submit', function (event) {
                let isFormValid = form.checkValidity();
                let areCustomFieldsValid = validateCustomFields();
                let arePhotosValid = validateCameraPhotos();

                validateRadioGroups(form);

                if (!isFormValid || !areCustomFieldsValid || !arePhotosValid) {
                    console.log("Validation Failed:", { isFormValid, areCustomFieldsValid, arePhotosValid });
                    event.preventDefault();
                    event.stopPropagation();
                    isSubmitting = false; // Ensure submission flag is reset if validation fails

                    if (!arePhotosValid) {
                        Swal.fire({ icon: 'error', title: 'फोटो आवश्यक', text: 'कृपया किमान पहिला भेटीचा फोटो कॅप्चर करा आणि लोकेशन मिळवा.' });
                    } else if (!isFormValid || !areCustomFieldsValid) {
                         Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'कृपया सर्व आवश्यक (*) फील्ड्स योग्यरित्या भरा.' });
                    }

                   const firstInvalid = form.querySelector(':invalid, .is-invalid');
                   if (firstInvalid) {
                        console.log("Scrolling to first invalid:", firstInvalid);
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        try { firstInvalid.focus({ preventScroll: true }); } catch (e) { console.warn("Focus failed:", e)}
                   }

                } else {
                     isSubmitting = true; // Signal that submission is in progress

                     console.log("Validation Passed. Submitting...");
                     makeFieldsWritableBeforeSubmit();

                    const submitBtn = document.getElementById('submitBtn');
                    const submitBtnText = document.getElementById('submitBtnText');
                    const spinner = submitBtn.querySelector('.spinner-border');

                    submitBtn.disabled = true;
                    spinner.classList.remove('d-none');
                    submitBtnText.textContent = 'सबमिट करत आहे...';
                    // Form will submit now
                }

                form.classList.add('was-validated');

              }, false)
            })
        })()

        function validateRadioGroups(form) {
            const radioContainers = form.querySelectorAll('.radio-container');
            radioContainers.forEach(container => {
                const radios = container.querySelectorAll('input[type="radio"]');
                let isChecked = false;
                let isRequired = false;
                radios.forEach(radio => {
                    if (radio.checked) isChecked = true;
                    if (radio.required) isRequired = true; // Check if any radio in the group is required
                });

                if (isRequired && !isChecked) {
                    container.classList.add('is-invalid');
                } else {
                    container.classList.remove('is-invalid');
                }
            });
        }


        function validateCustomFields() {
             let isValid = true;
             const formWasValidated = document.getElementById('tourForm').classList.contains('was-validated');

             const markInvalid = (inputElement, errorElement, message) => {
                 inputElement.classList.add('is-invalid');
                 if (errorElement) errorElement.textContent = message;
                 isValid = false;
             };

             const markValid = (inputElement, errorElement, defaultMessage) => {
                 if (!inputElement.validity.valueMissing) {
                    inputElement.classList.remove('is-invalid');
                    if (errorElement) errorElement.textContent = defaultMessage;
                 }
             };

             const approvedTeachersInput = document.getElementById('approvedTeachers');
             const workingTeachersInput = document.getElementById('workingTeachers');
             const workingTeachersError = document.getElementById('workingTeachersError');
             const approvedTeachers = parseInt(approvedTeachersInput.value) || 0;
             const workingTeachers = parseInt(workingTeachersInput.value) || 0;
             const workingDefaultMsg = "कृपया कार्यरत शिक्षक संख्या प्रविष्ट करा.";

             markValid(workingTeachersInput, workingTeachersError, workingDefaultMsg); // Reset first
             if (!workingTeachersInput.validity.valueMissing && workingTeachers > approvedTeachers) {
                 markInvalid(workingTeachersInput, workingTeachersError, "कार्यरत शिक्षक संख्या मंजूर शिक्षक संख्येपेक्षा जास्त असू शकत नाही.");
             }

              const femaleCountInput = document.getElementById('femaleCount');
              const maleCountInput = document.getElementById('maleCount');
              const femaleCountError = document.getElementById('femaleCountError');
              const maleCountError = document.getElementById('maleCountError');
              const femaleCount = parseInt(femaleCountInput.value) || 0;
              const maleCount = parseInt(maleCountInput.value) || 0;
              const totalGender = femaleCount + maleCount;
              const femaleDefaultMsg = "कृपया स्त्री शिक्षक संख्या प्रविष्ट करा.";
              const maleDefaultMsg = "कृपया पुरुष शिक्षक संख्या प्रविष्ट करा.";

              markValid(femaleCountInput, femaleCountError, femaleDefaultMsg); // Reset
              markValid(maleCountInput, maleCountError, maleDefaultMsg); // Reset

              if (workingTeachers > 0 && !femaleCountInput.validity.valueMissing && !maleCountInput.validity.valueMissing && totalGender !== workingTeachers) {
                   const errorMsg = `स्त्री + पुरुष (${totalGender}) संख्या कार्यरत शिक्षक (${workingTeachers}) इतकीच असायला पाहिजे.`;
                   markInvalid(femaleCountInput, femaleCountError, errorMsg);
                   markInvalid(maleCountInput, maleCountError, errorMsg);
              }

             const presentTeachersInput = document.getElementById('presentteachers');
             const presentteachersError = document.getElementById('presentteachersError');
             const presentTeachers = parseInt(presentTeachersInput.value) || 0;
             const presentDefaultMsg = "भेटी दिवशी हजर शिक्षक संख्या प्रविष्ट करा.";

             markValid(presentTeachersInput, presentteachersError, presentDefaultMsg); // Reset
             if (!presentTeachersInput.validity.valueMissing && presentTeachers > workingTeachers) {
                 markInvalid(presentTeachersInput, presentteachersError, `हजर शिक्षक (${presentTeachers}) संख्या कार्यरत शिक्षक (${workingTeachers}) पेक्षा जास्त असू शकत नाही.`);
             }


            const boysCount = parseInt(document.getElementById('boysCount').value) || 0;
            const girlsCount = parseInt(document.getElementById('girlsCount').value) || 0;
            const boysPresentInput = document.getElementById('boysPresent');
            const girlsPresentInput = document.getElementById('girlsPresent');
            const boysPresent = parseInt(boysPresentInput.value) || 0;
            const girlsPresent = parseInt(girlsPresentInput.value) || 0;
            const boysPresentFeedback = boysPresentInput.nextElementSibling;
            const girlsPresentFeedback = girlsPresentInput.nextElementSibling;
            const studentDefaultMsg = "संख्या प्रविष्ट करा.";

            markValid(boysPresentInput, boysPresentFeedback, studentDefaultMsg); // Reset
             if (!boysPresentInput.validity.valueMissing && boysPresent > boysCount) {
                markInvalid(boysPresentInput, boysPresentFeedback, `मुले (हजर ${boysPresent}) संख्या मुले (पट ${boysCount}) पेक्षा जास्त असू शकत नाही.`);
            }

            markValid(girlsPresentInput, girlsPresentFeedback, studentDefaultMsg); // Reset
            if (!girlsPresentInput.validity.valueMissing && girlsPresent > girlsCount) {
                markInvalid(girlsPresentInput, girlsPresentFeedback, `मुली (हजर ${girlsPresent}) संख्या मुली (पट ${girlsCount}) पेक्षा जास्त असू शकत नाही.`);
            }

             return isValid; // Return overall validity based on custom checks
         }

        function makeFieldsWritableBeforeSubmit() {
            document.getElementById('vacantTeachers').readOnly = false;
            document.getElementById('totalCount').readOnly = false;
            document.getElementById('attendancePercentage').readOnly = false;
            document.getElementById('totalPresent').readOnly = false;
            document.getElementById('attendancePercentagePresent').readOnly = false;
            document.getElementById('boysAbsent').readOnly = false;
            document.getElementById('girlsAbsent').readOnly = false;
            document.getElementById('totalAbsent').readOnly = false;
            document.getElementById('attendancePercentageAbsent').readOnly = false;
        }

        function validateCameraPhotos() {
    let allPhotosValid = true;

    for (let i = 1; i <= 4; i++) {
        const imageData = document.getElementById(`captured_image_data_${i}`);
        const latitude = document.getElementById(`latitude_${i}`);
        const longitude = document.getElementById(`longitude_${i}`);

        const photoFeedback = document.getElementById(`photo-feedback_${i}`);
        const locationFeedback = document.getElementById(`location-feedback_${i}`);

        let photoValid = imageData && imageData.value.trim() !== '';
        let locationValid = latitude && latitude.value.trim() !== '' && longitude && longitude.value.trim() !== '';

        if (!photoValid) {
            imageData.classList.add('is-invalid');
            photoFeedback.style.display = 'block';
            allPhotosValid = false;
        } else {
            imageData.classList.remove('is-invalid');
            photoFeedback.style.display = 'none';
        }

        if (!locationValid) {
            latitude.classList.add('is-invalid');
            longitude.classList.add('is-invalid');
            locationFeedback.style.display = 'block';
            allPhotosValid = false;
        } else {
            latitude.classList.remove('is-invalid');
            longitude.classList.remove('is-invalid');
            locationFeedback.style.display = 'none';
        }
    }

    return allPhotosValid;
}
        document.addEventListener("DOMContentLoaded", function () {
            const approvedTeachersInput = document.getElementById("approvedTeachers");
            const workingTeachersInput = document.getElementById("workingTeachers");
            const vacantTeachersInput = document.getElementById("vacantTeachers");

            function calculateVacantTeachers() {
                const approvedTeachers = parseInt(approvedTeachersInput.value) || 0;
                const workingTeachers = parseInt(workingTeachersInput.value) || 0;
                vacantTeachersInput.value = Math.max(approvedTeachers - workingTeachers, 0);
                 if (document.getElementById('tourForm').classList.contains('was-validated')) {
                     validateCustomFields();
                 }
            }

            approvedTeachersInput.addEventListener("input", calculateVacantTeachers);
            workingTeachersInput.addEventListener("input", calculateVacantTeachers);
            calculateVacantTeachers(); // Initial calculation

            const triggerValidation = () => {
                 if (document.getElementById('tourForm').classList.contains('was-validated')) {
                    validateCustomFields();
                 }
            };
            document.getElementById('femaleCount').addEventListener('input', triggerValidation);
            document.getElementById('maleCount').addEventListener('input', triggerValidation);
            workingTeachersInput.addEventListener('input', triggerValidation); // Recalculates vacant AND triggers gender/present validation
            document.getElementById('presentteachers').addEventListener('input', triggerValidation);
        });


         document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("tourForm");
            const inputsToCalculate = form.querySelectorAll('.attendance-calc');

            const boysInput = document.getElementById("boysCount");
            const girlsInput = document.getElementById("girlsCount");
            const totalInput = document.getElementById("totalCount");
            const attendanceInput = document.getElementById("attendancePercentage"); // Pat %
            const boysPresentInput = document.getElementById("boysPresent");
            const girlsPresentInput = document.getElementById("girlsPresent");
            const totalPresentInput = document.getElementById("totalPresent");
            const attendancePercentagePresentInput = document.getElementById("attendancePercentagePresent"); // Present %
            const boysAbsentInput = document.getElementById("boysAbsent");
            const girlsAbsentInput = document.getElementById("girlsAbsent");
            const totalAbsentInput = document.getElementById("totalAbsent");
            const attendancePercentageAbsentInput = document.getElementById("attendancePercentageAbsent"); // Absent %


            function calculateAttendance() {
                const boys = parseInt(boysInput.value) || 0;
                const girls = parseInt(girlsInput.value) || 0;
                const total = boys + girls;
                totalInput.value = total;

                const boysPresent = parseInt(boysPresentInput.value) || 0;
                const girlsPresent = parseInt(girlsPresentInput.value) || 0;
                const totalPresent = boysPresent + girlsPresent;
                totalPresentInput.value = totalPresent;

                const boysAbsent = Math.max(boys - boysPresent, 0);
                const girlsAbsent = Math.max(girls - girlsPresent, 0);
                const totalAbsent = Math.max(total - totalPresent, 0);
                boysAbsentInput.value = boysAbsent;
                girlsAbsentInput.value = girlsAbsent;
                totalAbsentInput.value = totalAbsent;

                attendanceInput.value = total > 0 ? "100.00" : "0.00";
                attendancePercentagePresentInput.value = total > 0 ? ((totalPresent / total) * 100).toFixed(2) : "0.00";
                attendancePercentageAbsentInput.value = total > 0 ? ((totalAbsent / total) * 100).toFixed(2) : "0.00";

                 if (form.classList.contains('was-validated')) {
                    validateCustomFields();
                 }
            }

            inputsToCalculate.forEach(input => {
                 input.addEventListener("input", calculateAttendance);
            });
             calculateAttendance(); // Initial calculation
         });


        const NUM_CAMERAS = 4;
        let currentStream = null;
        let activeCameraIndex = null;
        let currentFacingMode = 'environment';
        let locationCaptured = {};
        let capturedCoords = {};

        function showPosition(position, index) {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            capturedCoords[index] = { lat: lat, lon: lon };

            const latInput = $(`#latitude_${index}`);
            const lonInput = $(`#longitude_${index}`);
            latInput.val(lat.toFixed(8));
            lonInput.val(lon.toFixed(8));

            const locationStatusDiv = $(`#location_status_${index}`);
            locationStatusDiv.html(`<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन ${index} प्राप्त: ${lat.toFixed(5)}, ${lon.toFixed(5)}</span>`);
            locationCaptured[index] = true;

            $(`#capture_photo_${index}`).prop('disabled', false); // Enable capture button

            const section = $(`#camera_section_${index}`);
            latInput.removeClass('is-invalid');
            lonInput.removeClass('is-invalid');
            $(`#location-feedback_${index}`).hide();
            if (!section.find('.photo-feedback').is(':visible')) {
                 section.removeClass('is-invalid');
            }
            if ($('#tourForm').hasClass('was-validated')) validateCameraPhotos();
        }

        function showError(error, index) {
             let message = "लोकेशन मिळवताना अज्ञात त्रुटी.";
            switch(error.code) {
                case error.PERMISSION_DENIED: message = "लोकेशन परवानगी नाकारली."; break;
                case error.POSITION_UNAVAILABLE: message = "लोकेशन माहिती उपलब्ध नाही."; break;
                case error.TIMEOUT: message = "लोकेशन मिळण्यास जास्त वेळ लागत आहे."; break;
                case error.UNKNOWN_ERROR: message = `अज्ञात लोकेशन त्रुटी (${error.code}).`; break;
            }
            const locationStatusDiv = $(`#location_status_${index}`);
            locationStatusDiv.html(`<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी ${index}: ${message}</span>`);

            $(`#latitude_${index}`).val('');
            $(`#longitude_${index}`).val('');
            locationCaptured[index] = false;
            delete capturedCoords[index];
            $(`#capture_photo_${index}`).prop('disabled', true);

            Swal.fire({ icon: 'error', title: 'लोकेशन त्रुटी', text: `${message} फोटो ${index} कॅप्चर करण्यासाठी लोकेशन आवश्यक आहे.` });

            if ($('#tourForm').hasClass('was-validated')) validateCameraPhotos();
        }

        function getGeoLocation(index) {
            const locationStatusDiv = $(`#location_status_${index}`);
            locationStatusDiv.html(`<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन ${index} मिळवत आहे...</span>`);
            $(`#capture_photo_${index}`).prop('disabled', true);
            locationCaptured[index] = false;
            delete capturedCoords[index];

             const section = $(`#camera_section_${index}`);
             $(`#latitude_${index}`).removeClass('is-invalid');
             $(`#longitude_${index}`).removeClass('is-invalid');
             $(`#location-feedback_${index}`).hide();
             if (!section.find('.photo-feedback').is(':visible')) {
                 section.removeClass('is-invalid');
             }


            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    pos => showPosition(pos, index),
                    err => showError(err, index),
                    { enableHighAccuracy: true, timeout: 25000, maximumAge: 0 }
                );
            } else {
                locationStatusDiv.html(`<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`);
                Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.' });
                locationCaptured[index] = false;
            }
        }

        function stopCameraDisplay(index) {
             console.log("Stopping display for camera:", index);
            const videoElement = document.getElementById(`camera_feed_${index}`);
            if (videoElement) {
                 if (videoElement.srcObject) {
                      videoElement.srcObject = null;
                      console.log("Detached stream from video element", index);
                 }
                 videoElement.style.display = 'none';
                 videoElement.classList.remove('mirrored');
                 videoElement.style.backgroundColor = '#eee';
            }

            $(`#start_camera_${index}`).show();
            $(`#capture_photo_${index}`).hide().prop('disabled', true);
            $(`#stop_camera_${index}`).hide();
            $(`#switch_camera_${index}`).hide();

             if (activeCameraIndex === index) {
                 console.log("Active camera index reset.");
                 activeCameraIndex = null;
             }
        }

         function stopStreamAndResetAll() {
             if (currentStream) {
                 console.log("Stopping hardware media stream...");
                 currentStream.getTracks().forEach(track => track.stop());
                 currentStream = null;
                 console.log("Media stream stopped.");
             } else {
                 console.log("No active stream to stop.");
             }
             for (let i = 1; i <= NUM_CAMERAS; i++) {
                 stopCameraDisplay(i);
             }
             activeCameraIndex = null;
         }


        function startCamera(index) {
             console.log(`Attempting to start camera ${index} with mode: ${currentFacingMode}`);
             if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                 Swal.fire({ icon: 'error', title: 'त्रुटी', text: 'तुमचा ब्राउझर कॅमेरा अॅक्सेसला सपोर्ट करत नाही.' });
                 return;
             }

             if (activeCameraIndex !== null && activeCameraIndex !== index) {
                 console.log(`Stopping display for previously active camera: ${activeCameraIndex}`);
                 stopCameraDisplay(activeCameraIndex);
             }

             activeCameraIndex = index;
             const videoElement = document.getElementById(`camera_feed_${index}`);
             const locationStatusDiv = $(`#location_status_${index}`);
             if (!$(`#captured_image_data_${index}`).val()) {
                locationStatusDiv.html('');
             }

            $(`#start_camera_${index}`).hide();
            $(`#capture_photo_${index}`).show().prop('disabled', true);
            $(`#stop_camera_${index}`).show();
            $(`#switch_camera_${index}`).show();

            if (currentFacingMode === 'user') {
                videoElement.classList.add('mirrored');
            } else {
                videoElement.classList.remove('mirrored');
            }

             if (currentStream) {
                 console.log("Stopping existing stream before starting new one.");
                 stopStreamAndResetAll();
                 activeCameraIndex = index;
                  $(`#start_camera_${index}`).hide();
                  $(`#capture_photo_${index}`).show().prop('disabled', true);
                  $(`#stop_camera_${index}`).show();
                  $(`#switch_camera_${index}`).show();
             }

             console.log(`Requesting new media stream with facingMode: ${currentFacingMode}`);
             videoElement.style.backgroundColor = '#ddd';
             videoElement.style.display = 'block';

             navigator.mediaDevices.getUserMedia({ video: { facingMode: currentFacingMode }, audio: false })
                 .then(stream => {
                     console.log("Stream acquired successfully for camera", index);
                     currentStream = stream;
                     videoElement.srcObject = stream;
                     videoElement.style.backgroundColor = 'transparent';
                     videoElement.play().catch(e => console.error("Video play error:", e));
                     getGeoLocation(index);
                 })
                 .catch(err => {
                     console.error(`Camera Error for index ${index} (mode: ${currentFacingMode}):`, err);
                     let message = `कॅमेरा (${currentFacingMode === 'user' ? 'फ्रंट' : 'बॅक'}) सुरू करण्यात अयशस्वी.`;
                     if (err.name === 'NotAllowedError') { message = 'कॅमेरा वापरण्याची परवानगी नाकारली आहे.'; }
                     else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') { message = `मागणी केलेला कॅमेरा (${currentFacingMode === 'user' ? 'फ्रंट' : 'बॅक'}) आढळला नाही.`; }
                     else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') { message = 'कॅमेरा हार्डवेअरमध्ये त्रुटी आहे किंवा दुसरा अॅप वापरत आहे.'; }
                     else if (err.name === 'OverconstrainedError') { message = `मागणी केलेला कॅमेरा मोड (${currentFacingMode}) सपोर्टेड नाही.`; }
                     else { message = `कॅमेरा त्रुटी (${err.name}): ${err.message}`; }
                     Swal.fire({ icon: 'error', title: 'कॅमेरा त्रुटी', text: message });
                     stopStreamAndResetAll();
                 });
        }

        function switchCamera(index) {
            if (activeCameraIndex !== index || !currentStream) {
                console.warn("Switch attempt on inactive or non-streaming camera:", index);
                return;
            }

            const newFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
            console.log(`Switching camera ${index} from ${currentFacingMode} to: ${newFacingMode}`);
            currentFacingMode = newFacingMode;

             console.log("Stopping stream before switching...");
             stopStreamAndResetAll();

             console.log("Starting camera again with new mode:", newFacingMode);
             startCamera(index);
        }

         function stopCamera(index) {
            console.log("Stop button clicked for camera", index);
             if (activeCameraIndex !== index) {
                 console.log("Stop clicked, but camera", index, "is not the active one.");
                 stopCameraDisplay(index);
                 return;
             }
            console.log("Stopping stream via Stop button for active camera", index);
            stopStreamAndResetAll();
         }


        function capturePhoto(index) {
             if (activeCameraIndex !== index) {
                  console.warn("Capture blocked: Camera", index, "is not the active camera (", activeCameraIndex, ")");
                  Swal.fire({ icon: 'warning', title: 'चुकीचा कॅमेरा', text: `फोटो ${index} साठी कॅमेरा सक्रिय नाही.` });
                  return;
             }
             const videoElement = document.getElementById(`camera_feed_${index}`);
             const canvasElement = document.getElementById(`photo_canvas_${index}`);
             const photoPreview = document.getElementById(`photo_preview_${index}`);
             const capturedImageDataInput = document.getElementById(`captured_image_data_${index}`);
             const locationStatusDiv = $(`#location_status_${index}`);

             if (!currentStream || !videoElement || videoElement.readyState < videoElement.HAVE_ENOUGH_DATA) {
                 console.warn("Capture blocked: Video stream not ready for camera", index);
                 Swal.fire({ icon: 'warning', title: 'त्रुटी', text: 'कॅमेरा तयार नाही. कृपया क्षणभर थांबा.' });
                 return;
             }
             if (!locationCaptured[index] || !capturedCoords[index]) {
                 console.warn("Capture blocked: Location not captured for camera", index);
                 Swal.fire({ icon: 'warning', title: 'लोकेशन आवश्यक', text: `फोटो ${index} कॅप्चर करण्यापूर्वी लोकेशन प्राप्त होणे आवश्यक आहे.`});
                 return;
             }

             console.log("Capturing photo for camera", index);
             canvasElement.width = videoElement.videoWidth;
             canvasElement.height = videoElement.videoHeight;
             const context = canvasElement.getContext('2d');

             if (videoElement.classList.contains('mirrored')) {
                 context.translate(canvasElement.width, 0);
                 context.scale(-1, 1);
             }
             context.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
             context.setTransform(1, 0, 0, 1, 0, 0);

             const dataUrl = canvasElement.toDataURL('image/jpeg', 0.85);

             photoPreview.src = dataUrl;
             photoPreview.style.display = 'block';
             capturedImageDataInput.value = dataUrl;

             markFormChanged(); // Mark form as changed since photo data is added

             let currentStatus = locationStatusDiv.html();
              if (currentStatus.includes("लोकेशन") && !currentStatus.includes("फोटो कॅप्चर")) {
                 locationStatusDiv.html(currentStatus + ' <span class="text-primary"><i class="fas fa-check-circle"></i> फोटो कॅप्चर झाला.</span>');
              } else {
                 locationStatusDiv.html(`<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन प्राप्त.</span> <span class="text-primary"><i class="fas fa-check-circle"></i> फोटो ${index} कॅप्चर झाला.</span>`);
              }
             console.log("Photo captured and data stored for camera", index);

             const section = $(`#camera_section_${index}`);
             $(capturedImageDataInput).removeClass('is-invalid');
             $(`#photo-feedback_${index}`).hide();
              $(`#latitude_${index}`).removeClass('is-invalid');
              $(`#longitude_${index}`).removeClass('is-invalid');
              $(`#location-feedback_${index}`).hide();
              section.removeClass('is-invalid');
              if ($('#tourForm').hasClass('was-validated')) validateCameraPhotos();

             console.log("Automatically stopping display for camera", index, "after capture.");
             stopCameraDisplay(index);
         }

         document.addEventListener('DOMContentLoaded', () => {
            for (let i = 1; i <= NUM_CAMERAS; i++) {
                 $(`#start_camera_${i}`).on('click', () => startCamera(i));
                 $(`#capture_photo_${i}`).on('click', () => capturePhoto(i));
                 $(`#stop_camera_${i}`).on('click', () => stopCamera(i));
                 $(`#switch_camera_${i}`).on('click', () => switchCamera(i));
            }

             window.addEventListener('pagehide', stopStreamAndResetAll); // More reliable than beforeunload for cleanup
        });


        // Helper function to format Date and Time
function getFormattedDateTime() {
    const now = new Date();
    const year = now.getFullYear();
    const month = (now.getMonth() + 1).toString().padStart(2, '0'); // Months are 0-indexed
    const day = now.getDate().toString().padStart(2, '0');

    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // the hour '0' should be '12'
    const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes}:${seconds} ${ampm}`;
    const formattedDate = `${day}/${month}/${year}`; // Or use DD/MM/YYYY as per your example

    return { formattedDate, formattedTime };
}

    </script>

</body>
</html>