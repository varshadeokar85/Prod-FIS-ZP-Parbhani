<?php
session_start();
include('include/conn.php');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?php include("include/title.php"); ?>

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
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
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <style>
        .card a {
            text-decoration: none;
            color: white;
        }

        .card-body {
            padding: 12px;
        }

        .card-top {
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 8px;
            margin-bottom: 8px;
            color: white;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }

        .card-bottom>div {
            width: 50%;
        }

        .card-category {
            margin: 0;
            font-size: 16px;
            text-align: end;
            white-space: nowrap;
        }

        .card-title {
            margin: 0;
            font-size: 18px;
            white-space: nowrap;
        }

        .card-primary1 {
            background-color: #426cf5;
            color: white;
        }

        #reportDept {
            width: 100%;
            height: 100vh;
            border: none;
            overflow: hidden;
        }

        @media (max-width: 1250px) {
            .card-category {
                text-align: center;
            }

            .newone {
                padding-right: 16px !important;
                margin-left: 0;
            }

            .card-category,
            .card-title {
                font-size: 14px;
            }
        }

        @media (min-width: 576px) {
            .page-inner {
                padding: 0 10px;
            }
        }

        .alert-secondary {
            display: none !important;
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
                        <!-- Global Taluka Filter -->
                        <div class="col-6 mb-3">
                            <label for="globalTalukaSelect"><strong>तालुका निवडा:</strong></label>
                            <select class="form-select" id="globalTalukaSelect" name="globalTalukaSelect">
                                <option value="">सर्व</option>
                                <?php
                                include('include/conn.php');
                                $query = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL";
                                $result = $conn->query($query);
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['taluka']) . '">' . htmlspecialchars($row['taluka']) . '</option>';
                                }
                                $conn->close();
                                ?>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            </div>


                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – औषध वाटप कक्ष  होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="aushadh_graph.php"
                                    data-src="aushadh_graph.php"></iframe>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – प्रसूती कक्ष होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="iframeRoomsGraph" src="rooms_graph.php"
                                    data-src="rooms_graph.php"></iframe>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – सवसाधारण मािहती होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="iframeGeneralGraph" src="general_information_graph.php"
                                    data-src="general_information_graph.php"></iframe>
                            </div>
                        </div>


                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="iframeArogyaGraph" src="monthly_heath_graph.php"
                                    data-src="monthly_heath_graph.php"></iframe>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य केंद्र भेटी – इतर होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" data-src="other_graph.php" src="other_graph.php"></iframe>
                            </div>
                        </div>



                        <!-- //Subcenter Graphs -->

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="parisar_graph.php"
                                    data-src="parisar_graph.php"></iframe>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="upseva_graph.php"
                                    data-src="upseva_graph.php"></iframe>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">अंतर्गत व बाह्य स्वच्छता – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="bahsaw_graph.php"
                                    data-src="bahsaw_graph.php"></iframe>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">व्यवस्थापन – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="vyavsta_graph.php"
                                    data-src="vyavsta_graph.php"></iframe>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">रुग्ण तपासणी कक्ष – उपलब्ध आहे का?</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="rugna_graph.php"
                                    data-src="rugna_graph.php"></iframe>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">मनुष्यबळ उपलब्धता – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="manforce_graph.php"
                                    data-src="manforce_graph.php"></iframe>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">औषधी व्यवस्थापन – होय/नाही</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="upaushadh_graph.php"
                                    data-src="upaushadh_graph.php"></iframe>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="sathrog_graph.php"
                                    data-src="sathrog_graph.php"></iframe>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 newone">
                            <div class="card card-stats card-round">
                                <h5 class="text-center mt-3">आरोग्य उपकेंद्र रेकॉर्ड/रजिस्टर – उपलब्ध आहे का?</h5>
                                <hr style="margin: 0px">
                                <iframe style="width: 100%; height: 550px; border: none; overflow: hidden;"
                                    class="graphFrame" id="graphFrameExp" src="uprecord_graph.php"
                                    data-src="uprecord_graph.php"></iframe>
                            </div>
                        </div>




                    </div>
                    <!--End Row-->
                </div>
                <!--End Page Inner-->
            </div>
            <!--End Container-->

            <!--Footer-->


            <?php include('include/footer.php'); ?>
        </div>

        <!--End Footer-->



        <script>
            document.getElementById('globalTalukaSelect').addEventListener('change', function () {
                const selectedTaluka = this.value;
                const iframes = document.querySelectorAll('iframe[data-src]');

                iframes.forEach((iframe) => {
                    const baseSrc = iframe.getAttribute('data-src');
                    const newSrc = selectedTaluka ? `${baseSrc}?taluka=${encodeURIComponent(selectedTaluka)}` : baseSrc;
                    iframe.src = newSrc;
                });
            });

        </script>


        <!--   Core JS Files   -->
        <?php include('include/scripts.php'); ?>
        <!--  End Core JS Files   -->

        <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">

        <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
        <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>





</body>

</html>