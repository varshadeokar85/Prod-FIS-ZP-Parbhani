<!DOCTYPE html>
<?php

use Dom\Mysql;

session_start();

include("include/sweetAlert.php");
// // Error reporting for debugging (remove or adjust for production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include("include/sweatAlert.php"); // Make sure this includes SweetAlert2 JS/CSS if not included elsewhere
include('include/conn.php'); // Ensure this path is correct

$id = isset($_GET['id']) ? (int)$_GET['id'] : null; // Sanitize ID
$Update = false; // Flag to check if we are updating (We should fetch existing data to set this properly if needed)
$form_id = $_GET['id'] ?? null; // किंवा hidden input मधून

$villageName = "";
if ($form_id) {
    $result = mysqli_query($conn, "SELECT village FROM veterinary_visit WHERE id='$form_id' LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        $villageName = $row['village'];
    }
}

if(isset($_GET['id'])) 
{
    $_GET['id'] = (int)$_GET['id'];

    $queryDet = mysqli_query($conn,"SELECT * FROM  gp_visit WHERE id = '{$_GET['id']}' ");
    $fetchDet = mysqli_fetch_assoc($queryDet);

    $Taluka = $fetchDet['Taluka'];
    $GramPanchayat = $fetchDet['gramPanchayat'];
    $inspection_date = $fetchDet['inspection_date'];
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
      .table-box3 {
  max-height: none !important;   /* उंची मर्यादा नाही */
  overflow: visible !important;  /* स्क्रोल नाही */
}
.table-box2 {
  width: 100%;
  overflow-x: auto;   /* आडवा स्क्रोल */
  overflow-y: hidden; /* उभा स्क्रोल नाही */
}

.table-box2 table {
  min-width: 900px;   /* टेबलची किमान रुंदी */
  border-collapse: collapse;
}




    </style>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                            <!-- <div class="card"> -->

                        
                            <div class="card">
                              <div class="card-body">

                              <!-- =================== START: FINAL CORRECTED HEADER =================== -->
                              <div class="mb-4"> <!-- A wrapper to provide space below -->
                                  <div class="back-button-container pt-3" style="padding-left: 20px;">
                                    <a href="<?php echo 'grampanchayat_Detailreport.php'; ?>"
                                        class="btn btn-outline-primary d-flex align-items-center"
                                        style="max-width: 100px;">
                                        <i class="fas fa-arrow-left me-2"></i> मागे जा
                                    </a>

                                </div>
                                  <!-- ROW 1: Title and Back Button -->
                                  <div class="d-flex justify-content-center align-items-center">
  <h4 class="mb-0 text-center text-primary heading-dot">
    (ख) ग्रामपंचायतीचा सर्वसाधारण तपासणीचा नमुना
  </h4>
</div>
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

                                    <!-- ROW 2:  Visit Details -->
                                    <div class="d-flex justify-content-between mt-2">
                                      <span><strong>तालुका  :</strong> <?php echo $Taluka; ?></span>
                                      <span><strong>ग्रामपंचायत :</strong> <?php echo $GramPanchayat; ?></span>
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
                                    <form action="gramPanchayat_FormDB.php" method="POST" enctype="multipart/form-data" id="tourForm" class="needs-validation" novalidate>
                                        <input type="hidden" name="form_id" value="<?php echo htmlspecialchars($id); ?>">
                                        <input type="hidden" name="taluka" value="<?php echo htmlspecialchars($taluka); ?>">
                                        <input type="hidden" name="village" value="<?php echo htmlspecialchars($village); ?>">
                                         <input type="hidden" name="school_name" value="<?php echo htmlspecialchars($school_name); ?>">
                                          <input type="hidden" name="udise_code" value="<?php echo htmlspecialchars($udise_code); ?>">
                                        <!-- <input type="hidden" name="is_update" value="<?php echo $isUpdate ? '1' : '0'; ?>"> -->

                                        <!-- ================= TEACHER AND STUDENT INFO (FROM SCREENSHOT) ================= -->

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
    
 <style>
    .form-section {
        margin-bottom: 15px;
        font-size: 16px;
    }

    .underline-input {
        border: none;
        border-bottom: 1px solid #000;
        outline: none;
        min-width: 280px;
        padding: 3px 5px;
        font-size: 15px;
    }

    .radio-group {
        margin-left: 15px;
    }

    .radio-group label {
        margin-right: 20px;
        cursor: pointer;
    }
</style>

<div class="form-section">
    <p>(२)(क) सर्वसाधारण तपासणी तारीख :</p>
    <input type="date" name="general_inspection_date" class="underline-input">
</div>

<div class="form-section">
    <p>(२)(ख) सर्वसाधारण तपासणीचे ठिकाण :</p>
    <input type="text" name="general_inspection_place" class="underline-input">
</div>

<div class="form-section">
    <p>(३) तपासणी अधिकाऱ्याचे नाव व हुद्दा :</p>
    <input type="text" name="officer_name_post" class="underline-input">
</div>

<div class="form-section">
    <p>(४) सचिवाचे नाव व तो सदर पंचायतीत केंव्हा पासून काम करीत आहे?</p>
    <span class="radio-group">
        <label><input type="radio" name="clerk_name_since" value="हो"> हो</label>
        <label><input type="radio" name="clerk_name_since" value="नाही"> नाही</label>
    </span>
</div>

<div class="form-section">
    <p>(५) मासिक सभा नियमानुसार नियमितपणे  होतात काय?<br>
       सभेची कार्यवृत्ते व ठरावाची नोंदवही इत्यादी अद्यावत आहेत काय?</p>
    <span class="radio-group">
        <label><input type="radio" name="monthly_meeting_status" value="हो"> हो</label>
        <label><input type="radio" name="monthly_meeting_status" value="नाही"> नाही</label>
    </span>
</div>

<div class="form-section">
    <p>(६) ग्रामसभा नियमाप्रमाणे होतात काय?<br>
       सभेची कार्यवृत्ते व संबंधित नोंदवह्या अद्यावत आहेत किंवा कसे?</p>
    <span class="radio-group">
        <label><input type="radio" name="gramsabha_status" value="हो"> हो</label>
        <label><input type="radio" name="gramsabha_status" value="नाही"> नाही</label>
    </span>
</div>

<div class="form-section">
    <p>(७) रोकड वहीचा तपशील :</p>
    <input type="text" name="cashbook_details" class="underline-input">
</div>




<!-- Q1 Table -->
<table border="1" cellspacing="0" cellpadding="8" style="border-collapse: collapse; width:100%; text-align:center;">
    <thead>
        <tr>
            <th>अ.क्र.</th>
            <th>नोंदवहीचे नाव</th>
            <th>तपासणीच्या तारखेची शिल्लक</th>
            <th>बँकेतील शिल्लक</th>
            <th>पोस्टातील शिल्लक</th>
            <th>हाती असलेली शिल्लक</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>सर्वसाधारण रोकड व्ही</td>
            <td><input type="text" name="date_1"></td>
            <td><input type="text" name="bank_1"></td>
            <td><input type="text" name="post_1"></td>
            <td><input type="text" name="hand_1"></td>
        </tr>
        <tr>
            <td>2</td>
            <td>पाणीपुरवठा निधी</td>
            <td><input type="text" name="date_2"></td>
            <td><input type="text" name="bank_2"></td>
            <td><input type="text" name="post_2"></td>
            <td><input type="text" name="hand_2"></td>
        </tr>
        <tr>
            <td>3</td>
            <td>ग्रामीण रोजगार निधी</td>
            <td><input type="text" name="date_3"></td>
            <td><input type="text" name="bank_3"></td>
            <td><input type="text" name="post_3"></td>
            <td><input type="text" name="hand_3"></td>
        </tr>
        <tr>
            <td>4</td>
            <td>इंदिरा आवास योजना</td>
            <td><input type="text" name="date_4"></td>
            <td><input type="text" name="bank_4"></td>
            <td><input type="text" name="post_4"></td>
            <td><input type="text" name="hand_4"></td>
        </tr>
        <tr>
            <td>5</td>
            <td>दलित वस्ती विकास</td>
            <td><input type="text" name="date_5"></td>
            <td><input type="text" name="bank_5"></td>
            <td><input type="text" name="post_5"></td>
            <td><input type="text" name="hand_5"></td>
        </tr>
        <tr>
            <td>6</td>
            <td>वित्त आयोग निधी</td>
            <td><input type="text" name="date_6"></td>
            <td><input type="text" name="bank_6"></td>
            <td><input type="text" name="post_6"></td>
            <td><input type="text" name="hand_6"></td>
        </tr>
        <tr>
            <td>7</td>
            <td>इतर</td>
            <td><input type="text" name="date_7"></td>
            <td><input type="text" name="bank_7"></td>
            <td><input type="text" name="post_7"></td>
            <td><input type="text" name="hand_7"></td>
        </tr>
    </tbody>
</table>




<!-- Q2 -->

<br>

    <!-- Q5 -->
<style>
.question-block {
    margin-bottom: 20px;
}
.question-label {
    font-weight: bold;
    display: block;
    margin-bottom: 6px;
    color: #2c3e50;
}
.radio-group label {
    margin-right: 20px;
    font-weight: normal;
}
</style>

<div class="question-block">
    <label class="question-label">
        (८)(क) कर आकारणी नोंदवही (नमुना-८), कराच्या मागणीचे नोंदणी पुस्तक (नमुना-९), कराची पावती (नमुना-१०) – हे सर्व अद्ययावत आहेत काय?
    </label>
    <div class="radio-group">
        <label><input type="radio" name="tax_records" value="हो"> हो</label>
        <label><input type="radio" name="tax_records" value="नाही"> नाही</label>
    </div>
</div>

<div class="question-block">
    <label class="question-label">
        (८)(ख) मागील फेर आकारणी केंव्हा झाली?
    </label>
    <input type="date" name="last_reassessment" class="question-input" placeholder="दिनांक निवडा">
</div>


<div class="question-block">
    <label class="question-label">
        (८)(ग) चार वर्ष पूर्ण झाली असल्यास, नव्याने फेर आकारणी करण्यासाठी कार्यवाही चालू आहे किंवा नाही?
    </label>
    <div class="radio-group">
        <label><input type="radio" name="new_reassessment1" value="हो"> हो</label>
        <label><input type="radio" name="new_reassessment1" value="नाही"> नाही</label>
    </div>
</div>

<div class="question-block">
    <label class="question-label">(११) आर्थिक व्यवहारात निदर्शनास आलेली नियमबाह्यता</label>
    <div class="sub-questions">
        <p>(क) कोणत्याही वस्तू खरेदी करण्यापूर्वी अंदाजपत्रकात योग्य तरतूद केलेली आहे काय?</p>
        <div class="radio-group">
            <label><input type="radio" name="q1" value="हो"> हो</label>
            <label><input type="radio" name="q1" value="नाही"> नाही</label>
        </div>

        <p>(ख) ग्रामपंचायतीने खरेदीसाठी मान्यता दिली आहे काय? त्याचा ठराव क्रमांक व  दिनांक:</p>
        <div class="radio-group">
            <label><input type="radio" name="q2" value="हो"> हो</label>
            <label><input type="radio" name="q2" value="नाही"> नाही</label>
        </div>

        <p>(ग) खरेदी करण्यासाठी नियमाप्रमाणे दरपत्रके मागवली होती काय?</p>
        <div class="radio-group">
            <label><input type="radio" name="q3" value="हो"> हो</label>
            <label><input type="radio" name="q3" value="नाही"> नाही</label>
        </div>

        <p>(घ) खरेदी केलेल्या साहित्याच्या नमुना ९, १५ व १६ मधील नोंदवहीत  नोंदी घेण्यात आले आहेत काय?</p>
        <div class="radio-group">
            <label><input type="radio" name="q4" value="हो"> हो</label>
            <label><input type="radio" name="q4" value="नाही"> नाही</label>
        </div>
    </div>
</div>





<!-- </div> -->

<!-- Table 9 -->



   
   <style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
    input {
        width: 100%;
        padding: 5px;
        box-sizing: border-box;
    }
</style>
<body>
<h2>(१)  ग्रामपंचायतीने स्वतःच्या निधीतून किंवा शासकीय / जिल्हा परिषद योजनेतून हाती घेतलेल्या कामाचा तपशील</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>अ. क्र.</th>
        <th>योजनेचे नाव</th>
        <th>कामाचा प्रकार</th>
        <th>अंदाजित रक्कम</th>
        <th>मिळालेले अनुदान</th>
        <th>झालेला खर्च </th>
    </tr>

    <!-- Row 1 -->
    <tr>
        <td>01</td>
        <td><input type="text" name="scheme_name_1"></td>
        <td><input type="text" name="work_type_1"></td>
        <td><input type="text" name="estimated_amount_1"></td>
        <td><input type="text" name="grant_received_1"></td>
        <td><input type="text" name="balance_1"></td>
    </tr>

    <!-- Row 2 -->
    <tr>
        <td>02</td>
        <td><input type="text" name="scheme_name_2"></td>
        <td><input type="text" name="work_type_2"></td>
        <td><input type="text" name="estimated_amount_2"></td>
        <td><input type="text" name="grant_received_2"></td>
        <td><input type="text" name="balance_2"></td>
    </tr>

    <!-- Row 3 -->
    <tr>
        <td>03</td>
        <td><input type="text" name="scheme_name_3"></td>
        <td><input type="text" name="work_type_3"></td>
        <td><input type="text" name="estimated_amount_3"></td>
        <td><input type="text" name="grant_received_3"></td>
        <td><input type="text" name="balance_3"></td>
    </tr>

    <!-- Row 4 -->
    <tr>
        <td>04</td>
        <td><input type="text" name="scheme_name_4"></td>
        <td><input type="text" name="work_type_4"></td>
        <td><input type="text" name="estimated_amount_4"></td>
        <td><input type="text" name="grant_received_4"></td>
        <td><input type="text" name="balance_4"></td>
    </tr>

    <!-- Row 5 -->
    <tr>
        <td>05</td>
        <td><input type="text" name="scheme_name_5"></td>
        <td><input type="text" name="work_type_5"></td>
        <td><input type="text" name="estimated_amount_5"></td>
        <td><input type="text" name="grant_received_5"></td>
        <td><input type="text" name="balance_5"></td>
    </tr>

    <!-- Row 6 -->
    <tr>
        <td>06</td>
        <td><input type="text" name="scheme_name_6"></td>
        <td><input type="text" name="work_type_6"></td>
        <td><input type="text" name="estimated_amount_6"></td>
        <td><input type="text" name="grant_received_6"></td>
        <td><input type="text" name="balance_6"></td>
    </tr>
</table>

 
<h2>(२) काम सुरु झाल्यापासून तारीख</h2>
<table style="width:600px; border-collapse: collapse;" border="1" cellpadding="5">
    <tr>
        <th>काम सुरु झाल्याची तारीख</th>
        <th>काम पूर्ण झाल्याची तारीख</th>
        <th>प्रगतीपथावर असलेल्या कामाची सध्यःस्थिती   </th>
        <th>पूर्णत्वाचे प्रमाणपत्र प्राप्त केले आहे किंवा नाही</th>
        <th>शेरा</th>
    </tr>
    <tr>
        <td><input type="date" name="work_start_date" style="width:133px;"></td>
        <td><input type="date" name="work_end_date" style="width:133px;"></td>
        <td><input type="text" name="current_status" style="width:75px;"></td>
        <td><input type="text" name="next_proposal_period" style="width:75px;"></td>
        <td><input type="text" name="remaining" style="width:75px;"></td>
    </tr>
</table>





    <h2>(३) ग्रामपंचायतीने इतर योजनांमधे कलेली प्रगती</h2>
<table border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>अ. क्र.</th>
        <th>योजनेचे नाव</th>
        <th>दिलेले उद्दिष्ट</th>
        <th>दिनांकास तपासणीच्या साध्य केलेली उद्दिष्टे</th>
    </tr>
    <tr>
        <td>01</td>
        <td><input type="text" name="yojana_name_1"></td>
        <td><input type="text" name="dilele_uddesht_1"></td>
        <td><input type="text" name="sady_uddesht_1"></td>
    </tr>
    <tr>
        <td>02</td>
        <td><input type="text" name="yojana_name_2"></td>
        <td><input type="text" name="dilele_uddesht_2"></td>
        <td><input type="text" name="sady_uddesht_2"></td>
    </tr>
    <tr>
        <td>03</td>
        <td><input type="text" name="yojana_name_3"></td>
        <td><input type="text" name="dilele_uddesht_3"></td>
        <td><input type="text" name="sady_uddesht_3"></td>
    </tr>
    <tr>
        <td>04</td>
        <td><input type="text" name="yojana_name_4"></td>
        <td><input type="text" name="dilele_uddesht_4"></td>
        <td><input type="text" name="sady_uddesht_4"></td>
    </tr>
    <tr>
        <td>05</td>
        <td><input type="text" name="yojana_name_5"></td>
        <td><input type="text" name="dilele_uddesht_5"></td>
        <td><input type="text" name="sady_uddesht_5"></td>
    </tr>
</table>



    <form>
  <p>(१) एकात्मिक ग्रामीण विकास कार्यक्रम:</p>
  <input type="text" name="program_1" style="width:500px; border-bottom:1px solid #000;">

  <p>(२) बायोगॅस:</p>
  <input type="text" name="biogas" style="width:500px; border-bottom:1px solid #000;">

  <p>(३) निर्धूर चूल:</p>
  <input type="text" name="nindhuvar_chul" style="width:500px; border-bottom:1px solid #000;">

  <p>(४) कुटुंब कल्याण:</p>
  <input type="text" name="family_welfare" style="width:500px; border-bottom:1px solid #000;">

  <p>(५) अल्प बचत:</p>
  <input type="text" name="small_savings" style="width:500px; border-bottom:1px solid #000;">

  <p>(१४) संपूर्ण रोजगार योजनेमधून हाती घेण्यात आलेली कामे व त्यांची प्रगती:</p>
  <input type="text" name="employment_scheme_progress" style="width:500px; border-bottom:1px solid #000;">
<!-- </form> -->



<!-- </div> -->





<div class="col-md-12">
    <hr>
    <h5 class="text-center mb-3">भेटीचे थेट फोटो आणि लोकेशन</h5>
    <small class="form-text text-muted d-block text-center mb-3">कॅमेरा सुरू करण्यापूर्वी लोकेशन (GPS) चालू असल्याची खात्री करा. प्रत्येक फोटो कॅप्चर करण्यापूर्वी लोकेशन घेतले जाईल.</small>

    <div class="row">
        <?php for ($i = 1; $i <= 2; $i++):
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
</div> 

<!-- =========== END: LIVE CAMERA SECTION =========== -->


    <!-- 10 -->

<form>
  <p>तपासणी अधिकार्याचे स्वाक्षरी हुद्दा व दिनांक:</p>
  <input type="file" name="inspector_signature" placeholder="स्वाक्षरी" style="width:300px; border-bottom:1px solid #000; margin-right:20px;"><br>
  <input type="date" name="inspection_date" style="width:200px; border-bottom:1px solid #000;">
<!-- </form> -->


    <!-- स्वाक्षरी -->
    






   


                                        
                                        <!-- Submit Button -->
                                        <div class="sub">
                                            <button id="submitBtnText" class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);" name="submitSchoolVisitDetails" type="submit">
                                                 <span class="spinner-border spinner-border-sm mr-2 d-none" role="status" aria-hidden="true"></span>
                                                 <span ><?php echo $isUpdate ? 'माहिती अपडेट करा' : 'माहिती सबमिट करा'; ?></span>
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
        // This function is currently not needed because the Teacher Info fields are commented out.
        // We are leaving it here so the submit handler doesn't crash, and it safely returns true.
        return true; 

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

    markFormChanged();
    stopCamera(index);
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

    // --- FINAL SUBMISSION HANDLER ---
    // --- FINAL SUBMISSION HANDLER (CLICK-BASED) ---
// --- FINAL SUBMISSION HANDLER (CLICK-BASED) ---
document.addEventListener('DOMContentLoaded', function() {
    const submitBtn = document.getElementById('submitBtnText');
    const tourForm = document.getElementById('tourForm');

    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
        // alert("koko");
            
            let isBootstrapValid = tourForm.checkValidity();
            let areLivePhotosValid = validateLivePhotos();

            tourForm.classList.add('was-validated');

            if (!isBootstrapValid || !areLivePhotosValid) {
                
                Swal.fire({ icon: 'error', title: 'फॉर्म अपूर्ण आहे', text: 'कृपया सर्व आवश्यक (*) फील्ड्स योग्यरित्या भरा.' });

                const firstInvalid = tourForm.querySelector(':invalid, .is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return; 
            }
            
            isSubmitting = true;
            // The function makeFieldsWritableBeforeSubmit might also be unnecessary now.
            // You can remove the call to it if it causes errors.
            // makeFieldsWritableBeforeSubmit(); 
            const btnText = document.getElementById('submitBtnText');
            const spinner = submitBtn.querySelector('.spinner-border');
            submitBtn.disabled = true;
            spinner.classList.remove('d-none');
            btnText.textContent = 'सबमिट करत आहे...';

            tourForm.submit();
        });
    }
});
</script>


</body>
</html>