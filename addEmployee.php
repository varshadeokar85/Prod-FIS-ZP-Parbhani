



<!DOCTYPE html>
<?php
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
      <style>
        /* For mobile devices (screen width 600px or less) */
@media only screen and (max-width: 768px) {
  /* Styles specific to mobile */
 .submit {
margin-left: 5% !important;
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
                  <a href="#">कर्मचारी मास्टर </a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">कर्मचारी मास्टर </div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM users WHERE unique_id='{$_REQUEST['edit']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                     $weekly_off = $fetrchDetail['weekly_off'];
                    ?>
                  <div class="card-body">
                      <form action="addEmployeedb.php" method="POST" enctype="multipart/form-data">
                    <div class="row" style="align-items: center">
                        
                          <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                      <label for="Full Name">पूर्ण नाव</label>
                          <input type="text" class="form-control" id="name" name="name" value="<?php echo $fetrchDetail['full_name']; ?>" required>
                        </div>
                        </div>

                        
                        <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                      <label for="email">ई-मेल</label>
                          <input type="name" class="form-control" id="email" name="email" value="<?php echo $fetrchDetail['email']; ?>" required>
                        </div>
                        </div>

                        <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                            <label for="number">मोबाईल नंबर</label>
                          <input type="text" class="form-control" id="mobile_no" name="mobile_no" maxlength="10" value="<?php echo $fetrchDetail['mobile']; ?>" required> 

 
                        </div>
                        </div>
                         
<div class="col-md-4 col-lg-4">
<div class="form-group">
        <label for="taluka">तालुका </label>
        <select class="form-select" id="taluka" name="taluka" required>
            <option  disabled selected value="">निवडा</option>
               
               <?php
             
           $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM `taluka`");
       while($row=mysqli_fetch_assoc($query)){
        $selected = ($row['taluka'] == $fetrchDetail['taluka']) ? 'selected' : '';
              ?>
              <option value="<?php echo  $row['taluka'];?>" value="<?php echo  $row['taluka'];?>" <?php echo $selected; ?> ><?php echo $row['taluka']; ?></option>
               <?php
              }
              ?>
              </select>
    </div>
</div> 



                        <div class="col-md-4 col-lg-4">
    <div class="form-group">
        <label for="Department">विभाग</label>
        <select class="form-select" id="Department" name="department" required>
            <option selected disabled value=""> निवडा</option>
            <?php
          
            $query = mysqli_query($conn, "SELECT DISTINCT(department) FROM `Department`");
            
       
            while($row = mysqli_fetch_assoc($query)) {
                
                $selected = ($row['department'] == $fetrchDetail['department']) ? 'selected' : '';
            ?>
                <option value="<?php echo $row['department']; ?>" <?php echo $selected; ?>>
                    <?php echo $row['department']; ?>
                </option>
            <?php
            }
            ?>
        </select>
    </div>
</div>

     
<div class="col-md-4 col-lg-4">
<div class="form-group">
        <label for="office">कार्यालय </label>
        <select class="form-select" id="offices" name="offices" required>
            <option  disabled selected value="">कार्यालय</option>
               
               <?php
             
           $query = mysqli_query($conn, "SELECT DISTINCT(offices) FROM `Department`");
       while($row=mysqli_fetch_assoc($query)){
        $selected = ($row['offices'] == $fetrchDetail['office']) ? 'selected' : '';
              ?>
              <option <?php $selected ?> value="<?php echo  $row['offices'];?>" value="<?php echo  $row['offices'];?>"><?php echo $row['offices']; ?></option>
               <?php
              }
              ?>
              </select>
    </div>
</div> 

                        
            <div class="col-md-4 col-lg-4">
                        <div class="form-group">
                              <label for="Designation">पद</label>
                          <select class="form-select" id="designation" name="designation" required>
                          <option selected disabled value="">पद निवडा</option>
                            <option selected value="Employee"> कर्मचारी </option>
                            <!-- <option  value="Employee"> शिक्षक  </option> -->

                           </select>

                        </div> 
                        </div>


                        
  
    <div class="col-md-4 col-lg-4">
        <div class="form-group">
            <label for="address">पत्ता</label>
            <input type="text" class="form-control" id="address" name="address" value="<?php echo $fetrchDetail['address']; ?>" required>
        </div>
    </div>

 
    <div class="col-md-4 col-lg-4">
        <div class="form-group">
            <label for="username">युझर नेम</label>
            <input type="text" class="form-control" id="username" name="user" value="<?php echo $fetrchDetail['username']; ?>" required>
        </div>
    </div>

    <div class="col-md-4 col-lg-4">
    <div class="form-group">
        <label for="password">पासवर्ड</label>
        <div class="input-group">
            
            <input type="password" class="form-control" id="password" name="password" value="<?php echo $fetrchDetail['password']; ?>" required>
            <button id="togglePassword" type="button" style="border: unset;">
            <span class="input-group-text" id="Password" style="cursor: pointer;">
                <i class="fas fa-eye"></i> 
            </span>
            </button>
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
                        <div class="col-md-6 col-lg-6" style="align-items: center;">
                            <?php 
                            if(isset($_REQUEST['edit'])){ ?>
                            
                        
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['unique_id']; ?>">Update</button>
                       
<!--                            <a href="staffMaster.php"><button class="btn btn-danger" name="submit" type="button">Cancel</button></a>-->
                            <?php
                            }else{
                            ?>
                            <center class="submit" style="margin-left:94%;">
                    <button class="btn btn-success" name="submit" type="submit">Submit</button>
                            </center>
                            <?php
                            }
                            ?>
                         </div>
                         </div>
                          </form>
                      
                  </div>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">कर्मचारी यादी</div>
                             
                  
                   <div class="table-responsive">
                   <table id="example" class="display responsive nowrap" style="width:100%">
    <thead>
      <tr>
        <th>अ.क्र.</th>
        <th> पूर्ण नाव</th>
        <th>ई-मेल</th>
        <th>मोबाइल नंबर</th>
        <th> taluka</th>
        <th> विभाग</th>
        <th>कार्यालय</th>
        <th>पद</th>
        <th>पत्ता</th>
        <th>युझर नेम</th>
        <th>पासवर्ड</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  $query = mysqli_query($conn, "SELECT * FROM users WHERE designation!='Admin'") or die($conn->error);
  while ($fetch = mysqli_fetch_assoc($query)) {
  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-start"><?php echo $fetch['full_name']; ?></td>
    <td class="text-start"><?php echo $fetch['email']; ?></td>
    <td class="text-start"><?php echo $fetch['mobile']; ?></td>
    <td class="text-start"><?php echo $fetch['taluka']; ?></td>
    <td class="text-start"><?php echo $fetch['department']; ?></td>
    <td class="text-start"><?php echo $fetch['office']; ?></td>
    <td class="text-start"><?php echo $fetch['designation']; ?></td>
    <td class="text-start"><?php echo $fetch['address']; ?></td>
    <td class="text-start"><?php echo $fetch['username']; ?></td>
    <td class="text-start"><?php echo $fetch['password']; ?></td>
   
   
   
 
    <td>
      <!-- Edit Button -->
      <div class="d-inline-flex">
        <a href="addEmployee.php?edit=<?php echo $fetch['unique_id']; ?>" class="btn btn-success me-2">
          <i class="fas fa-edit"></i>
        </a>

        <!-- Delete Button -->
        <button class="btn btn-danger" onclick="deleteFun('addEmployeedb.php?delete=&id=<?php echo $fetch['unique_id']; ?>')">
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
 
<script type="text/javascript"  scr="js/jquery.js"></script>
<script type="text/javascript">

$(document).ready(function () {
            $("#Department").on('change', function(){
                
                var Department = document.getElementById("Department").value;
                        document.getElementById('offices').innerHTML = "<option>Please wait...</option>";
 
                $.ajax('addEmpolyeeload-do.php', {
                    type: 'POST', // http method
                    data: {
                      Department: Department
                    }, // data to submit
                    success: function(data) {
                 
                        document.getElementById('offices').innerHTML = data;

                    }
                });

              });
            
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