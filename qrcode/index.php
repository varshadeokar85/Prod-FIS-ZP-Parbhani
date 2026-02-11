<!DOCTYPE html>
<html lang="en" >
<head>
	<title>QR Code Generator</title>
	<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>
	<link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css'>
	<style>
		body {
			margin: 0;
			background-color: #ecfab6;
		}
	</style>
</head>
<body>
	<div class="container py-3">

		<div class="row">
			<div class="col-md-12"> 

				<div class="row justify-content-center">
					<div class="col-md-6">
						<!-- form user info -->
						<div class="card card-outline-secondary">
							<div class="card-header">
								<h3 class="mb-0">User Information</h3>
							</div>
							<?php
							$first_name = "Babaji";
							$last_name = "Technical";
							$email = "email@gmail.com";
							$company = "babajitechnical";
							$website = "http://www.google.com";

							if (isset($_POST["btnsubmit"])) {
									// $first_name = $_POST["first_name"];
									// $last_name = $_POST["last_name"];
									// $email = $_POST["email"];
									// $company = $_POST["company"];
									$website = $_POST["website"];

									/*echo "<pre>";
                                    var_dump($_POST);
                                    echo "</pre>";*/
							}
							?>
							<div class="card-body">
								<form autocomplete="off" class="form" role="form" action="index.php" method="post">
									<!--  -->
									<div class="form-group row">
										<label class="col-lg-3 col-form-label form-control-label">Website</label>
										<div class="col-lg-9">
											<input class="form-control" type="url" value="<?php echo $website;?>" name="website">
										</div>
									</div>
									<div class="form-group row">
										<label class="col-lg-3 col-form-label form-control-label"></label>
										<div class="col-lg-9">
											<input class="btn btn-primary" type="submit" name="btnsubmit" value="Generate QR Code">
										</div>
									</div>
								</form>
								<?php
 									include "phpqrcode/qrlib.php";
// 									include "phpqrcode/phpqrcode.php";
 									$PNG_TEMP_DIR = 'temp/';
 									if (!file_exists($PNG_TEMP_DIR))
									    mkdir($PNG_TEMP_DIR);

									$filename = $PNG_TEMP_DIR . 'test.png';

									if (isset($_POST["btnsubmit"])) {

									// $codeString = $_POST["first_name"] . "\n";
									// $codeString .= $_POST["last_name"] . "\n";
									// $codeString .= $_POST["email"] . "\n";
									// $codeString .= $_POST["company"] . "\n";
									$codeString = $_POST["website"];

									$filename = $PNG_TEMP_DIR . 'test' . md5($codeString) . '.png';

									QRcode::png($codeString, $filename);

									echo '<img src="' . $PNG_TEMP_DIR . basename($filename) . '" /><hr/>';
								}

								?>
							</div>
						</div><!-- /form user info -->
					</div>
				</div>

			</div><!--/col-->
		</div><!--/row-->

	</div><!--/container-->

</body>
</html>