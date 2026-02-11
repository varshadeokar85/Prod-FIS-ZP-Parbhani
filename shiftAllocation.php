<!DOCTYPE html>
<?php
session_start();
include('include/sweatAlert.php');
?>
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
                  <a href="#">Shift Allocation</a>
                </li>
<!--
                 <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="qrCodeScanner.php?check_sports=">
                             <div class="avatar-sm">
                              <img
                                src="img/scan_icon.png" class="avatar-img " style="margin-left:65px;"/>
                            </div>
                            
                          </a>
                  </li>
                  <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="qrCodeScanner.php?check_sports=">
                             <div class="avatar-sm">
                              <img
                                src="assets/img/profile.jpg" class="avatar-img " style="margin-left:75px;"/>
                            </div>
                            
                          </a>
                  </li>
-->
<!--
                  <li class="nav-item">
                    <img
                        src="assets/img/profile.jpg"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                  </li>
-->
              </ul>
            </div>
            <div class="row" >
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Shift Allocation</div>
                  </div>
                    <?php 
                    $queryDetail = mysqli_query($conn,"SELECT * FROM shift_allocation WHERE all_id='{$_REQUEST['id']}'");
                    $fetrchDetail = mysqli_fetch_assoc($queryDetail);
                    ?>
                  <div class="card-body">
                      <form action="shiftAllocation_db.php" method="POST">
                    <div class="row" style="align-items: center">
                      <div class="col-md-6 col-lg-6">
                        <div class="form-group">
                          <label for="exampleFormControlSelect1">Employee</label>
                          <select class="form-select" id="exampleFormControlSelect1" name="employee" required>
                            <option selected disabled value="">Select Employee</option>
                            <?php 
                              $queryStaff = mysqli_query($conn,"SELECT name,id,unique_id FROM `staff_master`");
                              while($fetchStaff = mysqli_fetch_assoc($queryStaff)){
                                  ?>
                              <option <?php if($fetrchDetail['employee']==$fetchStaff['unique_id']){ echo "selected"; } ?> value="<?php echo $fetchStaff['unique_id']; ?>"><?php echo $fetchStaff['name']; ?></option>
                              <?php
                              }
                              ?>
                          </select>
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="date">Date</label>
                          <input type="date" class="form-control" id="date" name="date" value="<?php echo $fetrchDetail['date']; ?>" required>
                        </div>
                        </div>
                        <div class="col-md-3 col-lg-3">
                        <div class="form-group">
                          <label for="exampleFormControlSelectk">Shift</label>
                          <select class="form-select" id="exampleFormControlSelectk" name="shift" required>
                            <option selected disabled value="">Select Shift</option>
                           <option <?php if($fetrchDetail['shift']=="10 AM - 06 PM"){ echo "selected"; } ?>  value="10 AM - 06 PM">10 AM - 06 PM</option>
                           <option <?php if($fetrchDetail['shift']=="12 PM - 09 PM"){ echo "selected"; } ?>  value="12 PM - 09 PM">12 PM - 09 PM</option>
                           <option <?php if($fetrchDetail['shift']=="03 PM - 12 AM"){ echo "selected"; } ?>  value="03 PM - 12 AM">03 PM - 12 AM</option>
                           <option <?php if($fetrchDetail['shift']=="06 PM - 12 AM"){ echo "selected"; } ?> value="06 PM - 12 AM">06 PM - 12 AM</option>
                          </select>
                        </div>
                        </div>
                        <div id="taskContainer">
                       
                            <?php 
                            if(isset($_REQUEST['edit'])){   
                              $queryLoop = mysqli_query($conn,"SELECT task FROM shift_allocation WHERE all_id='{$_REQUEST['id']}'");
                                $l1=1;
                                while($fetchLoop = mysqli_fetch_assoc($queryLoop)){
                                    ?>
                            
                             <div class="row"  style="align-items: center" id="remove_<?php echo $l1; ?>">
                         <div class="col-md-6 col-lg-6">
                         <div class="form-group">
                               <label for="exampleFormControlSelectk">Tasks</label>
                          <div class="input-group">
                              
                            <span class="input-group-text">Task</span>
                              
                              <textarea class="form-control" aria-label="With textarea" name="tasks[]" required><?php echo $fetchLoop['task']; ?></textarea>
                              
    </div>
                        </div>
                        </div> 
                             <div class="col-md-6 col-lg-6">
                             <?php if($l1==1){ ?>
                             <button class="btn btn-success" id="addTask" type="button"><i class="fas fa-plus"></i></button>
                                 <?php }else{
                                        ?>
                            <button class="btn btn-danger" type="button" onclick="removeRow('remove_<?php echo $l1; ?>')"><i class="fas fa-minus"></i></button>
                                 <?php
                                    } ?>
<!--                    <button class="btn btn-danger"><i class="fas fa-minus"></i></button>-->
                        </div>
                        </div>
                            <?php
                                    $l1++;
                                }
                              ?>
                                <?php
                            }else{ ?>
                             <div class="row"  style="align-items: center">
                              <div class="col-md-6 col-lg-6">
                         <div class="form-group">
                               <label for="exampleFormControlSelectk">Tasks</label>
                          <div class="input-group">
                              
                            <span class="input-group-text">Task</span>
                            <textarea class="form-control" aria-label="With textarea" name="tasks[]" required></textarea>
                              </div>
                        </div>
                        </div>
                         <div class="col-md-6 col-lg-6">
                             
                             <button class="btn btn-success" id="addTask" type="button"><i class="fas fa-plus"></i></button>
<!--                    <button class="btn btn-danger"><i class="fas fa-minus"></i></button>-->
                        </div>
                            </div>
                               <?php
                                } ?>
                          
                         </div>
                        <div class="col-md-5 col-lg-5"></div>
                        <div class="col-md-3 col-lg-3" style="align-items: center;text-align :center">
                            <?php 
                            if(isset($_REQUEST['edit'])){
                                 date_default_timezone_set("Asia/kolkata");
                                ?>
                            <input type="hidden" name="dateTime" value="<?php echo date('Y-m-d H:i:s'); ?>">
                             <button class="btn btn-success" name="Update" type="submit" value="<?php echo $fetrchDetail['all_id']; ?>">Update</button>
                            
                            <a href="shiftAllocation.php"><button class="btn btn-danger" name="submit" type="button">Cancel</button></a>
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
                    <div class="card-title">Shift Allocation Table</div>
                             
                  
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Employee Name</th>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Tasks</th>
                              <th style="width: 115.25px;">Action</th>
                            
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                            <th>Sr. No.</th>
                            <th>Employee Name</th>
                            <th>Date</th>
                            <th>Shift</th>
                            <th>Tasks</th>
                            <th>Action</th>
                           
                          </tr>
                        </tfoot>
-->
                     <tbody>
                    <?php 
                          $sr=1;
                         $queryData = mysqli_query($conn,"SELECT DISTINCT(all_id),employee,shift,date,staff_master.name FROM shift_allocation JOIN staff_master ON shift_allocation.employee=staff_master.unique_id")or die('Query Failed');
                         while($fetchData = mysqli_fetch_assoc($queryData)){
                             ?>
                         <tr>
                         <td class="text-center"><?php echo $sr++; ?></td>
                         <td class="text-start"><?php echo $fetchData['name']; ?></td>
                         <td class="text-end"><?php
                             $date=date_create($fetchData['date']);
                            echo date_format($date,"d-m-Y");
                              ?></td>
                         <td class="text-start"><?php echo $fetchData['shift']; ?></td>
                         <td class="text-start"><?php $srTask=1;
                             $query_task = mysqli_query($conn,"SELECT task FROM shift_allocation WHERE all_id='{$fetchData['all_id']}'");
                             while($fetchTask = mysqli_fetch_assoc($query_task)){
                                 echo $srTask++.") ".$fetchTask['task']."<br>";
                             }
                             ?></td>
                             <td>
                                 <a href="shiftAllocation.php?edit=&id=<?php echo $fetchData['all_id']; ?>">
                             <button class="btn btn-success" name="submit"><i class="fas fa-edit"></i></button>
                                     </a>
                                 
                                 <a onclick="deleteFun('shiftAllocation_db.php?delete=&id=<?php echo $fetchData['all_id']; ?>')" >
                             <button class="btn btn-danger" name="submit"><i class="fas fa-trash-alt"></i></button>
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
      function removeRow(remove) {
//          alert("ok");
    // Get the div element by its ID
    var divToRemove = document.getElementById(remove);
        divToRemove.remove();
   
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
