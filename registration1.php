<!DOCTYPE html>
<?php
include("include/sweetAlert.php")
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Registration </title>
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
      <script>

function fetchAmount() {
    var membership = document.getElementById("membership_type").value;

    // Check if a valid membership is selected
    if (!membership) {
        document.getElementById('amount').value = "Please select a membership type.";
        return;
    }

    // Optional: Display a loading message
    document.getElementById('amount').value = "Fetching amount...";

    // Perform AJAX request
    $.ajax({
        url: 'fetchamount.php', // URL to the PHP script
        type: 'POST',           // HTTP method
        data: { membership: membership }, // Data to send
        success: function(data) {
          
            // Display the returned amount in the element
            document.getElementById('amount').value = data;
        },
        error: function(xhr, status, error) {
            // Handle errors gracefully
            document.getElementById('amount').innerHTML = "Error fetching amount. Please try again.";
            console.error("AJAX Error: " + status + ": " + error);
        }
    });
}



</script>
    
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
        /* Default (button hidden) */
/* Default (mobile view, no changes) */
button.btn {
    display: inline-block; /* or block if you want the button to take full width */
    margin: 0; /* Ensure no margin is added */
}

/* Center the button on laptop view (screens between 1024px and 1440px) */
@media (min-width: 1024px) and (max-width: 1440px) {
    .btn {
        display: block;
        margin-left: 97% !important;
        margin-right: auto;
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
                  <a href="#">Registration</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Registration</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM staff_master WHERE unique_id='{$_REQUEST['edit']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                     $weekly_off = $fetrchDetail['weekly_off'];
                    ?>
                  <div class="card-body">
                      <form action="registration1_db.php" method="POST" enctype="multipart/form-data">
                    <div class="row" style="align-items: center">
                        
                          <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                      <label for="Full Name">Full Name</label>
                          <input type="text" class="form-control" id="name" name="name" value="<?php echo $fetrchDetail['name']; ?>" required>
                        </div>
                        </div>
                        
                         <div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="email">Email ID</label>
        <input type="email" class="form-control" id="email" name="email_id" 
               pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" 
               title="Please enter a valid email address" 
               maxlength="255" 
               required
               value="<?php echo $fetrchDetail['email_id']; ?>"required>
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
                        
                         <div class="col-md-6 col-lg-6">
<div class="input-class"style="margin-left:2%">
    <label for="gender" class="form-label">Membership Type</label>
                    
                <select class="form-control" id="membership_type" name="membership_type" onchange="fetchAmount();" required>
                     <option value="">Select Type</option>
                     <?php
                   $query = mysqli_query($conn,"select type,id from plan_details") or die("error");
                   while($fetch = mysqli_fetch_assoc($query)) {
                   ?>
                     <option value="<?php echo $fetch['id']; ?>"><?php echo $fetch['type']; ?></option>
                  <?php } ?>
                     </select>
                             </div>
                        </div>
                      <!--
                 <div class="input-box">
                <label for="gender" class="form-label">Membership Type</label>
                <select class="form-select" id="membership_type" name="membership_type" onchange="fetchAmount();" required>
                  <option value="">Select type</option>
                  <?php
                   $query = mysqli_query($conn,"select type from plan_details") or die("error");
                   while($fetch = mysqli_fetch_assoc($query)) {
                   ?>
                     <option value="<?php echo $fetch['type']; ?>"><?php echo $fetch['type']; ?></option>
                  <?php } ?>
                </select>
              </div>
-->              <div class="col-md-3 col-lg-3">
                  <div class="input-class"style="margin-left:2%">
                    <label for="amount">Amount</label>
                    <input type="text" class="form-control" id="amount" name="amount" value="<?php echo $res['amount'] ?>" readonly required>
                </div>
                        </div>   
               
            <div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="dob">Date of Birth</label>
        <input type="date" class="form-control" id="dob" name="dob" 
               max="<?php echo date('Y-m-d'); ?>" 
               required
               value="<?php echo $fetrchDetail['dob']; ?>">
    </div>
</div>


                        
                       <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                            <label for="address">Address</label>
                          <input type="address"class="form-control" id="date" name="address" value="<?php echo $fetrchDetail['address']; ?>" required>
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
            </div>
          </div>
          </div>
<!--Footer-->
            <br><br><br>
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
      <script>
      function removeRow(remove) {
//          alert("ok");
    // Get the div element by its ID
    var divToRemove = document.getElementById(remove);
        divToRemove.remove();
   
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
 
      </div>
  </body>
</html>
