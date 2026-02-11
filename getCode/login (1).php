<?php
session_start();
include("conn.php");

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $check = mysqli_query($dbconnect, "SELECT * FROM employee_master WHERE mobile_number = '$username' AND password = '$password'") or die(mysqli_error($dbconnect));
  $fetched = mysqli_fetch_assoc($check);

  if ($fetched['mobile_number'] != null) {
    if ($fetched['mobile_number'] == $username && $fetched['password'] == $password) {
      if ($fetched['designation'] != "Employee") {
        $_SESSION['username'] = strval($fetched['mobile_number']);
        $_SESSION['usname'] = strval($fetched['mobile_number']);
        $_SESSION['designation'] = $fetched['designation'];
        $_SESSION['category'] = $fetched['category'];
        $_SESSION['officeId'] = $fetched['office_id'];
        $_SESSION['department'] = $fetched['department'];
        $_SESSION['taluka'] = $fetched['taluka'];
      }
      if (!headers_sent()) {
        setcookie("username", strval($fetched['mobile_number']), time() + (86400 * 30), "/");
        setcookie("usname", strval($fetched['mobile_number']), time() + (86400 * 30), "/");
        setcookie("designation", $fetched['designation'], time() + (86400 * 30), "/");
        setcookie("category", strval($fetched['category']), time() + (86400 * 30), "/");
        setcookie("officeId", strval($fetched['office_id']), time() + (86400 * 30), "/");
        setcookie("department", strval($fetched['department']), time() + (86400 * 30), "/");
        setcookie("taluka", strval($fetched['taluka']), time() + (86400 * 30), "/");
        setcookie("name", strval($fetched['name']), time() + (86400 * 30), "/");
        setcookie("village", strval($fetched['village']), time() + (86400 * 30), "/");

        $date = date('Y-m-d');

        setcookie("date", $date, time() + (86400 * 30), "/");

        if ($fetched['designation'] == "Employee") {
          $q = mysqli_query($dbconnect, "SELECT intime, outtime FROM buffer_table WHERE date = '$date' AND mobileNumber = '{$fetched['mobile_number']}' ORDER BY id DESC LIMIT 1");
          $r = mysqli_fetch_assoc($q);

          $punch_in = $r['intime'];
          $punch_out = $r['outtime'];

          if ($r['intime'] == NULL) {
            $punch_in = "00:00:00";
          }

          if ($r['outtime'] == NULL) {
            $punch_out = "00:00:00";
          }
          setcookie("punch_in", $punch_in, time() + (86400 * 30), "/");
          setcookie("punch_out", $punch_out, time() + (86400 * 30), "/");
          setcookie("check", "checked", time() + (86400 * 30), "/");
        }
      } else {
        echo "Headers already sent, cannot set cookies.";
      }

      $pad = $fetched['designation'];
      if ($pad == "Admin") {
        $check_l = mysqli_query($dbconnect, "SELECT * FROM office WHERE o_lat = '' AND o_long = '' AND mob_no = '{$fetched['mobile_number']}'") or die("ERRORED");
        if (mysqli_num_rows($check_l) > 0) {
          header("location : g_location.php");
        } else {
          //   echo '<script>alert("ldnlkd");</script>';
          //   header("location : ../AMS-SETTribe/admin-dashboard/index.php");
?>
          <script>
            //   window.location = "g_show_location.php";
            window.location = "index-admin.php?mobileNumber=<?php echo $_SESSION['usname'] ?>&officeId=<?php echo $fetched['office_id']; ?>"
          </script>

        <?php

        }
      } elseif ($pad == "Super-Admin" || $pad == "NHM-Head" || $pad == "Civil-Head") {
        ?>
        <script>
          window.location = "index-super.php?mobileNumber=<?php echo $_SESSION['usname'] ?>&officeId=<?php echo $fetched['office_id']; ?>"
        </script>

      <?php
      } elseif ($pad == "Department-Head" || $pad == "Taluka-Head") {
      ?>
        <script>
          window.location = "index-super.php"
        </script>

      <?php
      } elseif ($pad == "Taluka") {
      ?>
        <script>
          window.location = "attendance_report_excel_superadmin.php"
        </script>


      <?php
      } elseif ($pad == "Technical") {
      ?>
        <script>
          window.location = "check_location.php"
        </script>

<?php
      } elseif ($pad == "Employee") {
        if ($username == "1234567890") {

          // echo "session - ".$userToken = $_SESSION['token'];
          // exit;
          $dbToken = $fetched['token'];
          $userToken = $_POST['token'];

          if ($userToken != $dbToken && !empty($dbToken)) {
            echo '<script>alert("Please logout from previous device");window.location = "login.php?token=' . $_POST['token'] . '";</script>';
            exit;
          } else {
            $update = mysqli_query($dbconnect, "UPDATE employee_master SET token = '$userToken' WHERE mobile_number = '{$fetched['mobile_number']}'") or die($dbconnect->error);
          }
          // header("location: test.php");
        }

        $getq = mysqli_query($dbconnect, "SELECT * FROM office WHERE office_id = '{$fetched['office_id']}'");
        $fetchl = mysqli_fetch_assoc($getq);
        $var = "";
        if ($fetched['multipleOffices'] != NULL) {
          $id = $fetched['multipleOffices'];
          $expId = explode(",", $id);
          $coordinates = "";
          foreach ($expId as $officeId) {
            $mysqlQ = mysqli_query($dbconnect, "SELECT o_lat, o_long FROM office WHERE office_id = '$officeId'");
            $getC = mysqli_fetch_assoc($mysqlQ);
            $coordinates .= $getC['o_lat'] . "-" . $getC['o_long'] . "-" . $officeId . ",";
          }
          $coordinates = rtrim($coordinates, ","); // Remove the trailing comma

          if ($_COOKIE['VERSION'] == 10) {
            $var = "sendDetails.php?mobileNumber=" . $fetched['mobile_number'] . "&officeId=" . $fetched['office_id'] . "&latitude=" . $fetchl['o_lat'] . "&longitude=" . $fetchl['o_long'] . "&name=" . $fetched['name'] . "&taluka=" . $fetched['taluka'] . "&village=" . $fetched['village'] . "&extraCoordinates=" . $coordinates;
          } else {
            $var = "sendDetails.php?mobileNumber=" . $fetched['mobile_number'] . "&officeId=" . $fetched['office_id'] . "&latitude=" . $fetchl['o_lat'] . "&longitude=" . $fetchl['o_long'] . "&name=" . $fetched['name'] . "&extraCoordinates=" . $coordinates;
          }

          // console.log("Multiple Offices");
        } else {
          if ($_COOKIE['VERSION'] == 10) {
            $var = "sendDetails.php?mobileNumber=" . $fetched['mobile_number'] . "&officeId=" . $fetched['office_id'] . "&latitude=" . $fetchl['o_lat'] . "&longitude=" . $fetchl['o_long'] . "&name=" . $fetched['name'] . "&taluka=" . $fetched['taluka'] . "&village=" . $fetched['village'];
          } else {
            $var = "sendDetails.php?mobileNumber=" . $fetched['mobile_number'] . "&officeId=" . $fetched['office_id'] . "&latitude=" . $fetchl['o_lat'] . "&longitude=" . $fetchl['o_long'] . "&name=" . $fetched['name'];
          }
        }
        header("location: $var");
      } else {
        echo '<script>alert("Something went wrong");</script>';
      }
    } else {
      echo '<script>alert("Invalid user credentials - 1");</script>';
    }
  } else {
    echo '<script>alert("Invalid user credentials - 2");</script>';
  }
}


//$_SESSION['token'] = $_GET['token'];

function isMobileDevice()
{
  return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if (isMobileDevice()) {

  $device = "Mobile";
} else {

  $device = "Desktop";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
  <script>
    window.OneSignal = window.OneSignal || [];
    OneSignal.push(function() {
      OneSignal.init({
        appId: "cea9bbea-68f8-418d-9683-8796c20c60aa",
      });
    });
  </script>
  <script>
    OneSignal.push(function() {
      /* These examples are all valid */
      OneSignal.getUserId(function(userId) {
        console.log("OneSignal User ID:", userId);
        // (Output) OneSignal User ID: 270a35cd-4dda-4b3f-b04e-41d7463a2316
        document.getElementById("value").value = userId;
        //8alert(userId);
      });
    });
  </script>


  <meta charset="UTF-8">
  <title>Log In</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

</head>
<style>
  @import url(https://fonts.googleapis.com/css?family=Roboto:300,400,700&display=swap);

  body {
    background: #f5f5f5;
  }


  .zplogo {
    width: 15%;
  }

  @media only screen and (max-width: 767px) {
    .hide-on-mobile {
      display: none;
    }

    .zplogo {
      width: 15%;
    }
  }

  .login-box {
    background: url(images/img-bg1.jpg);
    background-size: cover;
    background-position: center;
    padding: 15px;
    margin: 30px auto;
    min-height: 700px;
    -webkit-box-shadow: 0 2px 60px -5px rgba(0, 0, 0, 0.1);
    box-shadow: 0 2px 60px -5px rgba(0, 0, 0, 0.1);
  }

  .logo {
    font-size: 20px;
    text-align: center;
    color: navy;
    margin-bottom: 50px;
  }

  .logo .logo-font {
    color: navy;
    font-weight: bold;
    font-family: sans-serif;
  }

  @media only screen and (max-width: 767px) {
    .logo {
      font-size: 16px;
    }
  }

  .header-title {
    text-align: center;
    margin-bottom: 50px;
  }

  .login-form {
    max-width: 300px;
    margin: 0 auto;
  }

  .login-form .form-control {
    border-radius: 0;
    margin-bottom: 30px;
  }

  .login-form .form-group {
    position: relative;
  }

  .login-form .form-group .forgot-password {
    position: absolute;
    top: 6px;
    right: 15px;
  }

  .login-form .btn {
    border-radius: 0;
    -webkit-box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
  }

  .login-form .btn.btn-primary {
    background: #3b82fe;
    border-color: #3b82fe;
  }

  .slider-feature-card {
    background: #fff;
    max-width: 280px;
    margin: 0 auto;
    text-align: center;
    -webkit-box-shadow: 0 2px 25px -3px rgba(0, 0, 0, 0.1);
    box-shadow: 0 2px 25px -3px rgba(0, 0, 0, 0.1);
  }

  .slider-feature-card img {
    width: 100%;
    height: 320;
    margin-top: 15px;
  }

  .slider-feature-card h3,
  .slider-feature-card p {
    margin-bottom: 30px;
  }

  .carousel-indicators {
    bottom: -50px;
  }

  .carousel-indicators li {
    cursor: pointer;
  }

  .name {
    margin-top: 0.5rem !important;
  }

  .name {
    margin-top: 0.5rem !important;
  }


  .blink {
    animation: blink-animation 1s steps(5, start) infinite;
    -webkit-animation: blink-animation 1s steps(5, start) infinite;
  }

  @keyframes blink-animation {
    to {
      visibility: hidden;
    }
  }

  @-webkit-keyframes blink-animation {
    to {
      visibility: hidden;
    }
  }
</style>

<body>
  <input type="text" id="version" value="<?php echo $_SESSION['version']; ?>" hidden>
  <section class="body">
    <div class="container">
      <div class="login-box">
        <div class="row">
          <div class="col-sm-6">
            <div class="logo">

              <img src="images/logo.png" class="zplogo">
              <br>
              <span class="logo-font">Attendance Management System</span>
              <h6 style="color:black;font-weight:bold;" class="mt-1">जिल्हा परिषद, नांदेड</h6>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <br>
            <h3 class="header-title">LOG IN</h3>
            <form class="login-form" action="login.php" enctype="multipart/form-data" autocomplete="off" method="POST">
              <div class="form-group">
                <input type="text" class="form-control" required placeholder="Enter Username" name="username">
              </div>
              <div class="form-group">
                <input type="Password" class="form-control" required placeholder="Enter Password" name="password">
                <?php
                  if(!empty($_GET['token'])) { ?>
                        <input type="text" hidden name="token" value="<?php echo $_GET['token']; ?>">
                  <?php } else if (!empty($_COOKIE['token'])) { ?>
                        <input type="text" hidden name="token" value="<?php echo $_COOKIE['token']; ?>">

                  <?php }
                ?>
              </div>
              <input type="text" hidden id="value" name="value">
              <input type="text" hidden name="device" value="<?php echo $device ?>">
              <div class="form-group">
                <button class="btn btn-primary btn-block" type="submit" name="login">LOGIN</button>
              </div>

              <div class="form-group" style="text-align:center;">
                <a href="help.php"><b>
                    <p style="color:red;font-size:17px" class="blink">AMS Tutorial Videos</p>
                  </b></a>
              </div>
            </form>
          </div>
          <div class="col-sm-6 hide-on-mobile">
            <div id="demo" class="carousel slide" data-ride="carousel">
              <!-- Indicators -->
              <ul class="carousel-indicators">
                <li data-target="#demo" data-slide-to="0" class="active"></li>
                <li data-target="#demo" data-slide-to="1"></li>
              </ul>
              <!-- The slideshow -->
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <div class="slider-feature-card">
                    <img src="images/img11.png" alt="">

                  </div>
                </div>
                <div class="carousel-item">
                  <div class="slider-feature-card">
                    <img src="images/img21.png" alt="">

                  </div>
                </div>
              </div>
              <!-- Left and right controls -->
              <a class="carousel-control-prev" href="#demo" data-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </a>
              <a class="carousel-control-next" href="#demo" data-slide="next">
                <span class="carousel-control-next-icon"></span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
</body>

</html>