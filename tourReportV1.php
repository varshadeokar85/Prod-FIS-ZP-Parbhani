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
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico?v=1"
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
                          <?php
session_start();
$designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
$redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';
?>
             
              <ul class="breadcrumbs" style="margin-left :0px;padding-left :8px">
                <li class="nav-home">
                 <a href="<?php echo $redirectUrl; ?>">
                    <i class="icon-home"></i>
                  </a>
                </li>
              
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">टूर अहवाल</a>
                </li>
              </ul>
              </div>
            <div class="row" >
              <div class="col-md-12">
                  
                  
                   
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">टूर अहवाल</div>
                      </div> 
                      <form class="forms-sample" action="tourReport.php" method="post">
    <div class="row m-3" style="align-items: center">
        <?php
        if($_SESSION['designation']=="Admin"){
        ?>
        <div class="form-group col-md-4">
            <label class="label" style="color: black;">विभाग</label>
            <select name="department" id="department_id" onchange="changeOffice();changeEmplyee();" class="form-control">
                <option selected disabled value="">Select Department</option>
                <?php 
                $queryStaff = mysqli_query($conn,"SELECT DISTINCT(department) FROM Department ");
                while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                ?>
                    <option <?php if($_POST['department']==$fetchStaff['department']){ echo "selected"; } ?> value='<?php echo $fetchStaff['department']; ?>'><?php echo $fetchStaff['department']; ?></option>
                <?php
                }
                ?>
            </select>
            
        </div>
        <div class="form-group col-md-4">
            <label class="label" style="color: black;">कार्यालय</label>
            <select name="offices" id="office_id" onchange="changeEmplyee()" class="form-control">
                <option selected disabled value="">Select Office</option>
                <?php 
                if(!empty($_POST['department'])){
                  $queryStaff = mysqli_query($conn,"SELECT DISTINCT(offices) FROM Department WHERE  department='{$_POST['department']}'");
                  while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                  ?>
                      <option <?php if($_POST['offices']==$fetchStaff['offices']){ echo "selected"; } ?> value='<?php echo $fetchStaff['offices']; ?>'><?php echo $fetchStaff['offices']; ?></option>
                  <?php
                  }
                }
                
                ?>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label class="label" style="color: black;">कर्मचारीचे नाव</label>
            <select name="employee" id="employee_id" class="form-control">
                <option selected disabled value="">Select Employee</option>
                <?php 
                if(!empty($_POST['department'])){
                  if(!empty($_POST['offices'])){
                    $office_con = " AND office='{$_POST['offices']}'";
                  }
                $queryStaff = mysqli_query($conn,"SELECT unique_id,full_name FROM users WHERE designation='Employee' AND department='{$_POST['department']}' $office_con");
                while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                ?>
                    <option <?php if($_POST['employee']==$fetchStaff['unique_id']){ echo "selected"; } ?> value='<?php echo $fetchStaff['unique_id']; ?>'><?php echo $fetchStaff['full_name']; ?></option>
                <?php
                }
              }
                ?>
            </select>
        </div>
        <?php } ?>
       <div class="form-group col-md-3">
    <?php 
    if(empty($_POST['date1']) && empty($_POST['date2'])){
        $_POST['show'] = "btn";
    }
    ?>
    <label class="label" style="color: black;">तारीख(सुरुवात)</label>
    <input class="form-control" type="date" autocomplete="off" id="date1" name="date1" value="<?php echo $_POST['date1']; ?>" style="height: 40px; text-align: center;">
</div>

<div class="form-group col-md-3">
    <label class="label" style="color: black;">तारीख(समाप्त)</label>
    <input class="form-control" type="date" autocomplete="off" value="<?php echo $_POST['date2']; ?>" id="date2" name="date2" style="height: 40px; text-align: center;">
</div>
        
        
        
        <div class="col-md-3 mt-4 d-flex justify-content-between">
            <!-- Search Button -->
            <button type="submit" name="show" class="btn btn-primary mr-2">शोधा</button>
            <!-- Export to Excel Button -->
            <button type="button" class="btn btn-success" aria-hidden="true" value="Export to Excel" onclick="exportToExcel('myTable', 'टूर अहवाल <?php echo $Date_show; ?>')">
                <i class="fas fa-file-excel"> एक्सेल</i>
            </button>
            <?php
             $from = $_POST['date1'];
             $to = $_POST['date2'];
            if(!empty($from) && !empty($to)){
 $Date_show =  $from.' to '.$to; } ?>
          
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
                                    
                                $employee = $_POST['employee'];
                                if(!empty($employee)){
                                    $emp_con = " AND EmployeeID='$employee'";
                                }

                                if(!empty($_POST['department'])){
                                  $dept_con = " AND department='{$_POST['department']}'";
                              }

                              if(!empty($_POST['offices'])){
                                $office_con = " AND office='{$_POST['offices']}'";
                            }

                                if($_SESSION['designation']!="Admin"){
                                    $emp_con = " AND EmployeeID='{$_SESSION['unique_id']}'";
                                }

                                
        

                                if(!empty($from) && !empty($to)){
                                    $from1 = $_POST['date1']." 00:00:00";
                                    $to1 = $_POST['date2']." 23:59:59";
                                    $date_con = "AND (StartDateTime BETWEEN '$from1' AND '$to1' OR EndDateTime BETWEEN '$from1' AND '$to1' )";
                                }
                                
                               
                                    ?>
                                   <tr class="heading-h ">

<th class="text-center" colspan="12">टूर अहवाल <?php if(!empty($from) && !empty($to)){
echo $from.' to '.$to; } ?></th>
</tr>
                                <tr>
                                <th>अ.क्र.</th>
<!--        <th>Tour Id</th>-->
        <th>विभाग</th>
        <th>कार्यालय</th>
        <th>कर्मचारीचे नाव</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>तारीख(सुरुवात)</th>
        <th>तारीख(समाप्त)</th>
        <th>वाहतुकीचा प्रकार</th>
        <th>राहण्याची सोय?</th>
        <th>अंदाजित खर्च</th>
        <th>मिळालेली रक्कम</th>
        <th>स्थिती</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                               
                                $i = 1;

                                
                                $query = mysqli_query($conn, "SELECT empTourEntry.* , users.department,users.office,users.full_name FROM empTourEntry JOIN users ON empTourEntry.EmployeeID=users.unique_id WHERE 1 $emp_con $date_con $dept_con $office_con ") or die($conn->error);
    while ($res = mysqli_fetch_assoc($query)) {
      
    ?>
    <tr>
      <td class="text-center"><?php echo $i++; ?></td>
   <td class="text-start"><?php echo $res['department']; ?></td> 
   <td class="text-start"><?php echo $res['office']; ?></td>   
    <td class="text-end"><?php echo $res['full_name']; ?></td>
     <td class="text-end"><?php echo $res['Destination']; ?></td>    
    <td class="text-start"><?php echo $res['PurposeofVisit']; ?></td>
  <td class="text-start">
    <?php 
    echo date("d-m-Y h:i A", strtotime($res['StartDateTime'])); 
    ?>
</td>
<td class="text-start">
    <?php 
    echo date("d-m-Y h:i A", strtotime($res['EndDateTime'])); 
    ?>
</td>
    <td class="text-end"><?php echo $res['ModeofTransportation']; ?></td>
    <td class="text-start"><?php echo $res['AccommodationRequired']; ?></td>
    <td class="text-start"><?php echo $res['EstimatedCost']; ?></td>
    <td class="text-end"><?php echo $res['AdvanceRequested']; ?></td>
    <td class="text-start ">
                    <span class="badge <?php echo ($res['status'] == 'Approved') ? 'badge-success' : (($res['status'] == 'Rejected') ? 'badge-danger' : 'badge-warning'); ?>">
                    <?php echo $res['status']; ?>
                  </span>
                    <?php if ($res['status'] == 'Rejected'): ?>
                        <br>
        <br>
        <small class="text-danger mt-2" style="text-wrap: auto;">
            <p style="color:black">(Reason : <?php echo htmlspecialchars($res['rejection_reason'], ENT_QUOTES, 'UTF-8'); ?>)</p>
        </small>
    <?php endif; ?>
</td>




                       </tr>
                         

                <?php } ?>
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
            function changeOffice() {
                var department_id = document.getElementById("department_id").value;

                $.ajax('fetchOffices.php', {
                    type: 'POST', // http method
                    data: {
                        department:department_id , office:'office' 
                    }, // data to submit
                    success: function(data) {
                        document.getElementById('office_id').innerHTML = data;

                    }
                });

            }
            function changeEmplyee() {
                var department_id = document.getElementById("department_id").value;
                var office_id = document.getElementById("office_id").value;

                $.ajax('fetchOffices.php', {
                    type: 'POST', // http method
                    data: {
                        department:department_id , office_id:office_id, Emp:'emp' 
                    }, // data to submit
                    success: function(data) {
                        document.getElementById('employee_id').innerHTML = data;

                    }
                });

            }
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


<!-- CSS links -->


<script>
    // Get the start and end date elements
    const startDateInput = document.getElementById('date1');
    const endDateInput = document.getElementById('date2');

    // When the start date changes, set the minimum date for the end date to be the same or later
    startDateInput.addEventListener('change', function() {
        const startDate = new Date(startDateInput.value);
        
        // Ensure the end date is not automatically populated, but set the min date for the end date field
        if (!isNaN(startDate.getTime())) {
            startDate.setDate(startDate.getDate()); // No change to the start date
            
            // Format the start date to set the minimum selectable date for end date
            const year = startDate.getFullYear();
            const month = String(startDate.getMonth() + 1).padStart(2, '0');
            const day = String(startDate.getDate()).padStart(2, '0');
            const startDateFormatted = `${year}-${month}-${day}`;

            // Set the minimum selectable date for end date (it cannot be earlier than the start date)
            endDateInput.setAttribute('min', startDateFormatted);
        }
    });

    // Don't set any min date for end date until start date is selected
    endDateInput.setAttribute('min', "");  // Remove any initial min restriction

</script>

  </body>
</html>
