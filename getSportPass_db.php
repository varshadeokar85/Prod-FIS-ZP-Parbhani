          <?php
session_start;
include('include/conn.php'); ?>

<?php
session_start(); // Ensure session is started

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    if (isset($_POST['sport']) && is_array($_POST['sport'])) {
        $sports = $_POST['sport']; // Get the selected sports (array)
        $dateTime = isset($_POST['dateTime']) ? $_POST['dateTime'] : date('Y-m-d H:i:s'); // Get dateTime, default to now
        $status = "Pending";

        // Ensure user_id is available
        if (isset($_SESSION['unique_id'])) {
            $user_id = $_SESSION['unique_id']; // Retrieve user_id from session
        } else {
            echo "User is not logged in.";
            exit();
        }

        // Loop through the selected sports
        foreach ($sports as $sport) {
            $query = "INSERT INTO `sports_pass` (`sport_id`, `dateTime`, `status`, `user_id`) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('isss', $sport, $dateTime, $status, $user_id);

            if ($stmt->execute()) {
                echo "Sport ID {$sport} has been successfully added.<br>";
            } else {
                echo "Failed to insert Sport ID {$sport}: " . $stmt->error . "<br>";
            }
        }

        // Redirect or display success message
        header('Location: getSportPass.php'); // Uncomment for redirection
        exit();
    } else {
        echo "No sports selected. Please go back and select at least one.";
    }
}
?>


<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $sport_id = is_array($_POST['sport']) ? $_POST['sport'][0] : $_POST['sport']; // Ensure single value
    $dateTime = isset($_POST['dateTime']) ? $_POST['dateTime'] : date('Y-m-d H:i:s'); // Get dateTime, default to now

    // Debug output
    echo "Sport ID: " . $sport_id . "<br>";
    echo "DateTime: " . $dateTime . "<br>";
    echo "ID: " . $id . "<br>";

    // Prepare and execute the update query
    $query = "UPDATE `sports_pass` SET `sport_id` = ?, `dateTime` = ? WHERE `id` = ?";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    if (!$stmt->bind_param('isi', $sport_id, $dateTime, $id)) {
        die("Bind failed: " . $stmt->error);
    }

    if ($stmt->execute()) {
        echo "Record with ID {$id} has been successfully updated.<br>";
    } else {
        echo "Failed to update record with ID {$id}: " . $stmt->error . "<br>";
    }

    // Optional: Redirect to avoid form resubmission
     header('Location: getSportPass.php');
    // exit();
}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['delete'])) {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // Prepare and execute the delete query
        $query = "DELETE FROM `sports_pass` WHERE `id` = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            echo "Record with ID {$id} has been successfully deleted.<br>";
        } else {
            echo "Failed to delete record with ID {$id}: " . $stmt->error . "<br>";
        }

        // Redirect to avoid issues
        header('Location: getSportPass.php'); // Change to your desired page
        exit();
    } else {
        echo "Invalid ID provided for deletion.";
    }
}


?>

<?php
// Include database connection

// Check if the action and ID are set in the query string
if (isset($_GET['status']) && isset($_GET['id'])) {
    echo $action = $_GET['status'];
    echo $pass_id = (int) $_GET['id']; // Ensure ID is an integer
$from_date = isset($_POST['dateTime']) ? $_POST['dateTime'] : date('Y-m-d'); // Get dateTime, default to now
$validity = isset($_GET['validity']) ? $_GET['validity'] : ''; // Get validity, default to empty

// Debugging output
if (empty($validity)) {
    echo "Error: Validity parameter is missing!<br>";
}

if (empty($from_date)) {
    echo "Error: From Date is missing!<br>";
}

echo "Received Validity: $validity<br>";
echo "Received From Date: $from_date<br>";

// Initialize the DateTime object
try {
    $from_date_object = new DateTime($from_date);
} catch (Exception $e) {
    echo "Error in parsing From Date: " . $e->getMessage();
    exit;
}
// Determine the to_date based on the validity
if ($validity === 'Month') {
    $from_date_object->modify('+1 month');
} elseif ($validity === 'Yearly') {
    $from_date_object->modify('+1 year');
} else {
    echo "Error: Invalid validity value!<br>";
}

// Convert back to string for use
$to_date = $from_date_object->format('Y-m-d');

echo "From Date: $from_date<br>";
echo "To Date: $to_date<br>";
  // Validate action
    if (!in_array($action, ['Approved', 'Reject'])) {
        die("Invalid action.");
    }
    // Prepare the SQL query to update the status
    $query = "UPDATE sports_pass SET status = ?, v_from=?, v_to=? WHERE id = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param('sssi', $action, $from_date, $to_date, $pass_id);

        // Execute the query
        if ($stmt->execute()) {
            echo "Status updated to '{$action}' successfully.";
        } else {
            echo "Failed to update status: " . $stmt->error;
        }

        header('Location: getSportPass.php');
        exit();
    } else {
        die("Failed to prepare statement: " . $conn->error);
    }
} else {
    die("Invalid request.");
}

?>
