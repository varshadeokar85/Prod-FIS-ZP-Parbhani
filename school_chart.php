<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
include('include/conn.php');

// Initialize arrays and error variable
$enrollment = array_fill(0, 10, 0); // Initialize with zeros for 10 classes
$present = array_fill(0, 10, 0);
$absent = array_fill(0, 10, 0);
$error = null;

// Check if the database connection is valid
if (!$conn || !($conn instanceof mysqli) || $conn->connect_error) {
    error_log("Database connection failed: " . ($conn ? $conn->connect_error : "Connection not established"));
    $error = "Database connection failed. Please check the database configuration.";
} else {
    // Get the selected taluka from GET parameter, default to 'Gangakhed'
    $taluka = isset($_GET['buildingTaluka']) && !empty($_GET['buildingTaluka']) ? $_GET['buildingTaluka'] : 'Gangakhed';

    // Prepare SQL query
    $query = "SELECT pathsankhya_C1, pathsankhya_C2, pathsankhya_C3, pathsankhya_C4, pathsankhya_C5, 
                     pathsankhya_C6, pathsankhya_C7, pathsankhya_C8, pathsankhya_C9, pathsankhya_C10,
                     presentStudents_C1, presentStudents_C2, presentStudents_C3, presentStudents_C4, presentStudents_C5,
                     presentStudents_C6, presentStudents_C7, presentStudents_C8, presentStudents_C9, presentStudents_C10,
                     absentStudents_C1, absentStudents_C2, absentStudents_C3, absentStudents_C4, absentStudents_C5,
                     absentStudents_C6, absentStudents_C7, absentStudents_C8, absentStudents_C9, absentStudents_C10
              FROM school_visit_details 
              WHERE taluka = ?  LIMIT 1";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        error_log("Query preparation failed: " . $conn->error);
        $error = "Query preparation failed: " . $conn->error;
    } else {
        $stmt->bind_param("s", $taluka);
        if (!$stmt->execute()) {
            error_log("Query execution failed: " . $stmt->error);
            $error = "Query execution failed: " . $stmt->error;
        } else {
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $enrollment = [
                    (int)($row['pathsankhya_C1'] ?? 0), (int)($row['pathsankhya_C2'] ?? 0), (int)($row['pathsankhya_C3'] ?? 0),
                    (int)($row['pathsankhya_C4'] ?? 0), (int)($row['pathsankhya_C5'] ?? 0), (int)($row['pathsankhya_C6'] ?? 0),
                    (int)($row['pathsankhya_C7'] ?? 0), (int)($row['pathsankhya_C8'] ?? 0), (int)($row['pathsankhya_C9'] ?? 0),
                    (int)($row['pathsankhya_C10'] ?? 0)
                ];
                $present = [
                    (int)($row['presentStudents_C1'] ?? 0), (int)($row['presentStudents_C2'] ?? 0), (int)($row['presentStudents_C3'] ?? 0),
                    (int)($row['presentStudents_C4'] ?? 0), (int)($row['presentStudents_C5'] ?? 0), (int)($row['presentStudents_C6'] ?? 0),
                    (int)($row['presentStudents_C7'] ?? 0), (int)($row['presentStudents_C8'] ?? 0), (int)($row['presentStudents_C9'] ?? 0),
                    (int)($row['presentStudents_C10'] ?? 0)
                ];
                $absent = [
                    (int)($row['absentStudents_C1'] ?? 0), (int)($row['absentStudents_C2'] ?? 0), (int)($row['absentStudents_C3'] ?? 0),
                    (int)($row['absentStudents_C4'] ?? 0), (int)($row['absentStudents_C5'] ?? 0), (int)($row['absentStudents_C6'] ?? 0),
                    (int)($row['absentStudents_C7'] ?? 0), (int)($row['absentStudents_C8'] ?? 0), (int)($row['absentStudents_C9'] ?? 0),
                    (int)($row['absentStudents_C10'] ?? 0)
                ];
            } else {
                error_log("No data found for taluka: $taluka, school: ZPPS AKOLI");
                $error = "No attendance data found for taluka: $taluka, school: ZPPS AKOLI";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Attendance Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { margin: 0; padding: 10px; background-color: #f8f9fa; font-family: Arial, sans-serif; }
        canvas { width: 100% !important; height: 400px !important; }
        .error { color: red; text-align: center; margin: 10px; font-size: 16px; }
    </style>
</head>
<body>
    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <canvas id="attendanceChart"></canvas>
    <script>
        try {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            if (!ctx) {
                console.error('Canvas context not found for attendanceChart');
                throw new Error('Canvas context not found');
            }
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7', 'C8', 'C9', 'C10'],
                    datasets: [
                        {
                            label: 'Enrollment',
                            data: <?php echo json_encode($enrollment); ?>,
                            backgroundColor: '#1f77b4',
                            borderColor: '#1f77b4',
                            borderWidth: 1
                        },
                        {
                            label: 'Present Students',
                            data: <?php echo json_encode($present); ?>,
                            backgroundColor: '#2ca02c',
                            borderColor: '#2ca02c',
                            borderWidth: 1
                        },
                        {
                            label: 'Absent Students',
                            data: <?php echo json_encode($absent); ?>,
                            backgroundColor: '#ff7f0e',
                            borderColor: '#ff7f0e',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        title: {
                            display: true,
                            text: 'School Attendance Analysis',
                            font: { size: 16 }
                        }
                    },
                    scales: {
                        x: { title: { display: true, text: 'Class' } },
                        y: {
                            title: { display: true, text: 'Number of Students' },
                            beginAtZero: true,
                            grid: { borderDash: [5, 5] }
                        }
                    }
                }
            });
            console.log('Chart rendered successfully for taluka: <?php echo addslashes($taluka); ?>');
        } catch (error) {
            console.error('Error rendering chart:', error);
        }
    </script>
</body>
</html>