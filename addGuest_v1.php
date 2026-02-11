
<?php
// Start the session at the beginning of the page
session_start();

// Check if the user is logged in (i.e., 'username' session variable is set)
if (!isset($_SESSION['unique_id']) || empty($_SESSION['unique_id'])) {
    // If not logged in, redirect to login page
    header('Location: login.php'); // Replace 'login.php' with your actual login page
    exit(); // Ensure no further code is executed
} else {
    // If logged in, you can proceed with the content
}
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
            
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Add Guest </div>
                  </div>
                    
                  <div class="card-body">
     <?php
    if (isset($_GET['edit']) && isset($_GET['id'])) {
        $id = (int)$_GET['id']; // Sanitize the ID

        // Fetch the record details for the given ID
        $query = "SELECT * FROM add_guest WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $fetrchDetail = $result->fetch_assoc(); // Fetch the record
        } else {
            die("Invalid ID or record not found.");
        }
        $stmt->close();
    }
    ?>
                      
    <form action="addGuest_db.php" method="POST">
        <div class="row" style="align-items: center">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="exampleFormControlSelect1">Duration</label>
                    <div>
                        <!-- Radio buttons for selecting duration -->
                        <label class="me-3">
                            <input type="radio" name="duration" value="Day_fees" class="duration-radio" 
                            <?= isset($fetrchDetail) && $fetrchDetail['duration'] === 'Day_fees' ? 'checked' : ''; ?> required> One Day
                        </label>
                        <label>
                            <input type="radio" name="duration" value="Month_fees" class="duration-radio" 
                            <?= isset($fetrchDetail) && $fetrchDetail['duration'] === 'Month_fees' ? 'checked' : ''; ?> required> One Month
                        </label>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="exampleFormControlSelect1">Full Name</label>
                    <input type="text" class="form-control" placeholder="Full Name" name="full_name" 
                    value="<?= isset($fetrchDetail) ? htmlspecialchars($fetrchDetail['full_name']) : ''; ?>" required>
                </div>
            </div>

            
        </div>

        <!-- Task Container for Dynamic Sports Selection -->
        <div id="taskContainer">
            <div id="sportDetails" class="col-md-12">
                <div class="row">
                    <div class="col-md-7 col-lg-7 col-7">
                        <div class="form-group">
                            <select class="form-select employee-select" name="sport[]" id="sportDropdown" required>
                                <option selected disabled value="">Select Sport</option>
                                <?php 
                                // Get the sports available in the system
                                $querySports = mysqli_query($conn, "SELECT * FROM `guest_fee`");
                                while ($fetchSport = mysqli_fetch_assoc($querySports)) {
                                    $selected = (isset($fetrchDetail) && $fetrchDetail['sport'] === $fetchSport['department']) ? 'selected' : '';
                                    echo "<option value='{$fetchSport['department']}' $selected>{$fetchSport['department']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 col-lg-3 col-3">
                        <input type="text" class="form-control price-input mt-2" name="sport_fees[]" placeholder="Sport Fee" 
                        value="<?= isset($fetrchDetail) ? htmlspecialchars($fetrchDetail['sport_fees']) : ''; ?>" readonly>
                    </div>

                    <div class="col-md-2 col-lg-2 col-2">
    <?php if (!isset($_GET['edit']) || !isset($_GET['id'])): ?>
        <!-- Show the button only when not in edit mode -->
        <button class="btn btn-success" id="addTask" type="button"><i class="fas fa-plus"></i></button>
    <?php endif; ?>
</div>

                </div>
            </div>
        </div>

        <input type="hidden" name="id" value="<?= isset($fetrchDetail) ? $fetrchDetail['id'] : ''; ?>">
        <button type="submit" class="btn btn-primary" name="<?= isset($fetrchDetail) ? 'update' : 'insert'; ?>">
            <?= isset($fetrchDetail) ? 'Update' : 'Insert'; ?>
        </button>
    </form>
                      
                      <div class="row row-card-no-pd">
              <div class="col-12 col-sm-6 col-md-6 col-xl-3">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div>
                        <h6><b>Your Attendence</b></h6>
                        <p class="text-muted">All Customs Value</p>
                      </div>
                      
                    </div>
                    <div class="progress progress-sm">
                      <div
                        class="progress-bar bg-info w-75"
                        role="progressbar"
                        aria-valuenow="75"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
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
                        <h6><b>Total Revenue</b></h6>
                        <p class="text-muted">All Customs Value</p>
                      </div>
                      <h4 class="text-success fw-bold">$120</h4>
                    </div>
                    <div class="progress progress-sm">
                      <div
                        class="progress-bar bg-success w-25"
                        role="progressbar"
                        aria-valuenow="25"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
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
                        <h6><b>Shift Time</b></h6>
                        <p class="text-muted">Fresh Order Amount</p>
                      </div>
                      <h4 class="text-danger fw-bold">15</h4>
                    </div>
                    <div class="progress progress-sm">
                      <div
                        class="progress-bar bg-danger w-50"
                        role="progressbar"
                        aria-valuenow="50"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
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
                        <h6><b>New Users</b></h6>
                        <p class="text-muted">Joined New User</p>
                      </div>
                      <h4 class="text-secondary fw-bold">12</h4>
                    </div>
                    <div class="progress progress-sm">
                      <div
                        class="progress-bar bg-secondary w-25"
                        role="progressbar"
                        aria-valuenow="25"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0">Change</p>
                      <p class="text-muted mb-0">25%</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
              
                  </div>
                  </div>
                  
                  
                  
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Get New Sport Pass
</div>
                             
                  
                    <div class="table-responsive">
                      <table id="basic-datatables" class="display table table-striped table-hover">
  <thead>
    <tr>
      <th>Sr. No.</th>
      <th> Name</th>
      <th>Date</th>
      <th>Sport</th>
      <th> Total fees</th>
        <th> Status</th>
      <th style="width: 115.25px;">Action</th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <th>Sr. No.</th>
      <th>Employee Name</th>
      <th>Date</th>
      <th>Shift</th>
      <th>Tasks</th>
        <th>Sta</th>
      <th>Action</th>
    </tr>
  </tfoot>
<tbody>
  <?php 
    $sr = 1; // Initialize serial number

    // Correct query with JOIN condition and appropriate columns
    $query = "
        SELECT 
            ag.id AS pass_id, 
            ag.dateTime, 
            ag.status, 
            ag.full_name AS mfull_name,  
            u.name AS username,
            ag.duration, 
            ag.sport, 

            ag.sport_fees
        FROM 
            add_guest ag
        INNER JOIN 
            users u 
        ON 
            ag.user_id = u.mobile_no
    ";

    // Execute query and check for errors
    $queryData = mysqli_query($conn, $query);
    if (!$queryData) {
        die("SQL Error: " . mysqli_error($conn));
    }

    // Fetch and display rows
    while ($fetchData = mysqli_fetch_assoc($queryData)) {
  ?>
    <tr>
      <!-- Correctly increment and display the serial number -->
      <td><?php echo $sr++; ?></td>

      <!-- Display full name -->
      <td><?php echo htmlspecialchars($fetchData['mfull_name']); ?></td>

      <!-- Format and display the date -->
      <td>
        <?php 
            $date = date_create($fetchData['dateTime']);
            echo date_format($date, "d-m-Y"); 
        ?>
      </td>

      <!-- Display department and sport fees -->
      <td><?php echo htmlspecialchars($fetchData['sport']); ?></td>
      <td><?php echo htmlspecialchars($fetchData['sport_fees']); ?></td>

      <!-- Display status with appropriate actions -->
      <td>
        <?php 
          if ($fetchData['status'] === 'Pending') {
            // Show Approve and Reject buttons for pending status
            echo '
              <a href="addGuest_db.php?status=Approved&id=' . $fetchData['pass_id'] . '">
                <button class="btn btn-success">Approve</button>
              </a>
              <a href="addGuest_db.php?status=Reject&id=' . $fetchData['pass_id'] . '">
                <button class="btn btn-danger">Reject</button>
              </a>';
          } elseif ($fetchData['status'] === 'Approved') {
            // Show Approved text for approved status
            echo '<span class="badge badge-success">Approved</span>';
          } elseif ($fetchData['status'] === 'Reject') {
            // Show Canceled text for rejected status
            echo '<span class="badge badge-danger">Canceled</span>';
          } else {
            // Handle unexpected status
            echo '<span class="badge badge-warning">Unknown</span>';
          }
        ?>
      </td>

      <!-- Delete button -->
      <td>
          <?php
          if ($fetchData['status'] === 'Pending') {
            // Show Approve, Reject, and Update buttons for pending status
            echo '
            
              <a href="addGuest.php?edit=1&id=' . $fetchData['pass_id'] . '">
                <button class="btn btn-primary">edit</button>
              </a>';
        }?>
        <a href="addGuest_db.php?delete=1&id=<?php echo $fetchData['pass_id']; ?>">
          <button class="btn btn-danger" name="submit">
            <i class="fas fa-trash-alt"></i>
          </button>
        </a>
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
<!--Footer-->
          <?php include('include/footer.php'); ?>
<!--End Footer-->
      </div>

      
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    const durationRadios = document.querySelectorAll('.duration-radio');
    const addTaskButton = document.getElementById('addTask');
    const totalAmountDisplay = document.getElementById('totalAmount');
    const totalAmountSection = document.querySelector('.total-amount-section');
    let taskCount = 1;

    // Function to calculate total amount
    function calculateTotalAmount() {
        let total = 0;
        document.querySelectorAll('.price-input').forEach(input => {
            const price = parseFloat(input.value || 0);
            total += price;
        });
        totalAmountDisplay.textContent = total.toFixed(2);
        totalAmountSection.style.display = total > 0 ? 'block' : 'none'; // Show or hide total section
    }

    // Fetch price via AJAX and update input field
    function fetchSportPrice(sport, duration, priceInput) {
        if (sport && duration) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'fetch_sports.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.status === 200) {
                    let pri=priceInput.value = xhr.responseText || '0'; // Update price field
                    alert(pri);
                    calculateTotalAmount(); // Recalculate total
                } else {
                    console.error('Failed to fetch price');
                }
            };
            xhr.send(`sport=${sport}&duration=${duration}`);
        } else {
           console.log( priceInput.value = ''); // Clear price if inputs are invalid
        }
    }

    // Update price when sport or duration changes
    function updatePrice(select) {
        const sport = select.value;
        const duration = document.querySelector('input[name="duration"]:checked')?.value;
        const priceInput = select.closest('.row').querySelector('.price-input');
        fetchSportPrice(sport, duration, priceInput);
    }

    // Add event listeners to all sport dropdowns
    function addDropdownListener(select) {
        select.addEventListener('change', () => updatePrice(select));
    }

    // Update all dropdown prices when duration changes
    durationRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.employee-select').forEach(select => {
                updatePrice(select);
            });
        });
    });

    // Create and append a new sport dropdown row
    function createDropdownRow() {
        const row = document.createElement('div');
        row.classList.add('row', 'mt-2');

        const dropdownCol = document.createElement('div');
        dropdownCol.classList.add('col-md-7', 'col-lg-7', 'col-7');
        dropdownCol.innerHTML = `
            <div class="form-group">
                <label>Sport ${taskCount + 1}</label>
                <select class="form-select employee-select" name="sport[]" required>
                    <option selected disabled value="">Select Sport</option>
                    <?php 
                        $querySports = mysqli_query($conn, "SELECT * FROM `guest_fee`");
                        while ($fetchSport = mysqli_fetch_assoc($querySports)) {
                    ?>
                    <option value="<?php echo $fetchSport['department']; ?>">
                        <?php echo $fetchSport['department']; ?>
                    </option>
                    <?php } ?>
                </select>
            </div>
        `;

        const priceCol = document.createElement('div');
        priceCol.classList.add('col-md-3', 'col-lg-3', 'col-3');
        priceCol.innerHTML = `
            <input type="text" class="form-control price-input mt-2" name="sport_fees[]" placeholder="Sport Fee" readonly>
        `;

        const removeCol = document.createElement('div');
        removeCol.classList.add('col-md-2', 'col-lg-2', 'col-2');
        removeCol.innerHTML = `
            <button class="btn btn-danger remove-task" type="button">
                <i class="fas fa-minus"></i>
            </button>
        `;

        removeCol.querySelector('.remove-task').addEventListener('click', () => {
            row.remove();
            calculateTotalAmount(); // Recalculate total after removal
        });

        row.appendChild(dropdownCol);
        row.appendChild(priceCol);
        row.appendChild(removeCol);

        document.getElementById('taskContainer').appendChild(row);
        taskCount++;

        const newSelect = dropdownCol.querySelector('.employee-select');
        addDropdownListener(newSelect);
    }

    // Add listener to the "Add" button
    addTaskButton.addEventListener('click', createDropdownRow);

    // Initialize listeners for existing selects
    document.querySelectorAll('.employee-select').forEach(addDropdownListener);
});

      </script>
     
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
