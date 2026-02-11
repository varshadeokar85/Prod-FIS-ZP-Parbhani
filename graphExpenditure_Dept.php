<?php
// Include the database connection file
include('include/connection.php');

// Arrays to hold data for categories and series
$categories = [];
$totalToursData = [];
$completedToursData = [];


if (!empty($_REQUEST['taluka'])) {
    $selectedDepartment = $_REQUEST['taluka']; 
    $dept_con = " AND users.taluka = '{$_REQUEST['taluka']}'";
}
// $dept_con = !empty($selectedDepartment) ? " AND users.taluka = '$selectedDepartment'" : '';
$currentDate = date('Y-m-d');

$query = mysqli_query($conn, "SELECT DISTINCT(department) FROM Department");
            while ($row = mysqli_fetch_assoc($query)) {
                // echo "SELECT SUM(EstimatedCost) as 'est' FROM empTourEntry JOIN users ON empTourEntry.EmployeeID=users.unique_id WHERE empTourEntry.status='Approved' AND users.department='{$row['department']}' $dept_con";
                $queryEst = mysqli_query($conn,"SELECT SUM(EstimatedCost) as 'est' FROM empTourEntry JOIN users ON empTourEntry.EmployeeID=users.unique_id WHERE empTourEntry.status='Approved' AND users.department='{$row['department']}' $dept_con");
                $fetchEst = mysqli_fetch_assoc($queryEst);

                $queryAct = mysqli_query($conn,"SELECT SUM(TotalExpense) as 'act' FROM reimbursement JOIN users ON reimbursement.EmployeeID=users.unique_id WHERE reimbursement.status='Approved' AND users.department='{$row['department']}' $dept_con");
                $fetchAct = mysqli_fetch_assoc($queryAct);

                $categories[] = $row['department'];
                $totalToursData[] = $fetchEst['est'] ?? 0;
                $completedToursData[] = $fetchAct['act'] ?? 0;
            }

$sqlQuery = "
    SELECT 
        t.taluka, 
        SUM(CASE WHEN e.status IN ('Pending', 'Approved') THEN 1 ELSE 0 END) AS total_tours,
        SUM(CASE WHEN e.status = 'Approved' AND e.EndDateTime <= '$currentDate' THEN 1 ELSE 0 END) AS completed_tours
    FROM taluka t
    LEFT JOIN users u ON t.taluka = u.taluka AND ($dept_con)
    LEFT JOIN empTourEntry e ON e.EmployeeID = u.unique_id AND (e.status IN ('Pending', 'Approved') OR e.EndDateTime <= '$currentDate')
    GROUP BY t.taluka
    ORDER BY total_tours DESC;
";



// Execute the query
// $result = mysqli_query($conn, $sqlQuery);

// Check if query returns results
// if ($result) {
//    while ($row = mysqli_fetch_assoc($result)) {
//     $categories[] = $row['taluka'];
//     $totalToursData[] = $row['total_tours'] ?? 0;
//     $completedToursData[] = $row['completed_tours'] ?? 0;
// }

// } else {
//     echo "Error: " . mysqli_error($conn);
//     exit;
// }

$departmentsQuery = mysqli_query($conn, "SELECT DISTINCT(department) FROM Department");
if (!$departmentsQuery) {
    echo "Error: " . mysqli_error($conn);
    exit;
}


// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        .container {
            margin: 20px auto;
            max-width: 800px;
        }
    </style>
    <title>तालुका निहाय ग्राफ</title>
</head>
<body>
    <div class="container">
        <div id="chart"></div>
    </div>

    <script>
        // PHP data passed to JavaScript
        var categories = <?php echo json_encode($categories); ?>;
        var totalToursData = <?php echo json_encode($totalToursData); ?>;
        var completedToursData = <?php echo json_encode($completedToursData); ?>;

        // Combine all arrays into an array of objects for sorting
var data = categories.map((category, index) => {
    return {
        category: category,
        totalTours: totalToursData[index],
        completedTours: completedToursData[index]
    };
});

// Sort the combined array in descending order of totalTours
data.sort((a, b) => b.totalTours - a.totalTours);

// Extract sorted data back into separate arrays
categories = data.map(item => item.category);
totalToursData = data.map(item => item.totalTours);
completedToursData = data.map(item => item.completedTours);

        // Get current time and date for custom filename
        var currentDate = new Date();
        var formattedDate = currentDate.getFullYear() + '-' +
            (currentDate.getMonth() + 1).toString().padStart(2, '0') + '-' +
            currentDate.getDate().toString().padStart(2, '0') + '_' +
            currentDate.getHours().toString().padStart(2, '0') + '-' +
            currentDate.getMinutes().toString().padStart(2, '0') + '-' +
            currentDate.getSeconds().toString().padStart(2, '0');
        var customFilename = 'विभाग_निहाय_खर्च_ग्राफ_' + formattedDate;

        // ApexCharts options
        var options = {
            series: [
                {
                    name: 'अंदाजित खर्च ',
                    data: totalToursData
                },
                {
                    name: 'वास्तविक खर्च',
                    data: completedToursData
                }
            ],
            chart: {
                height: 350,
                type: 'bar',
                toolbar: {
                    show: true,
                    tools: {
                        download: true
                    },
                    export: {
                        csv: { filename: customFilename },
                        svg: { filename: customFilename },
                        png: { filename: customFilename }
                    }
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 5,
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val;
                },
                offsetY: -20,
                style: {
                    fontSize: '12px',
                    colors: ["#304758"]
                }
            },
            xaxis: {
                categories: categories,
                position: 'bottom',
                axisBorder: { show: false },
                axisTicks: { show: false },
                crosshairs: {
                    fill: {
                        type: 'gradient',
                        gradient: {
                            colorFrom: '#D8E3F0',
                            colorTo: '#BED1E6',
                            stops: [0, 100],
                            opacityFrom: 0.4,
                            opacityTo: 0.5,
                        }
                    }
                },
                tooltip: { enabled: true },
            },
            yaxis: {
                title: {
                    text: 'खर्च रक्कम (₹)'
                }
            },
            title: {
                text: '',
                // text: 'तालुका निहाय ग्राफ',
                align: 'center',
                style: {
                    fontSize: '16px',
                    color: '#444'
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    </script>
</body>
</html>
 