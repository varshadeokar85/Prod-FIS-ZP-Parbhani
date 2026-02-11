<?php
include("include/sweetAlert.php")
?>
<!DOCTYPE html>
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
                  <a href="#">News & Updates</a>
                </li>
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">News & Updates</div>
                  </div>
                     <?php 
                        if(isset($_REQUEST['edit'])){
                      $fetch = mysqli_query($conn,"select * from news_update where id='{$_REQUEST['edit']}'") or die($conn->error);
                       $res = mysqli_fetch_assoc($fetch);       
                        }
                        ?>
                  <div class="card-body">
                      <form action="news_db.php" method="POST">
                    <div class="row" style="align-items: center">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                      
                          <label for="email2">Start Date</label>
          <input  type="date" class="form-control"  id="start-date"  placeholder="Enter Email" name="start_date" required="" value="<?php echo $res['start_date'] ?>" min="<?php echo date('Y-m-d') ?>"  />
                     
                        </div>
                        </div>
                          <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">End Date</label>
                          <input type="date" class="form-control" id="end-date" value="<?php echo $res['end_date'] ?>"   placeholder="Enter Email" name="end_date" required="" min="<?php echo date('Y-m-d') ?>" />
                       
                        </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Title</label>
                          <input  type="text" class="form-control" id="email2" value="<?php echo $res['title'] ?>" placeholder="Enter Title" name="title" required=""  />
                       
                        </div>
                        </div>
  <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Description</label>
                         <textarea name="description" class="form-control" cols="100" required><?php echo $res['description'] ?></textarea>
                       
                        </div>
                        </div>
                       
                        <div class="mx-3">
  <?php
      if(isset($_REQUEST['edit'])){

?>
 <button class="btn btn-success" value="<?php echo $_REQUEST['edit'] ?>" name="update" type="submit">Update</button>
<?php } else { ?>

                    <button class="btn btn-success" name="submit" type="submit">Submit</button>
<?php } ?>
                         </div>
                         </div>
                          </form>
                  </div>
                  </div>
                        <div class="card">
                  <div class="card-header">
                    <div class="card-title">News & Updates</div>
                             
                  
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Title</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Description</th>
                             <th>Action</th>
                            
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                           <th>Sr. No.</th>
                            <th>Title</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Description</th>
                             <th>Action</th>
                           
                          </tr>
                        </tfoot>
-->
                     <tbody>
                    <?php 
                          $sr=1;
                         $queryData = mysqli_query($conn,"SELECT * from news_update");
                         while($fetchData = mysqli_fetch_assoc($queryData)){
                             ?>
                         <tr>
                         <td class="text-center"><?php echo $sr++; ?></td>
                         <td class="text-start"><?php echo $fetchData['title']; ?></td>
                         <td class="text-end"><?php echo $fetchData['start_date']; ?></td>
                         <td class="text-end"><?php echo $fetchData['end_date']; ?></td>
                         <td class="text-start"><?php echo $fetchData['description']; ?></td>
                         <td class="text-center">
                                 <a href="news_update.php?edit=<?php echo $fetchData['id']?>" >
                             <button class="btn btn-success margin-10" name="submit"><i class="fas fa-edit"></i></button>
                                     </a>
                                 
                                 <a onclick="deleteFun('news_db.php?delete=<?php echo $fetchData['id']?>')" >
                             <button class="btn btn-danger margin-10 " name="submit"><i class="fas fa-trash-alt"></i></button>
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
 
  <script>
    // Get the input fields
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');

    // Update the min attribute of the End Date based on the Start Date
    startDateInput.addEventListener('change', function () {
        const selectedDate = this.value;
        if (selectedDate) {
            endDateInput.setAttribute('min', selectedDate);
        }
    });
</script>
  </body>
</html>
