<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taluka Visit Chart</title>
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        #chartContainer {
            width: 100%;
            height: 500px;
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
            let url = taluka ? `talukawisegraph_db.php?taluka=${taluka}` : `talukawisegraph_db.php`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (!data || typeof data !== 'object') {
                        console.error("Invalid data received:", data);
                        return;
                    }

                    var dataset = anychart.data.set([
                        ["शाळा", data.school.total_visits, data.school.completed_visits],
                        ["अंगणवाडी", data.anganwadi.total_visits, data.anganwadi.completed_visits],
                        ["आरोग्य केंद्र", data.ArogyaKendra.total_visits, data.ArogyaKendra.completed_visits],
                        ["उपकेंद्र", data.HealthSubcenter.total_visits, data.HealthSubcenter.completed_visits],
                        ["ग्रामपंचायत", data.Grampanchayat.total_visits, data.Grampanchayat.completed_visits],
                        ["पशुसंवर्धन", data.Pashusavardhan.total_visits, data.Pashusavardhan.completed_visits]

                    ]);

                    var totalVisitsSeries = dataset.mapAs({ x: 0, value: 1 });
                    var completedVisitsSeries = dataset.mapAs({ x: 0, value: 2 });

                    if (!chart) {
                        // Create chart only once
                        chart = anychart.column();
                        chart.title("निवडलेल्या तालुक्यातील भेटींचा आढावा");
                        chart.xAxis().title("");
                        chart.yAxis().title("भेटी");

                        let totalSeries = chart.column(totalVisitsSeries);
                        totalSeries.name("एकूण भेटी").fill("#2196F3");

                        let completedSeries = chart.column(completedVisitsSeries);
                        completedSeries.name("पूर्ण भेटी").fill("#4CAF50");

                        chart.container("chartContainer");
                        chart.draw();
                    } else {
                        // Update chart dynamically
                        chart.removeAllSeries();
                        chart.column(totalVisitsSeries).name("एकूण भेटी").fill("#2196F3");
                        chart.column(completedVisitsSeries).name("पूर्ण भेटी").fill("#4CAF50");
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
