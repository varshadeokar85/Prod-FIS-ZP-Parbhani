<?php
session_start();
include("include/conn.php");
include("include/sweetalert.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $username = $conn -> real_escape_string($_REQUEST['username']); // Use the input field for mobile number
    $password = $conn -> real_escape_string($_REQUEST['password']);

//   echo  "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    // SQL query to check for matching user with mobile_no
     $sql = "SELECT user_id, name, role, system_role, department, level, username
    FROM users 
    WHERE username = '$username' AND password = '$password'";
    $data = mysqli_query($conn, $sql);
 
    // Validate query result
    if ($data && mysqli_num_rows($data) === 1) {
        $fetch = mysqli_fetch_assoc($data);
        $_SESSION['user_id'] = $fetch['user_id'];
        $_SESSION['name']        = $fetch['name'];
        $_SESSION['role']        = $fetch['role'];
        $_SESSION['system_role'] = $fetch['system_role'];
        $_SESSION['department']  = $fetch['department'];
        $_SESSION['level']       = $fetch['level'];
        $_SESSION['username'] = $fetch['username'];
        
        if ($fetch['system_role'] == 'Admin') {
            echo "<script>window.location.href='adminDashboard.php';</script>";
            exit();
        }elseif ($fetch['system_role'] == 'hod') { // <-- Added HOD Check
            // Redirect Head of Department
            echo "<script>window.location.href='hodDashboard.php';</script>";
            exit(); // Stop script execution after redirection
            }
        else {
            echo "<script>window.location.href='EmpDashboard.php';</script>";
            exit();
        }
        
    } else {
        showSweetAlert("लॉगिन अयशस्वी", "कृपया योग्य युजरनेम व पासवर्ड वापरा.", "error", "login.php");
        exit();
    }
}

// Close the connection
$conn->close();
?>

<?php
//session_start();
//include("include/conn.php");
//include("include/sweetAlert.php");
//
//if(isset($_POST['login'])) {
//    $mobile_no = $_POST['mobile_no'];  
//    $password = $_POST['password'];  
//    $mobile_no = mysqli_real_escape_string($conn, $mobile_no);  
//        $password = mysqli_real_escape_string($conn, $password);  
//      
//        $sql = "select * from users where mobile_no = '$mobile_no' and password = '$password'";  
//      echo $sql;
//        $result = mysqli_query($conn, $sql);  
//        $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
//        $count = mysqli_num_rows($result);  
//          
//        if($count == 1){  
//            header("Location: /mohataDevi/mohatadevi_v9/index.php");
//            echo "<h1><center> Login successful </center></h1>";  
//        }  
//        else{  
//            echo "<h1> Login failed. Invalid username or password.</h1>";  
//        }     
//
//}



?>
