<?php
session_start();
include('include/conn.php');

function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) return false;
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = isset($image_type_aux[1]) ? $image_type_aux[1] : 'jpeg';
    $image_base64 = base64_decode($image_parts[1]);
    $fileName = uniqid() . '.' . $image_type;
    $filePath = $uploadDir . $fileName;
    file_put_contents($filePath, $image_base64);
    return $fileName;
}
$schoolChoice=$_POST['schoolChoice'];
if (isset($_POST['udise_code'])) {
    $udise_code = $conn->real_escape_string($_POST['udise_code']);
    $inspection_officer = $_SESSION['user_id'] ?? '';
    $department = $_SESSION['department'] ?? '';
    $inspection_date = $_POST['inspection_date'] ?? date('Y-m-d');
    $created_date = date('Y-m-d H:i:s');

   echo $sql = "SELECT school_name, block_name FROM schoolData WHERE udise_code = '$udise_code'";
    $result = $conn->query($sql);

    if (!$result || !$result->num_rows) {
        $_SESSION['message'] = "दिलेल्या UDISE कोडसाठी शाळा आढळली नाही.";
        $_SESSION['icon'] = "warning";
        header("Location: schoolMeetForm.php");
        exit();
    }

    $school = $result->fetch_assoc();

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
                header("Location: schoolMeetForm.php");
                exit();
            }
        } elseif (isset($_POST[$existingImgKey])) {
            $imageFilenames[$i] = $_POST[$existingImgKey];
        } else {
            $imageFilenames[$i] = '';
        }
    }

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $visitId = (int)$_POST['id'];
        $schoolChoice=$_POST['schoolChoice'];
        
        $query = "UPDATE school_visit SET 
                    udise_code='$udise_code',
                    school_name='{$school['school_name']}',
                    taluka='{$school['taluka']}',
                    village='{$school['village']}',
                    schoolChoice='$schoolChoice',
                    hos_name='{$school['hos_name']}',
                    hos_mobile_number='{$school['hos_mobile_number']}',
                    inspection_date='$inspection_date',
                    inspection_officer='$inspection_officer',
                    department='$department'
                  WHERE id=$visitId";

        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "भेटीची माहिती अपडेट झाली आहे!";
            $_SESSION['icon'] = "success";
            header("Location: schoolMeetForm.php");
        } else {
            $_SESSION['message'] = "अपडेटमध्ये त्रुटी: " . mysqli_error($conn);
            $_SESSION['icon'] = "error";
            header("Location: schoolMeetForm2.php");
        }

    } else {
        $query = "INSERT INTO school_visit (
                    udise_code, school_name, taluka, schoolChoice,  
                    inspection_date, inspection_officer, department, created_date
                  ) VALUES (
                    '$udise_code', '{$school['school_name']}', '{$school['block_name']}',  '$schoolChoice',
                    '$inspection_date', '$inspection_officer', '$department', '$created_date'
                  )";

        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "भेटीची नोंद यशस्वी झाली आहे!";
            $_SESSION['icon'] = "success";
            header("Location: schoolMeetForm.php");
        } else {
            $_SESSION['message'] = "नोंद साठवण्यात त्रुटी: " . mysqli_error($conn);
            $_SESSION['icon'] = "error";
            header("Location: schoolMeetForm.php");
        }
    }
} else {
    $_SESSION['message'] = "UDISE कोड दिलेला नाही.";
    $_SESSION['icon'] = "error";
    header("Location: schoolMeetForm.php");
}

mysqli_close($conn);
exit();



 if (isset($_SESSION['message']) && isset($_SESSION['icon'])): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
          title: "<?php echo $_SESSION['message']; ?>",
          icon: "<?php echo $_SESSION['icon']; ?>",
          confirmButtonText: "ठीक आहे"
        });
      });
    </script>
    <?php
      unset($_SESSION['message']);
      unset($_SESSION['icon']);
    ?>
  <?php endif; ?>