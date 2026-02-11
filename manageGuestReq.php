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
    <title>Nanded Club</title>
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
                  <a href="#">Aprrove/Reject Guests</a>
                </li>
              </ul>
              </div>
            <div class="row" >
              <div class="col-md-12">
                  
                  
                  
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Approve/Reject Guest Request</div>
                      </div><br>       
                  <div class="card-body">
                    <div class="table-responsive">
                      <table id="basic-datatables" class="display table table-striped table-hover">
  <thead>
    <tr>
      <th>Sr. No.</th>
      <th> Name</th>
      <th>Date</th>
      <th>Sport</th>
      <th> Total fees</th>
      <th style="width: 21%">Action</th>
    </tr>
  </thead>
 
<tbody>
  <?php 
    $sr = 1; // Initialize serial number

    // Correct query with JOIN condition and appropriate columns
    $query = "
        SELECT 
            ag.id AS pass_id, 
            ag.dateTime, 
            ag.status,
            ag.user_id,
            ag.full_name AS mfull_name,  
            u.name AS username,
            ag.duration, 
            ag.sport, 

            ag.sport_fees
        FROM 
        
            add_guest ag
        INNER JOIN 
            guest_plans gf 
        ON 
            ag.sport = gf.id
        INNER JOIN 
            users u 
        ON 
            ag.user_id = u.unique_id
    ";

    // Execute query and check for errors
    $queryData = mysqli_query($conn, $query);
    if (!$queryData) {
        die("SQL Error: " . mysqli_error($conn));
    }

    // Fetch and display rows
    while ($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
    <tr>
      <!-- Correctly increment and display the serial number -->
      <td class="text-center"><?php echo $sr++; ?></td>

      <!-- Display full name -->
      <td class="text-start"><?php echo htmlspecialchars($fetchData['mfull_name']); ?></td>

      <!-- Format and display the date -->
      <td class="text-end">
        <?php 
            $date = date_create($fetchData['dateTime']);
            echo date_format($date, "d-m-Y"); 
        ?>
      </td>

      <!-- Display department and sport fees -->
      <td class="text-start"><?php echo htmlspecialchars($fetchData['department']); ?></td>
      <td class="text-end"><?php echo htmlspecialchars($fetchData['sport_fees']); ?></td>

      <!-- Display status with appropriate actions -->
      <td class="text-center">
        <?php 
          if ($fetchData['status'] === 'Pending') {
            // Show Approve and Reject buttons for pending status
            echo '
              <a href="add_guest_dbV1.php?status=Approved&id=' . $fetchData['pass_id'] . '&v=' . $fetchData['duration'] . '">
                <button type="" class="btn btn-success"><i class="fas fa-check"></i></button>
              </a>
             
                <button  type="button" class="btn btn-danger rejectBtn"  title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal'.$fetchData['pass_id'].'"><i class="fas fa-times"></i></button>
              ';
          } elseif ($fetchData['status'] === 'Approved') {
            // Show Approved text for approved status
            echo '<span class="badge badge-success">Approved</span>';
          } elseif ($fetchData['status'] === 'Reject') {
            // Show Canceled text for rejected status
            echo '<span class="badge badge-danger">Canceled</span>';
          } else {
            // Handle unexpected status
            echo '<span class="badge badge-warning">Unknown</span>';
          }
        ?>
      </td>

<div class="modal fade" id="rejectModal<?php echo $fetchData['pass_id']; ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo $fetchData['pass_id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
<!--        <a href="add_guest_dbV1.php?status=Reject&id=' . $fetchData['pass_id'] . '"></a>-->
      <form method="GET" action="add_guest_dbV1.php"> 
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Rejection</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?php echo $fetchData['pass_id']; ?>">
          <input type="hidden" name="status" value="Reject">
          <div class="mb-3">
            <label for="reason<?php echo $fetchData['pass_id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $fetchData['pass_id']; ?>" name="reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $fetchData['pass_id']."-".$fetchData['user_id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>    
        
<!--
<div class="modal fade" id="rejectModal<?php echo $fetchData['pass_id']; ?>" tabindex="-1" aria-labelledby="blockModalLabel<?php echo $fetchData['pass_id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <a href="addGuest_db.php?status=Reject&id=' . $fetchData['pass_id'] . '"></a>    
      <form method="POST" action="addGuest_db.php">
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Rejection</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reject_id" value="<?php echo $fetchData['pass_id']; ?>">
            <input type="hidden" name="status" value="Reject">
          <div class="mb-3">
            <label for="reason<?php echo $fetchData['pass_id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $fetchData['pass_id']; ?>" name="block_reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $fetchData['pass_id']."-".$fetchData['user_id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>          
-->

      <!-- Delete button -->
    
    </tr>
  <?php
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
<!--          </div>-->
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>
      </div>
 <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
        
        
        
           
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
 
     

  </body>
</html>
