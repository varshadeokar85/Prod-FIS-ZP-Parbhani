<?php 
session_start();
  include('include/conn.php'); 

?>
<!DOCTYPE html>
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
            <h3 class="fw-bold mb-3">Dashboard</h3>
            <div class="row">
              <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-primary card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-5">
                        <div class="icon-big text-center">
                          <i class="fas fas fa-bus-alt"></i>
                          <!-- <i class="fas fa-user-check"></i> -->
                          
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                            <a href="tourDwonTracking.php?tour=today"> 
                            <?php
                            $today = date("Y-m-d 00:00:00");
                            $today1 = date("Y-m-d 23:59:59");
                          
                            $queryMembers = mysqli_query($conn,"SELECT COUNT(tourId) as 'cnt' FROM empTourEntry WHERE '$today' BETWEEN DATE(StartDateTime) AND DATE(EndDateTime)");
                            $fetchMembers = mysqli_fetch_assoc($queryMembers);
                            ?>
                          <p class="card-category"> आजचे दौरे</p>
                          <h4 class="card-title"><?php echo $fetchMembers['cnt']; ?></h4>
                                </a>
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
                          <i class="fas fa-bus"></i>
                        </div>
                      </div>
                      <div class="col-7 col-stats">
                        <div class="numbers">
                            <a href="tourDwonTracking.php?tour=completed"> 
                            <?php
                            $queryStaff = mysqli_query($conn,"SELECT COUNT(tourId) as 'cnt' FROM empTourEntry WHERE DATE(EndDateTime) < '$today'  ");
                            $fetchStaff = mysqli_fetch_assoc($queryStaff);
                            ?>
                          <p class="card-category">पूर्ण झालेले दौरे</p>
                          <h4 class="card-title"><?php echo $fetchStaff['cnt']; ?></h4>
                            </a>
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
                          <i class="fas fa-bus"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">
                            <a href="tourDwonTracking.php?tour=upcomeing">
                            <?php
                            $queryMreq = mysqli_query($conn,"SELECT COUNT(tourId) as 'cnt' FROM empTourEntry WHERE DATE(StartDateTime) > '$today'  ");
                            $fetchMreq = mysqli_fetch_assoc($queryMreq);
                            ?>
                          <p class="card-category"> येणारे दौरे</p>
                          <h4 class="card-title"><?php echo $fetchMreq['cnt']; ?></h4>
                                </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                 <div class="col-sm-6 col-6 col-md-3">
                <div class="card card-stats card-danger card-round">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-3">
                        <div class="icon-big text-center">
                          <i class="fas fa-bus"></i>
                        </div>
                      </div>
                      <div class="col-9 col-stats">
                        <div class="numbers">
                            <a href="tourDwonTracking.php?tour=Rejected">
                            <?php
                            $from = date('Y-m-01 00:00:00');
                            $to = date('Y-m-31 23:59:59');
                            
                            $queryExpense = mysqli_query($conn,"SELECT COUNT(tourId) as 'cnt' FROM empTourEntry WHERE status='Rejected'  ");
                            $fetchExpense = mysqli_fetch_assoc($queryExpense);
                            ?>
                          <p class="card-category">नाकारलेले दौरे</p>
                          <h4 class="card-title"><?php if(empty($fetchExpense['cnt']) || $fetchExpense['cnt']=='0'){ echo '0'; }else{ echo $fetchExpense['cnt']; } ?> </h4>
                            </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Card With Icon States Color -->
        
             <!-- Row Card No Padding -->
    
          <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="card card-stats card-round">
                     <div class="card-header">
                    <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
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
<!--        <th>Tour Id</th>-->
        <th>कर्मचारी नाव</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>तारीख(सुरुवात)</th>
        <th>तारीख(समाप्त)</th>
        <th>वाहतुकीचा प्रकार</th>
        <th> निवास आवश्यकता</th>
        <th>अंदाजित खर्च</th>
        <th>Advance Requested</th>
        <th>स्थिती</th>
        <th>Action</th>
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                            <th>Sr.no</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </tfoot>
-->
                        <tbody>
                         
                      <?php 
                  $i =1;
                  $query = mysqli_query($conn, "SELECT * FROM empTourEntry ORDER BY 
    CASE 
        WHEN status = 'Pending' THEN 1
        WHEN status = 'Approved' THEN 2
        WHEN status = 'Rejected' THEN 3
        ELSE 4 
    END,
    id DESC
LIMIT 10") or die($conn->error);
                  while ($res = mysqli_fetch_assoc($query)) {
                    $query1 = mysqli_query($conn, "SELECT full_name FROM users WHERE department !='Admin' AND unique_id='{$res['EmployeeID']}' ") or die($conn->error); 
                    $res1 = mysqli_fetch_assoc($query1);
                  ?>
                 
                    <tr>
                      <td class="text-center"><?php echo $i++; ?></td>
                <!--    <td class="text-start"><?php echo $res['tourId']; ?></td>    -->
                    <td class="text-end"><?php echo $res1['full_name']; ?></td>
                     <td class="text-end"><?php echo $res['Destination']; ?></td>    
                    <td class="text-start"><?php echo $res['PurposeofVisit']; ?></td>
                  <td class="text-start">
                    <?php 
                    echo date("d-m-Y h:i A", strtotime($res['StartDateTime'])); 
                    ?>
                </td>
                <td class="text-start">
                    <?php 
                    echo date("d-m-Y h:i A", strtotime($res['EndDateTime'])); 
                    ?>
                </td>
                    <td class="text-end"><?php echo $res['ModeofTransportation']; ?></td>
                    <td class="text-start"><?php echo $res['AccommodationRequired']; ?></td>
                    <td class="text-start"><?php echo $res['EstimatedCost']; ?></td>
                    <td class="text-end"><?php echo $res['AdvanceRequested']; ?></td>
                  <td class="text-start <?php echo ($res['status'] == 'Approved') ? 'text-success' : (($res['status'] == 'Rejected') ? 'text-danger' : 'text-warning'); ?>">
                    <?php echo $res['status']; ?>
                    <?php if ($res['status'] == 'Rejected'): ?>
                        <br>
                        <small class="text-danger mt-2" style="text-wrap: auto;">
                            <p style="color:black">(Reason : <?php echo htmlspecialchars($res['rejection_reason'], ENT_QUOTES, 'UTF-8'); ?>)</p>
                        </small>
                    <?php endif; ?>
                </td>
                
                
                
                <td class="text-start">
                    <form action="approval.php" method="post">
                      <div class="d-inline-flex">
                    <?php if ($res['status'] == "Approved") { ?>
                        <button class="btn btn-danger rejectBtn" value="<?php echo $res['id']; ?>" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $res['id']; ?>" type="button">
                            <i class="fas fa-times"></i>
                        </button>
                    <?php } else if ($res['status'] == "Rejected") { ?>
                        <div class="d-flex flex-column">
                            <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']."-".$res['unique_id']; ?>">
                                <i class="fas fa-check"></i>
                            </button>
                
                        </div>
                    <?php } else { ?>
                        <button class="btn btn-success mx-2" type="submit" name="approve" title="Approve" value="<?php echo $res['id']."-".$res['unique_id']; ?>">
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
                      <form method="POST" action="approval.php">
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
                          <button type="submit" class="btn btn-danger" name="reject" value="<?php echo $res['id']."-".$res['unique_id']; ?>">Submit</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                                            
                                            
                                           <!-- Dynamic Block Modals -->
                <div class="modal fade" id="blockModal<?php echo $res['id']; ?>" tabindex="-1" aria-labelledby="blockModalLabel<?php echo $res['id']; ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form method="POST" action="approval.php">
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
