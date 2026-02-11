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
             <h3 class="fw-bold mb-3"></h3>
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
                  <a href="#">Aprrove/Reject Guests</a>
                </li>
              </ul>
              </div>
            <div class="row" >
              <div class="col-md-12">
                  
                  
                  
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Approve/Reject Guest Request</div>
                      </div><br>   
                        <form class="forms-sample" action="myAttendence.php" method="post">
                  <div class="row m-3" style="align-items: center">
                    <div class="form-group col-md-3">
                        <?php 
                        if(empty($_POST['date1']) && empty($_POST['date2'])){
                            $_POST['date1'] = date('Y-m-d');
                            $_POST['date2'] = date('Y-m-d');
                            $_POST['show'] = "btn";
                        }
                        ?>
                      <label class="label" style="color: black;">From Date</label>
                      <input class="form-control form-control-sm" type="date" autocomplete="off" id="date1" name="date1" value="<?php echo $_POST['date1'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="label" style="color: black;">To Date</label>
                      <input class="form-control form-control-sm" type="date" autocomplete="off" id="date2" name="date2" value="<?php echo $_POST['date2'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
                    </div>
                    <div class="col-md-2 mar">
                      <label class="label" style="color: black;">&nbsp;</label>
                      <button type="submit" name="show" class="btn btn-primary mr-2">Search</button>
                    </div>
                  </div>
                </form>
                <div class="row">
                    <div class="col-md-10">
                        
                    </div>
                    <div class="col-md-2">
                       <button class="btn btn-success" aria-hidden="true"
                value="Export to Excel" onclick="exportToExcel('myTable', 'Attendence Report')" style="">Export to excel</button>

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
                                  <th>Date</th>
                                  <th>In Time</th>
                                  <th>Out Time</th>
                                  <th>Leave Reason</th>
                                  <th>Status</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                               
                                $sr = 1;

                                // Fetch attendance records for the user between the given date range
// echo "SELECT unique_id, date, intime, outtime FROM attendance WHERE date BETWEEN '$from' AND '$to' AND unique_id = '{$_SESSION['unique_id']}'";
                                $attendanceQuery = mysqli_query(
                                  $conn,
                                  "SELECT unique_id, date, intime, outtime FROM attendance WHERE date BETWEEN '$from' AND '$to'"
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
                                    <td><?php if ($leaveReason == NULL) {
                                          echo "-";
                                        } else {
                                          echo $leaveReason . " - " . $status;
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
          </div>
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>
 <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    const durationRadios = document.querySelectorAll('.duration-radio');
    const addTaskButton = document.getElementById('addTask');
    const totalAmountDisplay = document.getElementById('totalAmount');
    const totalAmountSection = document.querySelector('.total-amount-section');
    let taskCount = 1;

    // Function to calculate total amount
    function calculateTotalAmount() {
        let total = 0;
        document.querySelectorAll('.price-input').forEach(input => {
            const price = parseFloat(input.value || 0);
            total += price;
        });
        totalAmountDisplay.textContent = total.toFixed(2);
        totalAmountSection.style.display = total > 0 ? 'block' : 'none'; // Show or hide total section
    }

    // Fetch price via AJAX and update input field
    function fetchSportPrice(sport, duration, priceInput) {
        if (sport && duration) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'fetch_sports.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.status === 200) {
                    let pri=priceInput.value = xhr.responseText || '0'; // Update price field
                    calculateTotalAmount(); // Recalculate total
                } else {
                    console.error('Failed to fetch price');
                }
            };
            xhr.send(`sport=${sport}&duration=${duration}`);
        } else {
           console.log( priceInput.value = ''); // Clear price if inputs are invalid
        }
    }

    // Update price when sport or duration changes
    function updatePrice(select) {
        const sport = select.value;
        const duration = document.querySelector('input[name="duration"]:checked')?.value;
        const priceInput = select.closest('.row').querySelector('.price-input');
        fetchSportPrice(sport, duration, priceInput);
    }

    // Add event listeners to all sport dropdowns
    function addDropdownListener(select) {
        select.addEventListener('change', () => updatePrice(select));
    }

    // Update all dropdown prices when duration changes
    durationRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.employee-select').forEach(select => {
                updatePrice(select);
            });
        });
    });

    // Create and append a new sport dropdown row
    function createDropdownRow() {
        const row = document.createElement('div');
        row.classList.add('row', 'mt-2');

        const dropdownCol = document.createElement('div');
        dropdownCol.classList.add('col-md-7', 'col-lg-7', 'col-12');
        dropdownCol.innerHTML = `
            <div class="form-group">
                <label>Sport ${taskCount + 1}</label>
                <select class="form-select employee-select" name="sport[]" required>
                    <option selected disabled value="">Select Sport</option>
                    <?php 
                        $querySports = mysqli_query($conn, "SELECT * FROM `guest_fee`");
                        while ($fetchSport = mysqli_fetch_assoc($querySports)) {
                    ?>
                    <option value="<?php echo $fetchSport['department']; ?>">
                        <?php echo $fetchSport['department']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
        `;

   const priceCol = document.createElement('div');
priceCol.classList.add('col-md-3', 'col-lg-3', 'col-12');
priceCol.innerHTML = `
    <div class="form-group for-inc d-flex align-items-center">
        <input type="text" class="form-control price-input mt-2 me-2" name="sport_fees[]" placeholder="Sport Fee" readonly>
        <button class="btn btn-danger remove-task" type="button">
            <i class="fas fa-minus"></i>
        </button>
    </div>
`;
priceCol.querySelector('.remove-task').addEventListener('click', () => {
    row.remove();
    calculateTotalAmount(); // Recalculate total after removal
});


        row.appendChild(dropdownCol);
        row.appendChild(priceCol);

        document.getElementById('taskContainer').appendChild(row);
        taskCount++;

        const newSelect = dropdownCol.querySelector('.employee-select');
        addDropdownListener(newSelect);
    }

    // Add listener to the "Add" button
    addTaskButton.addEventListener('click', createDropdownRow);

    // Initialize listeners for existing selects
    document.querySelectorAll('.employee-select').forEach(addDropdownListener);
});

      </script>
        
        
        
           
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
                function exportToExcel(tableID, filename = ''){
            var downloadurl;
            var dataFileType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById(tableID);
            var tableHTMLData = tableSelect.outerHTML.replace(/ /g, '%20');

            // Specify file name
            filename = filename?filename+'.xls':'export_excel_data.xls';

            // Create download link element
            downloadurl = document.createElement("a");

            document.body.appendChild(downloadurl);

            if(navigator.msSaveOrOpenBlob){
                var blob = new Blob(['\ufeff', tableHTMLData], {
                    type: dataFileType
                });
                navigator.msSaveOrOpenBlob( blob, filename);
            }
            else{
                // Create a link to the file
                downloadurl.href = 'data:' + dataFileType + ', ' + tableHTMLData;

                // Setting the file name
                downloadurl.download = filename;

                //triggering the function
                downloadurl.click();
            }
        }
    </script>
    
     

  </body>
</html>
