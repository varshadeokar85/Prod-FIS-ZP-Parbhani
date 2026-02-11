<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anganwadi Inspection Chart</title>
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        #chartContainer {
            width: 100%;
            height: 400px;
            margin: auto;
        }
        .anychart-credits{
            display:none !important;
        }
    </style>
</head>
<body>

    <div id="chartContainer"></div>

    <script>
        let chart; // Global chart instance

        function fetchData(taluka) {
            let url = taluka ? `yes.php?taluka=${taluka}` : `yes.php`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (!data || typeof data !== 'object') {
                        console.error("Invalid data received:", data);
                        return;
                    }

                    // Prepare data for AnyChart
                    var chartData = [
                        ["शौचालय उपलब्ध", data.toilet_available.yes, data.toilet_available.no],
                        ["शौचालयाचा वापर", data.toilet_usage.yes, data.toilet_usage.no],
                        ["वीज पुरवठा", data.electricity_supply.yes, data.electricity_supply.no],
                        ["पिण्याच्या पाण्याचा पुरवठा", data.drinking_water_supply.yes, data.drinking_water_supply.no]
                    ];

                    var dataset = anychart.data.set(chartData);
                    var yesSeriesData = dataset.mapAs({ x: 0, value: 1 });
                    var noSeriesData = dataset.mapAs({ x: 0, value: 2 });

                    if (!chart) {
                        // Create chart only once
                        chart = anychart.column();
                        chart.title("अंगणवाडी सोई सुविधा - " + (taluka ? taluka : "सर्व तालुके")); // Update title
                        chart.xAxis().title("सुविधा");
                        chart.yAxis().title("संख्या");

                        let yesSeries = chart.column(yesSeriesData);
                        yesSeries.name("Yes").fill("#4CAF50 0.5");  // Green with 50% opacity

                        let noSeries = chart.column(noSeriesData);
                        noSeries.name("No").fill("#FF9800 0.5"); // Orange with 50% opacity

                        chart.container("chartContainer");
                        chart.draw();
                    } else {
                        // Update chart dynamically
                        chart.removeAllSeries();

                        let yesSeries = chart.column(yesSeriesData);
                        yesSeries.name("Yes").fill("#4CAF50 0.5");

                        let noSeries = chart.column(noSeriesData);
                        noSeries.name("No").fill("#FF9800 0.5");

                        chart.title("अंगणवाडी सोयीसुविधा - " + (taluka ? taluka : "सर्व तालुके")); // Update title

                    }
                })
                .catch(error => console.error('Error fetching data:', error));
        }

        // Get Taluka from URL (if exists)
        const urlParams = new URLSearchParams(window.location.search);
        const selectedTaluka = urlParams.get('taluka') || "";

        fetchData(selectedTaluka);
    </script>

</body>
</html>