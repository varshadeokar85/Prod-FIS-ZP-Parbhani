<style>
    @media only screen and (max-width: 600px) {
 
    .avatar-sm{
        display: none;
    }
    }
    @media screen and (max-width: 991.5px) {
        .logo-header .logo{
            color: white;
        }
         .logo-header{
            justify-content: center;
        }
    }

    
</style>
<div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="purple2">
                <div class="row" style="justify-content: space-between;"><div class="col-1">
                    <div class="nav-toggle">
                  
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              </div>
                    <div class="col-11">
                         <h5 class="m-2" style="font-weight :bold; text-align: center; color: white !important; margin-top: 20px !important;line-height: 0.8 !important; ">फिल्ड इन्स्पेक्शन सिस्टिम</h5>
                        <p style="font-size: 16px; text-align: center; color: white !important; ">जिल्हा परिषद, परभणी</p>
                    </div>
                    <div class="col-2">
              <a href="#" class="logo" style="top:0%; left: 85%;">
                <img
                  src="img/zp-parbhani-log.png"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="60"
                />
              </a>
                    </div></div>
              
            </div> 
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
         data-background-color="purple2" >
            <div class="container-fluid">
              <nav
                class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
            <h1 style="margin-left: 480px;
    color: white;">फिल्ड इन्स्पेक्शन सिस्टिम</h1>
               
              </nav>

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li
                  class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
                >
                  <a
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                  >
                    <i class="fa fa-search"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                      <div class="input-group">
                        <input
                          type="text"
                          placeholder="Search ..."
                          class="form-control"
                        />
                      </div>
                    </form>
                  </ul>
                </li>
                <?php
                 if ($_SESSION['role'] == "Member"){
                  ?>
<!--
                   <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="myQr.php">
                             <div class="avatar-sm">
                              <img
                                src="img/qr_image.png" class="avatar-img "
                              />
                            </div>
                            
                          </a>
                  </li>
-->
                  
                  <?php }else{
                       ?>
<!--
                <li class="nav-item topbar-user dropdown hidden-caret">
                   <a href="qrCodeScanner.php?check_sports=">
                             <div class="avatar-sm">
                              <img
                                src="img/scan_icon.png" class="avatar-img "
                              />
                            </div>
                            
                          </a>
                  </li>
-->
                  <?php } ?>
                <li class="nav-item topbar-user dropdown hidden-caret">
                   
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="assets/img/profile1.jpg"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?php echo $_SESSION['name']; ?></span>
                    </span>
                  </a>
<!--
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="assets/img/profile1.jpg"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
                          <div class="u-text">
                            <h4><?php echo $_SESSION['name']; ?></h4>
                            <p class="text-muted"></p>
                           
                          </div>
                        </div>
                      </li>
                      <li>
                        
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item"  href="#" onclick="logoutFun1('logout.php')">Logout</a>
                      </li>
                    </div>
                  </ul>
-->
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>

<script>
    
</script>
