<?php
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
    <title>Nanded Club</title>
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
   <style>
       .for-inc{
           display: flex;
       }
      </style>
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
                  <a href="adminDashboard.php">
                    <i class="icon-home"></i>
                  </a>
                </li>
              
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Staff Attendance</a>
                </li>
              </ul>
              </div>
            <div class="row" >
              <div class="col-md-12">
                  
                  
                  
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Staff Attendance Report</div>
                      </div><br>   
                      <form class="forms-sample" action="staffAttendance.php" method="post">
    <div class="row m-3" style="align-items: center">
        <div class="form-group col-md-3">
            <label class="label" style="color: black;">Staff</label>
            <select name="staff" class="form-control">
                <option selected disabled value="">Select Staff</option>
                <?php 
                $queryStaff = mysqli_query($conn,"SELECT unique_id,name FROM staff_master ");
                while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                ?>
                    <option value='<?php echo $fetchStaff['unique_id']; ?>'><?php echo $fetchStaff['name']; ?></option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="form-group col-md-3">
            <?php 
            if(empty($_POST['date1']) && empty($_POST['date2'])){
                $_POST['date1'] = date('Y-m-d');
                $_POST['date2'] = date('Y-m-d');
                $_POST['show'] = "btn";
            }
            ?>
            <label class="label" style="color: black;">From Date</label>
            <input class="form-control" type="date" autocomplete="off" id="date1" name="date1" value="<?php echo $_POST['date1'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
        </div>
        <div class="form-group col-md-3">
            <label class="label" style="color: black;">To Date</label>
            <input class="form-control" type="date" autocomplete="off" id="date2" name="date2" value="<?php echo $_POST['date2'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
        </div>
        <div class="col-md-3 mt-4 d-flex justify-content-between">
            <!-- Search Button -->
            <button type="submit" name="show" class="btn btn-primary mr-2">Search</button>
            <!-- Export to Excel Button -->
            <button class="btn btn-success" aria-hidden="true" value="Export to Excel" onclick="exportToExcel('myTable', 'Attendence Report')">
                <i class="fas fa-file-excel"> Excel</i>
            </button>
        </div>
    </div>
</form>

                <div class="row">
                    <div class="col-md-10">
                        
                    </div>
                    
                </div>
                  
                  <div class="table-responsive">
                            <table class="table custom-table text-dark table-striped dt-responsive nowrap dataTable no-footer" id="myTable" style="margin-bottom: 30px;" border="1">
                              <thead>
                                  <?php
                                     $from = $_POST['date1'];
                                $to = $_POST['date2'];
                                    ?>
                                   <tr class="heading-h ">
                                  <th class="text-center" colspan="6">Attendence Report<?php echo $from.' to '.$to; ?></th>
                                  </tr>
                                <tr>
                                  <th>Sr. No</th>
                                  <th>Full Name</th>
                                  <th>Date</th>
                                  <th>In Time</th>
                                  <th>Out Time</th>
                                  <!--<th>Leave Reason</th>-->
                                  <th>Status</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                               
                                $sr = 1;

                                // Fetch attendance records for the user between the given date range
// echo   "SELECT staff_master.name,a.unique_id, a.date, a.intime, a.outtime FROM attendance a JOIN staff_master ON a.unique_id=staff_master.unique_id WHERE a.date BETWEEN '$from' AND '$to'";
                                    $attendanceQuery = mysqli_query(
                                  $conn,
                                  "SELECT staff_master.name,a.unique_id, a.date, a.intime, a.outtime FROM attendance a JOIN staff_master ON a.unique_id=staff_master.unique_id WHERE a.date BETWEEN '$from' AND '$to'"
                                );

                                // Store attendance data in an associative array indexed by date
                                $attendanceData = [];
                                while ($row = mysqli_fetch_assoc($attendanceQuery)) {
                                  $attendanceData[$row['date']][] = $row;
                                }


                                // Fetch leave records for the user between the given date range
                                // $leavesQuery = mysqli_query($dbconnect, "SELECT date, leave_reason, status FROM leaves WHERE date BETWEEN '$from' AND '$to' AND username = '$username' AND leave_reason != 'Tour Days' AND status != 'Rejected'");

                                // // Store leave data in an associative array indexed by date
                                // $leaveData = [];
                                // while ($row = mysqli_fetch_assoc($leavesQuery)) {
                                //   $leaveData[$row['date']] = $row;
                                // }

                                // Create a DatePeriod to iterate over all dates in the range
                                $startDate = new DateTime($from);
                                $endDate = (new DateTime($to))->modify('+1 day');
                                $interval = new DateInterval('P1D');
                                $datePeriod = new DatePeriod($startDate, $interval, $endDate);

                                // Iterate through each date and display the corresponding attendance and leave data
                                foreach ($datePeriod as $date) {
                                  $c = $date->format('Y-m-d');

                                  // Check if attendance data exists for the current date

                                  $intime = "";
                                  $outtime = "";
                                  foreach ($attendanceData[$c] as $att) {
                                    $intime .= $att['intime'] . "<hr> ";
                                    $outtime .= $att['outtime'] . "<hr> ";
                                  }

                                  // Check if leave data exists for the current date
                                  $leaveReason = isset($leaveData[$c]['leave_reason']) ? $leaveData[$c]['leave_reason'] : "";
                                  $status = isset($leaveData[$c]['status']) ? $leaveData[$c]['status'] : "";
                                ?>
                                  <tr>
                                    <td><?php echo $sr++; ?></td>
                                    <td><?php echo $att['name']; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($c)); ?></td>
                                    <td><?php if ($intime == NULL) {
                                          echo "-";
                                        } else {
                                          echo $intime;
                                        } ?></td>
                                    <td><?php if ($outtime == NULL) {
                                          echo "-";
                                        } else {
                                          echo $outtime;
                                        } ?></td>
                                   
                                    <td><?php if ($intime != NULL && $outtime == NULL) {
                                          echo "-";
                                        } elseif ($outtime != NULL) {
                                          echo "Present<br>";
                                        }
                                        if ($leaveReason != NULL) {
                                          echo "Leave";
                                        }
                                        if ($outtime == NULL && $leaveReason == NULL) {
                                          if ($intime == NULL) {
                                            echo "Absent";
                                          }
                                        } ?></td>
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
 
  <!--<script src="https://code.jquery.com/jquery-3.5.1.js"></script>-->
  <!--                          <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>-->
  <!--                          <script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap4.min.js"></script>-->
                            
  <!--                          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">-->
  <!--                          <link rel="stylesheet" href="https://cdn.datatables.net/1.13.3/css/dataTables.bootstrap4.min.css">-->
<script>
    function exportToExcel(tableID, filename = '') {
        var downloadurl;
        var dataFileType = 'application/vnd.ms-excel';
        var tableSelect = document.getElementById(tableID);
        var tableHTMLData = tableSelect.outerHTML.replace(/ /g, '%20');  // Encodes the HTML content for Excel

        // Specify the filename (if provided)
        filename = filename ? filename + '.xls' : 'export_excel_data.xls';

        // Create a download link element
        downloadurl = document.createElement("a");
        document.body.appendChild(downloadurl);

        // Check if the browser supports msSaveOrOpenBlob (IE/Edge)
        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['\ufeff', tableHTMLData], {  // UTF-8 BOM for Excel compatibility
                type: dataFileType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // For other browsers, use a data URL
            downloadurl.href = 'data:' + dataFileType + ', ' + tableHTMLData;
            downloadurl.download = filename;

            // Trigger the download by simulating a click
            downloadurl.click();
        }

        // Remove the download link from the DOM
        document.body.removeChild(downloadurl);
    }
</script>

     

  </body>
</html>
