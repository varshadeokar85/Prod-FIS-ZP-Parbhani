<?php
session_start();
include('include/conn.php'); // Make sure this path is correct.
include("include/sweetAlert.php");

// Function to sanitize input data (VERY IMPORTANT)
function sanitizeInput($conn, $data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = $conn->real_escape_string($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = null;
    $isUpdate = false;

    if (isset($_POST['UpdateSchoolVisit'])) {
        $id = sanitizeInput($conn, $_POST['UpdateSchoolVisit']); // Get the ID from the button value
        $isUpdate = true;
    }

    // Collect and sanitize ALL form data.  Use isset() to handle potentially missing fields.
    $taluka = isset($_POST['taluka']) ? sanitizeInput($conn, $_POST['taluka']) : '';
    $village = isset($_POST['village']) ? sanitizeInput($conn, $_POST['village']) : '';
    $school_name = isset($_POST['school_name']) ? sanitizeInput($conn, $_POST['school_name']) : '';
    $udise_code = isset($_POST['udise_code']) ? sanitizeInput($conn, $_POST['udise_code']) : '';
    $hos_name = isset($_POST['hos_name']) ? sanitizeInput($conn, $_POST['hos_name']) : '';
    $hos_mobile_number = isset($_POST['hos_mobile_number']) ? sanitizeInput($conn, $_POST['hos_mobile_number']) : '';
    $inspection_officer = isset($_SESSION['username']) ? sanitizeInput($conn, $_SESSION['username']) : ''; // Get from session
    $inspection_date = isset($_POST['inspection_date']) ? sanitizeInput($conn, $_POST['inspection_date']) : '';
    $schoolChoice = isset($_POST['schoolChoice']) ? sanitizeInput($conn, $_POST['schoolChoice']) : '';
    $approvedTeachers = isset($_POST['approvedTeachers']) ? sanitizeInput($conn, $_POST['approvedTeachers']) : '';
    $workingTeachers = isset($_POST['workingTeachers']) ? sanitizeInput($conn, $_POST['workingTeachers']) : '';
    $femaleCount = isset($_POST['femaleCount']) ? sanitizeInput($conn, $_POST['femaleCount']) : '';
    $maleCount = isset($_POST['maleCount']) ? sanitizeInput($conn, $_POST['maleCount']) : '';
    $femaleTeachers = isset($_POST['femaleTeachers']) ? sanitizeInput($conn, $_POST['femaleTeachers']) : '';
    $visitedClass = isset($_POST['visitedClass']) ? sanitizeInput($conn, $_POST['visitedClass']) : '';
    $grade = isset($_POST['grade']) ? sanitizeInput($conn, $_POST['grade']) : '';
    $section = isset($_POST['section']) ? sanitizeInput($conn, $_POST['section']) : '';
    $boysCount = isset($_POST['boysCount']) ? sanitizeInput($conn, $_POST['boysCount']) : '';
    $girlsCount = isset($_POST['girlsCount']) ? sanitizeInput($conn, $_POST['girlsCount']) : '';
    $totalCount = isset($_POST['totalCount']) ? sanitizeInput($conn, $_POST['totalCount']) : '';
    $attendancePercentage = isset($_POST['attendancePercentage']) ? sanitizeInput($conn, $_POST['attendancePercentage']) : '';
    $boysPresent = isset($_POST['boysPresent']) ? sanitizeInput($conn, $_POST['boysPresent']) : '';
    $girlsPresent = isset($_POST['girlsPresent']) ? sanitizeInput($conn, $_POST['girlsPresent']) : '';
    $totalPresent = isset($_POST['totalPresent']) ? sanitizeInput($conn, $_POST['totalPresent']) : '';
    $attendancePercentagePresent = isset($_POST['attendancePercentagePresent']) ? sanitizeInput($conn, $_POST['attendancePercentagePresent']) : '';
    $boysAbsent = isset($_POST['boysAbsent']) ? sanitizeInput($conn, $_POST['boysAbsent']) : '';
    $girlsAbsent = isset($_POST['girlsAbsent']) ? sanitizeInput($conn, $_POST['girlsAbsent']) : '';
    $totalAbsent = isset($_POST['totalAbsent']) ? sanitizeInput($conn, $_POST['totalAbsent']) : '';
    $attendancePercentageAbsent = isset($_POST['attendancePercentageAbsent']) ? sanitizeInput($conn, $_POST['attendancePercentageAbsent']) : '';

    // Handle radio buttons (convert "yes"/"no" to 1/0 for database)
    $facility1 = (isset($_POST['facility1']) && $_POST['facility1'] == 'yes') ? 1 : 0;
    $facility2 = (isset($_POST['facility2']) && $_POST['facility2'] == 'yes') ? 1 : 0;
    $facility3 = (isset($_POST['facility3']) && $_POST['facility3'] == 'yes') ? 1 : 0;
    $facility4 = (isset($_POST['facility4']) && $_POST['facility4'] == 'yes') ? 1 : 0;
    $facility5 = (isset($_POST['facility5']) && $_POST['facility5'] == 'yes') ? 1 : 0;
    $facility6 = (isset($_POST['facility6']) && $_POST['facility6'] == 'yes') ? 1 : 0;
    $facility7 = (isset($_POST['facility7']) && $_POST['facility7'] == 'yes') ? 1 : 0;
    $facility8 = (isset($_POST['facility8']) && $_POST['facility8'] == 'yes') ? 1 : 0;
    $facility9 = (isset($_POST['facility9']) && $_POST['facility9'] == 'yes') ? 1 : 0;
    $facility10 = (isset($_POST['facility10']) && $_POST['facility10'] == 'yes') ? 1 : 0;
    $facility11 = (isset($_POST['facility11']) && $_POST['facility11'] == 'yes') ? 1 : 0;
    $facility12 = (isset($_POST['facility12']) && $_POST['facility12'] == 'yes') ? 1 : 0;

    $reading_feedback = isset($_POST['reading_feedback']) ? sanitizeInput($conn, $_POST['reading_feedback']) : '';
    $writing_feedback = isset($_POST['writing_feedback']) ? sanitizeInput($conn, $_POST['writing_feedback']) : '';
    $math_feedback = isset($_POST['math_feedback']) ? sanitizeInput($conn, $_POST['math_feedback']) : '';
    $remark = isset($_POST['remark']) ? sanitizeInput($conn, $_POST['remark']) : '';

    // Validate essential data (example)
    if (empty($village) || empty($school_name) || empty($inspection_date)) {
        $_SESSION['message'] = "Error: Village, School Name, and Inspection Date are required.";
        $_SESSION['icon'] = "error";
        header("Location: schoolMeetForm2.php");  // Redirect back to the form
        exit();
    }

    // Update or Insert query
    if ($isUpdate) {
        // UPDATE query
        $sql = "UPDATE school_visit SET 
                    village = '$village',
                    school_name = '$school_name',
                    inspection_officer = '$inspection_officer',
                    schoolChoice = '$schoolChoice',
                    approvedTeachers = '$approvedTeachers',
                    workingTeachers = '$workingTeachers',
                    femaleCount = '$femaleCount',
                    maleCount = '$maleCount',
                    femaleTeachers = '$femaleTeachers',
                    visitedClass = '$visitedClass',
                    grade = '$grade',
                    section = '$section',
                    boysCount = '$boysCount',
                    girlsCount = '$girlsCount',
                    totalCount = '$totalCount',
                    attendancePercentage = '$attendancePercentage',
                    boysPresent = '$boysPresent',
                    girlsPresent = '$girlsPresent',
                    totalPresent = '$totalPresent',
                    attendancePercentagePresent = '$attendancePercentagePresent',
                    boysAbsent = '$boysAbsent',
                    girlsAbsent = '$girlsAbsent',
                    totalAbsent = '$totalAbsent',
                    attendancePercentageAbsent = '$attendancePercentageAbsent',
                    facility1 = '$facility1',
                    facility2 = '$facility2',
                    facility3 = '$facility3',
                    facility4 = '$facility4',
                    facility5 = '$facility5',
                    facility6 = '$facility6',
                    facility7 = '$facility7',
                    facility8 = '$facility8',
                    facility9 = '$facility9',
                    facility10 = '$facility10',
                    facility11 = '$facility11',
                    facility12 = '$facility12',
                    reading_feedback = '$reading_feedback',
                    writing_feedback = '$writing_feedback',
                    math_feedback = '$math_feedback',
                    remark='$remark',
                    updated_date = NOW()
                WHERE id = '$id'";
    } else {
        // INSERT query (modified to include schoolChoice)
        $sql = "INSERT INTO school_visit (taluka, village, school_name, udise_code, hos_name, hos_mobile_number, inspection_officer, inspection_date, schoolChoice, approvedTeachers, workingTeachers, femaleCount, maleCount, femaleTeachers, visitedClass, grade, section, boysCount, girlsCount, totalCount, attendancePercentage, boysPresent, girlsPresent, totalPresent, attendancePercentagePresent, boysAbsent, girlsAbsent, totalAbsent, attendancePercentageAbsent, facility1, facility2, facility3, facility4, facility5, facility6, facility7, facility8, facility9, facility10, facility11, facility12, reading_feedback, writing_feedback, math_feedback, created_date)
                VALUES ('$taluka', '$village', '$school_name', '$udise_code', '$hos_name', '$hos_mobile_number', '$inspection_officer', '$inspection_date', '$schoolChoice', '$approvedTeachers', '$workingTeachers', '$femaleCount', '$maleCount', '$femaleTeachers', '$visitedClass', '$grade', '$section', '$boysCount', '$girlsCount', '$totalCount', '$attendancePercentage', '$boysPresent', '$girlsPresent', '$totalPresent', '$attendancePercentagePresent', '$boysAbsent', '$girlsAbsent', '$totalAbsent', '$attendancePercentageAbsent', '$facility1', '$facility2', '$facility3', '$facility4', '$facility5', '$facility6', '$facility7', '$facility8', '$facility9', '$facility10', '$facility11', '$facility12', '$reading_feedback', '$writing_feedback', '$math_feedback','$remark', NOW())";
    }

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = $isUpdate ? "Record updated successfully!" : "Record added successfully!";
        $_SESSION['icon'] = "success";
    } else {
        $_SESSION['message'] = "Error: " . $sql . "<br>" . $conn->error;
        $_SESSION['icon'] = "error";
    }

    $conn->close();
    header("Location: school_report.php"); // Redirect always.  Let the JS handle the SweetAlert.
    exit(); // VERY important after a header redirect!
} else {
    // Not a POST request
    $_SESSION['message'] = "Error: Invalid request method.";
    $_SESSION['icon'] = "error";
    header("Location: schoolMeetForm2.php");
    exit();
}

?>

<!-- Include SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (isset($_SESSION['message']) && isset($_SESSION['icon'])) { ?>
            Swal.fire({
                title: "<?php echo $_SESSION['message']; ?>",
                icon: "<?php echo $_SESSION['icon']; ?>",
                confirmButtonText: "OK"
            }).then(() => {
                // After the SweetAlert is closed, redirect to the report page.
                window.location.href = "school_report.php";
            });
        <?php
            unset($_SESSION['message']);
            unset($_SESSION['icon']);
        } ?>
    });
</script>