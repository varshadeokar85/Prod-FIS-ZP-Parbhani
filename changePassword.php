<?php
session_start();
// Basic login check - uncomment if needed
// if(empty($_SESSION['user_id'])){
//     header("location: login.php");
//     exit; // Important to stop script execution
// }

// Include necessary files
include('include/conn.php'); // Include DB connection FIRST
include("include/sweatAlert.php"); // For alerts
include("include/title.php"); // Base title

// --- FORM PROCESSING LOGIC ---

$user_id = $_SESSION['user_id']; // Make sure user_id is set

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Empty check
    if (empty($new_password) || empty($confirm_password)) {
        $_SESSION['status'] = "कृपया सर्व फील्ड भरा.";
        $_SESSION['status_code'] = "warning";
        // header(header: "Location: changePassword.php");
        // exit;
    }

    // Password mismatch
    if ($new_password !== $confirm_password) {
        $_SESSION['status'] = "नवीन पासवर्ड जुळत नाही.";
        $_SESSION['status_code'] = "warning";
        // header(header: "Location: changePassword.php");
        // exit;
    }

    // Hash new password
    // $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // PLAIN UPDATE QUERY (NO PREPARED STATEMENT)
    $sql = "UPDATE users SET password='$new_password' WHERE user_id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['status'] = "पासवर्ड यशस्वीरीत्या अपडेट केला.";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "त्रुटी: पासवर्ड अपडेट झाला नाही. " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    // header(header: "Location: changePassword.php");
    // exit;
}


$talukaOptions = '';
if ($conn) {
    $talukaQuery = "SELECT DISTINCT Block_Name AS taluka FROM healthFacilityData ORDER BY taluka ASC";
    $talukaResult = $conn->query($talukaQuery);
    if ($talukaResult && $talukaResult->num_rows > 0) {
        while ($row = $talukaResult->fetch_assoc()) {
            $talukaName = htmlspecialchars($row['taluka']);
            $talukaOptions .= "<option value='$talukaName'>$talukaName</option>";
        }
    } else {
        $talukaOptions .= "<option value='' disabled>तालुका उपलब्ध नाहीत</option>";
    }
}

// Determine redirect URL for breadcrumbs
$designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
$redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?php echo $title; ?> - आरोग्य उपकेंद्र तपासणी (भाग १)</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts, Icons, jQuery, Select2 CSS, Core CSS (links.php), Styles -->
    <!-- ... (Keep existing <head> includes) ... -->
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
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php include('include/links.php'); ?>
    <style>
        /* Keep your existing styles */
        .action-buttons { display: inline-flex; gap: 10px; margin-left: 95%; }
        .error-message { color: red; }
        @media (max-width: 1250px) { .btnsubmit { text-align: center; } }
        .btn { margin-top: 28px; margin-left: 8px; }

        /* Select2 styles */
        .select2-container--default .select2-selection--single { background-color: #fff; border: 1px solid #ced4da; border-radius: 0.25rem; height: calc(2.25rem + 2px); padding: 1px; font-size: 1rem; line-height: 1.5; color: #495057; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: calc(2.25rem + 2px); position: absolute; top: 1px; right: 1px; width: 20px; }
        .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #6c757d; }

        /* Standard form controls */
        .form-control, .form-select { display: block; width: 100%; height: calc(2.25rem + 2px); padding: 0.375rem 0.75rem; font-size: 1rem; font-weight: 400; line-height: 1.5; color: #495057; background-color: #fff; background-clip: padding-box; border: 1px solid #ced4da; appearance: none; border-radius: 0.25rem; transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
        .form-control:focus, .form-select:focus { color: #495057; background-color: #fff; border-color: #80bdff; outline: 0; box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); }

        /* Standard select arrow */
        .form-select:not(.select2-hidden-accessible) {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 16px 12px;
        }
        .form-select::-moz-focus-inner { border-style: none; padding: 0; }
        .form-select::-ms-expand { display: none; }

        /* Responsive */
         @media (max-width: 767px) {
            .page-inner { padding-left: 5px; padding-right: 5px; }
             .row > div[class^="col-"] { margin-bottom: 1rem; }
            .btn { margin-top: 10px; margin-left: 0; }
            .btnsubmit { margin-top: 15px; justify-content: center; }
            .text-md-start { text-align: center !important; }
        }
        @media (min-width: 768px) {
             .text-md-start { text-align: left !important; }
        }
        
        .alert-secondary{
            display: none !important;
        }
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
                     <!-- Breadcrumbs -->
                     <!-- <div class="page-header">
                        <ul class="breadcrumbs" style="margin-left: 0px; padding-left: 8px">
                            <li class="nav-home"><a href="<?php echo $redirectUrl; ?>"><i class="icon-home"></i></a></li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                            <li class="nav-item"><a href="#">टूर उपक्रम</a></li>
                             <li class="separator"><i class="icon-arrow-right"></i></li>
                             <li class="nav-item"><a href="#">आरोग्य उपकेंद्र तपासणी</a></li>
                        </ul>
                    </div> -->
                    <!-- End Breadcrumbs -->

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                    <div class="heading-dot">उपकेंद्र चेक लिस्ट</div></center>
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
                                    
                                    
                                </div>
                                <div class="card-body">
       <form action="changePassword.php" method="POST" id="changePasswordForm" class="needs-validation" novalidate>
    <div class="row">

        <!-- New Password -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="new_password">नवीन पासवर्ड<span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="new_password" name="new_password" required placeholder="नवीन पासवर्ड टाका">
                <div class="invalid-feedback">कृपया नवीन पासवर्ड टाका.</div>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="confirm_password">पासवर्ड पुन्हा टाका<span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="पासवर्ड पुन्हा टाका">
                <div class="invalid-feedback">कृपया दोन्ही पासवर्ड जुळले पाहिजेत.</div>
            </div>
        </div>

        <!-- Submit -->
        <div class="col-12 mt-3">
            <button class="btn btn-success" type="submit">पासवर्ड बदला</button>
            <a class="btn btn-danger" href="">रिसेट</a>
        </div>

    </div>
</form>


                                </div> <!-- End Card Body -->
                            </div> <!-- End Card -->
                        </div> <!-- End Column -->
                    </div> <!-- End Outer Row -->
                </div> <!-- End Page Inner -->
            </div> <!-- End Container -->

            <!-- Footer -->
            <?php include('include/footer.php'); ?>
        </div> <!-- End Main Panel -->
    </div> <!-- End Wrapper -->

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        .select2-container .select2-selection--single {
            height:34px !important;
            font-size: 1rem !important;
            font-weight: 400 !important;
            line-height: 1.5 ;
            color: #495057 !important;
            background-color: #fff !important;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            appearance: none;
        }
    </style>
    <!-- Page Specific Script -->
     <!-- this is for Arogyakendra -->
   <script>
document.getElementById("changePasswordForm").addEventListener("submit", function (event) {
    let newPass = document.getElementById("new_password").value;
    let confirmPass = document.getElementById("confirm_password").value;

    if (newPass !== confirmPass) {
        event.preventDefault();
        document.getElementById("confirm_password").setCustomValidity("Passwords do not match");
        document.getElementById("confirm_password").reportValidity();
    } else {
        document.getElementById("confirm_password").setCustomValidity("");
    }
});
</script>


    <script>
        $(document).ready(function() {
            // Initialize Select2 for Taluka dropdown
            $('#taluka').select2({
                placeholder: "तालुका निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#phc_name').select2({
                placeholder: "प्राथमिक आरोग्य केंद्र निवडा",
                allowClear: false, // Required field
                width: '100%'
            });
            $('#upakendra_name').select2({
                placeholder: " उपकेंद्र केंद्र निवडा",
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
    </script>

    <?php
    // SweetAlert display logic (Keep as is)
    echo $_SESSION['status'];
    if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
    ?>
        <script>
             if (typeof swal === 'function') {
                 swal({
                     title: "<?php echo htmlspecialchars($_SESSION['status'], ENT_QUOTES, 'UTF-8'); ?>",
                     icon: "<?php echo htmlspecialchars($_SESSION['status_code'], ENT_QUOTES, 'UTF-8'); ?>",
                     button: "ठीक आहे",
                 });
             } else {
                 alert("<?php echo htmlspecialchars($_SESSION['status'], ENT_QUOTES, 'UTF-8'); ?>");
             }
         </script>
    <?php
         unset($_SESSION['status']);
         unset($_SESSION['status_code']);
    }

    // Close DB connection
    if (isset($conn) && $conn instanceof mysqli) {
       $conn->close();
    }
    ?>
</body>
</html>