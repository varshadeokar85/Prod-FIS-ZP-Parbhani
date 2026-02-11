<!DOCTYPE html>
<?php 
include("include/sweetAlert.php")
?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Nanded Club</title>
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
  <style>
    /* Style the text to make it look like a clickable button */
    .text-button {
      font-size: 16px;
      color: #4CAF50;  /* Green color for text */
      cursor: pointer; /* Makes it look clickable */
      text-decoration: underline; /* Optional: underlined like a link */
      transition: color 0.3s ease;
    }
    .text-button:hover {
      color: #45a049; /* Darker green on hover */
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
              <h3 class="fw-bold mb-3">Forms</h3>
              <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                  <a href="#">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Manage All Expenses</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Manage All Expenses</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM expenses WHERE id='{$_REQUEST['id']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                    ?>
                        <div class="card-body">
                        <form action="manageExpenses_db.php" method="POST" enctype="multipart/form-data">
                        <div class="row" style="align-items: center">
                        <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                        <label for="exampleFormControlSelect1">Expenses Type</label>
                        <select class="form-select" id="exampleFormControlSelect1" name="expenses_type" required>
                        <option selected disabled value="">Select Expense types</option>
                        <option <?php if($fetrchDetail['expense_type']=="Water Charges"){ echo "selected"; } ?> value="Water Charges">Water Charges</option>
                        <option  <?php if($fetrchDetail['expense_type']=="Electricity charges"){ echo "selected"; } ?> value="Electricity charges">Electricity charges</option>
                        </select>
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                        <label for="date">Amount</label>
                        <input type="number" class="form-control" id="number" name="amount" value="<?php echo $fetrchDetail['amount']; ?>" required>
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                        <label for="invoice">Upload Invoice/Files</label>
                        <input type="file" id="invoice" name="file" class="form-control" accept=".pdf,.docx,.jpg,.jpeg,.png" required onchange="validateFileSelection(event)">
                       <?php 
                            if(isset($_REQUEST['edit'])){
                                ?>
                        <a href="document/<?php echo $fetrchDetail['file']; ?>" target="_blank" >View Uploaded file</a>
                      <?php } ?>
                        </div>
                        </div>
                        <div id="taskContainer">
                        <div class="row"  style="align-items: center">
                        <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                        <label for="exampleFormControlSelectk">Description</label>
                        <div class="input-group">
                        <span class="input-group-text">Description</span>
                        <textarea class="form-control" aria-label="With textarea" name="description" required><?php echo $fetrchDetail['description']; ?></textarea>
                        </div>
                        </div>
                        </div>
                        </div>
                        </div>
                        <div class="col-md-5 col-lg-5"></div>
                        <div class="col-md-3 col-lg-3" style="align-items: center;text-align :center">
                            <?php 
                            if(isset($_REQUEST['edit'])){
                                 date_default_timezone_set("Asia/kolkata");
                                ?>
                            <input type="hidden" name="dateTime" value="<?php echo date('Y-m-d H:i:s'); ?>">
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['all_id']; ?>">Update</button>
                            
                            <a href="manageExpenses.php"><button class="btn btn-danger" name="submit" type="button">Cancel</button></a>
                            <?php
                            }else{
                            ?>
                    <button class="btn btn-success" name="submit" type="submit">Submit</button>
                            <?php
                            }
                            ?>
                         </div>
                         </div>
                          </form>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">Manage Expenses</div>
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Expenses type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Uploaded invoice/Files</th>
                              <td>Action</td>
                       
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                           <th>Sr. No.</th>
                            <th>Expenses type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Uploaded invoice/Files</th>
                             <td>Action</td>
                           
                          </tr>
                        </tfoot>
-->
                     <tbody>
                    <?php 
                          $sr=1;
                         $queryData = mysqli_query($conn,"SELECT * FROM expenses");
                         while($fetchData = mysqli_fetch_assoc($queryData)){
                             ?>
                         <tr>
                         <td class="text-center"><?php echo $sr++; ?></td>
                        <td class="text-start"><?php echo $fetchData['expense_type']; ?></td>
                        <td class="text-end"><?php echo $fetchData['amount']; ?></td>
                        <td class="text-start"><?php echo $fetchData['description']; ?></td>
                       <?php  
                             if(!empty($fetchData['file'])){
                             ?>
                        <td class="text-start"><button class="btn btn-link" onclick="openFileInNewTab('document/<?php echo $fetchData['file']; ?>')">View File</button>  
                       </td>
                             <?php }else{
                                 echo "<td>-</td>";
                             }
                             ?>
                         <td class="text-center">
                        <a href="manageExpenses.php?edit=&id=<?php echo $fetchData['id']; ?>" style="margin:10px">
                        <button class="btn btn-success" name="submit"  style="margin:10px"><i class="fas fa-edit"></i></button>
                        </a>
                          <a onclick="deleteFun('manageExpenses_db.php?delete=&id=<?php echo $fetchData['id']; ?>')" style="margin:10px">
                             <button class="btn btn-danger" name="submit"  style="margin:10px"><i class="fas fa-trash-alt"></i></button>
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
      
        // Allowed file extensions
        const allowedExtensions = ['.pdf', '.jpg', '.jpeg', '.png'];

        // Event handler for file selection
        function validateFileSelection(event) {
            const fileInput = event.target;
            const file = fileInput.files[0];

            // If no file is selected, return
            if (!file) {
                return;
            }

            const fileName = file.name;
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
  let taskCount = 1; // Initialize task count

  document.addEventListener('DOMContentLoaded', () => {
    const taskContainer = document.getElementById('taskContainer'); // Container for tasks
    const addTaskButton = document.getElementById('addTask'); // Button to add tasks

    // Function to create a new task row
    function createTaskRow() {
      const taskRow = document.createElement('div');
      taskRow.classList.add('row');

      // Task description input group
      const taskCol = document.createElement('div');
      taskCol.classList.add('col-md-6', 'col-lg-6');

      const taskGroup = document.createElement('div');
      taskGroup.classList.add('form-group');

      const inputGroup = document.createElement('div');
      inputGroup.classList.add('input-group');

      const taskSpan = document.createElement('span');
      taskSpan.classList.add('input-group-text');
      taskSpan.textContent = `Task`;

      const taskTextarea = document.createElement('textarea');
      taskTextarea.classList.add('form-control');
      taskTextarea.name = 'tasks[]';
      taskTextarea.setAttribute('aria-label', 'With textarea');
      taskTextarea.id = `task_${taskCount}`;

      inputGroup.appendChild(taskSpan);
      inputGroup.appendChild(taskTextarea);
      taskGroup.appendChild(inputGroup);
      taskCol.appendChild(taskGroup);

      // Remove button column
      const removeCol = document.createElement('div');
      removeCol.classList.add('col-md-6', 'col-lg-6');

      const removeButton = document.createElement('button');
      removeButton.classList.add('btn', 'btn-danger', 'remove-task');
      removeButton.innerHTML = '<i class="fas fa-minus"></i>';
      removeButton.type = 'button';

      // Event listener to remove task row
      removeButton.addEventListener('click', () => {
        taskRow.remove();
        updateTaskNumbers();
      });

      removeCol.appendChild(removeButton);
      taskRow.appendChild(taskCol);
      taskRow.appendChild(removeCol);
      taskContainer.appendChild(taskRow);

      taskCount++; // Increment task count
    }

    // Event listener for the "Add Task" button
    addTaskButton.addEventListener('click', () => {
      createTaskRow();
    });

    // Update task numbers after row removal
    function updateTaskNumbers() {
      const taskSpans = document.querySelectorAll('.task-row .input-group-text');
      taskCount = 1; // Reset task count
      taskSpans.forEach((taskSpan, index) => {
        taskSpan.textContent = `Task ${index + 1}`;
      });
    }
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