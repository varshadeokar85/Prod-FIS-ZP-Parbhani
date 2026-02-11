<?php 
include('include/conn.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Professional Registration Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
<script>

function fetchAmount() {
    var membership = document.getElementById("membership_type").value;

    // Check if a valid membership is selected
    if (!membership) {
        document.getElementById('amount').value = "Please select a membership type.";
        return;
    }

    // Optional: Display a loading message
    document.getElementById('amount').value = "Fetching amount...";

    // Perform AJAX request
    $.ajax({
        url: 'fetchamount.php', // URL to the PHP script
        type: 'POST',           // HTTP method
        data: { membership: membership }, // Data to send
        success: function(data) {
          
            // Display the returned amount in the element
            document.getElementById('amount').value = data;
        },
        error: function(xhr, status, error) {
            // Handle errors gracefully
            document.getElementById('amount').innerHTML = "Error fetching amount. Please try again.";
            console.error("AJAX Error: " + status + ": " + error);
        }
    });
}



</script>
    
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    display: flex;
    justify-content:right;
    align-items: center;
    min-height: 100vh;
   
    font-family: 'Poppins', sans-serif;
}

.container{
    max-width: 700px;
    width: 99000px;
    background: #ffffff;
    border-radius: 0.5rem;
    box-shadow: 0px 0px 0px 1px rgba(0, 0, 0, 0.1),
                0px 5px 12px -2px rgba(0, 0, 0, 0.1),
                0px 18px 36px -52px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin: 10px;
}

.container .title{
    padding: 25px;
    background: #f6f8fa;
}

.container .title p{
    font-size: 25px;
    font-weight: 500;
    position: relative;
}

.container .title p::before{
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30px;
    height: 3px;
    background: linear-gradient(to right, #F37A65, #D64141);
}

.user_details{
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 25px;
}
.user_details .input_box{
    width: calc(100% / 2 - 20px);
    margin: 0 0 12px 0;
}
.input_box label{
    font-weight: 500;
    margin-bottom: 5px;
    display: block;
}
.input_box label::after{
    content: " *";
    color: red;
}
.input_box input{
    width: 100%;
    height: 45px;
    border: none;
    outline: none;
    border-radius: 5px;
    font-size: 16px;
    padding-left: 15px;
    box-shadow: 0px 0px 0px 1px rgba(0, 0, 0, 0.1);
    background-color: #f6f8fa;
    font-family: 'Poppins', sans-serif;
    transition: all 120ms ease-out 0s;
}

.input_box input:focus,
.input_box input:valid{
    box-shadow: 0px 0px 0px 2px #AC8ECE;
}

form .gender{
    padding: 0px 25px;
}

.gender .gender_title{
    font-size: 20px;
    font-weight: 500;
}

.gender .category{
    width: 80%;
    display: flex;
    justify-content: space-between;
    margin: 5px 0;
}

.gender .category label{
    display: flex;
    align-items: center;
    cursor: pointer;
}

.gender .category label .dot{
    height: 18px;
    width: 18px;
    border-radius: 50%;
    margin-right: 10px;
    border: 4px solid transparent;
    transition: all 0.3s ease;
}

#radio_1:checked ~ .category label .one,
#radio_2:checked ~ .category label .two,
#radio_3:checked ~ .category label .three{
    border-color: #d9d9d9;
    background: #D64141;
}

.gender input{
    display: none;
}

.reg_btn{
    padding: 25px;
    margin: 15px 0;
}

.reg_btn input{
    height: 40px;
    width: 40%;
    border: none;
    font-size: 18px;
    font-weight: 500;
    cursor: pointer;
    background: linear-gradient(to right, #6861ce, #6610f2);
    border-radius: 5px;
    color: #ffffff;
    letter-spacing: 1px;
    text-shadow: 0px 2px 2px rgba(0, 0, 0, 0.2);
}

.reg_btn input:hover{
    background: linear-gradient(to right, #F37A65, #D64141);
}

@media screen and (max-width: 584px){

    .user_details{
        max-height: 340px;
        overflow-y: scroll;
    }

    .user_details::-webkit-scrollbar{
        width: 0;
    }

    .user_details .input_box{
        width: 100%;
    }

    .gender .category{
        width: 100%;
    }

}


@media screen and (max-width: 419px){
    .gender .category{
        flex-direction: column;
    }   
}
    </style>
<style>
    .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
    margin-top: -66px;
    margin-left: 32%;
    font-weight: 500;
        font-size:smaller;
        margin-bottom: 16%;
    line-height: 1.2;
    color: var(--bs-heading-color);
}
</style>
<style>
    .bg{
   
    width:85%;    
    }
</style>
   
    <style>
    /* Hide the image by default */
.responsive-image {
  display: none;
}

/* Show the image on screens larger than 768px (for tablet and laptop sizes) */
@media (min-width: 768px) {
  .responsive-image {
    display: block;
    width: 90%; /* Adjust size as needed */
  }
    .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
    margin-top: -52px;
    margin-left: 13%;
    font-size:larger;
    margin-bottom: 6%;
    font-weight: 500;
    line-height: 1.2;
    color: var(--bs-heading-color);
}
}
    </style>
    
</head>
<body>
<!--
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-primary text-white text-center">
            <h4>Registration Form</h4>
          </div>
          <div class="card-body">
            <form action="registration_db.php" method="POST">
               Full Name 
              <div class="mb-3">
                <label for="fullName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullName" name="name" placeholder="Enter your full name" required>
              </div>
-->
              
              <!-- Email -->
<!--
              <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email_id" placeholder="Enter your email" required>
              </div>
-->
              
              <!-- Phone Number -->
<!--
              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone" name="mobile_no" placeholder="Enter your phone number" required>
              </div>
-->
              
                           
              <!-- Gender -->
<!--
              <div class="mb-3">
                <label for="gender" class="form-label">Membership Type</label>
                <select class="form-select" id="membership_type" name="membership_type" onchange="fetchAmount();" required>
                  <option value="">Select type</option>
                  <?php
                   $query = mysqli_query($conn,"select type from plan_details") or die("error");
                   while($fetch = mysqli_fetch_assoc($query)) {
                   ?>
                     <option value="<?php echo $fetch['type']; ?>"><?php echo $fetch['type']; ?></option>
                  <?php } ?>
                </select>
              </div>
-->
              
<!--
   <div class="mb-3">
                <label for="phone" class="form-label">Amount</label>
                <input type="text" class="form-control" id="amount" name="amount" placeholder="Enter your phone number" value="<?php echo $res['amount'] ?>" readonly required>
              </div>
-->

<!--
<div class="mb-3" hidden>
                <label for="phone" class="form-label">Amount</label>
                <input type="text" class="form-control" id="role" name="role" placeholder="Enter your phone number" value="Member" hidden required>
              </div>
               Address 
              <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>
              </div>
-->
              
              <!-- Submit Button -->
<!--
              <div class="d-grid">
                <button type="submit" class="btn btn-primary" name="submit">Register</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
-->   
    <div class="bg">
   <img src="img/login-logo.png" class="responsive-image">
    </div>
    <div class="container">
         <div class="title">
          <div class="logo-header" data-background-color="white" style="padding-left: 0px;">
            <a href="#" class="logo">
                <hr style="color:black; margin-left:-6%;">
              <img src="img/logo11-removebg-preview.png" alt="navbar brand" class="navbar-brand" height="20" style="width: 84px;height: 80px;margin-top: -2%;">
              </a>
              <h4 style="font-weight :bold;"> Nanded Club - Registration Form</h4>
            <hr style="margin-left:-6%;">
            <div id="mob-view">
            <div style="position: fixed;right: 0;top: 0;display: flex;">
                               <a href="qrCodeScanner.php?check_sports=">
                          </a>
                           <a class="dropdown-toggle profile-pic px-2" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                    </div>
                  </a>
             </div>             
          </div>
          </div>
        </div>
        <form action="registration_db.php" method="POST">
            <center>
           <!-- <i class="bi bi-person-fill" style="font-size:40px;"></i>-->
            </center>
            <div class="user_details">
                <div class="input_box">
                   <label for="fullName" class="form-label">Full Name </label>
                     <input type="name" id="fullName" class="name-input" placeholder="Enter Your Full Name" required/>
                </div>
                <div class="input_box">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email_id" pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"placeholder="Enter your Email Address"  required>
                </div>
                <div class="input_box">
                <label for="phone" class="form-label">Phone Number</label>
             <input type="text" id="mobileNumber" class="mobile-input" placeholder="Enter Your Mobile Number" maxlength="10" pattern="^[0-9]{10}$" required />
                </div>
                 <div class="input_box">
                <label for="gender" class="form-label">Membership Type</label>
                    
                <select class="form-control" id="membership_type" name="membership_type" onchange="fetchAmount();" required>
                     <option value="">Select Type</option>
                     <?php
                   $query = mysqli_query($conn,"select type from plan_details") or die("error");
                   while($fetch = mysqli_fetch_assoc($query)) {
                   ?>
                     <option value="<?php echo $fetch['type']; ?>"><?php echo $fetch['type']; ?></option>
                  <?php } ?>
                     </select>
                </div>
<!--
                 <div class="input-box">
                <label for="gender" class="form-label">Membership Type</label>
                <select class="form-select" id="membership_type" name="membership_type" onchange="fetchAmount();" required>
                  <option value="">Select type</option>
                  <?php
                   $query = mysqli_query($conn,"select type from plan_details") or die("error");
                   while($fetch = mysqli_fetch_assoc($query)) {
                   ?>
                     <option value="<?php echo $fetch['type']; ?>"><?php echo $fetch['type']; ?></option>
                  <?php } ?>
                </select>
              </div>
-->
                <div class="input_box">
                    <label for="amount">Amount</label>
                    <input type="text" class="form-control" id="amount" name="amount" placeholder="Enter your phone number" value="<?php echo $res['amount'] ?>" readonly required>
                </div>
                
                <div class="input_box">
                    <label for="dob">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" placeholder="Date Of Birth" value="<?php echo $res['dob']; ?>" required>
                </div>
                <div class="input_box">
                    <label for="confirmPass">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your address" required></textarea>
                </div>
            </div>
            <center>
            <div class="reg_btn">
                <input type="submit" name="submit" value="Register">
            </div>
            </center>
        </form>
    </div>  
<script>
  const mobileNumberInput = document.getElementById("mobileNumber");

  // Allow only numeric digits
  mobileNumberInput.addEventListener("input", function(event) {
    // Remove non-numeric characters
    mobileNumberInput.value = mobileNumberInput.value.replace(/[^0-9]/g, '');
    
    // Ensure only 10 digits are allowed
    if (mobileNumberInput.value.length > 10) {
      mobileNumberInput.value = mobileNumberInput.value.substring(0, 10);
    }
  });
</script>
    

<!--  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->
</body>
</html>
