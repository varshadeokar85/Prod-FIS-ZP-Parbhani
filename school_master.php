




<!DOCTYPE html>
<?php
include("include/sweetAlert.php")
?>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon.ico?v=1"
        type="image/x-icon" />
    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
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
            gap: 10px;
            /* Adds space between buttons */
        }
    </style>
    <style>
        /* For mobile devices (screen width 600px or less) */
        @media only screen and (max-width: 768px) {
            /* Styles specific to mobile */
            .submit {
                margin-left: 5% !important;
            }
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
                                <a href="#"> मास्टर </a>
                            </li>
                        </ul>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title"> शाळा तयार करा </div>
                                </div>
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM `schools` WHERE `id`='$unique_id'");
                                $fetrchDetail = mysqli_fetch_assoc($result);
                                $weekly_off = $fetrchDetail['weekly_off'];
                                ?>
                                <div class="card-body">
                                    <form action="addschoolmsterdb.php" method="POST" enctype="multipart/form-data">
                                    <?php if (isset($_GET['edit'])) { ?>
                                <input type="hidden" name="id" value="<?php echo $fetrchDetail['id']; ?>">
                                    <?php } ?>
                                        <div class="row" style="align-items: center">
                                        <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="taluka">तालुका </label>
                                                    <select class="form-select" id="taluka" name="taluka" value="<?php echo $fetrchDetail ? $fetrchDetail['taluka'] : ''; ?>required>
                                                        <option disabled selected value="">निवडा</option>
                                                        <?php
                                                        $query = mysqli_query($conn, "SELECT DISTINCT(taluka) FROM `taluka_villages`");
                                                        while ($row = mysqli_fetch_assoc($query)) {
                                                            $selected = ($row['taluka'] == $fetrchDetail['taluka']) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo  $row['taluka']; ?>" value="<?php echo  $row['taluka']; ?>" 
                                                            <?php echo $selected; ?>><?php echo $row['taluka']; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                           
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="udise_code">यूडाईस</label>
                                                    <input type="text" class="form-control" id="udise_code" name="udise_code" value="<?php echo $fetrchDetail['udise_code']; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="school_name">शाळेचे नाव</label>
                                                    <input type="name" class="form-control" id="school_name" name="school_name" value="<?php echo $fetrchDetail['school_name']; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="hos_name">मुख्याध्यापकाचे नाव</label>
                                                    <input type="name" class="form-control" id="hos_name" name="hos_name" value="<?php echo $fetrchDetail['hos_name']; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="hos_mobile_number">मुख्याध्यापकाचा मो. क्र.</label>
                                                    <input type="text" class="form-control" id="hos_mobile_number" name="hos_mobile_number" maxlength="10" value="<?php echo $fetrchDetail['hos_mobile_number'] ?? ''; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                                                <div class="form-group">
                                                    <label for="schoolType">शाळेचे प्रकार</label>
                                                    <input type="text" class="form-control" id="schoolType" name="schoolType" value="<?php echo $fetrchDetail['schoolType']; ?>" required>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6 col-lg-6"></div>
                                            <div class="col-md-6 col-lg-6" style="align-items: center;">
                                                <?php
                                                if (isset($_REQUEST['edit'])) { ?>
                                                    <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['unique_id']; ?>">Update</button>
                                                <?php
                                                } else {
                                                ?>
                                                    <center class="submit" style="margin-left:-107%;">
                                                        <button class="btn btn-success" name="submit" type="submit">Submit</button>
                                                    </center>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </form>

                                    <hr>
                                    <h4><b>शाळांची यादी</b></h4>
                                    <div class="table-responsive">
                                        <table id="schoolTable" class="display table table-bordered">
                                            <thead >
                                                <tr class="bg-primary">
                                                    <th>तालुका</th>
                                                    <th>यूडाईस</th>
                                                    <th>शाळेचे नाव</th>
                                                    <th>मुख्याध्यापकाचे नाव</th>
                                                    <th>मुख्याध्यापकाचा मो. क्र.</th>
                                                    <th>शाळेचे प्रकार</th>
                                                    <th>क्रिया</th>    

                                                </tr>   

                                            </thead>
                                            <tbody>
                                                <?php 
                                                $allschoolsQuery = mysqli_query($conn,"SELECT * FROM `schools`");
                                                while($row = mysqli_fetch_assoc($allschoolsQuery)){
                                                    ?>

                                                    <tr>
                                                    
                                                        <td><?php echo $row['taluka']; ?></td>
                                                        <td><?php echo $row['udise_code']; ?></td>
                                                        <td><?php echo $row['school_name']; ?></td>
                                                        <td><?php echo $row['hos_name']; ?></td>
                                                        <td><?php echo $row['hos_mobile_number']; ?></td>
                                                        <td><?php echo $row['schoolType'];?></td>
                                                        
                                                        <td class="action-buttons"> <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">बदल करा</a>
                                                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">हटवा</a>
                                                        </td>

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
        </div>
        <!--Footer-->
        <?php include('include/footer.php'); ?>
        <!--End Footer-->
    </div>
    <!--   Core JS Files   -->
    <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <script>
        $(document).ready(function() {
            // Initialize DataTable for basic table
            $("#basic-datatables").DataTable();
            // Multi-filter select initialization
            $("#multi-filter-select").DataTable({
                pageLength: 5,
                initComplete: function() {
                    this.api()
                        .columns()
                        .every(function() {
                            var column = this;
                            var select = $('<select class="form-select"><option value=""></option></select>')
                                .appendTo($(column.footer()).empty())
                                .on("change", function() {
                                    var val = $.fn.dataTable.util.escapeRegex($(this).val());
                                    column.search(val ? "^" + val + "$" : "", true, false).draw();
                                });
                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function(d, j) {
                                    select.append('<option value="' + d + '">' + d + "</option>");
                                });
                        });
                },
            });
            // Add Row functionality
            $("#add-row").DataTable({
                pageLength: 5
            });
        });
    </script>
    <script type="text/javascript" scr="js/jquery.js"></script>
    <!-- CSS links -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">
    <!-- JavaScript links -->
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.colVis.min.js"></script>
    <script>
        $(document).ready(function() {
            new DataTable('#example', {
                buttons: ['colvis']
            });
        });
    </script>
    <!-- <script>
    $(document).ready(function() {
        $('#schoolTable').DataTable({
            responsive: true,
            pageLength: 10
        });
    });
</script> -->
</body>
</html>