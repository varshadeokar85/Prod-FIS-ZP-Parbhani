<?php
/*
$dis = $_POST['distance'];
    $lat = $_POST['lat'];
    $long = $_POST['long']; 
    $ofc = $_POST['ofc'];
  
   // echo "<script>alert($reason)</script>";
   // $dis=78;
    
    if($dis==''){
        
        echo "<script>alert('Please wait, we are fetching location');window.location='https://settribe.com/ams/Register/AMS-SETTribe/admin-dashboard/Homepage.php'</script>";
        
    }elseif($dis>100){
        
       echo "<script>alert('You are not in office');window.location='https://settribe.com/ams/Register/AMS-SETTribe/admin-dashboard/Homepage.php'</script>";
        
    }else{*/
?>

<!DOCTYPE html>
<html>
<head>
	<script>
		Dialog.getCurrentLocation();
	</script>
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
    </head>
<body>
    
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

   
   <div class="container-fluid">
       <div class="row">
					<div class="col-sm-12" style="align-content: center;align-items: center;text-align: center;">
						<div class="logo">
						    
						    <img src="../img/logo.png" class="zplogo">
						    <br>
							<span class="logo-font" style="color:navy;font-weight:bold">Nanded Club System</span>
							<h6 style="color:black;" class="mt-1"></h6>
						</div>
					</div>
					<div class="col-md-12" style="background-color:blue;height:15px;"></div>
				</div>
   </div>
   
   
 

        <form action="../attendance.php" method="POST">
   
        
<div class="container">	
  <div class="row">
	<div class="col-lg-6" align="center">
		<label>Capture Image</label>
		<div id="my_camera" class="pre_capture_frame"></div>
		<input type="hidden" name="captured_image_data" id="captured_image_data">
		<br>
		<input type="button" class="btn btn-info btn-round btn-file" value="Capture Image" id="captureImage" onClick="take_snapshot()">	
	</div>
	<div class="col-lg-6" align="center" id="divId">
		<label>Result</label>
		<div id="results" >
			<img style="width: 350px;" class="after_capture_frame" src="image_placeholder.jpg" />
		</div>
		<br>
		    <input type="text" hidden value="<?php echo $_SESSION['version'] ?>" id="version">
		    <input type="text" hidden value="<?php echo $_POST['distance'] ?>" name="distance" id="dis">
            <input type="text" hidden value="<?php echo $_GET['latitude'] ?>" name="lat" id="lat">
            <input type="text" hidden value="<?php echo $_GET['longitude'] ?>" name="long" id="long">
            <input type="text" hidden value="<?php echo $_GET['office'] ?>" name="ofc" id="ofc">
            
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
	 // play sound effect
	 //shutter.play();
	 // take snapshot and get image data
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

<?php // } ?>