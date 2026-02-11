<?php
session_start();
if (empty($_COOKIE['usname'])) {
  header("location: login.php");
  exit;
}

if ($_COOKIE['date'] != date('Y-m-d')) {
  setcookie("punch_in", "00:00:00", time() + (86400 * 30), "/");
  setcookie("punch_out", "00:00:00", time() + (86400 * 30), "/");
  setcookie("date", date('Y-m-d'), time() + (86400 * 30), "/");
}

if ($_COOKIE['punch_out'] != "00:00:00") {
  if ($_COOKIE['punch_in'] > $_COOKIE['punch_out']) {

    setcookie("punch_out", "00:00:00", time() + (86400 * 30), "/");
  }
}

include('function.php');
include('conn.php');

$username = $_COOKIE['usname'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include('include-files/title.php'); ?>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
  <meta charset="utf-8" />
  <?php include('include-files/links.php'); ?>

  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap4.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/demo_1/style.css?v=1.2" />

  <style>
    .button1 {
      background-color: #1c87c9;
      border-radius: 60px;
      border: none;
      color: #eeeeee;
      cursor: pointer;
      display: inline-block;
      font-family: sans-serif;
      font-size: 15px;
      padding: 5px 15px;
      text-align: center;
    }

    @keyframes glowing {
      0% {
        background-color: #2ba805;
        box-shadow: 0 0 3px #2ba805;
      }

      50% {
        background-color: #49e819;
        box-shadow: 0 0 10px #49e819;
      }

      100% {
        background-color: #2ba805;
        box-shadow: 0 0 3px #2ba805;
      }
    }

    .button1 {
      animation: glowing 1300ms infinite;
    }

    @media screen and (max-width: 600px) {
      .mar {
        margin-top: -0.5rem !important;
      }

      #example_wrapper {
        padding-top: 65px !important;
      }

      .dataTables_length {
        margin-left: -80px;
      }
    }
  </style>

  <script>
    function sync() {
      Dialog.sync();
    }

    <?php if ($_COOKIE['officeId'] == "JLN_655f271f9268e") { ?>
      try {
        var dataResult = Dialog.checkLocalData();
      } catch (error) {
        console.log("Error occurred");
      }

      if (dataResult) {
        Swal.fire({
          title: "We have found data to be synced!",
          icon: 'warning', // Changed 'caution' to 'warning' (valid SweetAlert2 icon)
          text: "Please click the button below to sync the data to the server!",
          confirmButtonText: 'Sync',
          allowOutsideClick: false // Prevents closing the modal on outside click
        }).then((result) => {
          if (result.isConfirmed) {
            Dialog.sync();
          }
        });
      } else {
        // alert("No data to sync.");
      }

      // Dialog.clearSession();

    <?php } ?>

    function handleProcessResult(result) {

      if (result) {
        // alert("Function callled - "+ result)
        Swal.fire({
          title: "Data synced!",
          icon: 'success', // Changed 'caution' to 'warning' (valid SweetAlert2 icon)
          text: "Please click the button below to sync the data to the server!",
          confirmButtonText: 'Okay',
          cancelButtonText: "Dismiss",
          showCancelButton: true,
          allowOutsideClick: false // Prevents closing the modal on outside click
        }).then((result) => {
          if (result.isConfirmed) {
            window.location = "syncOnline.php";
          }
        });

      } else {
        // alert("Function callled - "+ result)
        Swal.fire({
          title: "Data could not sync!",
          icon: 'error', // Changed 'caution' to 'warning' (valid SweetAlert2 icon)
          text: "",
          confirmButtonText: 'Okay',
          cancelButtonText: "Dismiss",
          showCancelButton: true,
          allowOutsideClick: false // Prevents closing the modal on outside click
        }).then((result) => {
          if (result.isConfirmed) {

          }
        });
      }
      // alert("Function callled out")
    }

    function errorAlert(message, pagename) {
      Swal.fire({
        title: "",
        icon: 'error',
        text: message,
        confirmButtonText: 'Ok'
      }).then((result) => {
        if (result.isConfirmed) {
          // insertLog(logMessage);
        } else {
          // window.location = pagename;
        }
      })
    }

    function checkLocation(btn) {
      var Dis = Dialog.fetchLocation();
      document.getElementById("dis").value = Dis;
      var Distance = Math.round(Dis);
      var time = new Date().toLocaleTimeString();

      <?php $usname = $_COOKIE['usname']; ?>

      if (Distance <= 250 && Distance >= 0) {
        window.location = 'capture.php';
      } else {
        var coord = Dialog.getCurrentLocation();
        var [lat, long] = coord.split("-");
        var km = Math.round(Distance / 100) / 10;

        var message = `Device's current location is away from the office\nUsername - <?php echo $usname ?>,\n Device is ${Distance > 999 ? km + " KM" : Distance + " Meters"} away from office.\nTime - ${time}\nLatitude - ${lat} Longitude - ${long}`;
        errorAlert(message, "Homepage.php");
      }
    }
  </script>
</head>

<body class="sb-nav-fixed" style="overflow-x:hidden">
  <div class="container-scroller">
    <?php
    include('include-files/sidebar.php');
    include('include-files/header.php');

    $date = date('Y-m-d');
    /*$sql = $dbconnect->prepare("SELECT outtime, manhours FROM buffer_table WHERE date=? AND mobileNumber=? ORDER BY id DESC");
        $sql->bind_param('ss', $date, $username);
        $sql->execute();
        $res_c = $sql->get_result()->fetch_assoc();
        $count = $res_c ? 1 : 0;
        $sql->close();*/

    ?>

    <div class="main-panel">
      <div class="content-wrapper pb-0">
        <div class="row">
          <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <input type="hidden" name="distance" id="dis">
                <input type="hidden" name="lat" id="lat">
                <input type="hidden" name="long" id="long">
                <input type="hidden" name="ofc" id="ofc" value="<?php echo $_COOKIE['officeId']; ?>">
                <input type="hidden" name="version" id="version" value="<?php echo $_COOKIE['version']; ?>">

                <div class="row">
                  <?php if ($_COOKIE['punch_in'] == "00:00:00" || $_COOKIE['punch_out'] != "00:00:00") { ?>
                    <div class="col-md-3 mb-1">
                      <Button id='pin' class="btn btn-primary button1 w-50" onclick="checkLocation('punch_in')">Punch In</Button>
                    </div>
                  <?php  } else { ?>
                    <div class="col-md-3 mb-1">
                      <Button id="pout" class="btn btn-primary button1" onclick="checkLocation('punch_out')">Punch Out</Button>
                    </div>
                  <?php  } ?>

                  <?php
                  /* if ($res_c['manhours'] !== null || $count == 0) {
                                        ?>
                                            <div class="col-md-3 mb-1">
                                            <Button id='pin' class="btn btn-primary button1 w-50" onclick="checkLocation('punch_in')">Punch In</Button>
                                            </div>
                                        <?php
                                        } elseif ($res_c['manhours'] === null && $res_c['outtime'] === null) {
                                        ?>
                                            <div class="col-md-3 mb-1">
                                            <Button id="pout" class="btn btn-primary button1" onclick="checkLocation('punch_out')">Punch Out</Button>
                                            </div>
                                        <?php
                                        } */
                  ?>
                </div>

                <?php
                if ($_COOKIE['department'] == "Health Department") {

                  // Set the timezone and get today's date
                  date_default_timezone_set('Asia/Kolkata');
                  $tDate = date('Y-m-d');

                  // Create DateTime objects for the start and end of the current month
                  $startOfMonth = (new DateTime('first day of this month'))->format('Y-m-d');
                  $endOfMonth = date('Y-m-d', strtotime('-1 day'));

                  // Fetch the count of tourDiary records for the current month
                  $stmt = $dbconnect->prepare("SELECT COUNT(id) as cnt FROM tourDiary WHERE date BETWEEN ? AND ? AND mobile_number = ?");
                  $stmt->bind_param('sss', $startOfMonth, $endOfMonth, $username);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  $details = $result->fetch_assoc();
                  $stmt->close();

                  // Check if the count of tourDiary records is less than or equal to 3
                  if ($details['cnt'] < 4 && $details['cnt']!=3) {

                    // Fetch the punchInTime and punchOutTime for today's date
                    $stmt = $dbconnect->prepare("SELECT punchInTime, punchOutTime FROM tourDiary WHERE date = ? AND mobile_number = ?");
                    $stmt->bind_param('ss', $tDate, $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $getPData = $result->fetch_assoc();
                    $stmt->close();

                    // Determine which button to show based on punchInTime and punchOutTime
                    if (empty($getPData['punchInTime'])) { ?>
                      <p>टुर वर असतांना खालील 'टुर पंच इन / आऊट' चे वापर करावे.</p>
                      <div class="col-md-3 mb-1">
                        <a href="webcam/tourImage.php?state=PunchIn">
                          <button id='pin' class="btn btn-primary button1 w-50">Tour Punch In</button>
                        </a>
                      </div>
                    <?php } elseif ($getPData['punchInTime'] != NULL && $getPData['punchOutTime'] == NULL) { ?>
                      <p>टुर वर असतांना खालील 'टुर पंच इन / आऊट' चे वापर करावे.</p>
                      <div class="col-md-3 mb-1">
                        <a href="webcam/tourImage.php?state=PunchOut">
                          <button id='pin' class="btn btn-primary button1 w-50">Tour Punch Out</button>
                        </a>
                      </div>
                <?php }
                  }
                }
                ?>

                <!--<div class="row">
                                    <div class="col-md-3 mb-1">
                                        <hr>
                                        <b>
                                            <p>Punch In Time: <?php //echo $_COOKIE['punch_in'] ?? '-'; 
                                                              ?></p>
                                            <hr>
                                        </b>
                                        <b>
                                            <p>Punch Out Time: <?php //echo $_COOKIE['punch_out'] ?? '-'; 
                                                                ?></p>
                                            <hr>
                                        </b>
                                    </div>
                                </div>-->

                <div class="row">
                  <?php
                  /*$todayDate = date('Y-m-d');
                      $query = $conn->prepare("SELECT intime, outtime FROM buffer_table WHERE mobileNumber = ? AND date = ?");
                      $query->bind_param('ss', $_COOKIE['usname'], $todayDate);
                      $query->execute();
                      $result = $query->get_result();
                      $attendance = $result->fetch_assoc();*/
                  ?>

                  <div class="col-md-3 mb-1">
                    <hr>
                    <b>
                      <p>Punch In Time: <?php echo $_COOKIE['punch_in'] ?? '-'; ?></p>
                      <hr>
                    </b>
                    <b>
                      <p>Punch Out Time: <?php echo $_COOKIE['punch_out'] ?? '-'; ?></p>
                      <hr>
                    </b>
                  </div>
                </div>

                  <div class="three mb-3" style="margin-top:10px;">
                  <h1>Attendance Report</h1>
                </div>
                <form class="forms-sample" action="Homepage.php" method="post">
                  <div class="row" style="align-items: center">
                    <div class="form-group col-md-3">
                      <label class="label" style="color: black;">From Date</label>
                      <input class="form-control form-control-sm" type="date" autocomplete="off" id="date1" name="date1" value="<?php echo $_POST['date1'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
                    </div>
                    <div class="form-group col-md-3">
                      <label class="label" style="color: black;">To Date</label>
                      <input class="form-control form-control-sm" type="date" autocomplete="off" id="date2" name="date2" value="<?php echo $_POST['date2'] ?? date('Y-m-d'); ?>" style="height: 40px; text-align: center;">
                    </div>
                    <div class="col-md-2 mar">
                      <label class="label" style="color: black;">&nbsp;</label>
                      <button type="submit" name="show" class="btn btn-primary mr-2">Search</button>
                    </div>
                  </div>
                </form>

                <div class="row">
                  <div class="col-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <?php

                        if (isset($_POST['show'])) { ?>
                          <div class="table-responsive">
                            <table class="table custom-table text-dark table-striped dt-responsive nowrap dataTable no-footer" id="myTable" style="margin-bottom: 30px;" border="1">
                              <thead>
                                <tr>
                                  <th>Sr. No</th>
                                  <th>Date</th>
                                  <th>In Time</th>
                                  <th>Out Time</th>
                                  <th>Leave Reason</th>
                                  <th>Status</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php
                                $from = $_POST['date1'];
                                $to = $_POST['date2'];
                                $sr = 1;

                                // Fetch attendance records for the user between the given date range

                                $attendanceQuery = mysqli_query(
                                  $dbconnect,
                                  "(SELECT mobileNumber, date, intime, outtime FROM buffer_table WHERE date BETWEEN '$from' AND '$to' AND mobileNumber = '$username')
                                    UNION ALL (SELECT mobileNumber, date, intime, outtime FROM attendance WHERE date BETWEEN '$from' AND '$to' AND mobileNumber = '$username')");

                                // Store attendance data in an associative array indexed by date
                                $attendanceData = [];
                                while ($row = mysqli_fetch_assoc($attendanceQuery)) {
                                  $attendanceData[$row['date']][] = $row;
                                }

                                
                                // Fetch leave records for the user between the given date range
                                $leavesQuery = mysqli_query($dbconnect, "SELECT date, leave_reason, status FROM leaves WHERE date BETWEEN '$from' AND '$to' AND username = '$username' AND leave_reason != 'Tour Days' AND status != 'Rejected'");

                                // Store leave data in an associative array indexed by date
                                $leaveData = [];
                                while ($row = mysqli_fetch_assoc($leavesQuery)) {
                                  $leaveData[$row['date']] = $row;
                                }

                                // Create a DatePeriod to iterate over all dates in the range
                                $startDate = new DateTime($from);
                                $endDate = (new DateTime($to))->modify('+1 day');
                                $interval = new DateInterval('P1D');
                                $datePeriod = new DatePeriod($startDate, $interval, $endDate);

                                // Iterate through each date and display the corresponding attendance and leave data
                                foreach ($datePeriod as $date) {
                                  $c = $date->format('Y-m-d');

                                  // Check if attendance data exists for the current date

                                  $intime = "";
                                  $outtime = "";
                                  foreach ($attendanceData[$c] as $att) {
                                    $intime.= $att['intime']."<hr> ";
                                    $outtime.= $att['outtime']."<hr> ";
                                }

                                  // Check if leave data exists for the current date
                                  $leaveReason = isset($leaveData[$c]['leave_reason']) ? $leaveData[$c]['leave_reason'] : "";
                                  $status = isset($leaveData[$c]['status']) ? $leaveData[$c]['status'] : "";
                                ?>
                                  <tr>
                                    <td><?php echo $sr++; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($c)); ?></td>
                                    <td><?php if ($intime == NULL) {
                                          echo "-";
                                        } else {
                                          echo $intime;
                                        } ?></td>
                                    <td><?php if ($outtime == NULL) {
                                          echo "-";
                                        } else {
                                          echo $outtime;
                                        } ?></td>
                                    <td><?php if ($leaveReason == NULL) {
                                          echo "-";
                                        } else {
                                          echo $leaveReason . " - " . $status;
                                        } ?></td>
                                    <td><?php if ($intime != NULL && $outtime == NULL) {
                                          echo "-";
                                        } elseif ($outtime != NULL) {
                                          echo "Present<br>";
                                        }
                                        if ($leaveReason != NULL) {
                                          echo "Leave";
                                        }
                                        if ($outtime == NULL && $leaveReason == NULL) {
                                          if ($intime == NULL) {
                                            echo "Absent";
                                          }
                                        } ?></td>
                                  </tr>
                                <?php
                                }
                                ?>
                              </tbody>
                            </table>
                          </div>
                        <?php }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>
            
                
                </div>
            </div>
          </div>
        </div>
      </div>

      <?php include('include-files/footer.php'); ?>
    </div>
  </div>

  <?php include('include-files/scripts.php'); ?>

  <script>
    $("#toggle-btn").on('click', function() {
      $("#sidebar").toggleClass('active');
    })
  </script>
</body>

</html>