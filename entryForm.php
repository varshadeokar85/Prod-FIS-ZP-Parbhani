<!DOCTYPE html>
<?php
session_start();

include("include/sweetAlert.php")
?>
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
      <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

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
      .action-buttons {
  display: inline-flex;
  gap: 10px; /* Adds space between buttons */
  margin-left: 95%;        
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
                
              <?php
session_start();
$designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
$redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';
?>
              <ul class="breadcrumbs" style="margin-left :0px;padding-left :8px">
                <li class="nav-home">
                   <a href="<?php echo $redirectUrl; ?>">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">टूर नोंदणी</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">टूर नोंदणी</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM empTourEntry WHERE id='{$_REQUEST['edit']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                    ?>
                  <div class="card-body">
<?php
                       $_SESSION['unique_id'];
// Fetch the last Tour ID from the database
$query = "SELECT MAX(tourId) as lastId FROM empTourEntry WHERE tourId LIKE 'TOUR%'"; 
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Extract the numeric part and increment it
if ($row && !empty($row['lastId'])) {
    // Extract the numeric part of the last tourId (assuming the numeric part is the last 3 digits)
    $lastId = (int) substr($row['lastId'], -3); // Extract the last 3 digits (e.g., 001, 002, etc.)
    $tourId = "TOUR" . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT); // Increment by 1 and pad to 3 digits
     $tourId; // Output the generated tour ID
} else {
    // If no previous ID exists, start with 001
    $tourId = "TOUR" . '001'; // Start with TOUR001
     $tourId; // Output the starting tour ID
}
?>


                      <form action="entryForm_db.php" method="POST" enctype="multipart/form-data" id="tourForm">
    <div class="row" style="align-items: center">
        <!-- Tour ID -->
       

        <!-- Destination -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="Destination">भेटीचे ठिकाण</label>
                <input type="text" class="form-control" id="Destination" name="Destination" 
                    value="<?php echo $fetrchDetail['Destination']; ?>" required 
                    pattern="[A-Za-z\s]+" placeholder="भेटीचे ठिकाण प्रविष्ट करा">
                <div class="invalid-feedback">गंतव्यस्थानात फक्त अक्षरे असणे आवश्यक आहे.</div>
            </div>
        </div>
        
                <!-- Purpose of Visit -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="PurosVisit">भेटीचा उद्देश</label>
                <input type="text" class="form-control" id="PurosVisit" name="PurosVisit" 
                    value="<?php echo $fetrchDetail['PurposeofVisit']; ?>" required 
                    minlength="5" maxlength="100" placeholder="भेटीचा उद्देश प्रविष्ट करा">
                <div class="invalid-feedback">उद्देश ५ ते १०० वर्णांच्या दरम्यान असावा.</div>
            </div>
        </div>
            <?php
// Example datetime values from the database
$startDateTime = $fetrchDetail['StartDateTime'] ?? ''; // e.g., "2025-01-10 15:30:00"
$endDateTime = $fetrchDetail['EndDateTime'] ?? '';     // e.g., "2025-01-11 18:00:00"

// Check and split datetime into date and time
if (!empty($startDateTime)) {
    $startDate = explode(' ', $startDateTime)[0]; // Extracts date (e.g., "2025-01-10")
    $startTime = explode(' ', $startDateTime)[1]; // Extracts time (e.g., "15:30:00")
} else {
    $startDate = '';
    $startTime = '';
}

if (!empty($endDateTime)) {
    $endDate = explode(' ', $endDateTime)[0]; // Extracts date (e.g., "2025-01-11")
    $endTime = explode(' ', $endDateTime)[1]; // Extracts time (e.g., "18:00:00")
} else {
    $endDate = '';
    $endTime = '';
}
?>

        <!-- Start Date -->
        <!-- Start Date -->
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="startDate">तारीख (सुरुवात)</label>
        <input type="date" class="form-control" id="startDate" name="startDate" 
               value="<?php echo htmlspecialchars($startDate); ?>" required>
        <div class="invalid-feedback">कृपया एक वैध प्रारंभ तारीख निवडा.</div>
    </div>
</div>

<!-- Start Time -->
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="startTime">वेळ (सुरुवात)</label>
        <input type="time" class="form-control" id="startTime" name="startTime" 
               value="<?php echo htmlspecialchars($startTime); ?>" required>
        <div class="invalid-feedback">कृपया एक वैध प्रारंभ वेळ निवडा.</div>
    </div>
</div>

<!-- End Date -->
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="endDate">तारीख (समाप्त)</label>
        <input type="date" class="form-control" id="endDate" name="endDate" 
               value="<?php echo htmlspecialchars($endDate); ?>" required>
        <div class="invalid-feedback">कृपया एक वैध समाप्ती तारीख निवडा.</div>
    </div>
</div>

<!-- End Time -->
<div class="col-md-3 col-lg-3">
    <div class="form-group">
        <label for="endTime">वेळ(समाप्त)</label>
        <input type="time" class="form-control" id="endTime" name="endTime" 
               value="<?php echo htmlspecialchars($endTime); ?>" required>
        <div class="invalid-feedback">कृपया वैध समाप्ती वेळ निवडा.</div>
    </div>
</div>

        <!-- Mode of Transportation -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="ModeTransportation">वाहतुकीची पद्धत</label>
                <select class="form-select" id="ModeTransportation" name="ModeTransportation" required>
                    <option disabled selected value="">वाहतुकीचा मार्ग निवडा</option>
                    <option value="Car" <?php echo ($fetrchDetail['ModeofTransportation'] === 'Car') ? 'selected' : ''; ?>>Car</option>
                    <option value="Train" <?php echo ($fetrchDetail['ModeofTransportation'] === 'Train') ? 'selected' : ''; ?>>Train</option>
                    <option value="Flight" <?php echo ($fetrchDetail['ModeofTransportation'] === 'Flight') ? 'selected' : ''; ?>>Flight</option>
                    <option value="Bus" <?php echo ($fetrchDetail['ModeofTransportation'] === 'Bus') ? 'selected' : ''; ?>>Bus</option>
                    <option value="Bike" <?php echo ($fetrchDetail['ModeofTransportation'] === 'Bike') ? 'selected' : ''; ?>>Bike</option>
                </select>
                <div class="invalid-feedback">कृपया वाहतुकीचा एक मार्ग निवडा.</div>
            </div>
        </div>



        <!-- Accommodation -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="accommodation">राहण्याची सोय आवश्यक आहे</label><br>
                <input type="radio" id="accommodationYes" name="accommodation" value="yes" 
                    <?php echo ($fetrchDetail['AccommodationRequired'] === 'yes') ? 'checked' : ''; ?> required>
                <label for="accommodationYes">Yes</label>
                <input type="radio" id="accommodationNo" name="accommodation" value="no" 
                    <?php echo ($fetrchDetail['AccommodationRequired'] === 'no') ? 'checked' : ''; ?> required>
                <label for="accommodationNo">No</label>

                <div class="invalid-feedback">जर निवास व्यवस्था आवश्यक असेल तर कृपया निवडा.</div>
            </div>
        </div>

        <!-- Estimated Cost -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="EstimatedCost">अंदाजे खर्च</label>
                <input type="number" class="form-control" id="EstimatedCost" name="EstimatedCost" 
                    value="<?php echo $fetrchDetail['EstimatedCost']; ?>" 
                    required min="0" step="0.01" placeholder="अंदाजे खर्च प्रविष्ट करा">
                <div class="invalid-feedback">कृपया ० पेक्षा जास्त किंवा समान वैध किंमत प्रविष्ट करा.</div>
            </div>
        </div>

        <!-- Advance Requested -->
        <div class="col-md-6 col-lg-6">
            <div class="form-group">
                <label for="AdvanceRequested">मिळालेली रक्कम</label>
                <input type="number" class="form-control" id="AdvanceRequested" name="AdvanceRequested" 
                    value="<?php echo $fetrchDetail['AdvanceRequested']; ?>" 
                    required min="0" step="0.01" placeholder="मिळालेली रक्कम">
                <div class="invalid-feedback">आगाऊ रक्कम अंदाजे खर्चापेक्षा कमी किंवा समान असणे आवश्यक आहे.</div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="col-md-6 col-lg-6" style="align-items: center; text-align: center;">
            <?php if (isset($_REQUEST['edit'])) { ?>
                <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['id']; ?>">Update</button>
            <?php } else { ?>
                <button class="btn btn-success" name="submit" type="submit" style="margin-left: 95%;       ">Submit</button>
            <?php } ?>
        </div>
    </div>
</form>

                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">टूर टेबल</div>
                             
                  
                   <div class="table-responsive">
                   <table id="example" class="display responsive nowrap" style="width:100%">
    <thead>
      <tr>
        <th>अ. क्र.</th>
        <th>कर्मचाऱ्याचे नाव</th>
<!--        <th>कर्मचारी आयडी</th>-->
        <th>विभाग</th>
        <th>भेटीचा उद्देश</th>
        <th>भेटीचे ठिकाण</th>
        <th>तारीख आणि वेळ (सुरुवात)</th>
        <th>तारीख आणि वेळ (समाप्त)</th>
        <th>वाहतुकीची पद्धत</th>
        <th>राहण्याची सोय आवश्यक आहे</th>
        <th>अंदाजे खर्च</th>
          <th>मिळालेली रक्कम</th>
        <th>स्थिती</th>
        <th>Action</th>
      </tr>
    </thead>
   <tbody>
  <?php 
  $sr = 1;
  if($_SESSION['designation']!="Admin"){
    $user_con = " AND EmployeeID='{$_SESSION['unique_id']}'";
}

  $queryData = mysqli_query($conn, "SELECT * FROM empTourEntry WHERE 1  $user_con");
  while ($fetchData = mysqli_fetch_assoc($queryData)) {
      $emptid=$fetchData['EmployeeID'];
  $empData = mysqli_query($conn, "SELECT * FROM users WHERE unique_id='$emptid'");
                          $fetData = mysqli_fetch_assoc($empData);

  ?>
  <tr>
    <td class="text-center"><?php echo $sr++; ?></td>
    <td class="text-end"><?php echo $fetData['full_name']; ?></td>
    <td class="text-start"><?php echo $fetData['department']; ?></td>
    <td class="text-start"><?php echo $fetchData['PurposeofVisit']; ?></td>
    <td class="text-end"><?php echo $fetchData['Destination']; ?></td>
    <td class="text-start">
    <?php 
    $startDateTime = new DateTime($fetchData['StartDateTime']);
    echo $startDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
    ?>
</td>
<td class="text-start">
    <?php 
    $endDateTime = new DateTime($fetchData['EndDateTime']);
    echo $endDateTime->format('d-m-Y H:i A'); // Format: DD-MM-YYYY HH:MM AM/PM
    ?>
</td>

    <td class="text-end"><?php echo $fetchData['ModeofTransportation']; ?></td>
    <td class="text-start"><?php echo $fetchData['AccommodationRequired']; ?></td>
    <td class="text-start"><?php echo $fetchData['EstimatedCost']; ?></td>
    <td class="text-end"><?php echo $fetchData['AdvanceRequested']; ?></td>
    <td class="text-end">
    <span class="badge <?php echo ($fetchData['status'] == 'Approved') ? 'badge-success' : (($fetchData['status'] == 'Rejected') ? 'badge-danger' : 'badge-warning'); ?>">
                    <?php echo $fetchData['status']; ?>
                  </span>
     
   </td>
    
   
      <!-- Check if file exists, then show the "View File" button -->

    

    <td>
      <!-- Edit Button -->
      <div class="d-inline-flex">
        <a href="entryForm.php?edit=<?php echo $fetchData['id']; ?>" class="btn btn-success me-2">
          <i class="fas fa-edit"></i>
        </a>

        <!-- Delete Button -->
        <button class="btn btn-danger" onclick="deleteFun('entryForm_db.php?delete=true&id=<?php echo $fetchData['id']; ?>')">
    <i class="fas fa-trash-alt"></i>
</button>

      </div>
    </td>
  </tr>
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
      
      <script>
document.addEventListener('DOMContentLoaded', () => {

    const startDateInput = document.getElementById('startDate');
    const startTimeInput = document.getElementById('startTime');
    const endDateInput = document.getElementById('endDate');
    const endTimeInput = document.getElementById('endTime');
    
    // Set min date for Start Date
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;

    // Validation on form submit or field changes
    function validateDatesAndTimes() {
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;

        if (startDate && endDate) {
            if (new Date(startDate) > new Date(endDate)) {
                alert('समाप्ती तारीख प्रारंभ तारीखपेक्षा पुढील असावी.');
                endDateInput.value = '';
                return false;
            }

            if (startDate === endDate && startTime && endTime) {
                if (startTime >= endTime) {
                    alert('समाप्ती वेळ प्रारंभ वेळेपेक्षा पुढील असावी.');
                    endTimeInput.value = '';
                    return false;
                }
            }
        }

        return true;
    }

    startDateInput.addEventListener('change', validateDatesAndTimes);
    endDateInput.addEventListener('change', validateDatesAndTimes);
    startTimeInput.addEventListener('change', validateDatesAndTimes);
    endTimeInput.addEventListener('change', validateDatesAndTimes);
});
</script>
      <script>
    // Allowed file extensions (including case-insensitive)
    const allowedExtensions = ['.pdf', '.jpg', '.jpeg', '.png'];

    // Event handler for file selection
    function validateFileSelection(event) {
        const fileInput = event.target;
        const file = fileInput.files[0];

        // If no file is selected, return
        if (!file) {
            return;
        }

        const fileName = file.name.trim();  // Remove any leading or trailing spaces
        const fileExtension = fileName.slice(fileName.lastIndexOf('.')).toLowerCase();

        // Check if the file extension is in the allowed list
        if (!allowedExtensions.includes(fileExtension)) {
            // Show alert for invalid file type
            alert(`Invalid file type! Only ${allowedExtensions.join(', ')} are allowed.`);

            // Clear the file input value to allow the user to select a valid file
            fileInput.value = '';
        }
    }
</script>

      <script>
      function removeRow(remove) {
//          alert("ok");
    // Get the div element by its ID
    var divToRemove = document.getElementById(remove);
        divToRemove.remove();
   
}
      </script>
      <script>
    function openFileInNewTab(fileUrl) {
        //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
        window.open(fileUrl, '_blank'); // Opens the file in a new tab
    }
</script>  
      <script>
   
    function viewUploadFileInNewTab(fileUrl) {
        //var fileUrl = 'path/to/your/file.pdf'; // Replace with the actual file path or dynamic URL
        window.open(fileUrl, '_blank'); // Opens the file in a new tab
    }
</script>     
      <script>
 function selectdesignation(){
        var staff_type = document.getElementById('staff_type').value ;

       document.getElementById('designation').innerHTML = "<option>Please Wait...</option>";
      
        $.ajax('get_designation.php', {
            type: 'POST',  
            data: { staff_type : staff_type },  
            success: function (data) {
                 
                document.getElementById('designation').innerHTML = data;
            }
        });
    }
</script>
   
      <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>
    <!--  End Core JS Files   -->
    <script>
          $(document).ready(function () {
  // Initialize DataTable for basic table
  $("#basic-datatables").DataTable();

  // Multi-filter select initialization
  $("#multi-filter-select").DataTable({
    pageLength: 5,
    initComplete: function () {
      this.api()
        .columns()
        .every(function () {
          var column = this;
          var select = $('<select class="form-select"><option value=""></option></select>')
            .appendTo($(column.footer()).empty())
            .on("change", function () {
              var val = $.fn.dataTable.util.escapeRegex($(this).val());
              column.search(val ? "^" + val + "$" : "", true, false).draw();
            });

          column
            .data()
            .unique()
            .sort()
            .each(function (d, j) {
              select.append('<option value="' + d + '">' + d + "</option>");
            });
        });
    },
  });

  // Add Row functionality
  $("#add-row").DataTable({ pageLength: 5 });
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