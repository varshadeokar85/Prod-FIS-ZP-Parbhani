<!DOCTYPE html>
<?php
session_start();

// --- Get Filters from URL ---
$filterType = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filterTaluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
$filterInspector = isset($_GET['inspection_officer']) ? $_GET['inspection_officer'] : '';

include("include/sweetAlert.php");
include('include/conn.php');

// --- Build WHERE clause ---
$whereClause = "";
$today = date("Y-m-d");

// 1.  User-based filtering (Admin vs. Regular User)
$Role = $_SESSION['role'] ?? '';
$Username = $_SESSION['username'] ?? '';
$SystemRole = $_SESSION['system_role'] ?? '';
$UserId = $_SESSION['user_id'] ?? '';
$Name = $_SESSION['name'] ?? '';
$UserLevel = $_SESSION['level'] ?? 0;

$whereConditions = [];

// Apply user filter only if NOT admin and user ID is available
if ($SystemRole == "" || $UserLevel == 1 ||$UserLevel == 2) { // Admin/CEO
    $whereConditions[] = "sv.inspection_officer IS NOT NULL AND sv.inspection_officer != ''"; // Sees all assigned
} else { // Regular user
    if (!empty($UserId)) {
        $safeUserId = mysqli_real_escape_string($conn, $UserId);
        $whereConditions[] = "sv.inspection_officer = '$safeUserId'"; // Sees only their own
    } else {
        $whereConditions[] = "1 = 0"; // Non-admin with no ID sees nothing
    }
}

//redirection logic
//logic for redirection::
if($SystemRole == 'hod'){
 $backUrl = $SystemRole.'Dashboard.php'; // default fallback

}else{
     $backUrl = 'adminDashboard.php'; // default fallback

   
}


// 2. Apply additional filters
$additionalFilters = [];

// Date/Status Filter
switch ($filterType) {
    case 'today':
        $additionalFilters[] = "DATE(sv.inspection_date) = '$today'";
        break;
    case 'completed':
        $additionalFilters[] = "sv.status = 'Completed'";
        break;
    case 'upcoming':
        $additionalFilters[] = "DATE(sv.inspection_date) > '$today' AND (sv.status IS NULL OR sv.status != 'Completed')";
        break;
    case 'incomplete':
        $additionalFilters[] = "DATE(sv.inspection_date) <= '$today' AND (sv.status IS NULL OR sv.status != 'Completed')";
        break;
    // 'all' or default: No additional date/status filter needed
}

if (!empty($filterTaluka)) {
  $safeFilterTaluka = mysqli_real_escape_string($conn, $filterTaluka);
  $additionalFilters[] = "sv.taluka = '$safeFilterTaluka'";
}
// echo $SystemRole;
if ($SystemRole == 'Admin' && !empty($filterInspector)) {
  $safeFilterInspector = mysqli_real_escape_string($conn, $filterInspector);
  $additionalFilters[] = "sv.inspection_officer = '$safeFilterInspector'";
}

if (!empty($whereConditions)) {
    $whereClause = "WHERE " . implode(" AND ", $whereConditions);
    if (!empty($additionalFilters)) {
      $whereClause .= " AND " . implode(" AND ", $additionalFilters);
    }
} else {
  if (!empty($additionalFilters)) {
    $whereClause = "WHERE " . implode(" AND ", $additionalFilters);
  }
}




?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>शाळेची माहिती</title>
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- REQUIRED CSS -->
    <?php include('include/links.php'); ?>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* General Table Styles */
        table.dataTable {
            width: 100% !important;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse !important;
        }
        table.dataTable th, table.dataTable td {
            padding: 8px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            vertical-align: middle;
            font-size: 0.875rem; /* 14px */
             white-space: normal; /* Allow text wrapping */
             word-wrap: break-word; /* Break long words */
        }
        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
             white-space: nowrap; /* Keep headers on one line */
        }
         /* Make Action column header not sortable */
        table.dataTable thead th:last-child {
            cursor: default;
        }
        table.dataTable tbody tr:nth-child(even) { background-color: #f9f9f9; }
        table.dataTable tbody tr:hover { background-color: #f1f1f1; }

        /* DataTables Controls Wrapper */
        .dataTables_wrapper .dt-controls-row {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping on smaller screens */
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            gap: 10px; /* Add some space between elements */
        }

        /* Length (Show Entries) */
        .dataTables_wrapper .dataTables_length {
           order: 1; /* Position on the left */
        }

        /* Buttons (Export) */
         .dataTables_wrapper .dt-buttons {
           order: 2; /* Position after length */
           flex-grow: 1; /* Allow buttons to take available space */
           text-align: left; /* Align buttons left */
           margin-bottom: 0; /* Remove default bottom margin */
         }
         .dt-buttons button.dt-button, /* Target button elements */
         .dt-buttons a.dt-button { /* Target anchor elements if used */
             margin: 0 2px 5px 2px !important; /* Add bottom margin for wrapping, use !important if needed */
             padding: 0.375rem 0.75rem !important;
             font-size: 0.875rem !important;
             border-radius: 0.25rem !important;
             border: 1px solid #dee2e6 !important;
             background-color: #e9ecef !important; /* Light gray background */
             color: #495057 !important; /* Dark text */
             text-decoration: none !important; /* Remove underline from links */
             display: inline-block !important; /* Ensure proper layout */
             vertical-align: middle !important;
         }
        /* Filter (Search) */
        .dataTables_wrapper .dataTables_filter {
           order: 3; /* Position on the right */
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            margin-bottom: 0; /* Remove bottom margin */
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            margin-left: 0.5rem;
            display: inline-block;
            width: auto;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
         .dataTables_wrapper .dataTables_length select {
             padding-right: 2rem; /* More space for dropdown arrow */
         }

        /* Table Info and Pagination */
        .dataTables_wrapper .dataTables_info {
            padding-top: 0.85em;
            white-space: nowrap;
        }
        .dataTables_wrapper .dataTables_paginate {
            padding-top: 0.5em;
            text-align: right; /* Keep pagination on the right */
        }
        .dataTables_paginate .paginate_button {
            padding: 0.3em 0.8em;
            margin-left: 2px;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            cursor: pointer;
        }
         .dataTables_paginate .paginate_button.current,
         .dataTables_paginate .paginate_button.current:hover {
             color: #fff !important;
             background-color: #0d6efd; /* Bootstrap primary blue */
             border-color: #0d6efd;
         }
         .dataTables_paginate .paginate_button:hover {
             color: #0a58ca;
             background-color: #e9ecef;
             border-color: #dee2e6;
         }
         .dataTables_paginate .paginate_button.disabled,
         .dataTables_paginate .paginate_button.disabled:hover {
            color: #6c757d;
            cursor: default;
            background-color: transparent;
            border-color: transparent;
         }

        /* Action Buttons inside table */
        .action-button, .view-button, .inspect-button {
            padding: 5px 10px !important;
            color: white !important;
            border-radius: 4px !important;
            cursor: pointer !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            font-size: 13px !important;
            border: none !important;
            line-height: 1.5 !important;
            white-space: nowrap !important;
            margin: 2px !important;
            vertical-align: middle !important;
        }
        .action-button{
            background-color: #0a58ca;
            color: white;
        }
        .inspect-button { background-color: #28a745 !important; } /* Green */
        .inspect-button:hover { background-color: #218838 !important; }
        .view-button { background-color: #007bff !important; } /* Blue */
        .view-button:hover { background-color: #0056b3 !important; }
        .action-button i, .view-button i, .inspect-button i { font-size: 1em !important; }

        /* Status Text */
        .status-pending { font-weight: bold; color: #dc3545; } /* Red */
        .status-completed { color: #198754; font-weight: bold; } /* Green */
                .image-popup {
        position: fixed;
        top: 0;
        left: 0;               /* span full viewport */
        width: 100vw;
        height: 100vh;
        display: none;         /* Hidden by default */
        justify-content: center;
        align-items: center;
        background-color: rgba(0, 0, 0, 0.85);
        z-index: 2000;         /* above everything else */
        overflow: hidden;
    }

    .image-popup img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 5px;
        transition: transform 0.3s ease;
        cursor: zoom-in;
        z-index: 2001;         /* below the close button */
    }

    .image-popup.zoomed img {
        transform: scale(2);
        cursor: zoom-out;import_request_variables
    }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .dataTables_wrapper .dt-controls-row {
                flex-direction: column; /* Stack controls vertically */
                align-items: stretch; /* Make controls full width */
            }
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dt-buttons,
            .dataTables_wrapper .dataTables_filter {
                order: 0; /* Reset order for vertical stack */
                text-align: center; /* Center content */
                width: 100%; /* Make full width */
            }
             .dataTables_wrapper .dt-buttons {
                 text-align: center; /* Center buttons */
             }
             .dt-buttons button.dt-button,
             .dt-buttons a.dt-button {
                margin-bottom: 5px !important; /* Ensure spacing when wrapped */
             }
            .dataTables_wrapper .dataTables_filter input {
                width: calc(100% - 1rem); /* Adjust search input width */
                margin-left: 0;
            }
             .dataTables_wrapper .dataTables_info,
             .dataTables_wrapper .dataTables_paginate {
                 text-align: center !important;
                 margin-top: 10px;
                 white-space: normal; /* Allow info text to wrap */
             }
            .dataTables_paginate .paginate_button {
                padding: 0.4em 0.6em; /* Adjust padding */
            }
        }
                .dt-buttons button.buttons-Export to Excel {
                border: 1px solidrgb(50, 140, 229) !important;
                background-color: #e9ecef !important;
                color: #495057 !important;
            }

    </style>
     <style>
    .action-button.disabled {
        pointer-events: none;
        opacity: 0.6;
        cursor: not-allowed;
    }
    .image-popup .close-button {
    position: fixed;
    top: 70px;
    right: 20px;
    color: white;
    font-size: 30px;
    cursor: pointer;
}
.image-popup img {
    position: fixed;
    left: 30%;
    top: 25%;
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

         .alert-secondary {
    display: none !important;
}
</style>
</head>
<body>
<?php
  $UserLevel = $_SESSION['level'] ?? 0;
  $UserRole = $_SESSION['system_role'] ?? 'guest'; // Get user role again for action column logic
  $UserId = $_SESSION['user_id'] ?? null; // Get user ID again
?>
<div class="wrapper">
    <?php include('include/sidebar.php'); ?>

    <div class="main-panel">
        <?php include('include/header.php'); ?>

        <div class="container">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card">
                             <div class="back-button-container p-3">
   <a href="<?php echo $backUrl; ?>" class="btn btn-outline-primary d-flex align-items-center" style="max-width: 100px;">
        <i class="fas fa-arrow-left me-2"></i> मागे जा
    </a>

</div>
                            
                            <div class="card-header text-center">
                                <div class="card-title heading-dot">शाळेची माहिती</div>
   
                            </div>
<!-- Header title style -->
 <style>                 
 .heading-dot {
  position: relative;
  display: inline-block;
  font-size: 2rem;
  font-weight: 700;
  color: #5c55bf;
  padding-bottom: 10px;
}

.heading-dot::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 0;
  height: 3px;
  width: 120px;
  background: #5c55bf;
  border-radius: 50px;
  transform: translateX(-50%);
}

.heading-dot::before {
  content: "";
  position: absolute;
  bottom: 0;
  left: 50%;
  height: 8px;
  width: 8px;
  background: #5c55bf;
  border-radius: 50%;
  transform: translateX(-50%);
  animation: moveDot 2s linear infinite;
}

@keyframes moveDot {
  0%   { transform: translateX(-50%) translateX(-60px); }
  50%  { transform: translateX(-50%) translateX(60px); }
  100% { transform: translateX(-50%) translateX(-60px); }
}


</style>



                           <div class="card-body">
    <div class="table-responsive">
        <table id="myTable" class="display responsive nowrap table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>अ. क्र.</th>
                    <th>तालुका</th>
                    <th>शाळेचे नाव</th>
                    <th>भेटीचे अधिकारी</th>

                    <th>भेटीचा दिनांक</th>
                    <th>शाळेचा प्रकार</th>
                    <th>यूडायस क्र.</th>
                    <th>Action</th>
                    <!-- <th></th> -->
                    
                </tr>
            </thead>

            <tbody>
                <?php
                
                if (isset($_REQUEST['dateType']) && $_REQUEST['dateType'] == 'today') {
                    $today = date('Y-m-d');
                    $dateClause .= " AND sv.inspection_date = '$today' ";
                }

               $sql = "SELECT
    sv.id,
    sv.taluka,
    sv.school_name,
    sv.inspection_date,
    sv.schoolChoice,
    sv.udise_code,
    sv.status,
    sv.inspection_officer,
    u.name AS inspection_officer_name,

    sd.visit_photo_1,
    sd.visit_photo_2,
    sd.visit_photo_3,
    sd.visit_photo_4

FROM school_visit sv
LEFT JOIN users u 
    ON u.user_id = sv.inspection_officer
LEFT JOIN school_visit_details sd 
    ON sd.form_id = sv.id

$whereClause $dateClause
ORDER BY sv.inspection_date DESC, sv.id DESC";

                $result = $conn->query($sql);

                if ($result) {
                    $serial_number = 1;

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                        
                        // $sql1 = mysqli_query($conn, "select * from school_visit_details where form_id = '{$row['id']}'") or die($conn->error);
                        // $fetch1 = mysqli_fetch_assoc($sql1);
                        
                            echo "<tr>";

                            echo "<td class='text-center'>" . $serial_number++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['taluka']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['school_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['inspection_officer_name'] ?? 'N/A') . "</td>";

                            $inspection_date = !empty($row['inspection_date'])
                                ? date('d-m-Y', strtotime($row['inspection_date']))
                                : 'N/A';

                            // echo "<td>" . $inspection_date.$row . "</td>";
                            echo "<td>{$inspection_date}</td>";
                            echo "<td>" . htmlspecialchars($row['schoolChoice']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['udise_code']) . "</td>";

                            // ACTION COLUMN
                            echo "<td>";
                            $isCompleted = ($row['status'] === 'Completed');
                            $isCEO = ($SystemRole === 'ceo' || $UserLevel == 1); // CEO condition

                            $isAssignedInspector = ($UserId !== null && $row['inspection_officer'] == $UserId);

                            if ($isCompleted) {
                                echo "<a href='view_school_report_copy.php?id=" . $row['id'] . "' class='inspect-button'>
                                        <i class='fas fa-eye'></i>भेटीची माहिती पहा
                                      </a>";
                            } else {
                                if ($isCEO) {
                                            // ✅ CEO ला फक्त status दिसेल
                                            echo "<span class='status-pending'>भेटीची माहिती भरलेली नाही</span>";
                                        } else {
                                            // ✅ Inspector / other users ला edit button
                                            echo "<a href='schoolMeetForm2.php?udise_code=" . htmlspecialchars($row['udise_code']) . "' class='view-button'>
                                                    <i class='fas fa-pen-to-square'></i> भेटीची माहिती भरा
                                                </a>
                                                <br>
                                                <span class='status-pending'>भेटीची माहिती भरलेली नाही</span>";
                                        }
                            }
                            echo "</td>";

// echo "<td class='dt-center'>";


echo "</td>";





                            echo "</tr>";
                        }
                    }

                    $result->free();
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
</div>
<div class="image-popup">
    <span class="close-button">&times;</span>
    <img src="" alt="Zoomed Image">
</div>
<!-- jQuery (Load First) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Your Theme's JS -->
<?php include('include/scripts.php'); ?>

<!-- ****** SINGLE DATATABLES INITIALIZATION SCRIPT ****** -->
<script>
$(document).ready(function() {
    // --- Initialize DataTables ---
    $('#myTable').DataTable({
        responsive: true,
        dom:"<'row'<'col-sm-12 mt-3'B>>"+
            "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [
    {
        extend: 'excel',
        text: 'Export to Excel'
    }
],

        language: {
            emptyTable: "No records found matching your criteria.",
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: { first: "First", last: "Last", next: "Next", previous: "Previous" },
            zeroRecords: "No matching records found for the selected filters."
        },
 

    });
      
       
});
</script>

<!-- REQUIRED JS -->


<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables Core JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<!-- DataTables Responsive JS -->
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<!-- DataTables Buttons JS -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<!-- JSZip (needed for Excel export) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<!-- pdfmake (optional, for PDF export) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<!-- Buttons HTML5 (provides Excel, CSV, PDF buttons) -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<!-- Buttons Print (optional, for print view) -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<?php
// Close the database connection
if (isset($conn) && $conn instanceof mysqli) {
   $conn->close();
}
?>

<script>
$(document).on('click', '.open-popup', function(e){
    e.preventDefault();

    var imgUrl = $(this).data('image');
    console.log("IMAGE CLICK:", imgUrl);

    if (!imgUrl) {
        alert('Image not found');
        return;
    }

    $('.image-popup img').attr('src', imgUrl);
    $('.image-popup').fadeIn(200);
});

$(document).on('click', '.close-button', function(){
    $('.image-popup').fadeOut(200);
});

$(document).on('click', '.image-popup', function(e){    
    if (e.target === this) {
        $(this).fadeOut(200);
    }
});
</script>

</body>
</html>