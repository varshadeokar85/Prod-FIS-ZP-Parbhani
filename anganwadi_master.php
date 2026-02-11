<!DOCTYPE html>
<?php
// Start the session to use $_SESSION variables
session_start();

// Connection should be included early for fetching data
include("include/conn.php"); // Make sure this path is correct and $conn is established
include("include/sweetAlert.php"); // Include SweetAlert functions if needed here
?>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>अंगणवाडी मास्टर</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Include jQuery BEFORE DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [ "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() { sessionStorage.fonts = true; },
        });
    </script>
    <!-- CSS Files -->
    <?php include('include/links.php'); ?>
    <style>
        .action-buttons { display: inline-flex; gap: 5px; /* Reduced gap */ }
        .btn { padding: 5px 10px; font-size: 0.85rem;} /* Smaller buttons */
        .edit-btn { background-color: #ffc107; border-color: #ffc107; color: #000; }
        .delete-btn { background-color: #dc3545; border-color: #dc3545; color: #fff; }
        .delete-btn:hover { background-color: #c82333; border-color: #bd2130; }
        .edit-btn:hover { background-color: #e0a800; border-color: #d39e00; }
        th, td { text-align: center; vertical-align: middle; }
        @media only screen and (max-width: 768px) {
            .submit-button-container { text-align: center !important; margin-left: 0 !important; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include('include/sidebar.php'); ?>
        <!-- End Sidebar -->
        <div class="main-panel">
            <!-- Header -->
            <?php include('include/header.php'); ?>
            <!-- End Header -->
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                         <ul class="breadcrumbs" style="margin-left :0px;padding-left :8px">
                            <li class="nav-home"> <a href="adminDashboard.php"> <i class="icon-home"></i> </a> </li>
                            <li class="separator"> <i class="icon-arrow-right"></i> </li>
                            <li class="nav-item"> <a href="anganwadi_master.php"> अंगणवाडी मास्टर </a> </li> <!-- Link back to self -->
                        </ul>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <?php

                                // --- Handle form submission for inserting data ---
                                if (isset($_POST['submit'])) {
                                    $taluka = $_POST['taluka'];
                                    $anganwadi_name = $_POST['anganwadi_name'];
                                    $anganwadi_number = $_POST['anganwadi_number'];
                                    $sevika_name = $_POST['sevika_name'];
                                    $status = $_POST['status'];
                                    $sevika_mobile_number = $_POST['sevika_mobile_number'];

                                    // Use prepared statements to prevent SQL injection
                                    $stmt = $conn->prepare("INSERT INTO `anganwadi`(`taluka`, `anganwadi_name`, `anganwadi_number`, `sevika_name`, `status`, `sevika_mobile_number`) VALUES (?, ?, ?, ?, ?, ?)");
                                    $stmt->bind_param("ssssss", $taluka, $anganwadi_name, $anganwadi_number, $sevika_name, $status, $sevika_mobile_number);

                                    if ($stmt->execute()) {
                                        echo "<script>alert('Record inserted successfully'); window.location.href='anganwadi_master.php';</script>";
                                    } else {
                                        
                                        echo "<script>alert('Error inserting record: " . $stmt->error . "');</script>";
                                    }

                                    $stmt->close();
                                }

                                // --- Fetch data for editing ---
                                $editData = null; // Initialize as null
                                $isEditMode = isset($_REQUEST['edit']) && !empty($_REQUEST['edit']); // Check if editing

                                if ($isEditMode) {
                                    // Sanitize the input ID
                                    $id_to_edit = mysqli_real_escape_string($conn, $_REQUEST['edit']);
                                    // Fetch from the CORRECT table ('anganwadi') using the CORRECT id column ('id')
                                    $queryDetail = mysqli_query($conn, "SELECT * FROM anganwadi WHERE id='$id_to_edit'");
                                    if ($queryDetail && mysqli_num_rows($queryDetail) > 0) {
                                        $editData = mysqli_fetch_assoc($queryDetail); // Store fetched data
                                    } else {
                                        // Optional: Show a message if the ID wasn't found
                                        echo "<script>console.error('Edit Error: Record with ID " . htmlspecialchars($id_to_edit) . " not found.');</script>";
                                    }
                                }

                                // --- Handle form submission for updating data ---
                                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Update'])) {
                                    $id_to_update = mysqli_real_escape_string($conn, $_POST['Update']);
                                    $taluka = mysqli_real_escape_string($conn, $_POST['taluka']);
                                    $anganwadi_name = mysqli_real_escape_string($conn, $_POST['anganwadi_name']);
                                    $anganwadi_number = mysqli_real_escape_string($conn, $_POST['anganwadi_number']);
                                    $sevika_name = mysqli_real_escape_string($conn, $_POST['sevika_name']);
                                    $status = mysqli_real_escape_string($conn, $_POST['status']);
                                    $sevika_mobile_number = mysqli_real_escape_string($conn, $_POST['sevika_mobile_number']);

                                    // Update the record in the database
                                    $updateQuery = "UPDATE anganwadi SET 
                                        taluka='$taluka', 
                                        anganwadi_name='$anganwadi_name', 
                                        anganwadi_number='$anganwadi_number', 
                                        sevika_name='$sevika_name', 
                                        status='$status', 
                                        sevika_mobile_number='$sevika_mobile_number' 
                                        WHERE id='$id_to_update'";

                                    if (mysqli_query($conn, $updateQuery)) {
                                        echo "<script>alert('Record updated successfully'); window.location.href='anganwadi_master.php';</script>";
                                    } else {
                                        echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>";
                                    }
                                }
                                // --- End Fetch and Update data ---

                                //-----------Delete the data from id-------------

                                if (isset($_REQUEST['delete']) && !empty($_REQUEST['delete'])) {
                                    $id_to_delete = mysqli_real_escape_string($conn, $_REQUEST['delete']);
                                    $sqlDelete = "DELETE FROM `anganwadi` WHERE `id` = '$id_to_delete'";
                                    $queryDelete = mysqli_query($conn, $sqlDelete);
                                    if ($queryDelete) {
                                        echo "<script>alert('Record deleted successfully'); window.location.href='anganwadi_master.php';</script>";
                                    } else {
                                        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
                                    }
                                
                                }


                                ?>
                                <div class="card-header">
                                     <!-- Dynamic Title -->
                                    <div class="card-title"><?php echo $isEditMode ? 'अंगणवाडी मास्टर अपडेट करा' : 'अंगणवाडी मास्टर तयार करा'; ?></div>
                                </div>
                                <div class="card-body">
                                    <!-- Form still points to the external processing file -->
                                    <form action="anganwadi_master.php" method="POST">
                                        <div class="row" style="align-items: center">
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="taluka">तालुका</label>
                                                    <select class="form-select" id="taluka" name="taluka" required>
                                                        <option value="" disabled <?php echo (!$isEditMode) ? 'selected' : ''; ?>>निवडा</option>
                                                        <?php
                                                        
                                                        $talukaQuery = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM `anganwadi` WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka");
                                                        // Or use taluka_villages if it's the master list of talukas
                                                        // $talukaQuery = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM `taluka_villages` ORDER BY taluka");
                                                        if ($talukaQuery) {
                                                            while ($row = mysqli_fetch_assoc($talukaQuery)) {
                                                                // Check if editing AND if the current row's taluka matches the edit data's taluka
                                                                $selected = ($isEditMode && $editData && $row['taluka'] == $editData['taluka']) ? 'selected' : '';
                                                                echo '<option value="' . htmlspecialchars($row['taluka']) . '" ' . $selected . '>' . htmlspecialchars($row['taluka']) . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="anganwadi_name">अंगणवाडी नाव</label>
                                                    <input type="text" class="form-control" id="anganwadi_name" name="anganwadi_name" value="<?php echo htmlspecialchars($editData['anganwadi_name'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="anganwadi_number">अंगणवाडी क्र.</label>
                                                    <input type="text" class="form-control" id="anganwadi_number" name="anganwadi_number" value="<?php echo htmlspecialchars($editData['anganwadi_number'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="sevika_name">अंगणवाडी सेविकेचे नाव</label>
                                                    <input type="text" class="form-control" id="sevika_name" name="sevika_name" value="<?php echo htmlspecialchars($editData['sevika_name'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                             <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="status">स्थिती</label>
                                                     
                                                     <select class="form-select" id="status" name="status" required>
                                                        <option value="" disabled <?php echo (!$isEditMode || empty($editData['status'])) ? 'selected' : ''; ?>>निवडा</option>
                                                        <option value="Active" <?php echo ($isEditMode && $editData && $editData['status'] == 'Active') ? 'selected' : ''; ?>>Active/सक्रिय</option>
                                                        <option value="Inactive" <?php echo ($isEditMode && $editData && $editData['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive/निष्क्रिय</option>
                                                        
                                                    </select>
                                                    <!-- Or Text Input: -->
                                                    <!-- <input type="text" class="form-control" id="status" name="status" value="<?php echo htmlspecialchars($editData['status'] ?? ''); ?>" required> -->
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="sevika_mobile_number">सेविकेचा मो. क्र.</label>
                                                    <input type="text" class="form-control" id="sevika_mobile_number" name="sevika_mobile_number" maxlength="10" pattern="\d{10}" title="10 digit mobile number" value="<?php echo htmlspecialchars($editData['sevika_mobile_number'] ?? ''); ?>" required>
                                                </div>
                                            </div>

                                            <!-- Button Area -->
                                            <div class="col-md-12 col-lg-12 mt-3 text-center submit-button-container">
                                                <?php if ($isEditMode && $editData) : ?>
                                                    
                                                    <button class="btn btn-warning" name="Update" type="submit" value="<?php echo htmlspecialchars($editData['id']); ?>">Update Record</button>
                                                    
                                                    <a href="anganwadi_master.php" class="btn btn-secondary">Cancel</a>
                                                <?php else : ?>
                                                    
                                                     <button class="btn btn-success" name="submit" type="submit">Submit</button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Data Display Table -->
                     <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">अंगणवाडी यादी</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <!-- Use a unique ID for the table -->
                                        <table id="anganwadi-table" class="display table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>तालुका</th>
                                                    <th>अंगणवाडी नाव</th>
                                                    <th>अंगणवाडी क्र.</th>
                                                    <th>सेविकेचे नाव</th>
                                                    <th>सेविकेचा मो. क्र.</th>
                                                    <th>स्थिती</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Fetch all data for the table display
                                                
                                                if (!$conn) { include("include/conn.php"); } 
                                                $query_all = "SELECT * FROM anganwadi"; 
                                                $result_all = mysqli_query($conn, $query_all);
                                                $total_rows = $result_all ? mysqli_num_rows($result_all) : 0;

                                                if ($total_rows > 0) {
                                                    $srNo = 1;
                                                    while ($data = mysqli_fetch_assoc($result_all)) {
                                                        echo "<tr>
                                                            <td>" . $srNo++ . "</td>
                                                            <td>" . htmlspecialchars($data['taluka']) . "</td>
                                                            <td>" . htmlspecialchars($data['anganwadi_name']) . "</td>
                                                            <td>" . htmlspecialchars($data['anganwadi_number']) . "</td>
                                                            <td>" . htmlspecialchars($data['sevika_name']) . "</td>
                                                            <td>" . htmlspecialchars($data['sevika_mobile_number']) . "</td>
                                                            <td>" . htmlspecialchars($data['status']) . "</td>
                                                            <td>
                                                                <div class='action-buttons'>
                                                                   
                                                                    <a href='anganwadi_master.php?edit=" . $data['id'] . "' class='btn btn-sm edit-btn' title='Edit'><i class='fa fa-edit'></i></a>
                                                                    
                                                                    <a href='anganwadi_master.php?delete=" . $data['id'] . "' class='btn btn-sm delete-btn' title='Delete' onclick='return confirm(\"Are you sure you want to delete this record?\");'><i class='fa fa-trash'></i></a>
                                                                </div>
                                                            </td>
                                                        </tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='8' class='text-center'>No records found</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Data Display Table -->

                </div><!-- page-inner -->
            </div><!-- container -->

            <!-- Footer -->
            <?php include('include/footer.php'); ?>
            <!-- End Footer -->
        </div> <!-- main-panel -->
    </div> <!-- wrapper -->

    <!-- Core JS Files -->
    <?php include('include/scripts.php'); ?>
    <!-- End Core JS Files -->

    <!-- DataTables & Buttons JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.print.min.js"></script>
    <!-- DataTables Initialization -->
    <script>
        $(document).ready(function() {
            // Initialize the DataTable
            $('#anganwadi-table').DataTable({ // Use the correct table ID
                 // Uncomment and configure buttons if needed
                 // dom: 'Bfrtip',
                 // buttons: [
                 //     'copy', 'csv', 'excel', 'pdf', 'print', 'colvis'
                 // ]
            });
        });
    </script>

   
</body>
</html>