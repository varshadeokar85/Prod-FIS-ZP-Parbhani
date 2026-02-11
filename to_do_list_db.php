<?php
session_start();
//if(!isset($_SESSION['userId']) && empty($_SESSIOn['userId'])){
//    header('location:login');
//    die();
//}

include('include/conn.php');
$dateTime = date('Y-m-d H:i:s');

if(isset($_POST['create'])){
    //require_once('../include/sweetAlert.php');
    
    $taskName = addslashes($_POST['name']);
    $status = "Pending";
    $userId = $_SESSION['userId'];
    $query = mysqli_query($con, "INSERT INTO to_do_list (`userId`, `task`, `status`, `dateTime`) VALUES ('$userId', '$taskName', '$status', '$dateTime')") or die("Sorry Try Again");
    
    if($query){
        $status = true;
        $msg = "Project is created successfully...";
    } else {
        $status = false;
        $msg = "Sorry, project can't be create. Please try again.";
    }
    echo $msg;
    //setSession($status, $msg);
    //header('location:projectMaster');
}

if(isset($_POST['change'])){
    //require_once('../include/sweetAlert.php');
    
    $taskId = $_POST['task_id'];
    $get = mysqli_query($conn,"SELECT * FROM shift_allocation WHERE id = '$taskId'") or die("ERRORED 1");
    $resulting = mysqli_fetch_assoc($get);
    if($resulting['task_status']=="Completed"){
        $status = "Pending";
    }else{
        $status = "Completed";
    }
    $userId = $_SESSION['userId'];
    $query = mysqli_query($conn, "UPDATE shift_allocation SET `task_status` = '$status' WHERE id = '$taskId'") or die("ERRROED 2");
    
    if($query){
        $status = true;
        $msg = "Project is updated successfully...";
    } else {
        $status = false;
        $msg = "Sorry, project can't be update. Please try again.";
    }
    echo $msg;
    //header('location:projectMaster');
}

if(isset($_POST['delete'])){
    //require_once('../include/sweetAlert.php');
    
    $taskId = $_POST['task_id'];
    $query = mysqli_query($con, "DELETE FROM to_do_list WHERE id = '$taskId'") or die("Can't DELETED");
    if($query){
        $status = true;
        $msg = "Project is deleted successfully...";
    } else {
        $status = false;
        $msg = "Sorry, project can't be delete. Please try again.";
    }
    echo $msg;
    //header('location:projectMaster');
}


if(isset($_POST['fetch'])){
                                            $userId = $_SESSION['unique_id'];
                                          $today = date('Y-m-d');
//    echo "SELECT task,id,task_status FROM shift_allocation WHERE date='$today' AND employee = '$userId'";
										$lists = mysqli_query($conn,"SELECT task,id,task_status FROM shift_allocation WHERE date='$today' AND employee = '$userId'") or die("DIED");
                                            
										if(mysqli_num_rows($lists)==0){
										    echo "<h4 class='text-center' id='donttask'>You don't have any work list</h4>";
										} else{
                                            echo "<h4 class='text-center' id='donttask' style='display:none'>You don't have any work list</h4>";
                                        }
										while($fetch_list = mysqli_fetch_assoc($lists)){
										    ?>
											<li class="<?php if($fetch_list['task_status'] == 'Completed'){ echo 'completed'; } ?>">
												<div class="form-check form-check-flat">
													<label class="form-check-label" style="text-wrap: auto;">
														<input class="checkbox form-check-input" type="checkbox" <?php if($fetch_list['task_status'] == 'Completed'){ echo 'checked=""'; } ?> onclick="change_task('<?php echo $fetch_list['id']; ?>');">
													        <?php echo $fetch_list['task']; ?>
														<i class="input-helper"></i>
													</label>
												</div>
												<i class="remove ti-close" data-id="<?php echo $fetch_list['id']; ?>"></i>
											</li>	
										    <?php
										}
    ?>
<?php
										
}
?>