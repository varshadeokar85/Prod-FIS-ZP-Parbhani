<!DOCTYPE html>
<?php
session_start();

include("include/sweetAlert.php");
 $_SESSION['unique_id']
    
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
       <style>
        /* For mobile devices (screen width 600px or less) */
@media only screen and (max-width: 768px) {
  /* Styles specific to mobile */
  .submit {
    margin-left:5% !important;
  }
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
                  <a href="#">भरपाई मास्टर</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                      <a href="https://settribe.com/team/tms_zpk/tourActivity.php" class="btn btn-primary" style="right:2%; position : absolute">Back</a>
                    <div class="card-title">भरपाई मास्टर</div>
                      
                  </div>
                    <?php 
                    if(isset($_REQUEST['tourId'])){
                        $queryDetail = mysqli_query($conn,"SELECT * FROM reimbursement WHERE tourId='{$_REQUEST['tourId']}' AND status!='Rejected'");
                    }
                    else if(isset($_REQUEST['tourId'])){
                        
                    }
                    
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                    $fetchCount = mysqli_num_rows($queryDetail);
                    ?>
                  <div class="card-body">
                      <?php
// Get current date in YYYYMMDD format

// Fetch the last Tour ID from the database
$query = "SELECT MAX(tourId) as lastId FROM tours WHERE tourId LIKE '$date%'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Extract the numeric part and increment it
if ($row && !empty($row['lastId'])) {
    // Extract the numeric part of the last tourId
    $lastId = (int) substr($row['lastId'], -3); // Assuming last 3 digits are numeric
    $tourId = $date . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT); // Increment by 1 and pad to 3 digits
} else {
    // If no previous ID, start with 001
    $tourId = "TOUR_" . '001';
}
?>

                      <form action="Reimbursement_db.php" method="POST" enctype="multipart/form-data" id="tourForm">
    <div class="row" style="align-items: center">
        <!-- Tour ID -->
        <div class="col-md-6 col-lg-6">
    <div class="form-group">
        <label for="TourEntry" name="tourId">टूर आयडी</label>
        <input type="text" class="form-control" id="tourId" name="tourId" 
            required readonly 
            minlength="3" maxlength="20" placeholder="Tour ID" value="<?php if(isset($_REQUEST['tourId'])) { echo htmlspecialchars($_REQUEST['tourId']); } ?>">
        <div class="invalid-feedback">Tour ID must be between 3 and 20 characters.</div>
    </div>
</div>

        <!-- Destination -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="Destination">वाहतूक खर्च</label>
                <input type="number" class="form-control" id="TransportationCost" name="TransportationCost" 
                    value="<?php echo $fetrchDetail['TransportationCost']; ?>" required 
                    pattern="[A-Za-z\s]+" placeholder="Enter Transportation Cost">
                <div class="invalid-feedback">Destination must contain only letters.</div>
            </div>
        </div>
           
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="Destination">निवास खर्च</label>
                <input type="number" class="form-control" id="AccommodationCost" name="AccommodationCost" 
                    value="<?php echo $fetrchDetail['AccommodationCost']; ?>" required 
                    pattern="[A-Za-z\s]+" placeholder="Enter Accommodation Cost">
                <div class="invalid-feedback">Destination must contain only letters.</div>
            </div>
        </div>
           

       

        <!-- Purpose of Visit -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="PurosVisit">इतर खर्च</label>
                <input type="number" class="form-control" id="OtherExpenses" name="OtherExpenses" 
                    value="<?php echo $fetrchDetail['OtherExpenses']; ?>" required 
                    minlength="5" maxlength="100" placeholder="Enter Other Expenses">
                <div class="invalid-feedback">Purpose must be between 5 and 100 characters.</div>
            </div>
        </div>

        <!-- Estimated Cost --> 
        <div class="col-md-6 col-lg-6">
    <div class="form-group">
        <label for="uploadReceipts">पावती अपलोड करा</label>
        <input type="file" class="form-control" id="receipts" name="receipts[]" value="<?php echo $fetrchDetail['document/receipts']; ?>" 
            accept="image/*,application/pdf" 
            multiple
            <?php if(isset($_REQUEST['edit'])){ }else{ echo ""; } ?>>
         <small class="form-text text-muted">
            Accepted file types: Images and PDFs only. Maximum file size: 1MB per file.
        </small>
             
        <div class="invalid-feedback">Please upload valid image or PDF files (max 1MB each).</div>
    </div>
</div>


        <!-- Advance Requested -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="AdvanceRequested">एकूण खर्च</label>
                <input type="number" class="form-control" id="TotalExpense" name="TotalExpense" 
                    value="<?php echo $fetrchDetail['TotalExpense']; ?>" 
                    required min="0" step="0.01" placeholder="Tolal cost" readonly>
                <div class="invalid-feedback">Advance must be less than or equal to Estimated Cost.</div>
            </div>
        </div>
        <?php 
        if(!empty($fetrchDetail['receipts'])){
            echo " <div class='col-md-6'>";
            $i=1;
            $files = explode(", ",$fetrchDetail['receipts']);
            foreach($files as $fileDoc){
            ?>
        <div id="removeFile<?php echo $i ?>">
            <a href="document/<?php echo $fileDoc; ?>" target="_blank">View Uploaded file (<?php echo $i;  ?>)</a>
        <button type="button" class="btn-danger m-1" onclick="removeFileDiv('removeFile<?php echo $i ?>')"><i class="fas fa-minus"></i></button>
        <br>
        <input type="hidden" name="old_files[]" value="<?php echo $fileDoc; ?>">
        </div>
            <?php 
                $i++;
            }
            echo "</div>";
        }
    ?>

        <?php
        if ($fetrchDetail['status'] !== 'Approved'){
        ?>
        <!-- Submit Button -->
        <div class="col-md-6 col-lg-6" style="align-items: center; text-align: center;">
            <?php if ($fetchCount > 0) { ?>
                <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['id']; ?>">Update</button>
                <a href="tourActivity.php" class="btn btn-danger" name="Update" type="submit" >Cancel</a>
            <?php } else { ?>
             <center class="submit"style="margin-left:91%;">
                <button class="btn btn-success" name="submit" type="submit">Submit</button>
            </center>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</form>

                  </div>
                  </div>
                  <?php
//                  echo  "SELECT * FROM reimbursement WHERE tourId ='{$_REQUEST['tourId']}' status='Rejected'";
                    $queryData = mysqli_query($conn, "SELECT * FROM reimbursement WHERE tourId ='{$_REQUEST['tourId']}' AND status='Rejected'");
                  $countReject = mysqli_num_rows($queryData);
                  if($countReject > 0){
                  ?>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">नाकारलेली भरपाई</div>
                             
                  
                   <div class="table-responsive">
  <table
    id="basic-datatables"
    class="display table table-striped table-hover"
  >
    <thead>
      <tr>
        <th>अ.क्र.</th>
        <th>टूर आयडी</th>
        <th>वाहतूक खर्च</th>
        <th> निवास खर्च</th>
        <th>इतर खर्च</th>
          <th>एकूण खर्च</th>
        <th>पावती </th>
        <th>शोधा</th>
<!--        <th>Action</th>-->
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
       //                     $queryDetail = mysqli_query($conn,"SELECT * FROM reimbursement WHERE tourId='{$_REQUEST['tourId']}'");

  while ($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-start"><?php echo $fetchData['tourId']; ?></td>
    <td class="text-end"><?php echo $fetchData['TransportationCost']; ?></td>
    <td class="text-start"><?php echo $fetchData['AccommodationCost']; ?></td>
    <td class="text-start"><?php echo $fetchData['OtherExpenses']; ?></td>
       <td class="text-end"><?php echo $fetchData['TotalExpense']; ?></td>
      
    <td class="text-start">
    <?php
    // Get the receipts field from the database (this is your comma-separated string)
    $receipts = $fetchData['receipts'];

    // Check if there are receipts
    if (!empty($receipts)) {
        // Split the string into an array by commas
        $receiptsArray = explode(', ', $receipts);
        $cnt = 1;
        // Loop through each file and display a button for each
        foreach ($receiptsArray as $receipt) {
           
            echo '<button style="padding :0px;" class="btn btn-link" onclick="openFileInNewTab(\'document/' . $receipt . '\')">View File ('.$cnt++.')</button><br><hr style="margin :0px;padding :0px; width: 80px;">';
        }
    } else {
        echo "No receipts uploaded.";
    }
    ?>
</td>

     <td class="text-start <?php echo ($fetchData['status'] == 'Approved') ? 'text-success' : (($fetchData['status'] == 'Rejected') ? 'text-danger' : 'text-warning'); ?>">
    <?php echo $fetchData['status']; ?>
    <?php if ($fetchData['status'] == 'Rejected'): ?>
        <br>
        <small class="text-danger mt-2" style="text-wrap: auto;">
            <p style="color:black">(Reason : <?php echo htmlspecialchars($fetchData['rejection_reason'], ENT_QUOTES, 'UTF-8'); ?>)</p>
        </small>
    <?php endif; ?>
</td>
      
    
   
      <!-- Check if file exists, then show the "View File" button -->
        
    

<!--    <td>-->
      <!-- Edit Button -->
<!--
      <div class="d-inline-flex">
        <a href="ReimbursementForm.php?edit=<?php echo $fetchData['id']; ?>" class="btn btn-success me-2">
          <i class="fas fa-edit"></i>
        </a>

         Delete Button 
        <button class="btn btn-danger" name="delete" onclick="deleteFun('Reimbursement_db.php?delete=&id=<?php echo $fetchData['id']; ?>')">
          <i class="fas fa-trash-alt"></i>
        </button>
      </div>
    </td>
-->
  </tr>
  <?php } ?>
</tbody>

  </table>
</div>

                  </div>
             
        
                  
                  
                  </div>
         <?php } ?>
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
      <script>
      document.getElementById('uploadReceipts').addEventListener('change', function(event) {
    const maxSize = 1 * 1024 * 1024; // 1MB in bytes
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
        if (files[i].size > maxSize) {
            alert(`File "${files[i].name}" exceeds the 1MB size limit.`);
            event.target.value = ''; // Clear the input
            break;
        }
    }
});

      </script>
   

<script>
    // Select all the input fields
    const transportationInput = document.getElementById('TransportationCost');
    const accommodationInput = document.getElementById('AccommodationCost');
    const otherExpensesInput = document.getElementById('OtherExpenses');
    const totalExpenseInput = document.getElementById('TotalExpense');

    // Function to calculate the total cost
    function calculateTotalCost() {
        const transportationCost = parseFloat(transportationInput.value) || 0;
        const accommodationCost = parseFloat(accommodationInput.value) || 0;
        const otherExpenses = parseFloat(otherExpensesInput.value) || 0;

        const totalCost = transportationCost + accommodationCost + otherExpenses;
        totalExpenseInput.value = totalCost.toFixed(2); // Set total cost with 2 decimal places
    }

    // Add event listeners to calculate total cost when any input changes
    transportationInput.addEventListener('input', calculateTotalCost);
    accommodationInput.addEventListener('input', calculateTotalCost);
    otherExpensesInput.addEventListener('input', calculateTotalCost);
</script>
        <script>
        // Function to remove a div by its ID
        function removeFileDiv(divId) {
            var element = document.getElementById(divId);
            if (element) {
                element.remove(); // Remove the div element from the DOM
            } else {
                console.warn("Element with ID '" + divId + "' not found.");
            }
        }
    </script>

 
  
  </body>
</html>