<!DOCTYPE html>
<?php
session_start();
include("include/sweetAlert.php")
?>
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
      <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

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
      .action-buttons {
  display: inline-flex;
  gap: 10px; /* Adds space between buttons */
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
                  <a href="#">टूर उपक्रम</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">टूर उपक्रम</div>
                             
                  
                   <div class="table-responsive">
                   <table id="example" class="display responsive nowrap" style="width:100%">
    <thead>
      <tr>
        <th> अ.क्र.</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>तारीख आणि वेळ (सुरुवात)</th>
        <th>तारीख आणि वेळ (समाप्त)</th>
        <th> स्थिती</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  if($_SESSION['designation']!="Admin"){
    $user_con = " AND EmployeeID='{$_SESSION['unique_id']}'";
  }
  $queryData = mysqli_query($conn, "SELECT * FROM   empTourEntry WHERE 1 $user_con");
  while ($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-start"><?php echo $fetchData['Destination']; ?></td>
    <td class="text-end"><?php echo $fetchData['PurposeofVisit']; ?></td>
        <td class="text-start">
    <?php 
    $startDateTime = new DateTime($fetchData['StartDateTime']);
    echo $startDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
    ?>
</td>
<td class="text-start">
    <?php 
    $endDateTime = new DateTime($fetchData['EndDateTime']);
    echo $endDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
    ?>
</td>
   
      <!-- Check if file exists, then show the "View File" button -->
        <td class="text-start">
        <span class="badge <?php echo ($fetchData['status'] == 'Approved') ? 'badge-success' : (($fetchData['status'] == 'Rejected') ? 'badge-danger' : 'badge-warning'); ?>">
                    <?php echo $fetchData['status']; ?>
                  </span>
     
    
    <?php if ($fetchData['status'] == 'Rejected'): ?>
        <br>
        <small class="text-danger mt-2" style="text-wrap: auto;">
            <p style="color:black">(Reason : <?php echo htmlspecialchars($fetchData['rejection_reason'], ENT_QUOTES, 'UTF-8'); ?>)</p>
        </small>
    <?php endif; ?>
</td>
<td>
      <!-- Edit Button -->
      <div class="d-inline-flex">
        <a href="tourDetailMster.php?tourId=<?php echo $fetchData['tourId']; ?>" class="btn btn-success me-1">
          <!-- <i class="fas fa-edit"></i> -->
           Activities
        </a>
         <?php
      $queryReimb = mysqli_query($conn,"SELECT status FROM reimbursement WHERE tourId='{$fetchData['tourId']}' AND status='Approved'");
      $fetchReimb = mysqli_num_rows($queryReimb);
if ($fetchReimb > 0) {
    // If reimbursement is approved, show text only
    echo '<span class="badge badge-success">Reimbursement approved</span>';
} else { 
    // If reimbursement is not approved, show the button
    ?>
          <a href="ReimbursementForm.php?tourId=<?php echo $fetchData['tourId']; ?>" class="btn btn-primary me-1">
          <!-- <i class="fas fa-edit"></i> -->
           Reimbursement
        </a>
          <?php } ?>
        <!-- Delete Button -->

      </div>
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
          </div>
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
      <script>
    // Allowed file extensions (including case-insensitive)
    const allowedExtensions = ['.pdf', '.jpg', '.jpeg', '.png'];

    // Event handler for file selection
    function validateFileSelection(event) {
        const fileInput = event.target;
        const file = fileInput.files[0];

        // If no file is selected, return
        if (!file) {
            return;
        }

        const fileName = file.name.trim();  // Remove any leading or trailing spaces
        const fileExtension = fileName.slice(fileName.lastIndexOf('.')).toLowerCase();

        // Check if the file extension is in the allowed list
        if (!allowedExtensions.includes(fileExtension)) {
            // Show alert for invalid file type
            alert(`Invalid file type! Only ${allowedExtensions.join(', ')} are allowed.`);

            // Clear the file input value to allow the user to select a valid file
            fileInput.value = '';
        }
    }
</script>

      <script>
      function removeRow(remove) {
//          alert("ok");
    // Get the div element by its ID
    var divToRemove = document.getElementById(remove);
        divToRemove.remove();
   
}
      </script>
      <script>
    function openFileInNewTab(fileUrl) {
        //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
        window.open(fileUrl, '_blank'); // Opens the file in a new tab
    }
</script>  
      <script>
   
    function viewUploadFileInNewTab(fileUrl) {
        //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
        window.open(fileUrl, '_blank'); // Opens the file in a new tab
    }
</script>     
      <script>
 function selectdesignation(){
        var staff_type = document.getElementById('staff_type').value ;

       document.getElementById('designation').innerHTML = "<option>Please Wait...</option>";
      
        $.ajax('get_designation.php', {
            type: 'POST',  
            data: { staff_type : staff_type },  
            success: function (data) {
                 
                document.getElementById('designation').innerHTML = data;
            }
        });
    }
</script>
   
      <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <script>
          $(document).ready(function () {
  // Initialize DataTable for basic table
  $("#basic-datatables").DataTable();

  // Multi-filter select initialization
  $("#multi-filter-select").DataTable({
    pageLength: 5,
    initComplete: function () {
      this.api()
        .columns()
        .every(function () {
          var column = this;
          var select = $('<select class="form-select"><option value=""></option></select>')
            .appendTo($(column.footer()).empty())
            .on("change", function () {
              var val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val ? "^" + val + "$" : "", true, false).draw();
            });

          column
            .data()
            .unique()
            .sort()
            .each(function (d, j) {
              select.append('<option value="' + d + '">' + d + "</option>");
            });
        });
    },
  });

  // Add Row functionality
  $("#add-row").DataTable({ pageLength: 5 });
});
</script>
 
<!-- CSS links -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">

<!-- JavaScript links -->
<!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>

<script>
  $(document).ready(function () {
    new DataTable('#example', {
      // dom: 'Bfrtip',
      buttons: ['colvis']
    });
  });
</script>

  
  </body>
</html>