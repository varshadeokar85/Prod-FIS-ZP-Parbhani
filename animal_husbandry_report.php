<!DOCTYPE html>
<?php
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
                                  
                                  <!-- ROW 1: Title and Back Button -->
                                  <div class="d-flex justify-content-between align-items-center">
                                      <h4 class="mb-0 text-center text-primary"><b>पशुवैद्यकीय दवाखाना तपासणी अहवाल</b></h4>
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
                                    <form action="animal_husbandry_reportDB.php" method="POST" enctype="multipart/form-data" id="tourForm" class="needs-validation" novalidate>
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
    
  <h2></h2>
  <p>पशुवैदयकिय दवाखाना श्रेणी-1 / पशुवैदयकिय दवाखाना श्रेणी-2</p>
  <p><b>टिप:</b> परिशिष्ट अ मधील तक्त्यामध्ये माहिती भरताना ती चालू वर्षातील १ एप्रिल पासून 
     ज्या महिन्यामध्ये तपासणी करण्यात आली आहे त्याच्या मागील महिन्यापर्यंत नमूद करण्यात यावी.</p>

  <div class="section">
    <p><b>अधिकाऱ्यांच्या भेटीची संख्या :</b></p>
    <p>A) जिल्हा उपायुक्त पशुसंवर्धन व दुग्धव्यवसाय, परभणी यांनी महिन्यात (१०) दौरा भेटी देणे</p>
    <p>B) तालुका पशुधन विकास अधिकारी (विस्तार) यांनी महिन्यात (०५) दौरा भेटी देणे</p>
  </div>

  <div class="section">
    

    <p><span class="field-label">२. संस्थेचे नाव व पत्ता :</span> 
       <span class="underline">&nbsp;</span></p>

    <p><span class="field-label">३. भेटीचा दिनांक व वेळ :</span> 
       <span class="underline">&nbsp;</span></p>

    <!-- <p><span class="field-label">४. संपर्क क्रमांक व ई-मेल आयडी :</span> 
       <span class="underline">&nbsp;</span></p> -->

   <style>
  .form-group {
    margin: 15px 0;
    font-family: "Noto Sans Devanagari", sans-serif;
  }

  .field-label {
    font-weight: bold;
    font-size: 16px;
    margin-right: 10px;
    color: #2c3e50;
  }

  select {
    padding: 8px 12px;
    font-size: 15px;
    border: 1px solid #3498db;
    border-radius: 6px;
    background: #f9f9f9;
    transition: all 0.3s ease;
  }

  select:focus {
    border-color: #2980b9;
    background: #ecf6fd;
    outline: none;
    box-shadow: 0 0 5px rgba(41, 128, 185, 0.5);
  }

  option {
    font-size: 15px;
  }
</style>

<p class="form-group">
  <span class="field-label">५. तपासणीचा उद्देश :</span> 
  <select name="purpose" id="purpose" onchange="showReason()">
    <option value="">-- निवडा --</option>
    <option value="नियमित">नियमित</option>
    <option value="विशिष्ट कारणासाठी">विशिष्ट कारणासाठी</option>
    <option value="आकस्मिक">आकस्मिक</option>
    <option value="तक्रार कारण नमूद">तक्रार कारण नमूद</option>
  </select>
</p>


<!-- hidden input -->
<p id="reasonBox" style="display:none;">
  <label>तक्रारीचे कारण :</label>
  <input type="text" name="complaint_reason" placeholder="कारण लिहा">
</p>

<script>
function showReason() {
  let purpose = document.getElementById("purpose").value;
  let reasonBox = document.getElementById("reasonBox");
  
  if (purpose === "तक्रार कारण नमूद") {
    reasonBox.style.display = "block";
  } else {
    reasonBox.style.display = "none";
  }
}
</script>


  </div>



<!-- Q1 Table -->
<div class="table-container">
  <h3 class="p-2">6. कार्यक्षेत्रातील गावे आणि पशुधनाची संख्या</h3>
  <table border="1" cellspacing="0" cellpadding="5">
    <thead>
      <tr>
        <th rowspan="2">अंक</th>
        <th rowspan="2">गावाचे नाव</th>
        <th colspan="3">गाय व म्हैस</th>
        <th colspan="3">शेळ्या व मेंढ्या</th>
        <th colspan="5">इतर प्राणी</th>
        <th colspan="3">पैदासक्षम</th>
      </tr>
      <tr>
        <!-- गाय व म्हैस -->
        <th>गाय वर्ग</th>
        <th>म्हैस वर्ग</th>
        <th>एकूण</th>
        <!-- शेळ्या व मेंढ्या -->
        <th>शेळ्या</th>
        <th>मेंढ्या</th>
        <th>एकूण</th>
        <!-- इतर प्राणी -->
        <th>घोडे</th>
        <th>डुकरे</th>
        <th>कोंबड्या</th>
        <th>इतर</th>
        <th>एकूण</th>
        <!-- पैदासक्षम -->
        <th>गायवर्ग</th>
        <th>म्हैसवर्ग</th>
        <th>एकूण</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
       <td>
  <input type="text" name="village_1" value="<?php echo htmlspecialchars($villageName); ?>" readonly>
</td>

        <!-- गाय व म्हैस -->
        <td><input type="number" name="cow_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="buffalo_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="total_cattle_1" readonly></td>
        <!-- शेळ्या व मेंढ्या -->
        <td><input type="number" name="goat_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="sheep_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="total_gs_1" readonly></td>
        <!-- इतर प्राणी -->  
        <td><input type="number" name="horse_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="pig_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="hen_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="other_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="total_other_1" readonly></td>
        <!-- पैदासक्षम -->
        <td><input type="number" name="breeding_cow_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="breeding_buffalo_1" oninput="calcTotals(1)"></td>
        <td><input type="number" name="total_breeding_1" readonly></td>
      </tr>
    </tbody>
  </table>
</div>

<script>
function calcTotals(row) {
  // Helper function: get value or 0
  const val = (name) => parseInt(document.querySelector(`[name="${name}_${row}"]`)?.value) || 0;

  // गाय + म्हैस
  document.querySelector(`[name="total_cattle_${row}"]`).value = val("cow") + val("buffalo");

  // शेळ्या + मेंढ्या
  document.querySelector(`[name="total_gs_${row}"]`).value = val("goat") + val("sheep");

  // घोडे + डुकरे + कोंबड्या + इतर
  document.querySelector(`[name="total_other_${row}"]`).value = val("horse") + val("pig") + val("hen") + val("other");

  // पैदासक्षम गायवर्ग + म्हैसवर्ग
  document.querySelector(`[name="total_breeding_${row}"]`).value = val("breeding_cow") + val("breeding_buffalo");
}
</script>


<!-- Q2 -->

<br>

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
       <h3>7. कर्मचारी वर्ग</h3>
        <table border="1" cellspacing="0" cellpadding="5">
            <thead>
                <tr>
        <th>अंक</th>
        <th>पदनाम</th>
        <th>मंजूर पदे</th>
        <th>भरलेली पदे</th>
        <th>रिक्त पदे</th>
        <th>शेरा</th>
      </tr>
            </thead>
            <tbody>
               <tr>
        <td>1</td>
        <td><input type="text" name="post_1"></td>
        <td><input type="number" name="approved_1"></td>
        <td><input type="number" name="filled_1"></td>
        <td><input type="number" name="vacant_1"></td>
        <td><input type="text" name="remark_1"></td>
      </tr>
      <tr>
        <td>2</td>
        <td><input type="text" name="post_2"></td>
        <td><input type="number" name="approved_2"></td>
        <td><input type="number" name="filled_2"></td>
        <td><input type="number" name="vacant_2"></td>
        <td><input type="text" name="remark_2"></td>
      </tr>
      <tr>
        <td>3</td>
        <td><input type="text" name="post_3"></td>
        <td><input type="number" name="approved_3"></td>
        <td><input type="number" name="filled_3"></td>
        <td><input type="number" name="vacant_3"></td>
        <td><input type="text" name="remark_3"></td>
      </tr>
      <tr>
        <td>4</td>
        <td><input type="text" name="post_4"></td>
        <td><input type="number" name="approved_4"></td>
        <td><input type="number" name="filled_4"></td>
        <td><input type="number" name="vacant_4"></td>
        <td><input type="text" name="remark_4"></td>
      </tr>
      <!-- <tr>
        <td>5</td>
        <td><input type="text" name="post_5"></td>
        <td><input type="number" name="approved_5"></td>
        <td><input type="number" name="filled_5"></td>
        <td><input type="number" name="vacant_5"></td>
        <td><input type="text" name="remark_5"></td>
      </tr> -->
    </table>
 
                
            </tbody>
        </table>
    </div>

    <!-- Q6 -->
    <div class="question">
      
       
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
    
<label></label>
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

<!-- Table 8 -->
<div class="table-box3">



  <form action="animal_husbandry_reportDB.php" method="post">

  
    <!-- Table 9 -->
<div style="overflow-x: auto !important; width:100%;">
  <table border="1" cellspacing="0" cellpadding="5" style="min-width: 800px;">
    
    <h1>8.कार्यालयाची जागा – शासकीय / स्थानिक / भाड्याची</h1>

    <tr>
      <td>शासकीय/स्थानिक असल्यास नोंद कुणाच्या नावावर</td>
      <td><input type="text" name="record_name"></td>
    </tr>

    <tr>
      <td>सार्वजनिक बांधकाम खाते/जिल्हा परिषद बांधकाम विभाग</td>
      <td><input type="text" name="construction_dept"></td>
    </tr>

    <tr>
      <td>जागा पुरेशी</td>
      <td>
        <input type="radio" name="enough_space" value="आहे"> आहे
        <input type="radio" name="enough_space" value="नाही"> नाही
        &nbsp; एकूण क्षेत्रफळ: <input type="number" name="area">
      </td>
    </tr>

    <tr>
      <td>दुरुस्तीची आवश्यकता</td>
      <td>
        <input type="radio" name="repair_needed" value="आहे"> आहे
        <input type="radio" name="repair_needed" value="नाही"> नाही
      </td>
    </tr>

    <tr>
      <td>भाड्याची असल्यास दरमहा भाडे</td>
      <td><input type="number" name="rent"></td>
    </tr>

    <tr>
      <td>भाडे वेळेवर दिलं जातं का?</td>
      <td>
        <input type="radio" name="rent_paid" value="होय"> होय
        <input type="radio" name="rent_paid" value="नाही"> नाही
      </td>
    </tr>

    <tr>
      <td>स्वच्छता पाळली जाते का?</td>
      <td>
        <input type="radio" name="cleanliness" value="होय"> होय
        <input type="radio" name="cleanliness" value="नाही"> नाही
      </td>
    </tr>

    <tr>
      <td>जागेबाबतचा अभिप्राय</td>
      <td><textarea name="remark_general"></textarea></td>
    </tr>

  </table>
</div>

</div>





<!-- </div> -->

<!-- Table 9 -->

<div class="table-box2">
<table border="1" cellspacing="0" cellpadding="5">
<!-- ९. साथीच्या रोगाबाबतची माहिती -->
    <h3>९. साथीच्या रोगाबाबतची माहिती व आढावा</h3>
    <table>
      <tr>
        <th>गावाचे नाव</th>
        <th>रोगाचे नाव</th>
        <th>प्रादुर्भावाचा कालावधी</th>
        <th>पशुधन संख्या</th>
        <th>लागण</th>
        <th>मृत्यू</th>
        <th>लसीकरण</th>
        <th>केलेली कार्यवाही</th>
      </tr>
      <tr>
  <td><input type="text" name="disease_village_1"></td>
  <td><input type="text" name="disease_1"></td>
  <td><input type="text" name="period_1"></td>
  <td><input type="number" name="animals_1"></td>
  <td><input type="number" name="affected_1"></td>
  <td><input type="number" name="deaths_1"></td>
  <td><input type="text" name="vaccination_1"></td>
  <td><input type="text" name="action_1"></td>
</tr>
<tr>
  <td><input type="text" name="disease_village_2"></td>
  <td><input type="text" name="disease_2"></td>
  <td><input type="text" name="period_2"></td>
  <td><input type="number" name="animals_2"></td>
  <td><input type="number" name="affected_2"></td>
  <td><input type="number" name="deaths_2"></td>
  <td><input type="text" name="vaccination_2"></td>
  <td><input type="text" name="action_2"></td>
</tr>
<tr>
  <td><input type="text" name="disease_village_3"></td>
  <td><input type="text" name="disease_3"></td>
  <td><input type="text" name="period_3"></td>
  <td><input type="number" name="animals_3"></td>
  <td><input type="number" name="affected_3"></td>
  <td><input type="number" name="deaths_3"></td>
  <td><input type="text" name="vaccination_3"></td>
  <td><input type="text" name="action_3"></td>
</tr>

    </table>

</div>




<p>
  <span class="field-label">१०. विल्हेवाट नोंदवही ठेवण्यात आलेली आहे का?</span><br><br>
  <label>
    <input type="radio" name="record_kept" value="होय"> होय
  </label>
  <label style="margin-left:15px;">
    <input type="radio" name="record_kept" value="नाही"> नाही
  </label>
</p>

<p>
  <span class="field-label">११. पशुवैद्यकीय बाह्यरुग्ण नोंदवही अद्यावत आहे का?</span><br><br>
  <label>
    <input type="radio" name="opd_register" value="होय"> होय
  </label>
  <label style="margin-left:15px;">
    <input type="radio" name="opd_register" value="नाही"> नाही
  </label>
</p>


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
                <label class="font-weight-bold d-block mb-2"> भेटीचा थेट फोटो <?php echo $i; ?> <span class="text-danger">* </span>
                    <?php if ($isPhoto1Required): ?><span class="text-danger"></span><?php endif; ?>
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


    <!-- 10 -->

<div style="margin-top: 50px; display: flex; justify-content: space-between; align-items: center; gap: 40px;">

    <!-- अधिकारी नाव -->
    <div>
        <span style="font-weight: bold;">भेट देणाऱ्या अधिकाऱ्याचे नाव :</span>
        <input type="text" 
               name="officer_name" 
               id="officer_name" 
               value="<?php echo $officer_name; ?>" 
               placeholder="नाव" 
               style="border: none; border-bottom: 2px solid #000; outline: none; padding: 5px; font-size: 15px; width: 200px; background: transparent;">
    </div>

    <!-- स्वाक्षरी -->
    <div>
        <span style="font-weight: bold;">स्वाक्षरी :</span>
        <input class="form-control" 
               type="file" 
               id="inspectionOfficerSignature" 
               name="inspectionOfficerSignature" 
               accept="image/*" 
               required>
    </div>

</div>






   


                                        
                                        <!-- Submit Button -->
                                        <div class="sub">
                                            <button class="btn text-white btn-lg" style="background-color: #008000; border-color:rgb(23, 219, 23);" name="submitSchoolVisitDetails" type="submit">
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
    const submitBtn = document.getElementById('submitBtn');
    const tourForm = document.getElementById('tourForm');

    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            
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