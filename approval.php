
<?php
session_start();
if (empty($_SESSION['role'])) {
// header("location:login.php");
//    exit();
} 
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
<?php
include('include/conn.php');
include('include/sweetAlert.php');



?>

<?php

if(isset($_POST['approve'])) {
    
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');
$id = explode("-",$_POST['approve']);
$ids = $id[0];
$unique = $id[1];


$query = mysqli_query($conn,"Update empTourEntry set status='Approved'  where id='$ids'") or die($conn->error);
       

 if ($query) {
     echo '<script>sweetalert("डेटा यशस्वीरित्या अपडेट केला गेला आहे.","approval.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approval.php","");</script>';
    }
}

      
      

if(isset($_POST['reject'])) {
include('include/sweatAlert.php');
include('smtp/PHPMailerAutoload.php');    
$id = explode("-",$_POST['reject']);
    $ids = $id[0];
$unique = $id[1];
$reason = $_POST['reason'];    
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update empTourEntry set status='Rejected',rejection_reason='$reason' where id='$ids'") or die("ERROR 50");
    
    
 if ($query) {

     echo '<script>sweetalert("टूर एंट्री यशस्वीपणे हटवली गेली.","approval.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approval.php","");</script>';
    }
}
       
?>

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
 table {
    table-layout: auto; /* Allows automatic column width adjustment */
    width: 100%; /* Ensures table spans the container width */
  }
  table th, table td {
    white-space: nowrap; /* Prevents text from wrapping */
    overflow: hidden; /* Hides overflow text */
   
  }
  td {
    max-width: 150px; /* Adjust as needed for specific columns */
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
<!--    End Header-->
        <div class="container">
         <div class="page-inner">
            <div class="page-header">
              <h3 class="fw-bold mb-3"></h3>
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
                  <a href="#">टूर मंजूर/नाकारणे</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">टूर मंजूर/नाकारणे</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                    <table id="example" class="display responsive nowrap" style="width:100%">
  <thead>
    <tr>
        <th>अ.क्र.</th>
<!--        <th>Tour Id</th>-->

        <th>विभाग</th>
        <th>कार्यालय</th>
        <th>कर्मचारीचे नाव</th>
        <th>भेटीचे ठिकाण</th>
        <th>भेटीचा उद्देश</th>
        <th>तारीख(सुरुवात)</th>
        <th>तारीख(समाप्त)</th>
        <th>वाहतुकीचा प्रकार</th>
        <th> राहण्याची सोय? </th>
        <th>अंदाजित खर्च</th>
        <th>मिळालेली रक्कम</th>
        <th>Activities</th>
        <th>स्थिती</th>
        <th>Action</th>
      </tr>
  </thead>
<!--
  <tfoot>
    <tr>
      <th>Sr.no</th>
      <th>Name</th>
      <th>Mobile No</th>
      <th>Facility Type</th>
      <th>Amount</th>
      <th>From Date</th>
      <th>To Date</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </tfoot>
-->
  <tbody>
    <?php 
     
      
    $i = 1;
    $query = mysqli_query($conn, "SELECT * FROM empTourEntry ORDER BY 
    CASE 
        WHEN status = 'Pending' THEN 1
        WHEN status = 'Approved' THEN 2
        WHEN status = 'Rejected' THEN 3
        ELSE 4 
    END") or die($conn->error);
    while ($res = mysqli_fetch_assoc($query)) {
      
      $query1 = mysqli_query($conn, "SELECT full_name,department, office FROM users WHERE department !='Admin' AND unique_id='{$res['EmployeeID']}' ") or die($conn->error); 
      $res1 = mysqli_fetch_assoc($query1);
   
    ?>
    <tr>
      <td class="text-center"><?php echo $i++; ?></td>
<!--    <td class="text-start"><?php echo $res['tourId']; ?></td>    -->
    <td class="text-end"><?php echo $res1['department']; ?></td>
    <td class="text-end"><?php echo $res1['office']; ?></td>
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
    <td class="text-end"><?php
    $query_count = mysqli_query($conn,"SELECT tourId FROM tourActivity WHERE tourId='{$res['tourId']}' ");
    $fetch_count = mysqli_num_rows($query_count);
     if($fetch_count > 0){
      echo  "<a href='tourActvityReport.php?tourId=".$res['tourId']."&page=approval.php' class='btn btn-success me-1'>Activities</a>";
     }else{
      echo "-";
     }
      ?></td>
 <td class="text-start ">
                    <span class="badge <?php echo ($res['status'] == 'Approved') ? 'badge-success' : (($res['status'] == 'Rejected') ? 'badge-danger' : 'badge-warning'); ?>">
                    <?php echo $res['status']; ?>
                  </span>
                    <?php if ($res['status'] == 'Rejected'): ?>
                        <br>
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

    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

    

    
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

