<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Scanner</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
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

    <!-- CSS Files -->
       <?php include('include/links.php'); ?>
    <!-- CSS Files -->
   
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
<!--
            <div class="page-header">
              <h3 class="fw-bold mb-3">Forms</h3>
              <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                  <a href="#">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Scan Qr Code</a>
                </li>
              </ul>
            </div> 
-->
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Scan Qr Code</div>
                  </div>
                   
                  <div class="card-body">
                       <div class="row">
                                        <div class="col-md-12">
                                            <div style="width: 100%;" id="reader"></div>
                                            <input type="hidden" id="punch" value="<?php echo $_GET['punch'] ?>">
                                            <input type="hidden" id="updatedToSenior" value="<?php echo $_GET['updatedToSenior'] ?>">
                                        </div>
                                    </div>
                                    <h4 class="card-title heading mt-3 text-center">Scan the QR Code</h4>
                      <?php if($_SESSION['role'] == "Admin") { ?>
                                    <center> <a class="btn btn-success" name="submit" href='adminDashboard.php'>Back to Home</a></center>
                      <?php }else{ ?>
                      <center> <a class="btn btn-success" name="submit" href='staffDashboard.php'>Back to Home</a></center>
                      <?php } ?>
                    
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
  
  

      <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
       
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="assets/js/htmlQrScanner.js?v=4"></script>
    <!--  End Core JS Files   -->
    
           
  
  </body>
</html>
