<!DOCTYPE html>
<?php 
include("include/sweetAlert.php");
include('include/conn.php');
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Nanded Club</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon" />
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
    <style>
      .text-button {
        font-size: 16px;
        color: #4CAF50; /* Green color for text */
        cursor: pointer; /* Makes it look clickable */
        text-decoration: underline;
        transition: color 0.3s ease;
      }

      .text-button:hover {
        color: #45a049;
      }
    </style>
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <?php include('include/sidebar.php'); ?>
      <!-- End Sidebar -->
      <div class="main-panel">
        <!-- Header-->
        <?php include('include/header.php'); ?>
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
                  <a href="#">Members list</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Members list</div>
                  </div>
<div class="card-body">
    <form action="memberList.php" method="POST">
        <div class="row">
    <div class="col-md-4 m-2">
                    <!-- Label and Dropdown for Selecting Member -->
<label for="name">Member Type</label>
<select name="type" id="type" class="form-control">
  <option value="" selected disabled>Select Type</option>
    <?php
    $type = $_POST['type'];
//    $type = isset($_POST['type']) ? $_POST['type'] : '';

     $queryType = mysqli_query($conn, "SELECT type FROM plan_details");
     while($fetchType = mysqli_fetch_assoc($queryType)) {
        ?>
    <option <?php if($type==$fetchType['type']){ echo "selected"; } ?> value="<?php echo $fetchType['type']; ?>"><?php echo $fetchType['type']; ?></option>
    <?php
     }
    
    ?>
  
</select>

<!-- Button to Show the Selected Member's Details -->
            </div><div class="col-md-2 d-flex align-items-center justify-content-center">
<button id="showButton" class="btn btn-success"style="width: 110px; background-color: #31ce36;">Show</button>
        </div>    
        </div>
        </form>
<!-- Section to Display the Member Details -->
<div id="member-details">
  <!-- Member details will be dynamically loaded here -->
</div>
<?php
// Include your database connection file
include('include/conn.php');

?>
   
    
<br>     <!--- code for entries start--->
                  <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Sr. No.</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>DOB</th>
                          <th>Address</th>
<!--                          <th>Unique ID</th>-->
                        <th>Mobile no</th>    
                        <th>membership type</th>    
<!--                        <th>amount</th>    -->
<!--                        <th>role</th>    -->
<!--                        <th>status</th>    -->
<!--                        <th>password</th>    -->
<!--                        <th>rejection_reason</th>  -->
<!--                        <th>created_datetime</th>    -->
                    
                             <th>End Date</th>    
<!--                      <th>Eod</th>    -->
                         <th>Remaining Days</th>  
                        </tr>
                      </thead>
<tbody>
  <?php 
    $sr = 1;
    if(!empty($type)){
        $condition = " AND membership_type='$type'";
    }
    echo "SELECT * FROM users WHERE role='Member' AND (status='Approved' || status='unblock') $condition";
    $queryData = mysqli_query($conn, "SELECT * FROM users WHERE role='Member' AND (status='Approved' || status='unblock') $condition");
    if (mysqli_num_rows($queryData) > 0) {
      while($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
<tr>
  <td class="text-center"><?php echo $sr++; ?></td>
  <td class="text-start"><?php echo $fetchData['name']; ?></td>
  <td class="text-start"><?php echo $fetchData['email_id']; ?></td>

  <?php
  // Format the DOB to 'DD-MM-YYYY'
  $dob_formatted = date("d-m-Y", strtotime($fetchData['dob']));  // Converts to DD-MM-YYYY format
  ?>
  <td class="text-start"><?php echo $dob_formatted; ?></td>  <!-- Formatted DOB -->

  <td class="text-start"><?php echo $fetchData['address']; ?></td>
  <td class="text-end"><?php echo $fetchData['mobile_no']; ?></td>

  <?php
  // Assuming you're displaying other member details here
  ?>
  
  <?php
  // Assuming you already have the query to fetch the plan details
  $query = mysqli_query($conn, "SELECT * FROM plan_details WHERE id = '{$fetchData['membership_type']}'");
  $row = mysqli_fetch_assoc($query);

  // Get today's date
  $today = date("Y-m-d");

  // Get the 'v_to' date (assuming 'v_to' is in the 'YYYY-MM-DD' format)
  $v_to = $fetchData['v_to'];

  // Format the 'v_to' (end date) to 'DD-MM-YYYY'
  $end_date_formatted = date("d-m-Y", strtotime($v_to));  // Converts to DD-MM-YYYY format
  ?>

  <td class="text-start"><?php echo $row['type']; ?></td>
  <td class="text-start"><?php echo $end_date_formatted; ?></td> <!-- Formatted End Date -->
  
  <?php
  // Convert today's date and 'v_to' to DateTime objects
  $start = new DateTime($today);
  $end = new DateTime($fetchData['v_to']);

  // Calculate the difference between today's date and 'v_to'
  $interval = $start->diff($end);

  // Get the number of remaining days (including both the start and end date)
  $remainingDays = $interval->days + 1;  // Adding 1 to include the start date

  // Output the results with conditional styling for Remaining Days
  ?>
  <td class="text-start">
    <?php
    // If remaining days are less than 0 (Expired), display "Expired"
    if ($fetchData['v_to'] < $today) {
        echo "<strong style='color:red;'>Expired</strong>";  // "Expired" in red
    } elseif ($remainingDays < 15) {
        echo "<strong style='color:red; font-weight:bold;'>$remainingDays Days</strong>";  // Red and bold for days less than 15
    } else {
        echo "<strong>$remainingDays Days</strong>";  // Normal font for days 15 or more
    }
    ?>
      
</td>

 
</tr>
  <?php 
      }
    } else {
      echo "<tr><td colspan='8' style='text-align:center'>No data available</td></tr>";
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
<!-- Footer-->
        <?php include('include/footer.php'); ?>
      </div>
    </div>

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>
    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable();
      });
    </script>
   
</body>
</html>