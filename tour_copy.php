<!DOCTYPE html>
<?php
include("include/sweetAlert.php")
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Staff Master</title>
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
                  <a href="#">Staff Master</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Staff Master</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM staff_master WHERE unique_id='{$_REQUEST['edit']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                     $weekly_off = $fetrchDetail['weekly_off'];
                    ?>
                  <div class="card-body">
                      <form action="stff-db.php" method="POST" enctype="multipart/form-data">
                    <div class="row" style="align-items: center">
                        <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                      <label for="Full Name">Tour ID</label>
                          <input type="text" class="form-control" id="TourEntry" name="TourEntry" value="<?php echo $fetrchDetail['TourId']; ?>" required>
                        </div>
                        </div>
                          <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                      <label for="Destination">Destination</label>
                          <input type="text" class="form-control" id="Destination" name="Destination" value="<?php echo $fetrchDetail['Destination']; ?>" required>
                        </div>
                        </div>
                        
                          <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                              <label for="Adhar ">Adhar Card Number</label>
                          <input type="text" class="form-control" id="adhar_no" name="adhar_no"  pattern="^\d{12}$" 
    title="Please enter exactly 12 digits" 
    maxlength="12" 
    required
    oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?php echo $fetrchDetail['adhar_no']; ?>" required>
                        </div>
                        </div>
                        
                          <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="Pan Card Number">Pan Card Number</label>
                          <input 
    type="text" 
    class="form-control" 
    id="pan_no" 
    name="pan_no" 
    value="<?php echo $fetrchDetail['pan_no']; ?>" 
    pattern="^\d{12}$" 
    title="Please enter exactly 12 digits" 
    maxlength="12" 
    required
    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
/>

                        </div>
                        </div>
                        
                        
                            <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                          <label for="exampleFormControlSelect1">Staff Type</label>
                          <select class="form-select" id="staff_type" name="staff_type" onchange="selectdesignation()">
                            <option selected disabled value="">Staff Type</option>
                            <?php 
                              $queryStaff = mysqli_query($conn,"SELECT DISTINCT(office_staff) FROM office_staff_type");
                              while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                                  ?>
                              <option <?php if($fetrchDetail['staff_type']==$fetchStaff['office_staff']){ echo "selected"; } ?> value="<?php echo $fetchStaff['office_staff']; ?>"><?php echo $fetchStaff['office_staff']; ?></option>
                              <?php
                              }
                              ?>
                          </select>
                        </div>
                        </div> 
                        
                          <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                              <label for="Designation">Designation</label>
                          <select class="form-select" id="designation" name="designation" required>
                            <option selected disabled value="">Designation</option>
                              <?php
                              if(isset($_REQUEST['edit'])) {
                                  $queryStaff = mysqli_query($conn, "SELECT designation FROM office_staff_type WHERE office_staff='{$fetrchDetail['staff_type']}'");
    while ($fetchStaff = mysqli_fetch_assoc($queryStaff)) {
        ?>
        <option <?php if($fetrchDetail['designation']==$fetchStaff['designation']){ echo "selected"; } ?> value="<?php echo $fetchStaff['designation']; ?>"><?php echo $fetchStaff['designation']; ?></option>
        <?php
    }
                              }
                              ?>

                        </select>

                        </div> 
                        </div>
               
             <div class="col-md-4 col-lg-4">
    <div class="form-group">
        <label for="weeklyoff">Weekly Off</label>
        <select class="form-select" id="exampleFormControlSelectk" name="weekly_off" required>
            <option selected disabled value="">Select Day</option>
            <option value="Sunday" <?= ($weekly_off == "Sunday") ? "selected" : "" ?>>Sunday</option>
            <?php
            // Define the days of the week in an array
            $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];

            // Loop through the days of the week and create an option for each
            foreach ($days as $day) {
                // Check if the current day matches the value of $weekly_off
                $selected = ($weekly_off == $day) ? "selected" : "";
                echo "<option value=\"$day\" $selected>$day</option>";
            }
            ?>
        </select>
    </div>
</div>

                        
                       <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                            <label for="address">Address</label>
                          <input type="address"class="form-control" id="date" name="address" value="<?php echo $fetrchDetail['address']; ?>" required>
                        </div>
                        </div>
                        
                          <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <label for="number">Mobile Number</label>
                          <input type="text" class="form-control" id="mobile_no" name="mobile_no"  pattern="^\d{10}$" 
    title="Please enter exactly 10 digits" 
    maxlength="10" 
    required
    oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?php echo $fetrchDetail['mobile_no']; ?>" required>
                        </div>
                        </div>
                        
                         <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                            <label for="signature">Signature</label>
                          <input type="file" class="form-control" id="signature" name="signature"accept=".pdf,.docx,.jpg,.jpeg,.png" required onchange="validateFileSelection(event)" value="<?php echo $fetrchDetail['signature']; ?>" >
                               <?php
                              if(isset($_REQUEST['edit'])) { 
                               ?>
                            <p>Signature: <a href="signature/<?php echo $fetrchDetail['signature']; ?>" target="_blank">View Signature</a>
                                <input type="hidden" class="form-control" id="signature" name="old_signature" value="<?php echo $fetrchDetail['signature']; ?>" >
                            </p>

                            <?php } ?>
                        </div>
                        </div>
                        
                  
                        
                         <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                      <label for="username">User Name</label>
                          <input type="name" class="form-control" id="date" name="user" value="<?php echo $fetrchDetail['username']; ?>" required>
                        </div>
                        </div>
                        
                          <div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="password">Password</label>
        <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" 
                   value="<?php echo $fetrchDetail['password']; ?>" required>
            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                <i class="fas fa-eye"></i>
            </span>
        </div>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = togglePassword.querySelector('i');

    togglePassword.addEventListener('click', function () {
        // Toggle the type attribute
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Toggle the icon
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
</script>
<script>
    function openFileInNewTab(fileUrl) {
        // Open the file in a new tab
        window.open(fileUrl, '_blank');
    }
</script>
                        
                       
                        <div class="col-md-6 col-lg-6"></div>
                        <div class="col-md-6 col-lg-6" style="align-items: center;text-align :center">
                            <?php 
                            if(isset($_REQUEST['edit'])){ ?>
                            
                        
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['unique_id']; ?>">Update</button>
                       
<!--                            <a href="staffMaster.php"><button class="btn btn-danger" name="submit" type="button">Cancel</button></a>-->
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
                    <div class="card-title">Staff Master Table</div>
                             
                  
                   <div class="table-responsive">
  <table
    id="basic-datatables"
    class="display table table-striped table-hover"
  >
    <thead>
      <tr>
        <th>Sr. No.</th>
        <th>Name</th>
        <th>Adhar No</th>
        <th>Pan No</th>
        <th>Designation</th>
        <th>Username</th>
        <th>Password</th>
        <th>Weekly Off</th>
        <th>Address</th>
        <th>Mobile No</th>
        <th>Signature</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  $queryData = mysqli_query($conn, "SELECT * FROM staff_master");
  while ($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-start"><?php echo $fetchData['name']; ?></td>
    <td class="text-end"><?php echo $fetchData['adhar_no']; ?></td>
    <td class="text-start"><?php echo $fetchData['pan_no']; ?></td>
    <td class="text-start"><?php echo $fetchData['designation']; ?></td>
    <td class="text-start"><?php echo $fetchData['username']; ?></td>
    <td class="text-end"><?php echo $fetchData['password']; ?></td>
    <td class="text-start"><?php echo $fetchData['weekly_off']; ?></td>
    <td class="text-start"><?php echo $fetchData['address']; ?></td>
    <td class="text-end"><?php echo $fetchData['mobile_no']; ?></td>
   
      <!-- Check if file exists, then show the "View File" button -->
         <?php  
                             if(!empty($fetchData['signature'])){
                             ?>
                        <td class="text-start"><button class="btn btn-link" onclick="openFileInNewTab('signature/<?php echo $fetchData['signature']; ?>')">View File</button>  
                       </td>
                             <?php }else{
                                 echo "<td>-</td>";
                             }
                             ?>
    

    <td>
      <!-- Edit Button -->
      <div class="d-inline-flex">
        <a href="staffMaster.php?edit=<?php echo $fetchData['unique_id']; ?>" class="btn btn-success me-2">
          <i class="fas fa-edit"></i>
        </a>

        <!-- Delete Button -->
        <button class="btn btn-danger" onclick="deleteFun('stff-db.php?delete=&id=<?php echo $fetchData['unique_id']; ?>')">
          <i class="fas fa-trash-alt"></i>
        </button>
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
 
  
  </body>
</html>