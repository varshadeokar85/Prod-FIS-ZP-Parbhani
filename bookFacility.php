<?php
// Start the session at the beginning of the page
session_start();

// Check if the user is logged in (i.e., 'username' session variable is set)
if (!isset($_SESSION['unique_id']) || empty($_SESSION['unique_id'])) {
    // If not logged in, redirect to login page
    header('Location: login.php'); // Replace 'login.php' with your actual login page
    exit(); // Ensure no further code is executed
}  else {
include('include/conn.php');
}
$fetch = mysqli_query($conn,"select mobile_no,name from users where unique_id='{$_SESSION['unique_id']}'");
    
$row = mysqli_fetch_assoc($fetch);
 $mobile_no = $row['mobile_no'];
 $full_name = $row['name'];
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Book Facillty</title>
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
            <div class="page-header">
              <ul class="breadcrumbs"style="margin-left :0px;padding-left :8px">
                <li class="nav-home">
                  <a href="memberDashboard.php">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Facility Booking</a>
                </li>
              </ul>
            </div>
            <div class="row" >
                
                
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Facility Booking</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM facility_booking WHERE user_id='{$_REQUEST['edit']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                     $weekly_off = $fetrchDetail['weekly_off'];
                    ?>
                  <div class="card-body">
                      <form action="bookFacility_db.php" method="POST" enctype="multipart/form-data">
                    <div class="row" style="align-items: center">
                          
                        <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                              <label for="Facility">Facility</label>
                          <select class="form-select" id="facility" name="facility" onchange="getamount();" required>
                            <option selected disabled value="">facility</option>
                              <?php
                                  $queryStaff = mysqli_query($conn, "SELECT facility FROM `facility`");
                                while ($fetchStaff = mysqli_fetch_assoc($queryStaff)) {
                                    ?>
                                    <option <?php if($fetrchDetail['facility']==$fetchStaff['facility']){ echo "selected"; } ?> value="<?php echo $fetchStaff['facility']; ?>"><?php echo $fetchStaff['facility']; ?></option>
                                    <?php
                                }

                                                          ?>

                                                    </select>

                                                    </div> 
                                                    </div>
                        
                            <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <label for="From Date">Amount</label>
                            <input type="text" class="form-control"  id="amount" name="amount" value="<?php echo $fetrchDetail['amount'] ?>" readonly  required>
                        </div>
                    </div>

    <div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="From Date">From Date</label>
        <input type="date" class="form-control" id="from_date" name="from_date"
            value="<?php echo isset($fetrchDetail['from_date']) ? $fetrchDetail['from_date'] : ''; ?>" required>
    </div>
</div>
                        
    
        <input type="hidden" class="form-control" id="full_name" name="full_name" value="<?php echo $full_name; ?>">
   
                        

        <input type="hidden" class="form-control" id="mobile_no" name="mobile_no" value="<?php echo $mobile_no; ?>">
 
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="To Date">To Date</label>
        <input type="date" class="form-control" id="to_date" name="to_date"
            value="<?php echo isset($fetrchDetail['to_date']) ? $fetrchDetail['to_date'] : ''; ?>" required>
    </div>
</div>

<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="Date Difference">Date Difference (Days)</label>
        <input type="text" class="form-control" id="date_difference" name="total_days" value="<?php echo $fetrchDetail['total_days'] ?>" readonly>
    </div>
</div>
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="Total Amount">Total Amount</label>
<input type="text" class="form-control" id="total_Amount" value="<?php echo $fetrchDetail['total_amount'] ?>" name="total_amount" readonly>

    </div>
</div>

                        <div class="col-md-6 col-lg-6">
                            <div class="form-group">
                                <label for="Purpose">Purpose</label>
                                <input type="text" class="form-control" id="purpose" name="purpose" 
                                       value="<?php echo isset($fetrchDetail['purpose']) ? $fetrchDetail['purpose'] : ''; ?>" required>
                            </div>
                        </div>

                       
                        <div class="col-md-12 col-lg-12" style="align-items: center;text-align :center">
                            <?php 
                            if(isset($_REQUEST['edit'])){ ?>
                  
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['user_id']; ?>">Update</button>
                                <?php
                            }else{
                            ?>
                    <button class="btn btn-success" name="submit" type="submit">Submit</button>
                            <?php
                            }
                            ?>
                         </div>
                         </div>
                          </form>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Facility Booking</div>
                            </div>   
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
<!--                            <th>Full_name</th>-->
                            <th>Facility</th>
                            <th>From Date</th>
                            <th>To Date</th>
                              <th>Total Amount</th>  
                              <th>Status</th>
                            <th>Purpose</th>
                            
                             <th style="width: 115.25px;">Action</th>
                            
                          </tr>
                                     
                        </thead>

<!--                        <tfoot>-->
                        
<!--
                            <tr>
                            <th>Sr. No.</th>
                            <th>Facility</th>
                            <th>From Date</th>
                            <th>To Date</th>
                              <th>Total Amount</th>  
                              <th>Status</th>
                            <th>Purpose</th>
                            
                             <th style="width: 115.25px;">Action</th>
                            
                          </tr>
-->
                           
<!--                        </tfoot>-->
                     <tbody>
                                                         <?php 
                          $sr=1;
                         $queryData = mysqli_query($conn,"SELECT * from facility_booking WHERE user_id='{$_SESSION['unique_id']}'");
                         while($fetchData = mysqli_fetch_assoc($queryData)){
                             ?>
                         <tr>
                         <td><?php echo $sr++; ?></td>
                         <td><?php echo $fetchData['facility']; ?></td>
                         <td><?php echo $fetchData['from_date']; ?></td>
                         <td><?php echo $fetchData['to_date']; ?></td>
                         <td><?php echo $fetchData['total_amount']; ?></td>
                         <td><?php echo $fetchData['status']; ?></td>     
                         <td><?php echo $fetchData['purpose']; ?></td>
                         <?php if($fetchData['status']=="Approved" || $fetchData['status']=="Rejected" ) { 
                                 echo   "<td>-</td>";

                       } else { ?> 
                             <td>
                                 <a href="bookFacility.php?edit=<?php echo $fetchData['user_id']; ?>" class="btn btn-success"> <i class="fas fa-edit"></i> 
                            </a>
                                 
                                <a href='javascript:deleteFun("bookFacility_db.php?delete=<?php echo $fetchData['id']; ?>")' class="btn btn-danger"><i class="fas fa-trash-alt"></i></a>
                                 
                             </td> </tr> 
                         <?php
                         } }
                         ?>
                           
                    </tbody>
                        </table>
                        
                     </div>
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
 
<script>
  function getamount(){
        var facility = document.getElementById('facility').value ;

       document.getElementById('amount').value = "Fetching Please Wait...";
      
        $.ajax('get_facilityamount.php', {
            type: 'POST',  
            data: { facility : facility },  
            success: function (data) {
           
                document.getElementById('amount').value = data;
                calculateDateDifference();
            }
        });
     
    }




  </script>
          <script>
   
       // Your JavaScript code here
       function calculateDateDifference() {
           
           const fromDate = document.getElementById('from_date').value;
           const toDate = document.getElementById('to_date').value;
           const amount = parseFloat(document.getElementById('amount').value);

           if (fromDate && toDate && !isNaN(amount)) {
               const date1 = new Date(fromDate);
               const date2 = new Date(toDate);

               const diffInMs = date2 - date1;
               const diffInDays = Math.floor(diffInMs / (1000 * 60 * 60 * 24)) + 1;

               document.getElementById('date_difference').value = diffInDays >= 0 ? diffInDays : "Invalid Range";
               const totalAmount = diffInDays * amount;
               document.getElementById('total_Amount').value = totalAmount;
           }
       }

       document.getElementById('from_date').addEventListener('change', calculateDateDifference);
       document.getElementById('to_date').addEventListener('change', calculateDateDifference);
       document.getElementById('amount').addEventListener('input', calculateDateDifference);
  document.getElementById('facility').addEventListener('change', calculateDateDifference);
 
</script>

      
    
  </body>
</html>
