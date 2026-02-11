<!DOCTYPE html>
<?php // include('include/conn.php');
 ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("include/title.php"); ?>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');

:root {
    --first-color: #12192c;
    --text-color: #8590ad;

    --body-font: 'Roboto', sans-serif;
    --big-font-size: 2rem;
    --normal-font-size: .938rem;
    --smaller-font-size: .875rem;
}

@media screen and (min-width: 768px) {
    :root {
        --big-font-size: 2.5rem;
        --normal-font-size: 1rem;
    }
}

*,::before,::after { box-sizing: border-box; }

body {
    margin: 0;
    padding: 0;
    font-family: var(--body-font);
    color: var(--first-color);
}
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 5px 50px;
  background-color: #f8f9fa;
  border-top: 25px solid #5c55bf ;
  border-bottom: 25px solid #5c55bf ;
  position: relative;
}

.header img {
  height: 100px;
  width:auto;
}

.header-center {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  text-align: center;
  line-height: 1.3;
}

.header-center h1 {
  margin: 0;
  font-size: 34px;
  color: #0066b2;
}

.header-center h2 {
  margin: 5px 0 0;
  font-size: 24px;
  color:#6495ED
}

/* ✅ Responsive Styles */
@media (max-width: 768px) {
  .header {
    padding: 5px 20px;
  }

  .header img {
    height: 60px;
  }

  .header-center h1 {
    font-size: 20px;
  }

  .header-center h2 {
    font-size: 16px;
  }
}

h1 { margin: 0; }
a { text-decoration: none; }
img { max-width: 55%; height:50%;}

.l-form {
    position: relative;
    height: auto;
    overflow: hidden;
}

.shape1, .shape2 {
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
}

    .shape1 { 
        top: -7rem;
        left: -3.5rem;
        background: linear-gradient(122deg, rgb(2 108 223 / 87%) 27.4%, rgb(0 255 255 / 22%) 92.7%);
    }

    .shape2 {
        bottom: -6rem;
        right: -5.5rem;
        background: linear-gradient(122deg, rgb(2 108 223 / 87%) 27.4%, rgb(0 255 255 / 22%) 92.7%);
        transform: rotate(180deg);
    }

.form {
    height: auto;
    display: grid;
    justify-content: center;
    align-items: center;
    padding: 0 1rem;
}
.logo-left {
  position: relative;
  left: -17px;
}





/*.form-content { width: 290px; }*/
/*.form-img { display: none; }*/

.form-title {
    font-family: sans-serif;
    font-size: var(--big-font-size);
    font-weight: 500;
    margin-bottom: 2rem;
}

.form-div {
    position: relative;
    display: grid;
    grid-template-columns: 7% 93%;
    margin-bottom: 1rem;
    padding: 0.25rem 0;
    border-bottom: 1px solid var(--text-color);
}

    .form-div.focus { border-bottom: 1px solid var(--first-color); }

.form-div-one { margin-bottom: 3rem; }
.form-icon { 
    font-size: 1.5rem; 
    color: black;
    background-color: white;
    transition: .3s; 
}

    .form-div.focus .form-icon { color: var(--first-color); }

.form-label {
    display: block;
    position: absolute;
    left: 0.75rem;
    top: 0.25rem;
    font-size: var(--normal-font-size);
    color: var(--text-color);
    transition: .3s;
}

    .form-div.focus .form-label {
        top: -1.5rem;
        font-size: .875rem;
        color: var(--first-color);
    }

.form-div-input { position: relative; }

.form-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    background: none;
    padding: 0.5rem .75rem;
    font-size: 1.2rem;
    color: var(--first-color);
    transition: .3s;
}

.form-forgot {
    display: block;
    text-align: right;
    margin-bottom: 2rem;
    font-size: var(--normal-font-size);
    color: var(--text-color);
    font-weight: 500;
    transition: .5s;
}

    .form-forgot:hover { color: var(--first-color); }

.form-button {
    width: 100%;
    padding: 1rem;
    font-size: var(--normal-font-size);
    outline: none;
    border: none;
    margin-bottom: 3rem;
    background-color: var(--first-color);
    color: #fff;
    border-radius: .5rem;
    cursor: pointer;
    transition: .3s;
}

    .form-button:hover { box-shadow: 0px 15px 36px rgba(0, 0, 0, .15); }

.form-social { text-align: center; }

.form-social-text {
    display: block;
    font-size: var(--normal-font-size);
    margin-bottom: 1rem;
}

.form-social-icon {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 30px;
    height: 30px;
    margin-right: 1rem;
    padding: 0.5rem;
    background-color: white;
    color: #fff;
    font-size: 1.25rem;
    border-radius: 50%;
    transition: .5s;
}

    .form-social-icon:hover { background-color: var(--first-color); }

@media screen and (min-width: 968px) {
    .shape1 { 
        width: 400px;
        height: 400px;
        top: -11rem;
        left: -6.5rem;
    
    }
    

    .shape2 {
        width: 300px;
        height: 300px;
        right: -6.5rem;
    }

    .form {
        grid-template-columns: 1.5fr 1fr;
        padding: 0 2rem;
    }

    /*.form-content { width: 320px; }*/
    .form-img { 
        display: block;
        width: 700px;
        justify-self: center; 
    }
}
        
        @media only screen and (max-width: 600px) {
            #loginH{
                
                margin-top: 10px;
/*                display: none;*/
            }
}
        #loginH{
            text-align: center;
    font-family: fantasy;
    color: #5c55bf ;
        }
       /* Footer */
    .custom-footer {
      background: #5c55bf ;
      color: white;
      text-align: center;
      padding: 10px;
      font-size: 14px;
    }
    .custom-footer span {
      font-weight: bold;
    }
    .custom-footer a {
      color: #ffcc00;
      text-decoration: none;
    }
        
    </style>
</head>
<body>

<div class="header">
<img src="img/satymev-jayte.png" alt="Left Logo" class="logo-left">
<!-- Replace with your left logo -->
    
    
  <div class="header-center">
    <h1>फिल्ड इन्स्पेक्शन सिस्टिम</h1>
    <h2><span style="margin-left: 10px; display: inline-block;">जिल्हा परिषद, परभणी</span></h2>
  </div>
    <img src="img/zpparbhani1.png" alt="Right Logo"> <!-- Replace with your right logo -->
  </div>



    <div class="l-form">
        <!-- <div class="shape1"></div>
        <div class="shape2"></div> -->

        <div class="form" >
            <div class="card-body" style="justify-content: center;
    display: flex
;">
        <!--<img src="img/login.png" alt="image" class="img-fluid" style="filter: contrast(1.1) brightness(1.05) blur(0px);">-->

          <img src="img/login1.jpg" alt="image" class="img-fluid" style="">


             </div>
            <form action="logindb.php" method="post" class="form-content">
                <h1 class="form-title" style="text-align: center; font-size: 34px; margin-top: -30px;  font-weight: bold; color: #0066b2;" id="loginH">लॉगिन</h1>
                <!-- <h1 class="form-title" style="text-align: center; font-size: 28px; margin-top: -24px;color:#6495ED !important;" id="loginH">जिल्हा परिषद, कोल्हापुर</h1>
                -->  <div class="form-div form-div-one "> 
                    <div class="form-icon">
                     <i class='bx bxs-user-circle'></i>
                    </div>

                    <div class="form-div-input">
                        <label for="" class="form-label">यूजरनेम</label>
                        <input type="text" class="form-input" name="username" required>
                    </div>
                </div>

                <div class="form-div">
                    <div class="form-icon">
                     <i class='bx bx-lock'></i>
                    </div>

                    <!-- Make sure Font Awesome is included in your <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="form-div-input" style="position: relative;">
    <label for="password" class="form-label"> पासवर्ड</label>
    <input type="password" id="password" class="form-input" name="password" required>

    <!-- Eye Icon -->
    <i class="fa-solid fa-eye" id="togglePassword" 
       style="position: absolute; right: 10px; top: 14px; cursor: pointer;"></i>
</div>

<script>
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);

        // toggle icon between eye and eye-slash
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });
</script>

                </div>

<!--                <a href="#" class="form-forgot">Forgot Password?</a>-->

                <input type="submit"  name="login" value="Login" class="form-button" style="background-color:#5c55bf ;margin-bottom :0px" style="">
                         <!-- <div class="reg_btn" style="padding :0px;margin :0px">
<p>Don't have an account ? <a href="registration.php">Registration</a></p>
                
                    </div> -->

<!--
                <div class="form-social">
                    <span class="form-social-text">Or login with</span>

                   <a href="#" class="form-social-icon"><i class='bx bxl-facebook' style="color: #3b5998;"></i></a>
<a href="#" class="form-social-icon">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24px" height="24px">
        <path fill="#EA4335" d="M24 9.5c3.27 0 6.2 1.2 8.48 3.16l6.36-6.36C34.36 2.8 29.42 0 24 0 14.83 0 7.09 5.6 3.2 13.76l7.5 5.84C13.2 12.24 18.2 9.5 24 9.5z"></path>
        <path fill="#34A853" d="M46.67 24.14c0-1.6-.14-3.12-.41-4.58H24v9.16h12.83c-.56 2.9-2.24 5.38-4.83 7.06l7.5 5.84c4.4-4.06 7.17-10.06 7.17-17.48z"></path>
        <path fill="#FBBC04" d="M10.88 28.76c-.56-1.68-.88-3.48-.88-5.26s.32-3.58.88-5.26l-7.5-5.84C1.2 17.94 0 20.82 0 24s1.2 6.06 3.38 8.6l7.5-5.84z"></path>
        <path fill="#4285F4" d="M24 48c6.5 0 12-2.14 16-5.8l-7.5-5.84c-2.14 1.4-4.86 2.24-8.5 2.24-5.8 0-10.8-3.74-12.62-8.84l-7.5 5.84C7.1 42.4 14.83 48 24 48z"></path>
        <path fill="none" d="M0 0h48v48H0z"></path>
    </svg>
</a>

<a href="#" class="form-social-icon"><i class='bx bxl-instagram' style="color: #E4405F;"></i></a>

                </div>
-->
                
            </form>
        </div>
    </div>

    <script src="main.js"></script>
    <script>
    const inputs = document.querySelectorAll(".form-input");

function addfocus() {
    let parent = this.parentNode.parentNode;
    parent.classList.add("focus");
}

function remfocus() {
    let parent = this.parentNode.parentNode;
    if(this.value == ""){
        parent.classList.remove("focus");
    }
}

inputs.forEach(input => {
    input.addEventListener("focus", addfocus);
    input.addEventListener("blur", remfocus)
});
    </script>

<style>
    .custom-footer {
        background-color: #f2f2f2;
        padding: 10px 20px;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        font-size: 14px;
        color: #333;
        box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1);
        margin-top: 3px;
    }

    .custom-footer div {
        margin: 5px 0;
        text-align: center;
    }

    .custom-footer a, .custom-footer span {
        /* color: #5c55bf ; */
        text-decoration: none;
    }

    @media(min-width: 768px) {
        .custom-footer {
            flex-direction: row;
            justify-content: space-between;
        }

        .custom-footer div {
            text-align: left;
            width: 50%;
        }

        .custom-footer div:last-child {
            text-align: right;
        }
    }
    @media only screen and (max-width: 600px) {
  .header-center h1 {
    font-size: 18px; /* Adjust as needed */
  }

  .header-center h2 {
    font-size: 13px; /* Adjust as needed */
  }
}


</style>

<footer class="custom-footer" style="background-color: #5c55bf; color: white;position: fixed;bottom: 0;">
    <div>© Copyright <span>जिल्हा परिषद, परभणी</span></div>
    <div>Developed & Maintained by <a href="settribe.com">SETTribe</a></div>
</footer>

</body>
</html>