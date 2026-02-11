<?php
session_start();
include('include/conn.php');
include("include/sweetAlert.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>दौरा नियंत्रण प्रणाली</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",  "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () {  sessionStorage.fonts = true;  },
        });
    </script>
    <?php include('include/links.php'); ?>
    <style>
        .action-buttons { display: inline-flex; gap: 10px; margin-left: 95%; }
        .error-message { color: red; }
        
    </style>
</head>
<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); ?>
        <div class="main-panel">
            <?php include('include/header.php'); ?>

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <?php
                        $designation = isset($_SESSION['designation']) ? $_SESSION['designation'] : null;
                        $redirectUrl = ($designation === 'Admin') ? 'adminDashboard.php' : 'EmpDashboard.php';
                        ?>
                        <ul class="breadcrumbs" style="margin-left: 0px; padding-left: 8px">
                            <li class="nav-home">
                                <a href="<?php echo $redirectUrl; ?>">
                                    <i class="icon-home"></i>
                                </a>
                            </li>
                            <li class="separator">
                                <i class="icon-arrow-right"></i>
                            </li>
                            <li class="nav-item">
                                <a href="#">शालेय भेट पत्र</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">शालेय भेट पत्र</div>
                                </div>
                                <div class="card-body">
                                    <form action="schoolMeetForm_db.php" method="POST" id="myForm">
                                        <div class="row" style="align-items: center">
                                            <?php if ($isUpdate): ?>
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($schoolData['id']); ?>">
                                            <?php endif; ?>

                                            <?php
                                            // --- Taluka Dropdown ---
                                            $talukaQuery = "SELECT DISTINCT taluka FROM taluka_villages";
                                            $talukaResult = $conn->query($talukaQuery);
                                            if (!$talukaResult) {
                                                echo "<p class='error-message'>Error fetching talukas: " . $conn->error . "</p>";
                                            } else {
                                            ?>
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="taluka">तालुका</label>
                                                    <select class="form-select" id="taluka" name="taluka" required>
                                                        <option disabled value="" <?php echo (!$isUpdate) ? 'selected' : ''; ?>>तालुका निवडा</option>
                                                        <?php
                                                        while ($row = $talukaResult->fetch_assoc()) {
                                                            $selected = ($isUpdate && $schoolData['taluka'] === $row['taluka']) ? 'selected' : '';
                                                            echo "<option value='" . htmlspecialchars($row['taluka']) . "' $selected>" . htmlspecialchars($row['taluka']) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया तालुका निवडा.</div>
                                                </div>
                                            </div>
                                            <?php } ?>

                                            
                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="udise_code">UDISE Code</label>
                                                    <input type="text" class="form-control" id="udise_code" name="udise_code" value="<?php echo $isUpdate ? htmlspecialchars($schoolData['udise_code']) : ''; ?>" placeholder="Enter UDISE Code">
                                                </div>
                                            </div>

                                           <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="school_name">शाळेचे नाव</label>
                                                    <select class="form-select" id="school_name" name="school_name" required>
                                                        <option value="" <?php echo (!$isUpdate) ? 'selected' : ''; ?>>शाळेचे नाव निवडा</option>
                                                        <option value="ZP School" <?php echo ($isUpdate && $schoolData['school_name'] === 'ZP School') ? 'selected' : ''; ?>>ZP School</option>
                                                        <option value="Private School" <?php echo ($isUpdate && $schoolData['school_name'] === 'Private School') ? 'selected' : ''; ?>>Private School</option>
                                                        <option value="Convent School" <?php echo ($isUpdate && $schoolData['school_name'] === 'Convent School') ? 'selected' : ''; ?>>Convent School</option>
                                                        <option value="Municipal School" <?php echo ($isUpdate && $schoolData['school_name'] === 'Municipal School') ? 'selected' : ''; ?>>Municipal School</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया शाळेचे नाव निवडा.</div>
                                                </div>
                                            </div>

                                             <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="inspection_date">भेटीचा दिनांक</label>
                                                    <input type="date" class="form-control" id="inspection_date" name="inspection_date"  value="<?php echo $isUpdate ? htmlspecialchars($schoolData['updated_date']) : ''; ?>" required>
                                                    <div class="invalid-feedback">कृपया भेटीचा दिनांक निवडा.</div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="schoolType">शाळेचा प्रकार</label>
                                                    <select class="form-select" id="schoolType" name="schoolType" required>
                                                        <option value="" <?php echo (!$isUpdate) ? 'selected' : ''; ?>>शाळेचा प्रकार निवडा</option>
                                                        <option value="Government" <?php echo ($isUpdate && $schoolData['schoolType'] === 'Government') ? 'selected' : ''; ?>>Government</option>
                                                        <option value="Private" <?php echo ($isUpdate && $schoolData['schoolType'] === 'Private') ? 'selected' : ''; ?>>Private</option>
                                                        <option value="Semi-Govt" <?php echo ($isUpdate && $schoolData['schoolType'] === 'Semi-Govt') ? 'selected' : ''; ?>>Semi-Govt</option>
                                                    </select>
                                                    <div class="invalid-feedback">कृपया शाळेचा प्रकार निवडा.</div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="hos_name">मुख्याध्यापकाचे नाव</label>
                                                    <input type="text" class="form-control" id="hos_name" name="hos_name" value="<?php echo $isUpdate ? htmlspecialchars($schoolData['hos_name']) : ''; ?>" required pattern="[A-Za-z\s]+" placeholder="मुख्याध्यापकाचे नाव प्रविष्ट करा">
                                                    <div class="invalid-feedback">कृपया मुख्याध्यापकाचे नाव प्रविष्ट करा.</div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-lg-6">
                                                <div class="form-group">
                                                    <label for="hos_mobile_number">मोबाईल क्र.</label>
                                                    <input type="tel" class="form-control" id="hos_mobile_number" name="hos_mobile_number" value="<?php echo $isUpdate ? htmlspecialchars($schoolData['hos_mobile_number']) : ''; ?>" required pattern="[0-9]{10}" placeholder="मोबाईल क्र. प्रविष्ट करा">
                                                    <div class="invalid-feedback">कृपया 10 अंकी मोबाईल क्रमांक प्रविष्ट करा.</div>
                                                </div>
                                            </div>

                                            <!-- Submit/Update Buttons -->
                                             <div class="col-md-6 col-lg-6">
                                                <button class="btn btn-success" name="<?php echo $isUpdate ? 'update' : 'submit'; ?>" type="submit">
                                                    <?php echo $isUpdate ? 'Update' : 'Submit'; ?>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('include/footer.php'); ?>
        </div>
    </div>
    <script>
        .catch(error => {
    console.error('Error:', error);
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: 'An unexpected error occurred: ' + error.message,
    });
});

    document.getElementById('myForm').addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        // Basic form validation (you can add more checks)
        let isValid = true;
        const requiredFields = this.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            return; // Stop if validation fails
        }

        // Use Fetch API to submit the form data
        fetch(this.action, {
            method: 'POST',
            body: new FormData(this)
        })
        .then(response => response.json())
        .then(data => {
            // Handle the response from the server
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                }).then(function() {
                    window.location = 'schoolMeetForm_db.php'; // Refresh
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message,
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred.',
            });
        });
    });
    </script>
    <?php include('include/scripts.php'); ?>
</body>
</html>
<?php mysqli_close($conn); // Close connection ?>
