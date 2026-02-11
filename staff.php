<!DOCTYPE html>
<?php
include("include/sweetAlert.php")
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Staff </title>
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
            <div class="page-header ">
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
                  <a href="#" class="mt-4">Staff </a>
                </li>
              </ul>
            </div>
                   
          <div class="card">
                  <div class="card-header">
                    <div class="card-title ">Staff Table</div>
                             
                  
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
<!--
        <th>User ID</th>
        <th>Date Time</th>
        <th>Action</th>
-->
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
        <td class="text-start"><?php echo $fetchData['signature']; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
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
