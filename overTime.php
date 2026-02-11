<!DOCTYPE html>
<?php
session_start();
include('include/sweatAlert.php');
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Over Time request</title>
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
    
       <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!--     Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
              <ul class="breadcrumbs" style="margin-left :0px;padding-left :8px">
                <li class="nav-home">
                  <a href="staffDashboard.php">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Over Time</a>
                </li>
<!--
                 <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="qrCodeScanner.php?check_sports=">
                             <div class="avatar-sm">
                              <img
                                src="img/scan_icon.png" class="avatar-img " style="margin-left:65px;"/>
                            </div>
                            
                          </a>
                  </li>
                  <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="qrCodeScanner.php?check_sports=">
                             <div class="avatar-sm">
                              <img
                                src="assets/img/profile.jpg" class="avatar-img " style="margin-left:75px;"/>
                            </div>
                            
                          </a>
                  </li>
-->
<!--
                  <li class="nav-item">
                    <img
                        src="assets/img/profile.jpg"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                  </li>
-->
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Over Time Request</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM over_time WHERE id='{$_REQUEST['id']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                    ?>
                  <div class="card-body">
                      <form action="overTime_db.php" method="POST">
                    <div class="row" style="align-items: center">
                    
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="date">Date</label>
                          <input type="date" class="form-control" id="date" name="date" value="<?php echo $fetrchDetail['date']; ?>" required onchange="fetch_task()">
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="date">From</label>
                          <input type="time" class="form-control" id="date" name="from_time" value="<?php echo $fetrchDetail['from_time']; ?>" required>
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="date">To</label>
                          <input type="time" class="form-control" id="date" name="to_time" value="<?php echo $fetrchDetail['to_time']; ?>" required>
                        </div>
                        </div>
                      <div class="col-md-3 mb-3">
                           <div class="form-group">
        <label for="tasks_id">Tasks</label>
        <select class="js-example-basic-multiple" name="tasks[]" multiple="multiple" style="width: 100%;" id="tasks_id">
<!--
            <option value="AL">Alabama</option>
            <option value="WY">Wyoming</option>
-->
        </select>
    </div>
    </div>
<br>
                       
                        <div class="col-md-5 col-lg-5"></div>
                        <div class="col-md-3 col-lg-3" style="align-items: center;text-align :center">
                            <?php 
                            if(isset($_REQUEST['edit'])){
                                 date_default_timezone_set("Asia/kolkata");
                                ?>
                            <input type="hidden" name="dateTime" value="<?php echo date('Y-m-d H:i:s'); ?>">
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['id']; ?>">Update</button>
                            
                            <a href="shiftAllocation.php"><button class="btn btn-danger" name="submit" type="button">Cancel</button></a>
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
                    <div class="card-title">Over Time Table</div>
                             
                  
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Employee Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Tasks</th>
                              <th style="width: 115.25px;">Action</th>
                            
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Employee Name</th>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Tasks</th>
                            <th>Action</th>
                           
                          </tr>
                        </tfoot>
-->
                     <tbody>
                    <?php 
                          $sr=1;
                         $queryData = mysqli_query($conn,"SELECT * from over_time WHERE unique_id='{$_SESSION['unique_id']}'")or die('Query Failed');
                         while($fetchData = mysqli_fetch_assoc($queryData)){
                             ?>
                         <tr>
                         <td class="text-center"><?php echo $sr++; ?></td>
                         <td class="text-start"><?php echo $fetchData['employee']; ?></td>
                         <td class="text-end"><?php
                             $date=date_create($fetchData['date']);
                            echo date_format($date,"d-m-Y");
                              ?></td>
                         <td class="text-start">
                             <?php 
                             $time1=date_create($fetchData['from_time']);
                             $time2=date_create($fetchData['to_time']);
                             
                            $fromTime =  date_format($time1,"g:i: A");
                            $toTime =  date_format($time2,"g:i: A");
                             echo $fromTime."  -  ".$toTime;
                             ?>
                             </td>
                         <td class="text-start"><?php echo $fetchData['task'] ?></td>
                             <td>
                                 <?php  
                                 if($fetchData['status']=="Pending"){
                                 ?>
                                 <a href="overTime.php?edit=&id=<?php echo $fetchData['id']; ?>">
                             <button class="btn btn-success" name="submit"><i class="fas fa-edit"></i></button>
                                     </a>
                                 
                                 <a onclick="deleteFun('overTime_db.php?delete=&id=<?php echo $fetchData['id']; ?>')" >
                             <button class="btn btn-danger" name="submit"><i class="fas fa-trash-alt"></i></button>
                                     </a> <?php } elseif ($fetchData['status'] === 'Approved') {
            // Show Approved text for approved status
            echo '<span class="badge badge-success">Approved</span>';
          } elseif ($fetchData['status'] === 'Reject') {
            // Show Canceled text for rejected status
            echo '<span class="badge badge-danger">Canceled</span>';
          } else {
            // Handle unexpected status
            echo '<span class="badge badge-warning">Unknown</span>';
          } ?>
                             </td>
                         </tr>
                         <?php
                         }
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
     
     <script>
    // Set the minimum date to today
    document.addEventListener("DOMContentLoaded", function () {
        var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
        document.getElementById("date").setAttribute("min", today);
    });
</script> 
      <script>
      function removeRow(remove) {
//          alert("ok");
    // Get the div element by its ID
    var divToRemove = document.getElementById(remove);
        divToRemove.remove();
   
}

      </script>
   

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
      
<!--  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script> 
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2({
            placeholder: "Select options",
            allowClear: true
        });
    });
    </script>
      <script>
      function fetch_task() {
                var date = document.getElementById("date").value;

                $.ajax('fetchTaskAjax.php', {
                    type: 'POST', // http method
                    data: {
                        date:date 
                    }, // data to submit
                    success: function(data) {
                        document.getElementById('tasks_id').innerHTML = data;

                    }
                });

            }
      </script>
  </body>
</html>
