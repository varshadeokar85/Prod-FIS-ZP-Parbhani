<!DOCTYPE html>
<?php
session_start();

include("include/sweetAlert.php");
?>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script> -->
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php include('include/links.php'); ?>

    <!-- CSS Files -->
    <style>
        
        .alert-secondary{
            display: none !important;
        }
        /* Center the submit button */
        .card-action {
            text-align: center;
        }

        /* Optional: Minimal styling for radio button labels */
        .form-check-label {
            margin-right: 15px;
        }

        /* Mobile-friendly adjustments */
        @media (max-width: 767px) {
            .col-md-4,
            .col-md-6 {
                margin-bottom: 15px; /* Add spacing between form elements on smaller screens */
            }
            .form-check-inline {
                display: block; /* Stack radio buttons on smaller screens */
                margin-bottom: 5px;
            }
        }

        /* Style for required labels */
        .required-label::after {
            content: " *"; /* Add an asterisk */
            color: red; /* Make the asterisk red */
        }
    </style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</script>

</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <!--     Header-->
            <?php include('include/header.php'); ?>
            <?php include('include/conn.php'); ?>
            <!--    End Header-->
            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>

                                    <div class="heading-dot">पशुवैधयकीय भेटीची नोंद करा </div>
                                                                        </center>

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
                                    <form action="animalhusbandryformDB.php" method="POST" enctype="multipart/form-data" id="tourForm">
    <div class="row">
        <!-- Taluka -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="taluka">तालुका:<span class="text-danger">*</span></label>
                <select id="taluka" name="taluka" class="form-select select2-taluka" required>
                    <option value="">निवडा</option>
                    <?php
                    include("include/conn.php");
                    $result = $conn->query("SELECT DISTINCT taluka FROM VeterinaryDispensary ORDER BY taluka ASC");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='".$row['taluka']."'>".$row['taluka']."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <!-- Village -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="village">गाव:<span class="text-danger">*</span></label>
                <select id="village" name="village" class="form-select select2-village" required>
                    <option value="">प्रथम तालुका निवडा</option>
                </select>
            </div>
        </div>

        <!-- Veterinary Clinic -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="phc_name">पशु चिकित्सालय<span class="text-danger">*</span></label>
                <select class="form-select select2" id="phc_name" name="phc_name" required>
                    <option value="">पशु चिकित्सालय निवडा</option>
                </select>
            </div>
        </div>

        <!-- Date -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="bheticha_dinank" class="required-label">भेटीचा दिनांक</label>
                <input type="date" class="form-control" id="bheticha_dinank" 
                       name="bheticha_dinank" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
        </div>

    

    </div>

    <div class="card-action text-start" style="margin-top: 20px;">
        <button type="submit" name="submit" class="btn text-white" style="background-color: #008000;">सबमिट</button>
        <button type="reset" class="btn btn-danger">रिसेट</button>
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
<script>
    // Taluka बदलल्यावर गाव लोड करणे
    $("#taluka").on("change", function(){
      var taluka = $(this).val();
      $.ajax({
        url: "fetch_villagesCopyAnimal.php",
        type: "POST",
        data: { taluka: taluka },
        success: function(data){
          $("#village").html(data);
          $("#phc_name").html('<option value="">पशु चिकित्सालय निवडा</option>'); // Reset dispensary
        }
      });
    });

    // Village बदलल्यावर Dispensary लोड करणे
    $("#village").on("change", function(){
      var taluka = $("#taluka").val();
      var village = $(this).val();
      $.ajax({
        url: "fetch_villages1.php",
        type: "POST",
        data: { taluka: taluka, village: village },
        success: function(data){
          $("#phc_name").html(data);
        }
      });
    });
  </script>


</body>

</html>