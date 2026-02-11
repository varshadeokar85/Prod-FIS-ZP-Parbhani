<?php
// Include the database connection file
include('include/conn.php');

// Fetch department names from the departments table
$departmentsQuery = mysqli_query($conn, "SELECT DISTINCT department FROM departments");
if ($departmentsQuery) {
    while ($row = mysqli_fetch_assoc($departmentsQuery)) {
        $categories[] = $row['department'];
        $totalToursData[] = 0; // Initialize tour count for each department
    }
} else {
    echo "Error in departments query: " . mysqli_error($conn);
    exit;
}

// Query to get tour counts from each table
// 1. School Visit (शिक्षण विभाग)

// $get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
$get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
if ($get_school) {
    $row_school = mysqli_fetch_assoc($get_school);
    $totalToursData[0] = $row_school['cnt'] ?? 0; // Assign to शिक्षण विभाग
} else {
    echo "Error in school_visit query: " . mysqli_error($conn);
    exit;
}

// 2. Anganwadi Inspection (महिला व बाल विकास कल्याण विभाग)
$get_anganwadi = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
if ($get_anganwadi) {
    $row_anganwadi = mysqli_fetch_assoc($get_anganwadi);
    $totalToursData[1] = $row_anganwadi['cnt'] ?? 0; // Assign to महिला व बाल विकास कल्याण विभाग
} else {
    echo "Error in anganwadi_inspection query: " . mysqli_error($conn);
    exit;
}

// 3. Arogya Kendra Visit and Health Subcenter Inspection (आरोग्य विभाग)
$get_arogya = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
$get_upkendra = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
if ($get_arogya && $get_upkendra) {
    $row_arogya = mysqli_fetch_assoc($get_arogya);
    $row_upkendra = mysqli_fetch_assoc($get_upkendra);
    $totalToursData[2] = ($row_arogya['cnt'] ?? 0) + ($row_upkendra['cnt'] ?? 0); // Sum for आरोग्य विभाग
} else {
    echo "Error in arogya_kendra_visit or health_subcenter_inspection query: " . mysqli_error($conn);
    exit;
}



// 2. Anganwadi Inspection (महिला व बाल विकास कल्याण विभाग)
$get_grampanchayat = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM gp_visit");
if ($get_grampanchayat) {
    $row_grampanchayat= mysqli_fetch_assoc($get_grampanchayat);
    $totalToursData[3] = $row_grampanchayat['cnt'] ?? 0; // Assign to महिला व बाल विकास कल्याण विभाग
} else {
    echo "Error in grampanchayat_inspection query: " . mysqli_error($conn);
    exit;
}


$get_pashusavardhan = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM veterinary_visit");
if ($get_pashusavardhan) {
    $row_pashusavardhan= mysqli_fetch_assoc($get_pashusavardhan);
    $totalToursData[4] = $row_pashusavardhan['cnt'] ?? 0; // Assign to महिला व बाल विकास कल्याण विभाग
} else {
    echo "Error in pashusavardhan_inspection query: " . mysqli_error($conn);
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
    <title>विभाग निहाय ग्राफ</title>
</head>
<body>
    <div class="container">
        <div id="chart"></div>
    </div>

    <script>
        // PHP data passed to JavaScript
        var categories = <?php echo json_encode($categories); ?>;
        var totalToursData = <?php echo json_encode($totalToursData); ?>;

        // Get current time and date for custom filename
        var currentDate = new Date();
        var formattedDate = currentDate.getFullYear() + '-' +
            (currentDate.getMonth() + 1).toString().padStart(2, '0') + '-' +
            currentDate.getDate().toString().padStart(2, '0') + '_' +
            currentDate.getHours().toString().padStart(2, '0') + '-' +
            currentDate.getMinutes().toString().padStart(2, '0') + '-' +
            currentDate.getSeconds().toString().padStart(2, '0');
        var customFilename = 'विभाग_निहाय_ग्राफ_' + formattedDate;

        // ApexCharts options
       var options = {
    series: [{
        name: "एकूण भेटी",
        data: totalToursData
    }],
    chart: {
        type: 'bar',
        height: 420,
        toolbar: {
            show: true
        },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800
        }
    },
    plotOptions: {
        bar: {
            borderRadius: 8,
            columnWidth: '45%',
            distributed: true,   // Each bar gets its own color
            dataLabels: {
                position: 'top',
            }
        }
    },
    colors: [
        '#4e79a7', '#59a14f', '#9c755f', '#f28e2b', '#edc948', 
        '#76b7b2', '#e15759', '#af7aa1'
    ],
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val;
        },
        offsetY: -22,
        style: {
            fontSize: '14px',
            fontWeight: 'bold',
            colors: ["#333"]
        }
    },
    xaxis: {
        categories: categories,
        labels: {
            style: {
                fontSize: '14px',
                fontWeight: 600
            }
        },
        axisBorder: { show: false },
        axisTicks: { show: false },
        tooltip: { enabled: true }
    },
    yaxis: {
        labels: {
            style: {
                fontSize: '13px',
                fontWeight: 500
            }
        },
        title: {
            text: "टूर संख्या",
            style: {
                fontSize: '15px',
                fontWeight: 600
            }
        }
    },
    grid: {
        borderColor: "#e0e0e0",
        strokeDashArray: 4
    },
    title: {
        text: "विभाग निहाय एकूण टूर ग्राफ",
        align: 'center',
        style: {
            fontSize: '20px',
            fontWeight: 'bold',
            color: '#333'
        }
    },
    tooltip: {
        theme: "light",
        style: {
            fontSize: '14px'
        }
    },
    legend: {
        show: false
    }
};

var chart = new ApexCharts(document.querySelector("#chart"), options);
chart.render();

    </script>
</body>
</html>