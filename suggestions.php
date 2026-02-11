<?php
// Include necessary files at the top
include('include/conn.php');
include('include/links.php');
//include('include/sidebar.php');
//include('include/header.php');

// Fetch suggestion details if editing
$suggestionDetail = null;
if (isset($_REQUEST['id'])) {
    $stmt = $conn->prepare("SELECT * FROM suggestions WHERE id = ?");
    $stmt->bind_param('i', $_REQUEST['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $suggestionDetail = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Feedback & Suggestions</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon">
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () {
                sessionStorage.fonts = true;
            }, 
        });
    </script>
</head>
<body>
    <div class="wrapper"> <!-- Sidebar -->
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
                                <a href="memberDashboard.php"><i class="icon-home"></i></a>
                            </li>
                            <li class="separator"><i class="icon-arrow-right"></i></li>
                            <li class="nav-item"><a href="#">Feedback & Suggestions</a></li>
                        </ul>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Feedback & Suggestions</div>
                                </div>
                                <div class="card-body">
                                    <form action="suggestionDB.php" method="POST">
                                        <div class="row">
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">


                                                    <label for="title">Title</label>
                                                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($suggestionDetail['title'] ?? '') ?>"required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-6 mb-2">
                                                <div class="form-group">
                                                <label for="title">Description</label>
                                                    <div class="input-group">
                                                   
                                                    <span class="input-group-text">Designation</span>
                                                    <textarea class="form-control" aria-label="With textarea" id="designation" name="designation" required><?php echo $suggestionDetail['designation'] ?></textarea>
                                                </div>
                                                </div>
                                                </div>
                                           
                                            <div class="col-md-12 col-lg-12" style="text-align :center">
                                                <?php if (isset($_REQUEST['id'])): ?>
                                                    <button class="btn btn-success" name="update" type="submit" value="<?= $suggestionDetail['id']; ?>">Update</button>
                                                <?php else: ?>
                                                    <button class="btn btn-success" name="submit" type="submit">Submit</button>
                                                <?php endif; ?>
                                            </div>
                                        </div> </form>
                                                </div>
                                   
                                </div>
                            </div>
                        </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Feedback & Suggestions</div>
                        </div>
                        <div class="card-body">
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
<!--                                        <th>ID</th>-->
                                        <th>Title</th>
                                        <th>Description</th>
<!--
                                        <th>User Id</th>
                                        <th>Date Time</th>
-->
                                        <th style="width: 115.25px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM suggestions WHERE user_id='{$_SESSION['unique_id']}' ";
                                    $result = mysqli_query($conn, $query);
                                    $sr = 1;
                                    while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $sr++; ?></td>
                                           
                                            <td><?= htmlspecialchars($row['title']); ?></td>
                                            <td><?= htmlspecialchars($row['designation']); ?></td>
                                            
                                            <td>
<!--
                                                <a href="suggestions.php?edit&id=<?= $row['id']; ?>">
                                                    <button class="btn btn-success"><i class="fas fa-edit"></i></button>
                                                </a>
-->
                                                <a onclick="deleteFun('suggestionDB.php?delete&id=<?= $row['id']; ?>')">
                                                    <button class="btn btn-danger"><i class="fas fa-trash-alt"></i></button>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
          
    
                    </div></div></div>

           <!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
    <?php include('include/scripts.php'); ?>

    <script>
        $(document).ready(function () {
            $("#basic-datatables").DataTable();
        });
    </script>
</body>
</html>
