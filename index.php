<?php 
session_start();

// Check if the user is logged in (i.e., 'username' session variable is set)
if (!isset($_SESSION['unique_id']) || empty($_SESSION['unique_id'])) {
    // If not logged in, redirect to login page
    header('Location: login.php'); // Replace 'login.php' with your actual login page
    exit(); // Ensure no further code is executed
} else {
    include('include/conn.php');

$sql = "SELECT * FROM logins WHERE unique_id='{$_SESSION['unique_id']}' AND status!='Blocked'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
    // If logged in, you can proceed with the content
     if( $user['staff_type'] == ""  && $user['role'] == "Employee") {
      echo "<script>window.location.href = 'EmpDashboard.php';</script>";
         die();
    exit(); 
          } else if($user['staff_type'] == ""  && $user['role'] == "Admin"){
      
    echo "<script>window.location.href = 'adminDashboard.php';</script>";
         die();
          } else{ 
                
      echo "<script>window.location.href = 'login.php'</script>";
                 
        //   echo "<script>window.location.href = 'staffDashboard.php';</script>";   
          }
          die();
}
  include('include/conn.php'); 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Shift Allocation</title>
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
            <!-- Card -->
            <h3 class="fw-bold mb-3"><i class="icon-home"></i></h3>
            <div class="row">
              <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-primary card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="fas fa-user-check"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                            <?php
                            $queryMembers = mysqli_query($conn,"SELECT COUNT(unique_id) as 'cnt' FROM users WHERE role='Member' AND (status='Approved' || status ='unblock') ");
                            $fetchMembers = mysqli_fetch_assoc($queryMembers);
                            ?>
                          <p class="card-category">Members</p>
                          <h4 class="card-title"><?php echo $fetchMembers['cnt']; ?></h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-info card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="fas fa-users"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                            <?php
                            $queryStaff = mysqli_query($conn,"SELECT COUNT(unique_id) as 'cnt' FROM staff_master");
                            $fetchStaff = mysqli_fetch_assoc($queryStaff);
                            ?>
                          <p class="card-category">Staff</p>
                          <h4 class="card-title"><?php echo $fetchStaff['cnt']; ?></h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
             
              <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-secondary card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-3">
                        <div class="icon-big text-center">
                          <i class="fas fa-address-card"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">
                            <?php
                            $queryMreq = mysqli_query($conn,"SELECT COUNT(unique_id) as 'cnt' FROM users WHERE role='Member' AND status='Pending'");
                            $fetchMreq = mysqli_fetch_assoc($queryMreq);
                            ?>
                          <p class="card-category">Registration Request</p>
                          <h4 class="card-title"><?php echo $fetchMreq['cnt']; ?></h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                 <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-success card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-3">
                        <div class="icon-big text-center">
                          <i class="fas fa-money-check-alt"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">
                            <?php
                            $from = date('Y-m-01 00:00:00');
                            $to = date('Y-m-31 23:59:59');
                            
                            $queryExpense = mysqli_query($conn,"SELECT SUM(amount) as 'expense' FROM expenses WHERE dateTime BETWEEN '$from' AND '$to'");
                            $fetchExpense = mysqli_fetch_assoc($queryExpense);
                            ?>
                          <p class="card-category">Expenses (<?php echo date('F') ?>)</p>
                          <h4 class="card-title"><?php if(empty($fetchExpense['expense']) || $fetchExpense['expense']=='0'){ echo '0'; }else{ echo $fetchExpense['expense']; } ?> ₹</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Card With Icon States Color -->
            <div class="row">
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="icon-pie-chart text-warning"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                          <p class="card-category">Number</p>
                          <h4 class="card-title">150GB</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="icon-wallet text-success"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                          <p class="card-category">Revenue</p>
                          <h4 class="card-title">$ 1,345</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="icon-close text-danger"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                          <p class="card-category">Errors</p>
                          <h4 class="card-title">23</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="icon-social-twitter text-primary"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                          <p class="card-category">Followers</p>
                          <h4 class="card-title">+45K</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
             <!-- Row Card No Padding -->
    <div class="row row-card-no-pd mt--2">
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b>Todays Income</b></h5>
                        <p class="text-muted">All Customs Value</p>
                      </div>
                      <h3 class="text-info fw-bold">$170</h3>
                    </div>
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-info w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">75%</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b>Total Revenue</b></h5>
                        <p class="text-muted">All Customs Value</p>
                      </div>
                      <h3 class="text-success fw-bold">$120</h3>
                    </div>
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">25%</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b>New Orders</b></h5>
                        <p class="text-muted">Fresh Order Amount</p>
                      </div>
                      <h3 class="text-danger fw-bold">15</h3>
                    </div>
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-danger w-50" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">50%</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5><b>New Users</b></h5>
                        <p class="text-muted">Joined New User</p>
                      </div>
                      <h3 class="text-secondary fw-bold">12</h3>
                    </div>
                    <div class="progress progress-sm">
                      <div class="progress-bar bg-secondary w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">25%</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="card card-stats card-round">
                     <div class="card-header">
                    <h4 class="card-title">Registration Requests</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                             <th>Sr.no</th>
                            <th>Name</th>
<!--                            <th>Email</th>-->
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </thead>
                        <tfoot>
                          <tr>
                            <th>Sr.no</th>
                            <th>Name</th>
<!--                            <th>Email</th>-->
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </tfoot>
                        <tbody>
                         
                      <?php 
                  $i =1;
              $query = mysqli_query($conn,"select * from users WHERE role='Member'") or die($conn->error);
               while($res = mysqli_fetch_assoc($query)) {
                         ?>
 <tr>
                <td><?php echo $i++; ?></td>
                  <td><?php echo $res['name'] ?></td>
<!--                  <td><?php echo $res['email_id'] ?></td>-->
                  <td><?php echo $res['mobile_no'] ?></td>
                   <td><?php echo $res['membership_type'] ?></td>
                    <td><?php echo $res['amount'] ?></td>
                      <td><?php echo $res['status'] ?></td>

<td>
    <form action="approve_reject.php" method="post">
         <input type="hidden" name="page" value="dashboard"> 
        <div class="d-inline-flex">
            <?php if ($res['status'] == "Approved") { ?>
            <input type="hidden" name="page" value="dashboard"> 
                <button class="btn btn-primary blocktBtn" value="<?php echo $res['id']; ?>" title="Block" data-bs-toggle="modal" data-bs-target="#blockModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-ban"></i>
                </button>
            <?php } else if ($res['status'] == "Rejected") { ?>
                <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']; ?>">
                    <i class="fas fa-check"></i>
                </button>
            <?php } else if ($res['status'] == "Blocked") { ?>
                <button class="btn btn-secondary mx-2" type="submit" name="unblock" title="Unblock" value="<?php echo $res['id']; ?>">
                    <i class="fas fa-unlock"></i>
                </button>
            <?php } else if ($res['status'] == "unblock") { ?>
            
                <button class="btn btn-primary blocktBtn" value="<?php echo $res['id']; ?>" title="Block" data-bs-toggle="modal" data-bs-target="#blockModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-ban"></i>
                </button> 
            
            <?php } else { ?>
                <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']; ?>">
                    <i class="fas fa-check"></i>
                </button>
                <button class="btn btn-danger rejectBtn" value="<?php echo $res['id']; ?>" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $res['id']; ?>" type="button">
                    <i class="fas fa-times"></i>
                </button>
            <?php } ?>
        </div>
    </form>
</td>

                       </tr>
                            
                            <!-- Dynamic Modals -->
<div class="modal fade" id="rejectModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="approve_reject.php">
           <input type="hidden" name="page" value="dashboard"> 
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Rejection</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reject_id" value="<?php echo $res['id']; ?>">
          <div class="mb-3">
            <label for="reason<?php echo $res['id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $res['id']; ?>" name="reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $res['id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
                            
                            
                           <!-- Dynamic Block Modals -->
<div class="modal fade" id="blockModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="blockModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="approve_reject.php">
           <input type="hidden" name="page" value="dashboard"> 
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $res['id']; ?>">Reason for Block</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="reject_id" value="<?php echo $res['id']; ?>">
          <div class="mb-3">
            <label for="reason<?php echo $res['id']; ?>" class="form-label">Reason</label>
            <textarea class="form-control" id="reason<?php echo $res['id']; ?>" name="block_reason" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-danger" name="block" value="<?php echo $res['id']; ?>">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>                            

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
