<!DOCTYPE html>
<?php
include('include/conn.php');


?>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Kaiadmin - Bootstrap 5 Admin Dashboard</title>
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
<?php
include('include/sweetAlert.php');



?>

<?php

if(isset($_POST['approve'])) {
//include('include/sweatAlert.php');
$id = $_POST['approve'];
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update users set status='Approved' where id='$id'") or die("ERROR 50");

 if ($query) {
     echo '<script>sweetalert("Registration Approved Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
    }
}


if(isset($_POST['reject'])) {
include('include/sweatAlert.php');
$id = $_POST['reject'];
//echo "Update users set status='Approved' where id='$id'";


$query = mysqli_query($conn,"Update users set status='Rejected' where id='$id'") or die("ERROR 50");

 if ($query) {
     echo '<script>sweetalert("Registration Rejected Successfully","approve_reject.php");</script>';
    } else {
          echo '<script>erroralertsorry("Something went wrong!","approve_reject.php","");</script>';
    }
}

?>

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
@import url('https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&display=swap');
:root{
    --white:#fff;
    --main-color: #F5841C;
}
h1{ padding: 0 0 30px; }
.counter{
    color: var(--main-color);
    font-family: 'Hind', sans-serif;
    text-align: center;
    width: 200px;
    padding: 20px 10px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}
.counter:before{
    content: "";
    background: var(--white);
    width: calc(100% - 10px);
    height: calc(100% - 10px);
    transform: translateX(-50%) translateY(-50%);
    position: absolute;
    top: 50%;
    left: 50%;
    box-shadow: 0 0 8px rgba(0,0,0,0.6);
    z-index: -1;
}
.counter .counter-icon{
    font-size: 35px;
    line-height: 35px;
    margin: 0 0 15px;
}
.counter .counter-icon:before,
.counter .counter-icon:after{
    content: "";
    background: var(--main-color);
    width: 150px;
    height: 150px;
    position: absolute;
    top: 0;
    right: 0;
    z-index: -2;
}
.counter .counter-icon:after{
    top: auto;
    bottom: 0;
    right: auto;
    left: 0;
}
.counter h3{
    font-size: 20px;
    font-weight: 500;
    text-transform: capitalize;
    margin: 0 0 10px;
}
.counter .counter-value{
    font-size: 35px;
    font-weight: 600;
    display: block;
}
.counter.green{ --main-color: #7DBB34; }
.counter.gray{ --main-color: #2E3D44; }
.counter.darkblue{ --main-color: #123061; }
@media screen and (max-width:990px){
   .counter{ margin-bottom: 30px; }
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
<!--    End Header-->
        <div class="container">
         <div class="page-inner">
            <div class="page-header">
              <h3 class="fw-bold mb-3">Admin</h3>
<!--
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
                  <a href="#">Aprrove And Reject</a>
                </li>
              </ul>
-->
            </div>
     <div class="container">
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="counter gray">
                <div class="counter-icon">
                    <span><i class="fa fa-globe"></i></span>
                </div>
                <h3>Web Designing</h3>
                <span class="counter-value">1963</span>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="counter darkblue">
                <div class="counter-icon">
                    <span><i class="fa fa-rocket"></i></span>
                </div>
                <h3>Web Development</h3>
                <span class="counter-value">2056</span>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="counter gray">
                <div class="counter-icon">
                    <span><i class="fa fa-user"></i></span>
                </div>
                <h3>Brand Building</h3>
                <span class="counter-value">1756</span>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="counter darkblue">
                <div class="counter-icon">
                    <span><i class="fa fa-briefcase"></i></span>
                </div>
                <h3>Responsive Design</h3>
                <span class="counter-value">1823</span>
            </div>
        </div>
    </div>
</div> <br><br>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Aprrove And Reject</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="basic-datatables"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                            <th>Membership Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                              <th>Action</th>
                          </tr>
                        </thead>
<!--
                        <tfoot>
                          <tr>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Office</th>
                            <th>Age</th>
                            <th>Start date</th>
                            <th>Salary</th>
                          </tr>
                        </tfoot>
-->
                        <tbody>
                          <tr>
                      <?php 
              $query = mysqli_query($conn,"select * from users") or die($conn->error);
               while($res = mysqli_fetch_assoc($query)) {
                         ?>
                  <td><?php echo $res['name'] ?></td>
                  <td><?php echo $res['email_id'] ?></td>
                  <td><?php echo $res['mobile_no'] ?></td>
                   <td><?php echo $res['membership_type'] ?></td>
                    <td><?php echo $res['amount'] ?></td>
                      <td><?php echo $res['status'] ?></td>
                   <td>
<form action="approve_reject.php" method="post">
        <div class="form-button-action">
                            <button
  type="submit"
  data-bs-toggle="tooltip"
  title="Approve"
  class="btn btn-link btn-success btn-lg"
  data-original-title="Confirm Task"
  value="<?php echo $res['id'] ?>"
name="approve"
>
  <i class="fa fa-check"></i>
</button>

                                <button
                                  type="submit"
                                  data-bs-toggle="tooltip"
                                  title="Reject"
                                  class="btn btn-link btn-danger"
                                  data-original-title="Remove"
                                 name="reject"
                                 value="<?php echo $res['id'] ?>"
                   onclick='deleteFun("approve_reject.php")'
                                >
                                  <i class="fa fa-times"></i>
                                </button>
                              </div>
</form>
                                  </td>
                   
                    
                <?php } ?>
                        </tr>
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
    <!--   Core JS Files   -->
       <?php include('include/scripts.php'); ?>

    <script>
      $(document).ready(function () {
        $("#basic-datatables").DataTable({});

    

    
      });
    </script>
    <script>
window.onload = function() {
    $('.counter-value').each(function(){
        $(this).prop('Counter',0).animate({
            Counter: $(this).text()
        },{
            duration: 3500,
            easing: 'swing',
            step: function (now){
                $(this).text(Math.ceil(now));
            }
        });
    });
}
      </script>  
  </body>
</html>

