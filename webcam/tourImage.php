<?php

session_start();
$username = $_COOKIE['usname'];
$date = date('Y-m-d');
include('../conn.php');
    $getQ = mysqli_query($dbconnect,"SELECT leave_reason FROM leaves WHERE date = '$date' AND username = '$username'");
        $getD = mysqli_fetch_assoc($getQ);
        
        if($getD['leave_reason']=="") {
            $query = mysqli_query($dbconnect,"INSERT INTO leaves(username,leave_reason,date,status,by_user,remark,reasons) VALUES('$username','Tour Days','$date','Pending','$username','$reason','$reason')");
        } elseif($getD['leave_reason']=="Tour Days") {
            
        } else { ?>
            <script>
                alert("On <?php echo date('d-m-Y',strtotime($date)); ?>, You already applied for <?php echo $getD['leave_reason'] ?>.");
                window.location = "../index.php";
            </script>
        <?php }
?>

<!DOCTYPE html>
<html>
<head>
<title></title> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.24/webcam.js"></script>
<!-- Bootstrap theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>  
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />

<style>
    .zplogo
{
    width:15%;
}
@media only screen and (max-width: 767px) {
  .hide-on-mobile {
    display: none;
  }
  .zplogo
{
    width:15%;
}
}
</style>

<script>

    function myFunction() {
    // Your code here
    var coord = Dialog.getCurrentLocation();
        const myArray = coord.split("-");
        const lat = myArray[0];
        const longs = myArray[1];
                
        document.getElementById('lat').value = lat;
        document.getElementById('long').value = longs;
}

// Call the function every 1000 milliseconds (1 second)
setInterval(myFunction, 1000);

    
</script>
    </head>
<body>
    
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

   
   <div class="container-fluid">
       <div class="row">
					<div class="col-sm-12" style="align-content: center;align-items: center;text-align: center;">
						<div class="logo">
						    
						    <img src="../images/logo.png" class="zplogo">
						    <br>
							<span class="logo-font" style="color:navy;font-weight:bold">Attendance Management System</span>
							<h6 style="color:black;" class="mt-1">जिल्हा परिषद, नांदेड</h6>
						</div>
					</div>
					<div class="col-md-12" style="background-color:blue;height:15px;"></div>
				</div>
   </div>
   
   
   
<form action="../insertTour.php" method="POST">
        
<div class="container">	
  <div class="row">
	<div class="col-lg-6" align="center">
	    <br>
	    <?php 
	        if($_GET['state']=="PunchIn") { ?>
	            <label><u>आपण कुठे जात आहे?</u></label><br>
	            <input type="text" class="form-control" required name="ofc" id="ofc"><br>        
	        <?php } else {
	            
	        }
	    ?>
	    
		<label>Capture Image</label>
		<div id="my_camera" class="pre_capture_frame"></div>
		<input type="hidden" name="captured_image_data" id="captured_image_data">
		<br>
		<input type="button" class="btn btn-info btn-round btn-file" value="Capture Image" id="captureImage" onClick="take_snapshot()">	
	</div>
	<div class="col-lg-6" align="center" id="divId">
		<label>Result</label>
		<div id="results">
			<img style="width: 350px;" class="after_capture_frame" src="image_placeholder.jpg" />
		</div>
		<br>
            <input type="text" hidden name="lat" id="lat">
            <input type="text" hidden name="long" id="long">
            
            <button type="submit" class="btn btn-success">Save Picture</button>
		    
	</div>
	<div class="col-lg-6" align="center" id="img">
	    <img style="width: 350px;" src="capture_image1.png" />
	</div>
  </div><!--  end row -->
</div><!-- end container -->

</form>

    </body>

<script language="JavaScript">
	 // Configure a few settings and attach camera 250x187
	 Webcam.set({
	  width: 350,
	  height: 287,
	  image_format: 'jpeg',
	  jpeg_quality: 90
	 });	 
	 Webcam.attach( '#my_camera' );
	
	var divId = document.getElementById("divId");
	 divId.style.display = "none";
	 
	 var img = document.getElementById("img");
	 img.style.display = "block";
	 
	function take_snapshot() {
	 Webcam.snap( function(data_uri) {
	 // display results in page
	 document.getElementById('results').innerHTML = 
	  '<img class="after_capture_frame" src="'+data_uri+'"/>';
	 $("#captured_image_data").val(data_uri);
	 });	 
	 
	 var capture = document.getElementById("captureImage");
	 capture.value = "Retry";
	 
	 var divId = document.getElementById("divId");
	 divId.style.display = "block";
	 
	 var img = document.getElementById("img");
	 img.style.display = "none";
	 
	}

	function saveSnap(){
	var base64data = $("#captured_image_data").val();
	 $.ajax({
			type: "POST",
			dataType: "json",
			url: "capture_image_upload.php",
			data: {image: base64data},
			success: function(data) { 
				alert(data);
			}
		});
	}
</script>
</html>