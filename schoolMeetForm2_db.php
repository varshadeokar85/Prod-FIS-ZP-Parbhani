<?php
session_start();

// Enable detailed PHP errors - development only
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('include/conn.php');


// Sanitize input
function sanitizeInput($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

// Save Base64 image to disk
function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) return false;

    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1] ?? 'jpeg';
    $image_base64 = base64_decode($image_parts[1]);
    $fileName = uniqid() . '.' . $image_type;
    $filePath = $uploadDir . $fileName;

    return file_put_contents($filePath, $image_base64) ? '/' . $filePath : false;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isUpdate = isset($_POST['UpdateSchoolVisit']);
    $id = $isUpdate ? sanitizeInput($conn, $_POST['UpdateSchoolVisit']) : null;

    if (!$isUpdate) {
        $_SESSION['message'] = "Error: Invalid form submission.";
        $_SESSION['icon'] = "error";
        header("Location: school_report.php");
        exit();
    }

    // Sanitize all inputs
    $fields = ['taluka', 'village', 'school_name', 'udise_code', 'hos_name', 'hos_mobile_number', 
               'inspection_date', 'schoolChoice', 'approvedTeachers', 'workingTeachers', 'femaleCount', 
               'maleCount', 'presentteachers', 'femaleTeachers', 'visitedClass', 'grade', 'section', 
               'boysCount', 'girlsCount', 'totalCount', 'attendancePercentage', 'boysPresent', 
               'girlsPresent', 'totalPresent', 'attendancePercentagePresent', 'boysAbsent', 'girlsAbsent', 
               'totalAbsent', 'attendancePercentageAbsent', 'reading_feedback', 'writing_feedback', 
               'math_feedback', 'remark'];
    
    foreach ($fields as $field) {
        $$field = isset($_POST[$field]) ? sanitizeInput($conn, $_POST[$field]) : '';
    }

    $inspection_officer = isset($_SESSION['username']) ? sanitizeInput($conn, $_SESSION['username']) : '';

    // Facilities
    $facilities = [];
    for ($i = 1; $i <= 12; $i++) {
        $facilities["facility$i"] = (isset($_POST["facility$i"]) && $_POST["facility$i"] == 'yes') ? 'yes' : 'no';
    }

    // Handle images + lat/long
    $imageFilenames = [];
    $latitudes = [];
    $longitudes = [];

    for ($i = 1; $i <= 4; $i++) {
        $imgKey = "captured_image_data_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";
        $existingImgKey = "existing_image_$i";

        $latitudes[$i] = $_POST[$latKey] ?? null;
        $longitudes[$i] = $_POST[$lonKey] ?? null;

        if (!empty($_POST[$imgKey])) {
            $savedFilename = saveBase64Image($_POST[$imgKey]);
            if ($savedFilename) {
                $imageFilenames[$i] = $savedFilename;
            } else {
                $_SESSION['message'] = "फोटो $i जतन करण्यात अयशस्वी.";
                $_SESSION['icon'] = "error";
                header("Location: school_report.php");
                exit();
            }
        } elseif (isset($_POST[$existingImgKey])) {
            $imageFilenames[$i] = $_POST[$existingImgKey];
        } else {
            $imageFilenames[$i] = '';
        }
    }

    // Build UPDATE query
    $sql = "UPDATE school_visit SET  
                approvedTeachers = '$approvedTeachers',
                workingTeachers = '$workingTeachers',
                femaleCount = '$femaleCount',
                maleCount = '$maleCount',
                presentteachers = '$presentteachers',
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
                facility1 = '{$facilities['facility1']}',
                facility2 = '{$facilities['facility2']}',
                facility3 = '{$facilities['facility3']}',
                facility4 = '{$facilities['facility4']}',
                facility5 = '{$facilities['facility5']}',
                facility6 = '{$facilities['facility6']}',
                facility7 = '{$facilities['facility7']}',
                facility8 = '{$facilities['facility8']}',
                facility9 = '{$facilities['facility9']}',
                facility10 = '{$facilities['facility10']}',
                facility11 = '{$facilities['facility11']}',
                facility12 = '{$facilities['facility12']}',
                reading_feedback = '$reading_feedback',
                writing_feedback = '$writing_feedback',
                math_feedback = '$math_feedback',
                remark = '$remark',
                image_filename_1 = '{$imageFilenames[1]}',
                image_filename_2 = '{$imageFilenames[2]}',
                image_filename_3 = '{$imageFilenames[3]}',
                image_filename_4 = '{$imageFilenames[4]}',
                latitude_1 = '{$latitudes[1]}',
                latitude_2 = '{$latitudes[2]}',
                latitude_3 = '{$latitudes[3]}',
                latitude_4 = '{$latitudes[4]}',
                longitude_1 = '{$longitudes[1]}',
                longitude_2 = '{$longitudes[2]}',
                longitude_3 = '{$longitudes[3]}',
                longitude_4 = '{$longitudes[4]}',
                status = 'Completed',
                updated_date = NOW()
            WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "भेटीची नोंद झाली आहे !";
        $_SESSION['icon'] = "success";
    } else {
        $_SESSION['message'] = "त्रुटी: " . $conn->error;
        $_SESSION['icon'] = "error";
    }

    $conn->close();
    header("Location: school_report.php");
    exit();
}
?>
<!-- SweetAlert JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    <?php if (isset($_SESSION['message']) && isset($_SESSION['icon'])) { ?>
        Swal.fire({
            title: "<?php echo $_SESSION['message']; ?>",
            icon: "<?php echo $_SESSION['icon']; ?>",
            confirmButtonText: "ठीक आहे"
        }).then(() => {
            // no redirect
        });
        <?php unset($_SESSION['message'], $_SESSION['icon']); ?>
    <?php } ?>
});
</script>
