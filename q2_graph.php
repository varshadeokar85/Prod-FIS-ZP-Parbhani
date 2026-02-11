<!DOCTYPE html>
<html>
<head>
    <title>School Visit Facility Report</title>
    <script src="https://cdn.anychart.com/releases/v8/js/anychart-base.min.js"></script>
    <script src="https://cdn.anychart.com/releases/v8/js/anychart-ui.min.js"></script>
    <script src="https://cdn.anychart.com/releases/v8/js/anychart-exports.min.js"></script>
    <link href="https://cdn.anychart.com/releases/v8/css/anychart-ui.min.css" rel="stylesheet">
    <link href="https://cdn.anychart.com/releases/v8/fonts/css/anychart-font.min.css" rel="stylesheet">
    <style>
        html, body, #container {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .anychart-credits{
            display:none !important;
        }
        #container {
    width: 100%;
    height: 400px;
}

    </style>
</head>
<body>

    <div id="container"></div>

    <?php
    include('include/conn.php');

    // facility column (q10 by default)
    $facility = $_REQUEST['facility'] ?? 'q2';

    $chartData = [];

    // Get distinct values and their counts
    $sql = "SELECT $facility, COUNT(*) as cnt FROM gp_visit_details GROUP BY $facility";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $value = trim($row[$facility]);
            $count = (int)$row['cnt'];

            if ($value != '') {
                $chartData[] = [$value, $count];
            }
        }
    }

    $conn->close();

    // Pass to JS
    echo "<script> var chartData = " . json_encode($chartData, JSON_UNESCAPED_UNICODE) . "; </script>";
    ?>

    <script>
        anychart.onDocumentReady(function () {
            var chart = anychart.pie(chartData);

            chart
                .title('ग्रामपंचायतीने खरेदीसाठी मान्यता ठरली आहे काय? त्याचा दरर क्रमांक व ठर दिनांक	')
                .radius('45%');

            chart.container('container');
            chart.draw();
        });
    </script>

</body>
</html>
