<!DOCTYPE html>
<?php
session_start();

include("include/sweetAlert.php")
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>टूर उपक्रम</title>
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
                  <a href="#">टूर उपक्रम</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                      <div style="display:flex">                   
                          <div class="card-title">टूर उपक्रम</div>

                          <a href="https://settribe.com/team/tms_zpk/tourActivity.php" class="btn btn-primary" style="right:2%; position : absolute">Back</a></div>
                  </div>
                  <div class="card-body">
                   <?php
                    $tourId=$_REQUEST['tourId'];
if (isset($_GET['tourId']) && isset($_GET['edit'])) {
    $tourId = $_GET['tourId']; // The ID of the tour, e.g., 'TOUR-51826C63'
    $editId = $_GET['edit'];   // The ID of the record to edit, e.g., 5

    // Fetch data using the tourId and editId (for example, from a database)
    // Example SQL query
    $sql = "SELECT * FROM tourActivity WHERE tourId = '$tourId' AND id = '$editId'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
        // Now you can use $row to fill in the form for editing
    
}
?>
<form action="tourActivity_db.php" method="POST" enctype="multipart/form-data" id="tourForm">
    <div class="row" style="align-items: center">
        <!-- Description -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="description" class="form-label">सर्विस्तर माहिती</label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description"
                    rows="3"
                    required
                ><?php echo $row['description']; ?></textarea>
                <div class="invalid-feedback">कृपया एक वर्णन प्रविष्ट करा</div>
            </div>
        </div>

        <!-- File Upload -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label class="form-label">फाइल/प्रतिमा अपलोड करा</label>
                <input
                    type="file"
                    class="form-control"
                    id="fileUpload"
                    name="fileUpload[]"
                    accept=".jpg,.jpeg,.png,.pdf"
                    multiple
                />

                <div class="invalid-feedback">
                    Please upload a file (only JPG, JPEG, PNG, or PDF allowed).
                </div>
            </div>
        </div>
         <script>
   const fileInput = document.getElementById('fileUpload'); // Now it will find the element
const maxFileSize = 1 * 1024 * 1024; // 1 MB in bytes
const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

fileInput.addEventListener('change', (event) => {
    const files = event.target.files;
    for (const file of files) {
        const fileSize = file.size;
        const fileExtension = file.name.split('.').pop().toLowerCase();

        if (fileSize > maxFileSize) {
            alert(`File "${file.name}" exceeds the 1 MB size limit.`);
            event.target.value = ''; // Clear the file input
            return;
        }

        if (!allowedExtensions.includes(fileExtension)) {
            alert(`File "${file.name}" is not a valid format. Allowed formats: JPG, JPEG, PNG, PDF.`);
            event.target.value = ''; // Clear the file input
            return;
        }
    }
});

</script>
      <?php 
if (isset($_REQUEST['edit']) && !empty($row['file'])) {
    echo "<div class='col-md-6'></div><div class='col-md-6'>";
    $i = 1;
    $files = explode(",", $row['file']);
    foreach ($files as $fileDoc) {
        ?>
        <div id="removeFile<?php echo $i ?>">
            <a href="document/<?php echo htmlspecialchars($fileDoc); ?>" target="_blank">
                View Uploaded file (<?php echo $i; ?>)
            </a>
            <button type="button" class=" btn-danger m-1" onclick="removeFileDiv('removeFile<?php echo $i ?>')">
                <i class="fas fa-minus"></i>
            </button>
            <br>
            <input type="hidden" name="old_files[]" value="<?php echo htmlspecialchars($fileDoc); ?>">
        </div>
        <?php 
        $i++;
    }
    echo "</div>";
}
?>
<script>
function removeFileDiv(divId) {
    const element = document.getElementById(divId);
    if (element) {
        element.remove();
    }
}
</script>


        <!-- Submit Button -->
        <div class="col-md-6 col-lg-6" style="align-items: center; text-align: center;">
            <?php if (isset($_REQUEST['edit'])) { ?>
                            <input hidden value="<?php echo $tourId; ?>" name="tourId">

                <button class="btn btn-success" name="Update" type="submit" value="<?php echo $row['id']; ?>">Update</button>
            <?php } else { ?>
                <input hidden value="<?php echo $tourId; ?>" name="tourId">
            <center class="submit"style="margin-left:91%;">
                <button class="btn btn-success" name="submit" type="submit" style="margin-left: 77%;">Submit</button>
            </center>
            <?php } ?>
        </div>
    </div>
</form>


                  </div>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">टूर उपक्रम टेबल</div>
                             
                  
                   <div class="table-responsive">
  <table
    id="basic-datatables"
    class="display table table-striped table-hover"
  >
    <thead>
      <tr>
        <th>अ.क्र</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>वर्णन</th>
        <th>फाइल</th>
        <th>तारीख आणि वेळ (सुरुवात)</th>
        <th>तारीख आणि वेळ (समाप्त)</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  $queryData = mysqli_query($conn, "SELECT * FROM tourActivity WHERE tourId='$tourId'");
  while ($fetchData = mysqli_fetch_assoc($queryData)) {
      $emptid=$fetchData['tourId'];
  $empData = mysqli_query($conn, "SELECT * FROM empTourEntry WHERE tourId='$emptid'");
                          $fetData = mysqli_fetch_assoc($empData);
      

  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-start"><?php echo $fetData['Destination']; ?></td>
    <td class="text-end"><?php echo $fetData['PurposeofVisit']; ?></td>
    <td class="text-end"><?php echo $fetchData['description']; ?></td>
    <td class="text-end"><?php 
         $receipts = $fetchData['file'];
      if (!empty($receipts)) {
        // Split the string into an array by commas
        $receiptsArray = explode(', ', $receipts);
        $cnt = 1;
        // Loop through each file and display a button for each
        foreach ($receiptsArray as $receipt) {
           
            echo '<button style="padding :0px;" class="btn btn-link" onclick="openFileInNewTab(\'document/' . $receipt . '\')">View File ('.$cnt++.')</button><br><hr style="margin :0px;padding :0px">';
        }
    } 


 ?></td>

    <td class="text-start">
            <?php 
            $startDateTime = new DateTime($fetData['StartDateTime']);
            echo $startDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
            ?>
        </td>
    <td class="text-start">
        <?php 
        $endDateTime = new DateTime($fetData['EndDateTime']);
        echo $endDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
        ?>
    </td>
    
    

<td>
  <!-- Edit Button -->
    <a href="tourDetailMster.php?tourId=<?php echo $tourId; ?>&edit=<?php echo $fetchData['id']; ?>" class="btn btn-success me-2">
      <i class="fas fa-edit"></i>
    </a>


        <!-- Delete Button -->
        <button class="btn btn-danger" name="tourid" onclick="deleteFun('tourActivity_db.php?delete=true&id=<?php echo $fetchData['id']; ?>')" value="<?php echo $tourId; ?>">
    <i class="fas fa-trash-alt"></i>
</button>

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
 
  </body>
</html>