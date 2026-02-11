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

    $sql_visit = "SELECT school_name,village, udise_code, hos_name, hos_mobile_number, inspection_date, schoolChoice, taluka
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
            $village = $row_visit['village'] ?? '';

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
    <title>फिल्ड इन्स्पेक्शन सिस्टिम</title>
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
        /* --- Camera Section Styles --- */
      .camera_section {
          border: 1px dashed #ccc;
          padding: 15px;
          margin-bottom: 15px;
          background-color: #fdfdfd;
          border-radius: 0.25rem;
          position: relative;
          transition: border-color 0.15s ease-in-out;
      }
      .camera_section.is-invalid {
          border: 1px solid #dc3545 !important;
      }
      .camera_section .invalid-feedback {
          display: none; /* Initially hidden */
      }
      .camera_section.is-invalid .invalid-feedback {
          display: block; /* Show on invalid */
      }

      .camera-feed-container { margin-bottom: 10px; text-align: center; }
      .camera_feed {
          width: 320px;
          max-width: 100%;
          height: auto;
          display: none;
          margin: 0 auto 5px auto;
          border: 1px solid #ccc;
          background-color: #eee;
      }
      .photo_canvas { display: none; } /* Canvas is for processing only */

      .controls-preview-wrapper {
          display: flex;
          align-items: flex-start;
          gap: 15px;
          margin-top: 5px;
          flex-wrap: wrap;
          justify-content: center;
      }
      .camera-controls {
          flex-shrink: 0;
          display: flex;
          flex-wrap: wrap;
          gap: 5px;
          justify-content: center;
      }
      .camera-controls .btn { margin: 0; }
      .photo_preview {
          max-width: 160px;
          max-height: 120px;
          border: 1px solid #007bff;
          padding: 3px;
          display: none;
          object-fit: contain;
          background-color: #eee;
      }
      .existing-image-display img {
          max-width: 100px;
          max-height: 100px;
          border: 1px solid #ddd;
          display: block;
          margin-left: 0;
          margin-top: 5px;
          cursor: pointer;
      }
      .location_status {
          font-size: 0.9em;
          margin-top: 5px;
          min-height: 20px;
          text-align: center;
      }

      @media (max-width: 767px) {
          .controls-preview-wrapper {
              flex-direction: column;
              align-items: center;
          }
          .photo_preview { margin-top: 10px; }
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

                        
                            <div class="card">
                              <div class="card-body">

                              <!-- =================== START: FINAL CORRECTED HEADER =================== -->
                              <div class="mb-4"> <!-- A wrapper to provide space below -->
                                  
                                  <!-- ROW 1: Title and Back Button -->
                                  <div class="d-flex justify-content-between align-items-center">
                                      <h4 class="mb-0"><b>शालेय भेट पत्र</b></h4>
                                      <button type="button" onclick="goBack()" class="btn" style="background-color: #5c55bf; color: white; margin-top: 0; margin-left: auto;">
                                          <i class="fas fa-arrow-left"></i> मागे जा
                                      </button>
                                  </div>

                                  <!-- ROW 2: Dates -->
                                  <div class="d-flex justify-content-between mt-2">
                                      <span><strong>भेटीचा दिनांक :</strong> <?php $today = date('Y-m-d'); echo !empty($today) ? date("d-m-Y", strtotime($today)) : 'N/A'; ?></span>
                                      <span><strong>अपेक्षित भेटीचा दिनांक :</strong> <?php echo !empty($inspection_date) ? date("d-m-Y", strtotime($inspection_date)) : 'N/A'; ?></span>
                                  </div>

                              </div>
                              <hr> <!-- This adds the separator line shown in your screenshot -->
                              <!-- =================== END: FINAL CORRECTED HEADER =================== -->
                               
                                    <?php
                                    if (isset($_SESSION['message']) && isset($_SESSION['msg_type'])) {
                                        // SweetAlert display logic from sweetAlert.php is expected here
                                    }
                                    unset($_SESSION['message']);
                                    unset($_SESSION['msg_type']);
                                    unset($_SESSION['error_message']);
                                    ?>

                                    <!-- Make sure action points to the correct processing script -->
                                    <form action="schoolMeetForm2_db1_copy.php" method="POST" enctype="multipart/form-data" id="tourForm" class="needs-validation" novalidate>
                                        <input type="hidden" name="form_id" value="<?php echo htmlspecialchars($id); ?>">
                                        <input type="hidden" name="taluka" value="<?php echo htmlspecialchars($taluka); ?>">
                                        <input type="hidden" name="village" value="<?php echo htmlspecialchars($village); ?>">
                                         <input type="hidden" name="school_name" value="<?php echo htmlspecialchars($school_name); ?>">
                                          <input type="hidden" name="udise_code" value="<?php echo htmlspecialchars($udise_code); ?>">
                                        <!-- <input type="hidden" name="is_update" value="<?php echo $isUpdate ? '1' : '0'; ?>"> -->

                                        <!-- ================= TEACHER AND STUDENT INFO (FROM SCREENSHOT) ================= -->
<!-- <div class="row">
    <div class="col-md-12">
        <h5>शिक्षकांची माहिती (Teacher Information)</h5>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="approvedTeachers" class="form-label required-label">मंजूर शिक्षक संख्या</label>
                <input type="number" class="form-control" id="approvedTeachers" name="approvedTeachers" required>
                <div class="invalid-feedback">कृपया मंजूर शिक्षक संख्या प्रविष्ट करा.</div>
            </div>
            <div class="col-md-3 mb-3">
                <label for="workingTeachers" class="form-label required-label">कार्यरत शिक्षक संख्या</label>
                <input type="number" class="form-control" id="workingTeachers" name="workingTeachers" required>
                <div class="invalid-feedback" id="workingTeachersError">कृपया कार्यरत शिक्षक संख्या प्रविष्ट करा.</div>
            </div>
            <div class="col-md-3 mb-3">
                <label for="vacantTeachers" class="form-label">रिक्त पदे</label>
                <input type="number" class="form-control" id="vacantTeachers" name="vacantTeachers" readonly>
            </div>
             <div class="col-md-3 mb-3">
                <label for="presentteachers" class="form-label required-label">भेटी दिवशी हजर शिक्षक</label>
                <input type="number" class="form-control" id="presentteachers" name="presentteachers" required>
                <div class="invalid-feedback" id="presentteachersError">भेटी दिवशी हजर शिक्षक संख्या प्रविष्ट करा.</div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label for="femaleCount" class="form-label required-label">स्त्री</label>
                <input type="number" class="form-control" id="femaleCount" name="femaleCount" required>
                <div class="invalid-feedback" id="femaleCountError">कृपया स्त्री शिक्षक संख्या प्रविष्ट करा.</div>
            </div>
            <div class="col-md-3 mb-3">
                <label for="maleCount" class="form-label required-label">पुरुष</label>
                <input type="number" class="form-control" id="maleCount" name="maleCount" required>
                <div class="invalid-feedback" id="maleCountError">कृपया पुरुष शिक्षक संख्या प्रविष्ट करा.</div>
            </div>
        </div>
    </div>
</div>

<hr> 

</div>
<!-- End Q1 Table -->
<!-- ================= END TEACHER AND STUDENT INFO ================= -->

                                        <!-- Basic Info Row -->
          
<style>
    /* Table container styles */
    .table-container {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: auto;
        border: 2px solid black;
    }
    footer, .footer, .site-footer {
    display: none !important;
}


    .table-container input {
        width: 60px;
        padding: 4px;
        font-size: 14px;
        box-sizing: border-box;
        text-align: center;
    }
    

    table {
        border-collapse: collapse;
        width: 100%;
        border: 2px solid black;
    }

    table th, table td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
        white-space: nowrap;
    }

    label {
        font-weight: bold;
    }

    .question {
        margin: 10px 0;
    }

    .options {
        margin-left: 20px;
    }

    .dot-input {
        border: none;
        border-bottom: 1px dotted black;
        background: transparent;
        text-align: center;
        padding: 2px;
    }
</style>

<body>

<!-- Q1 Table -->
<div class="table-container">
<table>
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>वर्ग</th>
            <th>1 ला</th>
            <th>2 रा</th>
            <th>3 रा</th>
            <th>4 था</th>
            <th>5 वा</th>
            <th>6 वा</th>
            <th>7 वा</th>
            <th>8 वा</th>
            <th>9 वा</th>
            <th>10 वा</th>
            <th>एकूण</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>पटसंख्या</td>
            <td><input type="text" name="pathsankhya_C1"></td>
            <td><input type="text" name="pathsankhya_C2"></td>
            <td><input type="text" name="pathsankhya_C3"></td>
            <td><input type="text" name="pathsankhya_C4"></td>
            <td><input type="text" name="pathsankhya_C5"></td>
            <td><input type="text" name="pathsankhya_C6"></td>
            <td><input type="text" name="pathsankhya_C7"></td>
            <td><input type="text" name="pathsankhya_C8"></td>
            <td><input type="text" name="pathsankhya_C9"></td>
            <td><input type="text" name="pathsankhya_C10"></td>
            <td><input type="text" name="pathsankhya_CEkun"></td>
        </tr>
        <tr>
            <td>2</td>
            <td>उपस्थित विद्यार्थी</td>
            <td><input type="text" name="presentStudents_C1"></td>
            <td><input type="text" name="presentStudents_C2"></td>
            <td><input type="text" name="presentStudents_C3"></td>
            <td><input type="text" name="presentStudents_C4"></td>
            <td><input type="text" name="presentStudents_C5"></td>
            <td><input type="text" name="presentStudents_C6"></td>
            <td><input type="text" name="presentStudents_C7"></td>
            <td><input type="text" name="presentStudents_C8"></td>
            <td><input type="text" name="presentStudents_C9"></td>
            <td><input type="text" name="presentStudents_C10"></td>
            <td><input type="text" name="presentStudents_CEkun"></td>
        </tr>
        <tr>
            <td>3</td>
            <td>अनु.विद्यार्थी</td>
            <td><input type="text" name="absentStudents_C1"></td>
            <td><input type="text" name="absentStudents_C2"></td>
            <td><input type="text" name="absentStudents_C3"></td>
            <td><input type="text" name="absentStudents_C4"></td>
            <td><input type="text" name="absentStudents_C5"></td>
            <td><input type="text" name="absentStudents_C6"></td>
            <td><input type="text" name="absentStudents_C7"></td>
            <td><input type="text" name="absentStudents_C8"></td>
            <td><input type="text" name="absentStudents_C9"></td>
            <td><input type="text" name="absentStudents_C10"></td>
            <td><input type="text" name="absentStudents_CEkun"></td>
        </tr>
        <tr>
            <td>4</td>
            <td>कायम अनु. विद्यार्थी</td>
            <td><input type="text" name="pAbsentStudents_C1"></td>
            <td><input type="text" name="pAbsentStudents_C2"></td>
            <td><input type="text" name="pAbsentStudents_C3"></td>
            <td><input type="text" name="pAbsentStudents_C4"></td>
            <td><input type="text" name="pAbsentStudents_C5"></td>
            <td><input type="text" name="pAbsentStudents_C6"></td>
            <td><input type="text" name="pAbsentStudents_C7"></td>
            <td><input type="text" name="pAbsentStudents_C8"></td>
            <td><input type="text" name="pAbsentStudents_C9"></td>
            <td><input type="text" name="pAbsentStudents_C10"></td>
            <td><input type="text" name="pAbsentStudents_CEkun"></td>
        </tr>
        <tr>
            <td>5</td>
            <td>एकूण</td>
            <td><input type="text" name="ekun_C1"></td>
            <td><input type="text" name="ekun_C2"></td>
            <td><input type="text" name="ekun_C3"></td>
            <td><input type="text" name="ekun_C4"></td>
            <td><input type="text" name="ekun_C5"></td>
            <td><input type="text" name="ekun_C6"></td>
            <td><input type="text" name="ekun_C7"></td>
            <td><input type="text" name="ekun_C8"></td>
            <td><input type="text" name="ekun_C9"></td>
            <td><input type="text" name="ekun_C10"></td>
             <td><input type="text" name="ekun_CEkun"></td>
        </tr>
    </tbody>
</table>
</div>

<!-- Q2 -->
<div class="question">
    2. शेवटचा कार्यदिन दिनांक 
    <input type="date" name="last_working_date" class="dot-input">
    रोजी MDM पोर्टल वरती भरलेली विद्यार्थी संख्या
    <input type="number" name="student_filledMDM" class="dot-input">
</div>

<!-- Q3 -->
<div class="question">
    3. स्वच्छतागृह स्वच्छ व नियमित वापरतात का?  
    <div class="options">
        <label><input type="radio" name="toilet_clean" value="नियमित वापरतात"> अ) नियमित वापरतात</label>  
        <label><input type="radio" name="toilet_clean" value="कधी कधी वापरतात"> ब) कधी कधी वापरतात</label>  
        <label><input type="radio" name="toilet_clean" value="कधीही वापरत नाहीत"> क) कधीही वापरत नाहीत</label>
    </div>
</div>

<!-- Q4 -->
<div class="question">
    4. वर्ग व शालेय परिसर स्वच्छ आहे का?  
    <div class="options">
        <label><input type="radio" name="class_cleanliness" value="पूर्णतः स्वच्छ आहे"> अ) पूर्णतः स्वच्छ आहे</label>  
        <label><input type="radio" name="class_cleanliness" value="अंशतः स्वच्छ आहे"> ब) अंशतः स्वच्छ आहे</label>  
        <label><input type="radio" name="class_cleanliness" value="अस्वच्छ आहे"> क) अस्वच्छ आहे</label>
    </div>
</div>

</body>


    <!-- Q5 -->
     <style>
     .table-container {
        max-height: 300px; /* table height */
        overflow-y: auto;  /* vertical scroll */
        overflow-x: auto;  /* horizontal scroll if needed */
        border: 2px solid black; /* border around scroll area */
    }
</style>
    <div class="table-container">
        5. कोण कोणत्या वर्गाला भेट दिली.  
        <table>
            <thead>
                <tr>
                    <th>1 ला</th>
                    <th>2 रा</th>
                    <th>3 रा</th>
                    <th>4 था</th>
                    <th>5 वा</th>
                    <th>6 वा</th>
                    <th>7 वा</th>
                    <th>8 वा</th>
                    <th>9 वा</th>
                    <th>10 वा</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="visited_class1"></td>
                    <td><input type="text" name="visited_class2"></td>
                    <td><input type="text" name="visited_class3"></td>
                    <td><input type="text" name="visited_class4"></td>
                    <td><input type="text" name="visited_class5"></td>
                    <td><input type="text" name="visited_class6"></td>
                    <td><input type="text" name="visited_class7"></td>
                    <td><input type="text" name="visited_class8"></td>
                    <td><input type="text" name="visited_class9"></td>
                    <td><input type="text" name="visited_class10"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Q6 -->
    <div class="question">
        6. मराठी पाठ्यपुस्तक वाचन (पटसंख्येनुसार)  
       
    </div>

    <br>
     <style>
     .table-box {
        max-height: 300px; /* table height */
        overflow-y: auto;  /* vertical scroll */
        overflow-x: auto;  /* horizontal scroll if needed */
        border: 2px solid black; /* border around scroll area */
    }
    </style>
    <div class="table-box">
<table>
    <thead>
<tr>
    <th>sr.no</th>
 <th>वर्ग</th>   
<th>1 ला</th>
<th>2 रा</th>
<th>3 रा</th>
<th>4 था</th>
<th>5 वा</th>
<th>6 वा</th>
<th>7 वा</th>
<th>8 वा</th>
<th>9 वा</th>
<th>10 वा</th>
<th>एकूण </th>
</tr>
    </thead>
    <tbody>
        <tr>
                <td>1</td>
            <td>समजपूर्वक वाचन करणारे विद्यार्थी संख्या </td>
            <td><input type="text" name="properRedingSt_C1"></td>
            <td><input type="text" name="properRedingSt_C2"></td>
            <td><input type="text" name="properRedingSt_C3"></td>
            <td><input type="text" name="properRedingSt_C4"></td>
            <td><input type="text" name="properRedingSt_C5"></td>
            <td><input type="text" name="properRedingSt_C6"></td>
            <td><input type="text" name="properRedingSt_C7"></td>
            <td><input type="text" name="properRedingSt_C8"></td>
            <td><input type="text" name="properRedingSt_C9"></td>
            <td><input type="text" name="properRedingSt_C10"></td>
            <td><input type="text" name="properRedingSt_CEkun"></td>

        </tr>
  <tr>
                <td>2</td>
            <td>अंशतः सोडवता येणारी विद्यार्थी संख्या  </td>
            <td><input type="text" name="partiallySolved_C1"></td>
            <td><input type="text" name="partiallySolved_C2"></td>
            <td><input type="text" name="partiallySolved_C3"></td>
            <td><input type="text" name="partiallySolved_C4"></td>
            <td><input type="text" name="partiallySolved_C5"></td>
            <td><input type="text" name="partiallySolved_C6"></td>
            <td><input type="text" name="partiallySolved_C7"></td>
            <td><input type="text" name="partiallySolved_C8"></td>
            <td><input type="text" name="partiallySolved_C9"></td>
            <td><input type="text" name="partiallySolved_C10"></td>
            <td><input type="text" name="partiallySolved_CEkun"></td>

        </tr>
<tr>
                <td>3</td>
            <td>न सोडवता येणारी  विद्याथी संख्या  </td>
            <td><input type="text" name="unsolvableStudent_C1"></td>
            <td><input type="text" name="unsolvableStudent_C2"></td>
            <td><input type="text" name="unsolvableStudent_C3"></td>
            <td><input type="text" name="unsolvableStudent_C4"></td>
            <td><input type="text" name="unsolvableStudent_C5"></td>
            <td><input type="text" name="unsolvableStudent_C6"></td>
            <td><input type="text" name="unsolvableStudent_C7"></td>
            <td><input type="text" name="unsolvableStudent_C8"></td>
            <td><input type="text" name="unsolvableStudent_C9"></td>
            <td><input type="text" name="unsolvableStudent_C10"></td>
            <td><input type="text" name="unsolvableStudent_CEkun"></td>

        </tr>

    </tbody>

</table>
 </div>
<label>7. गणित पाठ्यपुस्तक : अध्ययन झालेला पाठ्यघटकातील उदाहरणे (पटसंख्येनुसार)</label>
<style>
    .table-box1, .table-box3 {
        max-height: 300px; /* table height */
        overflow-y: auto;  /* vertical scroll */
        overflow-x: auto;  /* horizontal scroll if needed */
        border: 2px solid black; /* border around scroll area */
        margin-bottom: 20px; /* gap between tables */
    }
</style>

<!-- Table 7 -->
<div class="table-box1">
<table>
<thead>
    <tr>
        <th>sr</th>
        <th>वर्ग</th>
        <th>1 ला</th>
        <th>2 रा</th>
        <th>3 रा</th>
        <th>4 था</th>
        <th>5 वा</th>
        <th>6 वा</th>
        <th>7 वा</th>
        <th>8 वा</th>
        <th>9 वा</th>
        <th>10 वा</th>
        <th>एकूण </th>
    </tr>
</thead>
<tbody>
    <tr>
        <td>1</td>
        <td>पूर्णतः सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="mathProperRedingSt_C1"></td>
        <td><input type="text" name="mathProperRedingSt_C2"></td>
        <td><input type="text" name="mathProperRedingSt_C3"></td>
        <td><input type="text" name="mathProperRedingSt_C4"></td>
        <td><input type="text" name="mathProperRedingSt_C5"></td>
        <td><input type="text" name="mathProperRedingSt_C6"></td>
        <td><input type="text" name="mathProperRedingSt_C7"></td>
        <td><input type="text" name="mathProperRedingSt_C8"></td>
        <td><input type="text" name="mathProperRedingSt_C9"></td>
        <td><input type="text" name="mathProperRedingSt_C10"></td>
        <td><input type="text" name="mathProperRedingSt_CEkun"></td>
    </tr>
    <tr>
        <td>2</td>
        <td>अंशतः सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="mathPartiallySolved_C1"></td>
        <td><input type="text" name="mathPartiallySolved_C2"></td>
        <td><input type="text" name="mathPartiallySolved_C3"></td>
        <td><input type="text" name="mathPartiallySolved_C4"></td>
        <td><input type="text" name="mathPartiallySolved_C5"></td>
        <td><input type="text" name="mathPartiallySolved_C6"></td>
        <td><input type="text" name="mathPartiallySolved_C7"></td>
        <td><input type="text" name="mathPartiallySolved_C8"></td>
        <td><input type="text" name="mathPartiallySolved_C9"></td>
        <td><input type="text" name="mathPartiallySolved_C10"></td>
        <td><input type="text" name="mathPartiallySolved_CEkun"></td>
    </tr>
    <tr>
        <td>3</td>
        <td>न सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="mathUnsolvableStudent_C1"></td>
        <td><input type="text" name="mathUnsolvableStudent_C2"></td>
        <td><input type="text" name="mathUnsolvableStudent_C3"></td>
        <td><input type="text" name="mathUnsolvableStudent_C4"></td>
        <td><input type="text" name="mathUnsolvableStudent_C5"></td>
        <td><input type="text" name="mathUnsolvableStudent_C6"></td>
        <td><input type="text" name="mathUnsolvableStudent_C7"></td>
        <td><input type="text" name="mathUnsolvableStudent_C8"></td>
        <td><input type="text" name="mathUnsolvableStudent_C9"></td>
        <td><input type="text" name="mathUnsolvableStudent_C10"></td>
        <td><input type="text" name="mathUnsolvableStudent_CEkun"></td>
    </tr>
</tbody>
</table>
</div>

<!-- Table 8 -->
<label>8. इंग्रजी पाठ्यपुस्तक वर्ग 1 ते 2 activity तसेच वर्ग 3 ते 10 पाठ्यपुस्तक वाचन (पटसंख्येनुसार)</label>
<div class="table-box3">
<table>
<thead>
    <tr>
        <th>sr</th>
        <th>वर्ग</th>
        <th>1 ला</th>
        <th>2 रा</th>
        <th>3 रा</th>
        <th>4 था</th>
        <th>5 वा</th>
        <th>6 वा</th>
        <th>7 वा</th>
        <th>8 वा</th>
        <th>9 वा</th>
        <th>10 वा</th>
        <th>एकूण </th>
    </tr>
</thead>
<tbody>
    <tr>
        <td>1</td>
        <td>पूर्णतः सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="engProperRedingSt_C1"></td>
        <td><input type="text" name="engProperRedingSt_C2"></td>
        <td><input type="text" name="engProperRedingSt_C3"></td>
        <td><input type="text" name="engProperRedingSt_C4"></td>
        <td><input type="text" name="engProperRedingSt_C5"></td>
        <td><input type="text" name="engProperRedingSt_C6"></td>
        <td><input type="text" name="engProperRedingSt_C7"></td>
        <td><input type="text" name="engProperRedingSt_C8"></td>
        <td><input type="text" name="engProperRedingSt_C9"></td>
        <td><input type="text" name="engProperRedingSt_C10"></td>
        <td><input type="text" name="engProperRedingSt_CEkun"></td>
    </tr>
    <tr>
        <td>2</td>
        <td>अंशतः सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="engPartiallySolved_C1"></td>
        <td><input type="text" name="engPartiallySolved_C2"></td>
        <td><input type="text" name="engPartiallySolved_C3"></td>
        <td><input type="text" name="engPartiallySolved_C4"></td>
        <td><input type="text" name="engPartiallySolved_C5"></td>
        <td><input type="text" name="engPartiallySolved_C6"></td>
        <td><input type="text" name="engPartiallySolved_C7"></td>
        <td><input type="text" name="engPartiallySolved_C8"></td>
        <td><input type="text" name="engPartiallySolved_C9"></td>
        <td><input type="text" name="engPartiallySolved_C10"></td>
        <td><input type="text" name="engPartiallySolved_CEkun"></td>
    </tr>
    <tr>
        <td>3</td>
        <td>न सोडवता येणारी विद्यार्थी संख्या</td>
        <td><input type="text" name="engUnsolvableStudent_C1"></td>
        <td><input type="text" name="engUnsolvableStudent_C2"></td>
        <td><input type="text" name="engUnsolvableStudent_C3"></td>
        <td><input type="text" name="engUnsolvableStudent_C4"></td>
        <td><input type="text" name="engUnsolvableStudent_C5"></td>
        <td><input type="text" name="engUnsolvableStudent_C6"></td>
        <td><input type="text" name="engUnsolvableStudent_C7"></td>
        <td><input type="text" name="engUnsolvableStudent_C8"></td>
        <td><input type="text" name="engUnsolvableStudent_C9"></td>
        <td><input type="text" name="engUnsolvableStudent_C10"></td>
        <td><input type="text" name="engUnsolvableStudent_CEkun"></td>
    </tr>
</tbody>
</table>
</div>



<!-- </div> -->

<!-- Table 9 -->
<label> 9.श्रुतलेखन (मराठी/हिंदी/इंग्रजी)पाठ्यपुस्तकातील पाच शब्द/वाक्य लेखन (पटसंख्येनुसार)</label>
<div class="table-box3">
<table>
<thead>
    <tr>
        <th>sr</th>
        <th>वर्ग</th>
        <th>1 ला</th>
        <th>2 रा</th>
        <th>3 रा</th>
        <th>4 था</th>
        <th>5 वा</th>
        <th>6 वा</th>
        <th>7 वा</th>
        <th>8 वा</th>
        <th>9 वा</th>
        <th>10 वा</th>
        <th>एकूण </th>
    </tr>
</thead>
<tbody>
    <tr>
        <td>1</td>
        <td>4 ते 5 शब्द / वाक्य लेखन  करणारे विद्यार्थी संख्या</td>
        <td><input type="text" name="word4to5Writing_C1"></td>
        <td><input type="text" name="word4to5Writing_C2"></td>
        <td><input type="text" name="word4to5Writing_C3"></td>
        <td><input type="text" name="word4to5Writing_C4"></td>
        <td><input type="text" name="word4to5Writing_C5"></td>
        <td><input type="text" name="word4to5Writing_C6"></td>
        <td><input type="text" name="word4to5Writing_C7"></td>
        <td><input type="text" name="word4to5Writing_C8"></td>
        <td><input type="text" name="word4to5Writing_C9"></td>
        <td><input type="text" name="word4to5Writing_C10"></td>
        <td><input type="text" name="word4to5Writing_CEkun"></td>
    </tr>
    <tr>
        <td>2</td>
        <td>2 ते 3 शब्द / वाक्य लेखन  करणारे विद्यार्थी संख्या</td>
        <td><input type="text" name="word2to3Writing_C1"></td>
        <td><input type="text" name="word2to3Writing_C2"></td>
        <td><input type="text" name="word2to3Writing_C3"></td>
        <td><input type="text" name="word2to3Writing_C4"></td>
        <td><input type="text" name="word2to3Writing_C5"></td>
        <td><input type="text" name="word2to3Writing_C6"></td>
        <td><input type="text" name="word2to3Writing_C7"></td>
        <td><input type="text" name="word2to3Writing_C8"></td>
        <td><input type="text" name="word2to3Writing_C9"></td>
        <td><input type="text" name="word2to3Writing_C10"></td>
        <td><input type="text" name="word2to3Writing_CEkun"></td>
    </tr>
    <tr>
        <td>3</td>
        <td>0 ते 1 शब्द / वाक्य लेखन  करणारे विद्यार्थी संख्या</td>
        <td><input type="text" name="word0to1Writing_C1"></td>
        <td><input type="text" name="word0to1Writing_C2"></td>
        <td><input type="text" name="word0to1Writing_C3"></td>
        <td><input type="text" name="word0to1Writing_C4"></td>
        <td><input type="text" name="word0to1Writing_C5"></td>
        <td><input type="text" name="word0to1Writing_C6"></td>
        <td><input type="text" name="word0to1Writing_C7"></td>
        <td><input type="text" name="word0to1Writing_C8"></td>
        <td><input type="text" name="word0to1Writing_C9"></td>
        <td><input type="text" name="word0to1Writing_C10"></td>
        <td><input type="text" name="word0to1Writing_CEkun"></td>
    </tr>
</tbody>
</table>
</div>



<!-- </div> -->

    <!-- 10 -->
<div class="mb-3">
  <label class="form-label fw-bold">
    10. अध्ययन निष्पत्ती , अध्ययन प्रक्रियेचे व्यवस्थापन व सातत्यपूर्ण सर्वंकष मूल्यमापन नुसार घटक नियोजन केले आहे का? 
    ( कार्यरत शिक्षक संख्येनुसार )
  </label>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q10" id="q10a" value="पूर्णतः करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q10a">
      अ) पूर्णतः करणारे शिक्षक संख्या
    </label>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q10" id="q10b" value="अंशतः करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q10b">
      ब) अंशतः करणारे शिक्षक संख्या
    </label>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q10" id="q10c" value="न करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q10c">
      क) न करणारे शिक्षक संख्या
    </label>
  </div>
</div>


<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

  <!-- 11 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      11. अध्ययन निष्पत्ती नुसार वर्गरचना व वर्गप्रक्रिया करणारे वर्ग.
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q11" id="q11a" value="पूर्णतः करणारे वर्ग संख्या">
      <label class="form-check-label" for="q11a">अ) पूर्णतः करणारे वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q11" id="q11b" value="अंशतः करणारे वर्ग संख्या">
      <label class="form-check-label" for="q11b">ब) अंशतः करणारे वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q11" id="q11c" value="न करणारे वर्ग संख्या">
      <label class="form-check-label" for="q11c">क) न करणारे वर्ग संख्या</label>
    </div>
  </div>

  <!-- 12 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      12. प्रत्येक वर्गात घड्याळी अर्धा तास मूकवाचन उपक्रम चालतो का? (वेळ: 3:45 ते 4:15)
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q12" id="q12a" value="पूर्णतः मुकवाचन घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q12a">अ) पूर्णतः मुकवाचन घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q12" id="q12b" value="अंशतः मुकवाचन घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q12b">ब) अंशतः मुकवाचन घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q12" id="q12c" value="न मुकवाचन न घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q12c">क) मुकवाचन न घेणारी वर्ग संख्या</label>
    </div>
  </div>

  <!-- 13 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      13. We Learn English (वेळ: 10:15 ते 10:45) Radio Program व सराव
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q13" id="q13a" value="WLE पूर्णतः घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q13a">अ) WLE पूर्णतः घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q13" id="q13b" value="WLE अंशतः घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q13b">ब) WLE अंशतः घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q13" id="q13c" value="WLE न घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q13c">क) WLE न घेणारी वर्ग संख्या</label>
    </div>
  </div>

  <!-- 14 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      14. चला शिकूया प्रयोगातून विज्ञान व आनंददायी शनिवार.
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q14" id="q14a" value="पूर्णतः घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q14a">अ) पूर्णतः घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q14" id="q14b" value="अंशतः घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q14b">ब) अंशतः घेणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q14" id="q14c" value="न घेणारी वर्ग संख्या">
      <label class="form-check-label" for="q14c">क) न घेणारी वर्ग संख्या</label>
    </div>
  </div>

  <!-- 15 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      15. नियमित वर्गप्रक्रियेत विज्ञान प्रयोगशाळा/विज्ञान पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q15" id="q15a" value="पूर्णतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q15a">अ) पूर्णतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q15" id="q15b" value="अंशतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q15b">ब) अंशतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q15" id="q15c" value="वापर न करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q15c">क) वापर न करणारे शिक्षक संख्या</label>
    </div>
  </div>

  <!-- 16 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      16. वर्गप्रक्रियेत भाषा, गणित, इंग्रजी व इतर साहित्य पेटीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q16" id="q16a" value="पूर्णतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q16a">अ) पूर्णतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q16" id="q16b" value="अंशतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q16b">ब) अंशतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q16" id="q16c" value="वापर न करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q16c">क) वापर न करणारे शिक्षक संख्या</label>
    </div>
  </div>

  <!-- 17 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      17. वर्ग प्रक्रियेत स्वयं अध्ययन, पिअर लर्निंग , ग्रुप लर्निंग पद्धतीचा प्रभावी वापर. ( कार्यरत शिक्षक संख्येनुसार )
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q17" id="q17a" value="पूर्णतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q17a">अ) पूर्णतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q17" id="q17b" value="अंशतः वापर करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q17b">ब) अंशतः वापर करणारे शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q17" id="q17c" value="वापर न करणारे शिक्षक संख्या">
      <label class="form-check-label" for="q17c">क) वापर न करणारे शिक्षक संख्या</label>
    </div>
  </div>

  <!-- 18 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      18. कार्यानुभव, कला, आरोग्य व शारीरिक शिक्षण हे विषय प्रत्यक्षात होतात का? ( कार्यरत शिक्षक संख्येनुसार )
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q18" id="q18a" value="विषय पूर्णतः घेणारी शिक्षक संख्या">
      <label class="form-check-label" for="q18a">अ) विषय पूर्णतः घेणारी शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q18" id="q18b" value="अंशतः घेणारी शिक्षक संख्या">
      <label class="form-check-label" for="q18b">ब) अंशतः घेणारी शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q18" id="q18c" value="न घेणारी शिक्षक संख्या">
      <label class="form-check-label" for="q18c">क) न घेणारी शिक्षक संख्या</label>
    </div>
  </div>

  <!-- 19 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      19. प्रत्येक विद्यार्थ्याच्या स्तरानुसार गृहपाठ देऊन तपासणे. ( कार्यरत शिक्षक संख्येनुसार )
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q19" id="q19a" value="पूर्णतः गृहपाठ तपासणारी शिक्षक संख्या">
      <label class="form-check-label" for="q19a">अ) पूर्णतः गृहपाठ तपासणारी शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q19" id="q19b" value="अंशतः गृहपाठ तपासणारी शिक्षक संख्या">
      <label class="form-check-label" for="q19b">ब) अंशतः गृहपाठ तपासणारी शिक्षक संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q19" id="q19c" value="न गृहपाठ तपासणारी शिक्षक संख्या">
      <label class="form-check-label" for="q19c">क) न गृहपाठ तपासणारी शिक्षक संख्या</label>
    </div>
  </div>

  <!-- 20 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      20. प्रत्येक वर्गात ग्रंथालय/वाचन कोपरा उपलब्ध.
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q20" id="q20a" value="पूर्णतः उपलब्ध असणारी वर्ग संख्या">
      <label class="form-check-label" for="q20a">अ) पूर्णतः उपलब्ध असणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q20" id="q20b" value="अंशतः उपलब्ध असणारी वर्ग संख्या">
      <label class="form-check-label" for="q20b">ब) अंशतः उपलब्ध असणारी वर्ग संख्या</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q20" id="q20c" value="न उपलब्ध नसणारी वर्ग संख्या">
      <label class="form-check-label" for="q20c">क) न उपलब्ध नसणारी वर्ग संख्या</label>
    </div>
  </div>

  <!-- 21 -->
  <div class="mb-4">
    <label class="form-label fw-bold">21. प्रधान मंत्री शालेय पोषण आहार योजना.</label>
    <div class="ms-3">
      <label class="form-label fw-semibold">1. आहार मेन्यू प्रमाणे आहे.</label>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_1" id="q21_1a" value="आहार पूर्णतः मेन्यूप्रमाणे आहे">
        <label class="form-check-label" for="q21_1a">अ) आहार पूर्णतः मेन्यूप्रमाणे आहे</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_1" id="q21_1b" value="अंशतः मेन्यूप्रमाणे आहे">
        <label class="form-check-label" for="q21_1b">ब) अंशतः मेन्यूप्रमाणे आहे</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_1" id="q21_1c" value="मेन्यूप्रमाणे नाही">
        <label class="form-check-label" for="q21_1c">क) मेन्यूप्रमाणे नाही</label>
      </div>

      <label class="form-label fw-semibold mt-3">2. आजच्या आहारात भाजीपाला आहे.</label>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_2" id="q21_2a" value="पूर्णतः भाजीपाला आहे">
        <label class="form-check-label" for="q21_2a">अ) पूर्णतः भाजीपाला आहे</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_2" id="q21_2b" value="अंशतः भाजीपाला आहे">
        <label class="form-check-label" for="q21_2b">ब) अंशतः भाजीपाला आहे</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_2" id="q21_2c" value="भाजीपाला नाही">
        <label class="form-check-label" for="q21_2c">क) भाजीपाला नाही</label>
      </div>

      <label class="form-label fw-semibold mt-3">3. पूरक आहार दिला जातो</label>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_3" id="q21_3a" value="नियमित दिला जातो">
        <label class="form-check-label" for="q21_3a">अ) नियमित दिला जातो</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_3" id="q21_3b" value="कधी कधी दिला जातो">
        <label class="form-check-label" for="q21_3b">ब) कधी कधी दिला जातो</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="q21_3" id="q21_3c" value="कधीही दिला जात नाही">
        <label class="form-check-label" for="q21_3c">क) कधीही दिला जात नाही</label>
      </div>
    </div>
  </div>

  <!-- 22 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      22. जून 2024 पासून प्रत्येक महिन्याचे SMC बैठक इतिवृत्त उपलब्ध आहे.
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q22" id="q22a" value="पूर्णतः उपलब्ध आहे">
      <label class="form-check-label" for="q22a">अ) पूर्णतः उपलब्ध आहे</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q22" id="q22b" value="अंशतः उपलब्ध आहे">
      <label class="form-check-label" for="q22b">ब) अंशतः उपलब्ध आहे</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q22" id="q22c" value="उपलब्ध नाही">
      <label class="form-check-label" for="q22c">क) उपलब्ध नाही</label>
    </div>
  </div>

  <!-- 23 -->
  <div class="mb-4">
    <label class="form-label fw-bold">
      23. प्रत्येक शुक्रवारी प्रत्येक अंगणवाडीला एका शिक्षकाची घड्याळी 1 तास भेट होते.
    </label>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q23" id="q23a" value="पूर्णतः भेट होते">
      <label class="form-check-label" for="q23a">अ) पूर्णतः भेट होते</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q23" id="q23b" value="अंशतः भेट होते">
      <label class="form-check-label" for="q23b">ब) अंशतः भेट होते</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="q23" id="q23c" value="भेट होत नाही">
      <label class="form-check-label" for="q23c">क) भेट होत नाही</label>
    </div>
  </div>

  <!-- 24 -->
  
<!-- Question 24 -->
<div class="mb-3">
  <label class="form-label fw-bold">
    24. शिक्षण परिषदेतील विषयाची वर्गात प्रत्यक्ष अंमलबजावणी. ( कार्यरत शिक्षक संख्येनुसार )
  </label>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q24" id="q24a" value="अंमलबजावणी पूर्णतः करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q24a">
      अ) अंमलबजावणी पूर्णतः करणारे शिक्षक संख्या
    </label>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q24" id="q24b" value="अंमलबजावणी अंशतः करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q24b">
      ब) अंमलबजावणी अंशतः करणारे शिक्षक संख्या
    </label>
  </div>

  <div class="form-check">
    <input class="form-check-input" type="radio" name="q24" id="q24c" value="अंमलबजावणी न करणारे शिक्षक संख्या">
    <label class="form-check-label" for="q24c">
      क) अंमलबजावणी न करणारे शिक्षक संख्या
    </label>
  </div>
</div>

<!-- Question 25 -->
<div class="mb-3">
  <label for="q25_photo" class="form-label fw-bold">
    25. शाळेत उपस्थित असल्याचा फोटो अपलोड करणे.
  </label>
  <input class="form-control" type="file" id="q25_photo" name="q25_photo" accept="image/*">
</div>

<!-- =========== START: LIVE CAMERA SECTION =========== -->
<div class="col-md-12">
    <hr>
    <h5 class="text-center mb-3">भेटीचे थेट फोटो आणि लोकेशन</h5>
    <small class="form-text text-muted d-block text-center mb-3">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>

    <div class="row">
        <?php for ($i = 1; $i <= 4; $i++):
            // Adjust variable names to match your new database columns
            $existingImageVar = 'visit_photo_' . $i; 
            $existingLatVar = 'latitude_' . $i;
            $existingLonVar = 'longitude_' . $i;
            
            // Assuming your upload directory is 'uploads/'
            $existingImagePath = ($isUpdate && isset($schoolData[$existingImageVar]) && !empty($schoolData[$existingImageVar]))
                                ? "./uploads/" . htmlspecialchars($schoolData[$existingImageVar])
                                : null; 
            
            // Photo 1 is mandatory only for new entries (not updates)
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

                    <?php if ($isUpdate && $existingImagePath && file_exists($existingImagePath)): ?>
                    <div class="mt-2 existing-image-display">
                        <small>सध्याचा फोटो <?php echo $i; ?>:</small><br>
                        <a href="<?php echo $existingImagePath; ?>" target="_blank">
                            <img src="<?php echo $existingImagePath; ?>" alt="Current Image <?php echo $i; ?>">
                        </a>
                        <input type="hidden" name="keep_existing_image_<?php echo $i; ?>" id="keep_existing_image_<?php echo $i; ?>" value="1">
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="keep_existing_image_<?php echo $i; ?>" id="keep_existing_image_<?php echo $i; ?>" value="0">
                    <?php endif; ?>

                <!-- Hidden fields to send data to the server -->
                <input type="hidden" class="captured_image_data" id="captured_image_data_<?php echo $i; ?>" name="captured_image_data_<?php echo $i; ?>">
                <input type="hidden" class="latitude" id="latitude_<?php echo $i; ?>" name="latitude_<?php echo $i; ?>" value="<?php echo ($isUpdate && isset($schoolData[$existingLatVar])) ? htmlspecialchars($schoolData[$existingLatVar]) : ''; ?>">
                <input type="hidden" class="longitude" id="longitude_<?php echo $i; ?>" name="longitude_<?php echo $i; ?>" value="<?php echo ($isUpdate && isset($schoolData[$existingLonVar])) ? htmlspecialchars($schoolData[$existingLonVar]) : ''; ?>">

                <!-- Error Message Container -->
                <div class="invalid-feedback photo-location-error">
                    <!-- This will be populated by JavaScript validation -->
                </div>
            </div> <!-- End camera_section -->
        </div> <!-- End col -->
        <?php endfor; ?>
    </div><!-- /row -->
</div> <!-- /col-md-12 -->
<!-- =========== END: LIVE CAMERA SECTION =========== -->


<div style="margin-top: 50px; display: flex; justify-content: space-between;">
    <div>
        <span style="font-weight: bold;">तपासणी अधिकारी स्वाक्षरी :</span>
        <input class="form-control" type="file" id="inspectionOfficerSignature" name="inspectionOfficerSignature" accept="image/*">
    </div>
    <div>
        <span style="font-weight: bold;">मुख्याध्यापकांची स्वाक्षरी :</span>
        <input class="form-control" type="file" id="headmasterSignature" name="headmasterSignature" accept="image/*">
    </div>
</div>


                                        
                                        <!-- Submit Button -->
                                        <div class="sub">
                                            <button class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);" name="submitSchoolVisitDetails" id="submitBtn" type="button">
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


    <!-- <script>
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
} -->


<script>
    // --- FORM CHANGE & NAVIGATION LOGIC ---
    let formChanged = false;
    let isSubmitting = false;

    function markFormChanged() { if (!formChanged) { formChanged = true; } }

    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('tourForm');
        if (form) {
            form.querySelectorAll('input, select, textarea').forEach(element => {
                element.addEventListener('input', markFormChanged);
                element.addEventListener('change', markFormChanged);
            });
        }
    });

    window.onbeforeunload = function(event) {
        if (formChanged && !isSubmitting) {
            const msg = 'तुम्ही केलेले बदल सेव्ह केले जाणार नाहीत. तुम्हाला खात्री आहे की तुम्हाला हे पेज सोडायचे आहे?';
            (event || window.event).returnValue = msg;
            return msg;
        }
    };

    function goBack() {
        const targetUrl = "school_report.php";
        if (formChanged && !isSubmitting) {
            Swal.fire({
                title: 'तुम्ही केलेले बदल सेव्ह होणार नाहीत', text: "तुम्हाला खात्री आहे की तुम्हाला मागे जायचे आहे?",
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33', confirmButtonText: 'होय, मागे जा', cancelButtonText: 'नाही, इथेच थांबा'
            }).then((result) => { if (result.isConfirmed) { formChanged = false; window.location.href = targetUrl; } });
        } else { window.location.href = targetUrl; }
    }

    // --- FIELD CALCULATIONS & CUSTOM VALIDATION ---
    function makeFieldsWritableBeforeSubmit() {
        document.getElementById('vacantTeachers').readOnly = false;
        // Add any other readonly fields here if they exist
    }

    function validateCustomFields() {
        let isValid = true;
        const markInvalid = (el, errorEl, msg) => { el.classList.add('is-invalid'); if (errorEl) errorEl.textContent = msg; isValid = false; };
        const markValid = (el, errorEl, defaultMsg) => { if (!el.validity.valueMissing) { el.classList.remove('is-invalid'); if (errorEl) errorEl.textContent = defaultMsg; } };
        
        const approved = parseInt(document.getElementById('approvedTeachers').value) || 0;
        const workingInput = document.getElementById('workingTeachers');
        const working = parseInt(workingInput.value) || 0;
        const workingError = document.getElementById('workingTeachersError');
        
        markValid(workingInput, workingError, "कृपया कार्यरत शिक्षक संख्या प्रविष्ट करा.");
        if (!workingInput.validity.valueMissing && working > approved) {
            markInvalid(workingInput, workingError, "कार्यरत शिक्षक संख्या मंजूर शिक्षक संख्येपेक्षा जास्त असू शकत नाही.");
        }

        const femaleInput = document.getElementById('femaleCount');
        const maleInput = document.getElementById('maleCount');
        const femaleError = document.getElementById('femaleCountError');
        const maleError = document.getElementById('maleCountError');
        const female = parseInt(femaleInput.value) || 0;
        const male = parseInt(maleInput.value) || 0;
        
        markValid(femaleInput, femaleError, "कृपया स्त्री शिक्षक संख्या प्रविष्ट करा.");
        markValid(maleInput, maleError, "कृपया पुरुष शिक्षक संख्या प्रविष्ट करा.");
        if (working > 0 && !femaleInput.validity.valueMissing && !maleInput.validity.valueMissing && (female + male) !== working) {
            const errorMsg = `स्त्री + पुरुष (${female + male}) संख्या कार्यरत शिक्षक (${working}) इतकीच असायला पाहिजे.`;
            markInvalid(femaleInput, femaleError, errorMsg);
            markInvalid(maleInput, maleError, errorMsg);
        }

        const presentInput = document.getElementById('presentteachers');
        const presentError = document.getElementById('presentteachersError');
        const present = parseInt(presentInput.value) || 0;
        
        markValid(presentInput, presentError, "भेटी दिवशी हजर शिक्षक संख्या प्रविष्ट करा.");
        if (!presentInput.validity.valueMissing && present > working) {
            markInvalid(presentInput, presentError, `हजर शिक्षक (${present}) संख्या कार्यरत शिक्षक (${working}) पेक्षा जास्त असू शकत नाही.`);
        }
        
        return isValid;
    }

    document.addEventListener("DOMContentLoaded", function () {
        const approvedInput = document.getElementById("approvedTeachers");
        const workingInput = document.getElementById("workingTeachers");
        const vacantInput = document.getElementById("vacantTeachers");

        function calculateVacantTeachers() {
            const approved = parseInt(approvedInput.value) || 0;
            const working = parseInt(workingInput.value) || 0;
            vacantInput.value = Math.max(approved - working, 0);
            if (document.getElementById('tourForm').classList.contains('was-validated')) { validateCustomFields(); }
        }
        approvedInput.addEventListener("input", calculateVacantTeachers);
        workingInput.addEventListener("input", calculateVacantTeachers);
        calculateVacantTeachers();

        const triggerValidation = () => { if (document.getElementById('tourForm').classList.contains('was-validated')) { validateCustomFields(); } };
        document.getElementById('femaleCount').addEventListener('input', triggerValidation);
        document.getElementById('maleCount').addEventListener('input', triggerValidation);
        workingInput.addEventListener('input', triggerValidation);
        document.getElementById('presentteachers').addEventListener('input', triggerValidation);
    });

    // --- LIVE CAMERA AND GEOLOCATION LOGIC ---
    const tourForm = document.getElementById('tourForm');
    const NUM_CAMERAS = 4;
    const isUpdateMode = <?php echo $isUpdate ? 'true' : 'false'; ?>;
    let cameraStates = {};

    function showPosition(position, index) { /* ... same as before ... */ }
    function showError(error, index) { /* ... same as before ... */ }
    function getGeoLocation(index) { /* ... same as before ... */ }
    function startStreamWithFacingMode(index) { /* ... same as before ... */ }
    function startCamera(index) { /* ... same as before ... */ }
    function stopCamera(index) { /* ... same as before ... */ }
    function switchCamera(index) { /* ... same as before ... */ }
    function capturePhoto(index) { /* ... same as before ... */ }
    // (Pasting the full camera functions to be safe)
    function showPosition(position, index) {
        const lat = position.coords.latitude; const lon = position.coords.longitude;
        document.getElementById(`latitude_${index}`).value = lat.toFixed(8);
        document.getElementById(`longitude_${index}`).value = lon.toFixed(8);
        document.getElementById(`location_status_${index}`).innerHTML = `<span class="text-success"><i class="fas fa-map-marker-alt"></i> लोकेशन प्राप्त: ${lat.toFixed(5)}, ${lon.toFixed(5)}</span>`;
        document.getElementById(`capture_photo_${index}`).disabled = false;
        document.getElementById(`camera_section_${index}`).classList.remove('is-invalid');
    }
    function showError(error, index) {
        let message = "लोकेशन मिळवताना अज्ञात त्रुटी.";
        if (error.code === error.PERMISSION_DENIED) message = "लोकेशन परवानगी नाकारली.";
        if (error.code === error.POSITION_UNAVAILABLE) message = "लोकेशन माहिती उपलब्ध नाही.";
        if (error.code === error.TIMEOUT) message = "लोकेशन मिळण्यास जास्त वेळ लागत आहे.";
        document.getElementById(`location_status_${index}`).innerHTML = `<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> त्रुटी: ${message}</span>`;
        document.getElementById(`capture_photo_${index}`).disabled = true;
    }
    function getGeoLocation(index) {
        document.getElementById(`location_status_${index}`).innerHTML = `<span class="text-warning"><i class="fas fa-spinner fa-spin"></i> लोकेशन मिळवत आहे...</span>`;
        document.getElementById(`capture_photo_${index}`).disabled = true;
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(p => showPosition(p, index), e => showError(e, index), { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 });
        } else {
            document.getElementById(`location_status_${index}`).innerHTML = `<span class="text-danger">तुमचा ब्राउझर जिओलोकेशनला सपोर्ट करत नाही.</span>`;
        }
    }
    function startStreamWithFacingMode(index) {
        const state = cameraStates[index]; const video = document.getElementById(`camera_feed_${index}`);
        if (state.stream) { state.stream.getTracks().forEach(t => t.stop()); }
        navigator.mediaDevices.getUserMedia({ video: { facingMode: state.facingMode }, audio: false })
            .then(stream => {
                state.stream = stream; video.srcObject = stream; video.play(); getGeoLocation(index);
            }).catch(err => {
                console.error(err); stopCamera(index); Swal.fire({ icon: 'error', title: 'कॅमेरा त्रुटी', text: `कॅमेरा ${index} सुरू करण्यात अयशस्वी.` });
            });
    }
    function startCamera(index) {
        Object.keys(cameraStates).forEach(k => { if (k != index && cameraStates[k]?.stream) stopCamera(k); });
        if (!cameraStates[index]) cameraStates[index] = { stream: null, facingMode: 'environment' };
        document.getElementById(`camera_feed_${index}`).style.display = 'block';
        document.getElementById(`start_camera_${index}`).style.display = 'none';
        document.getElementById(`stop_camera_${index}`).style.display = 'inline-block';
        document.getElementById(`capture_photo_${index}`).style.display = 'inline-block';
        document.getElementById(`switch_camera_${index}`).style.display = 'inline-block';
        startStreamWithFacingMode(index);
    }
    function stopCamera(index) {
        const state = cameraStates[index];
        if (state?.stream) { state.stream.getTracks().forEach(t => t.stop()); state.stream = null; }
        document.getElementById(`camera_feed_${index}`).style.display = 'none';
        document.getElementById(`start_camera_${index}`).style.display = 'inline-block';
        document.getElementById(`stop_camera_${index}`).style.display = 'none';
        document.getElementById(`capture_photo_${index}`).style.display = 'none';
        document.getElementById(`switch_camera_${index}`).style.display = 'none';
    }
    function switchCamera(index) {
        const state = cameraStates[index];
        if (!state?.stream) return;
        state.facingMode = (state.facingMode === 'environment') ? 'user' : 'environment';
        startStreamWithFacingMode(index);
    }
    function capturePhoto(index) {
        const v = document.getElementById(`camera_feed_${index}`), c = document.getElementById(`photo_canvas_${index}`);
        const p = document.getElementById(`photo_preview_${index}`), d = document.getElementById(`captured_image_data_${index}`);
        c.width = v.videoWidth; c.height = v.videoHeight;
        c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
        const dataUrl = c.toDataURL('image/jpeg', 0.9);
        p.src = dataUrl; p.style.display = 'block'; d.value = dataUrl;
        document.getElementById(`keep_existing_image_${index}`).value = "0";
        markFormChanged(); stopCamera(index);
    }
    function setupCameraListeners() {
        for (let i = 1; i <= NUM_CAMERAS; i++) {
            document.getElementById(`start_camera_${i}`)?.addEventListener('click', () => startCamera(i));
            document.getElementById(`stop_camera_${i}`)?.addEventListener('click', () => stopCamera(i));
            document.getElementById(`capture_photo_${i}`)?.addEventListener('click', () => capturePhoto(i));
            document.getElementById(`switch_camera_${i}`)?.addEventListener('click', () => switchCamera(i));
        }
    }
    document.addEventListener('DOMContentLoaded', setupCameraListeners);

    function validateLivePhotos() {
        if (isUpdateMode) return true; // Validation is only for new entries
        let isValid = true;
        const img1 = document.getElementById('captured_image_data_1').value;
        const lat1 = document.getElementById('latitude_1').value;
        const section1 = document.getElementById('camera_section_1');
        if (!img1 || !lat1) {
            isValid = false;
            section1.classList.add('is-invalid');
            section1.querySelector('.photo-location-error').textContent = 'भेटीचा पहिला थेट फोटो आणि लोकेशन अनिवार्य आहे.';
        } else { section1.classList.remove('is-invalid'); }
        return isValid;
    }

    // --- FINAL SUBMISSION HANDLER (CLICK-BASED) ---
    document.addEventListener('DOMContentLoaded', function() {
        const submitBtn = document.getElementById('submitBtn');
        const tourForm = document.getElementById('tourForm');

        if (submitBtn) {
            submitBtn.addEventListener('click', function(event) {
                
                let isBootstrapValid = tourForm.checkValidity();
                let areCustomFieldsValid = validateCustomFields(); // Your custom checks
                let areLivePhotosValid = validateLivePhotos();   // Camera checks

                // Add was-validated class to show standard bootstrap feedback
                tourForm.classList.add('was-validated');

                if (!isBootstrapValid || !areCustomFieldsValid || !areLivePhotosValid) {
                    // If any validation fails, stop here.
                    if (!areLivePhotosValid) {
                        Swal.fire({ icon: 'error', title: 'फोटो आवश्यक', text: 'कृपया किमान पहिला भेटीचा थेट फोटो कॅप्चर करा आणि लोकेशन मिळवा.' });
                    } else {
                        Swal.fire({ icon: 'error', title: 'फॉर्म अपूर्ण आहे', text: 'कृपया सर्व आवश्यक (*) फील्ड्स योग्यरित्या भरा.' });
                    }
                    const firstInvalid = tourForm.querySelector(':invalid, .is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return; // Stop the function
                }
                
                // If we reach here, ALL validation has passed.
                
                // 1. Set the flag to true
                isSubmitting = true;

                // 2. Prepare the form (make fields writable, show spinner)
                makeFieldsWritableBeforeSubmit();
                const btnText = document.getElementById('submitBtnText');
                const spinner = submitBtn.querySelector('.spinner-border');
                submitBtn.disabled = true;
                spinner.classList.remove('d-none');
                btnText.textContent = 'सबमिट करत आहे...';

                // 3. Manually submit the form
                tourForm.submit();

            });
        }
    });
</script>

</body>
</html>