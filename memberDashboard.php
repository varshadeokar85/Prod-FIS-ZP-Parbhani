
<?php

include("include/sweetAlert.php");
// Start the session at the beginning of the page
session_start();

// Check if the user is logged in (i.e., 'username' session variable is set)
if (!isset($_SESSION['unique_id']) || empty($_SESSION['unique_id'])) {
    // If not logged in, redirect to login page
    header('Location: login.php'); // Replace 'login.php' with your actual login page
    exit(); // Ensure no further code is executed
} else {
    // If logged in, you can proceed with the content
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Dashboard</title>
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
            <!-- Card -->
<!--            <h3 class="fw-bold mb-3">Dashboard</h3>-->
        <div class="row row-card-no-pd mt--2" style="padding:0px">
              <div class="col-12 col-sm-12 col-md-12 col-xl-12">
                <div class="card" style="padding:0px">
                  <div class="card-body" style="padding:0px">
                    <div class="d-flex justify-content-between">
                        <?php
                        // Ensure the session is started
                        session_start();

                        // Display unique_id if set
                        if (isset($_SESSION['unique_id'])) {
//                            echo $_SESSION['unique_id'];

                            // Run the query
                            $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `unique_id` = '{$_SESSION['unique_id']}'");

                            // Check if query is successful
                            if ($query && mysqli_num_rows($query) > 0) {
                                $result = mysqli_fetch_assoc($query); // Fetch the first row
                                $name = $result['name']; // Get the 'name' field
                            } else {
                                $name = "Guest"; // Fallback if no matching user is found
                            }
                        } else {
                            $name = "Guest"; // Fallback if session is not set
                        }
                        ?>

                            <h6 style="font-size:0.7rem">
                                <img src="https://png.pngtree.com/png-vector/20240204/ourmid/pngtree-argentina-famous-sport-png-image_11607108.png" style="width:80px">
                                <b>Welcome, <?php echo htmlspecialchars($name); ?></b>
                            </h6>

                    </div>
                    
                  </div>
                </div>
              </div>
            
            </div>
       
            <div class="row">
        
                 <div class="col-sm-6 col-6 col-md-3">
                     <a href="getSportPass.php">
                <div class="card card-stats card-primary card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
<i class="fas fa-futbol"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">

                          <p class="card-category">Get Sport Pass</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                     </a>
              </div>
              <div class="col-sm-6 col-6 col-md-3">
                  <a href="myQr.php">
                <div class="card card-stats card-info card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                            <i class="fas fa-qrcode"></i>

                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                            
                          <p class="card-category">Sport Qr Code</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                  </a>
              </div>
             
              <div class="col-sm-6 col-6 col-md-3">
                                    <a href="addGuest.php">

                <div class="card card-stats card-secondary card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-3">
                        <div class="icon-big text-center">
                            <i class="fas fa-user-plus"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">

                          <p class="card-category">Add Guest</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                  </a>
              </div>
                 <div class="col-sm-6 col-6 col-md-3">
                <a href="bookFacility.php">

                <div class="card card-stats card-success card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-3">
                        <div class="icon-big text-center">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">
                            <?php
                            $from = date('Y-m-01 00:00:00');
                            $to = date('Y-m-31 23:59:59');
                            
                            $queryExpense = mysqli_query($conn,"SELECT SUM(amount) as 'expense' FROM expenses WHERE dateTime BETWEEN '$from' AND '$to'");
                            $fetchExpense = mysqli_fetch_assoc($queryExpense);
                            ?>
                          <p class="card-category">Book Facility </p>
<!--                          <h4 class="card-title"><?php if(empty($fetchExpense['expense']) || $fetchExpense['expense']=='0'){ echo '0'; }else{ echo $fetchExpense['expense']; } ?> ₹</h4>-->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                     </a>
              </div>
                
                
                
                
            </div>
            <!-- Card With Icon States Color -->
             <!-- Row Card No Padding -->
    <div class="row row-card-no-pd mt--2">
        <h3 style="text-align:center">Latest News</h3>
        <?php
                $newse_query = mysqli_query($conn, "SELECT * FROM `news_update` WHERE `unique_id` = '{$_SESSION['unique_id']}'");



// Query to fetch news within the date range
$newse_query = "SELECT * FROM `news_update` WHERE NOW() BETWEEN `start_date` AND `end_date` ORDER BY `start_date` DESC";
$result = mysqli_query($conn, $newse_query);

// Check if any rows were returned
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {?>
             <div class="col-12 col-sm-6 col-md-6 col-xl-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b><?php echo $row['title'] ?></b></h5>
                        <p class="text-muted"><?php echo $row['description'] ?></p>
                      </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"><?php echo $row['end_date'] ?></p>
                    </div>
                  </div>
                </div>
              </div>
        
                                                
 <?php      
    }
} else {
    // No news found
    echo "<p>No news available at the moment.</p>";
}
?>

  
        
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
    <!--  End Core JS Files   -->
    
           <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });

        // Add Row
        $("#add-row").DataTable({
          pageLength: 5,
        });

        var action =
          '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

        $("#addRowButton").click(function () {
          $("#add-row")
            .dataTable()
            .fnAddData([
              $("#addName").val(),
              $("#addPosition").val(),
              $("#addOffice").val(),
              action,
            ]);
          $("#addRowModal").modal("hide");
        });
      });
    </script>
 
  
  </body>
</html>
