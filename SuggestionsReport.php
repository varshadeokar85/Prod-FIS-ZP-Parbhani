<?php 
include("include/sweetAlert.php");
include('include/conn.php');
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Shift Allocation</title>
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
                  <a href="#">Feedback/Suggestions</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Feedback/Suggestions Report</div>
                  </div>
                    <div class="card-body">
   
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
                          <th>Title</th>
                          <th>Description</th>
                          
                             
<!--                        <th>amount</th>    -->
<!--                        <th>role</th>    -->
<!--                        <th>status</th>    -->
<!--                        <th>password</th>    -->
<!--                        <th>rejection_reason</th>  -->
<!--                        <th>created_datetime</th>    -->
                        </tr>
                      </thead>
                      <tbody>
                        <?php  
$sr = 1; 

// Check if $type is not empty and adjust the query accordingly

    // If $type is empty, just filter by $id
    $queryData = mysqli_query($conn, "SELECT title,designation,users.name FROM suggestions JOIN users ON suggestions.user_id=users.unique_id ");


// Check if the query returned any rows
if (mysqli_num_rows($queryData) > 0) {
    // Fetch and display data
    while($fetchData = mysqli_fetch_assoc($queryData)) {
        ?>
        <tr>
            <td><?php echo $sr++; ?></td>
              <td><?php echo htmlspecialchars($fetchData['name']); ?></td>
            <td><?php echo htmlspecialchars($fetchData['title']); ?></td>
            <td><?php echo htmlspecialchars($fetchData['designation']); ?></td>
          
        </tr>
        <?php 
    }
} else {
    // If no data was found, display a message
    echo "<tr><td colspan='4'>No data available</td></tr>";
}
?>

                          <!--- code for entries end--->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
              </div></div>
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
