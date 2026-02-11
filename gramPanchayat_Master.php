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
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <?php include('include/links.php'); ?>

    <style>
        .alert-secondary { display: none !important; }
        .card-action { text-align: center; }
        .form-check-label { margin-right: 15px; }
        @media (max-width: 767px) {
            .col-md-4, .col-md-6 { margin-bottom: 15px; }
            .form-check-inline { display: block; margin-bottom: 5px; }
        }
        .required-label::after {
            content: " *";
            color: red;
        }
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
</head>

<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); ?>
        <div class="main-panel">
            <?php include('include/header.php'); ?>
            <!-- <?php include('include/conn.php'); ?> -->

            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <center>
                                        <div class="heading-dot">ग्रामपंचायत भेटीची नोंद करा</div>
                                    </center>
                                </div>
                                <div class="card-body">
                                    <form action="grampanchayat_masterDB.php" method="POST" enctype="multipart/form-data" id="tourForm">
                                        <div class="row">

                                            <!-- Block (Taluka) -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="taluka">तालुका:<span class="text-danger">*</span></label>
                                                    <select id="taluka" name="taluka" class="form-select select2-taluka" required>
                                                        <option value="">निवडा</option>
                                                        <?php
                                                        $result = $conn->query("SELECT DISTINCT Block FROM grampanchayatData ORDER BY Block ASC");
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo "<option value='".$row['Block']."'>".$row['Block']."</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Gram Panchayat -->
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="village">ग्रामपंचायत:<span class="text-danger">*</span></label>
                                                    <select id="village" name="village" class="form-select select2-village" required>
                                                        <option value="">प्रथम तालुका निवडा</option>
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

            <?php include('include/footer.php'); ?>
        </div>
    </div>

    <?php include('include/scripts.php'); ?>

    <script>
        // Block बदलल्यावर GP_Name लोड करणे
        $("#taluka").on("change", function(){
            var taluka = $(this).val();
            $.ajax({
                url: "fetch_villagesCopy.php",
                type: "POST",
                data: { taluka: taluka },
                success: function(data){
                    $("#village").html(data);
                }
            });
        });
    </script>
</body>
</html>
