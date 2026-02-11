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
                  <a href="#">टूर उपक्रम</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">

                        <div class="card">
                  <div class="card-header row">
                    <div class="card-title col-10">टूर उपक्रम टेबल</div>
                    <div class="col-2">
                    <a href="<?php echo $_REQUEST['page']; ?>" class="btn btn-primary" style="float :right">Back</a>
</div>
                </div>   
                <div class="card-body">  
                   <div class="table-responsive">
  <table
    id="basic-datatables"
    class="display table table-striped table-hover"
  >
    <thead>
      <tr>
        <th>अ.क्र.</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>सर्विस्तर माहिती</th>
        <th>फायल</th>
        <th>तारीख आणि वेळ (सुरुवात)</th>
        <th>तारीख आणि वेळ (समाप्त)</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  $tourId=$_REQUEST['tourId'];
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