<!DOCTYPE html>
<?php
// Start session MUST be the very first thing
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_id'])) {
    header("location: login.php");
}

include("include/title.php");
include("include/sweetAlert.php"); // For displaying messages
include('include/conn.php'); // Ensure DB connection is included


// --- End Filter Handling ---

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

   

    <!-- REQUIRED CSS -->
    <!-- Core CSS -->
    <?php include('include/links.php'); // Assume this includes Bootstrap, core theme CSS etc. 
    ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Font Awesome CSS (Ensure this is loaded, required for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles (Merged & Refined) -->
   
     <style>
    .form-card {
      max-width: 700px;
      margin: 30px auto;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background: #fff;
    }
    .form-label {
      font-weight: 600;
      color: #2e2e2e;
    }
    .input-group-text {
      background: #f1f5f9;
      border-right: none;
    }
    .form-control, .form-select {
      border-left: none;
    }
    .form-heading {
      text-align: center;
      margin-bottom: 20px;
      font-size: 1.6rem;
      font-weight: bold;
      color: #16a34a;
    }
    footer{
        position: fixed !important;
        bottom: 0;
        width:100%;
    }
    /* 🔒 FORCE Excel button to stay same on hover (NO color change) */
button.dt-button.btn-success,
button.dt-button.btn-success:hover,
button.dt-button.btn-success:focus,
button.dt-button.btn-success:active {
    background-color: #198754 !important;
    color: #ffffff !important;
    border-color: #198754 !important;
    box-shadow: none !important;
}

  </style>

  <!-- Card heading style -->
                                 <style>

.heading-dot {
  position: relative;
  display: inline-block;
  font-size: 2rem;
  font-weight: 700;
  color: #5c55bf;
  padding-bottom: 10px;
}

.heading-dot::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 0;
  height: 3px;
  width: 120px;
  background: #5c55bf;
  border-radius: 50px;
  transform: translateX(-50%);
}

.heading-dot::before {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  height: 8px;
  width: 8px;
  background: #5c55bf;
  border-radius: 50%;
  transform: translateX(-50%);
  animation: moveDot 2s linear infinite;
}

@keyframes moveDot {तालुका निवडा:
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}


                  </style>

<!-- Card heading style end -->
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
           
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">कर्मचारी मास्टर </div>
                  </div>
                                                      <?php
$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM users WHERE id='$id' LIMIT 1");
    $editData = $res->fetch_assoc();
}
?>
                  <div class="card-body">
                   <form action="create_user_db.php" method="POST">
      <input type="hidden" name="update" value="<?php echo $editData['id'] ?? ''; ?>">

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">पूर्ण नाव</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" name="name" class="form-control" placeholder="पूर्ण नाव भरा" value="<?php echo $editData['name']; ?>" required>
      </div>
    </div>

    <!-- <div class="col-md-6">
      <label for="talukaFilter">तालुका निवडा:</label>
      <select id="talukaFilter" class="select2-filter form-control" style="width: 100%;" name="taluka" required>
          <option value="">सर्व तालुके</option>
          <?php
          $talukaQuery = "SELECT DISTINCT taluka FROM taluka_villages WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka ASC";
          $talukaResult = $conn->query($talukaQuery);
          if ($talukaResult && $talukaResult->num_rows > 0) {
              while ($row = $talukaResult->fetch_assoc()) {
                  $talukaValue = htmlspecialchars($row['taluka']);
                  echo "<option value='$talukaValue'>$talukaValue</option>";
              }
          }
          ?>
      </select>
    </div> -->
<?php
// Check if user is Admin
if ($_SESSION['system_role'] == "Admin") { ?>
    <div class="col-md-6">
        <label class="form-label">विभाग</label>
        <div class="input-group">
            <select id="department" class="select2-filter form-control" style="width: 100%;" name="department" required onchange="fetchRoles(this.value)">
                <option value="">विभाग</option>
                <?php
                $deptQuery = "SELECT * FROM `departments`";
                $deptResult = $conn->query($deptQuery);
                if ($deptResult && $deptResult->num_rows > 0) {
                    while ($row = $deptResult->fetch_assoc()) {
                        $deptValue = htmlspecialchars($row['id']);
                        $selected = ($editData && $editData['department'] == $row['id']) ? 'selected' : '';
                        echo "<option value='$deptValue' $selected>{$row['department']}</option>";
                    }
                }
                ?>
            </select>
        </div>
    </div>
<?php 
    $hodDeptId = ""; // not used for Admin
} else {
    // HOD login, set hidden department input
    $hodDeptId = $_SESSION['department']; ?>
    <input type="hidden" name="department" id="department" value="<?php echo $hodDeptId ?>">
<?php } ?>

<div class="col-md-6">
    <label for="roleFilter">पद निवडा</label>
    <select id="roleFilter" class="select2-filter form-control" style="width: 100%;" name="role" required>
        <option value="">प्रथम विभाग निवडा</option>
        <?php
        // If HOD, fetch roles directly for their department
        if ($_SESSION['system_role'] != "Admin" && !empty($hodDeptId)) {
            $roleQuery = "SELECT * FROM `roles` WHERE `dept_id` = '$hodDeptId' AND role!='HOD'";
            $roleResult = $conn->query($roleQuery);
            if ($roleResult && $roleResult->num_rows > 0) {
                while ($row = $roleResult->fetch_assoc()) {
                    $selected = ($editData && $editData['role'] == $row['role_name']) ? 'selected' : '';
                    echo "<option value='{$row['role_name']}' $selected>{$row['role_name']}</option>";
                }
            }
        }
        ?>
    </select>
</div>



  <!--</div>-->

  <!--<div class="row mb-3">-->
    <div class="col-md-6">
      <label class="form-label">युजरनेम (मोबाईल नंबर)</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fa-solid fa-user-tag"></i></span>
        <input type="text" 
               name="user_id"
               id="user_id" 
               class="form-control" 
               placeholder="मोबाईल नंबर भरा"
               maxlength="10"
               value="<?php echo $editData['username']; ?>"
               required>
      </div>
      <div id="error-msg" class="form-text text-danger"></div>
    </div>

    
  </div>

<div class="text-center mt-4">
    <?php if ($editData): ?>
        <button type="submit" name="update" value="<?php echo $editData['id']; ?>" class="btn btn-warning px-4">
            <i class="fa fa-save"></i> अपडेट करा
        </button>
    <?php else: ?>
        <button type="submit" name="create" class="btn btn-secondary px-4 ">
            <i class="fa fa-save"></i> सबमिट
        </button>
    <?php endif; ?>
</div>

</form>
                      
                  </div>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">कर्मचारी यादी</div>
                             
                  
                   <div class="table-responsive">
       <table id="usersTable" class="display nowrap table table-striped" style="width:100%">
    <thead>
      <tr style="background-color: #5c55bf; color:white;">
        <th style="background-color: #5c55bf; color:white;" >अ.क्र.</th>
        <th style="background-color: #5c55bf; color:white;">पूर्ण नाव</th>
        <!-- <th style="background-color: #5c55bf; color:white;">तालुका</th> -->
        <th style="background-color: #5c55bf; color:white;">विभाग</th>
                <!--<td>".$fetchDept."</td>-->
        <th style="background-color: #5c55bf; color:white;">पद</th>
        <th style="background-color: #5c55bf; color:white;">युजरनेम (मोबाईल नंबर)</th>
        <th style="background-color: #5c55bf; color:white;">पासवर्ड</th>
        <!--<th style="background-color: #5c55bf; color:white;">Status</th>-->
                <!--<td>".$row['status']."</td>-->

        <th style="background-color: #5c55bf; color:white;">Action</th>
      </tr>
    </thead>
   <tbody>
<?php
if($_SESSION['system_role']=="hod"){
    $user_con = " AND department='{$_SESSION['department']}' ";
}

$sr = 1;
$result = $conn->query("SELECT * FROM users WHERE 1 $user_con ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        
        $queryDept = mysqli_query($conn,"SELECT department FROM departments WHERE id='{$row['department']}' ");
        $fetchDept = mysqli_fetch_assoc($queryDept)['department'];
        echo "<tr>
                <td>".$sr++."</td>
                <td>".$row['name']."</td>
                <td>".$fetchDept."</td>
                <td>".$row['role']."</td>
                <td>".$row['username']."</td>
                <td>".$row['password']."</td>
                <td>
                    <a href='create_user.php?edit=".$row['id']."' class='btn btn-primary btn-sm'>
                        <i class='fas fa-edit'></i>
                    </a>
                    <a href='create_user_db.php?delet=".$row['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this user?');\">
                        <i class='fa fa-trash'></i>
                    </a>
                </td>
              </tr>";
    }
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
            </div>
            

      
    </div>

    <!--Footer-->
<!--End Footer-->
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
  

 <div class="image-popup">
        <span class="close-button">×</span>
        <img src="" alt="Image Popup">
    </div>

    <!-- REQUIRED JS -->
    <!-- jQuery (Load this first!) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <!-- Bootstrap Bundle JS (usually includes Popper) -->
    <!-- Make sure Bootstrap JS version matches the CSS version used in links.php -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> <!-- Example for Bootstrap 5 -->

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
 $(document).ready(function () {
    $('#usersTable').DataTable({
        responsive: true,
        dom: '<"mb-2"B><"mb-2"f>rtip',
      buttons: [
    {
        extend: 'excelHtml5',
        text: '<i class="fa fa-file-excel"></i>  Export to Excel',
        className: 'btn btn-success btn-sm',
        title: 'कर्मचारी_यादी',
        exportOptions: {
            columns: ':not(:last-child)'
        }
    }
]

    });
});

</script>
<?php 
if(isset($editData['department'])){ 
    $deptId = $editData['department'];
    $role = $editData['role'];
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Pass deptId and role separately
            fetchRoles("<?php echo $deptId; ?>", "<?php echo $role; ?>");
        });
    </script>
<?php
}
?>
<script>
function fetchRoles(deptId, role = "") {
    if (deptId === "") {
        document.getElementById("roleFilter").innerHTML = "<option value=''>प्रथम विभाग निवडा</option>";
        return;
    }

    // AJAX Call
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "get_roles.php?dept_id=" + deptId + "&role=" + role, true);
    xhr.onload = function () {
        if (this.status == 200) {
            document.getElementById("roleFilter").innerHTML = this.responseText;

            // जर role दिला असेल तर auto-select कर
            if (role !== "") {
                document.getElementById("roleFilter").value = role;
            }
        }
    };
    xhr.send();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['success'])): ?>
    <script>
        <?php if ($_GET['success'] == 1): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर तयार झाला',
                text: 'डीफॉल्ट पासवर्ड आहे: <?php echo $_GET['password']; ?>',
                confirmButtonText: 'ठीक आहे'
            });
        <?php elseif ($_GET['success'] == 2): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर अपडेट झाला',
                confirmButtonText: 'ठीक आहे'
            });
        <?php elseif ($_GET['success'] == 3): ?>
            Swal.fire({
                icon: 'success',
                title: 'युजर हटवला गेला',
                confirmButtonText: 'ठीक आहे'
            });
        <?php endif; ?>
    </script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'त्रुटी आली',
            text: '<?php echo $_GET['error']; ?>',
            confirmButtonText: 'ठीक आहे'
        });
    </script>
<?php endif; ?>



          <?php include('include/footer.php'); ?>

  </body>


</html>