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
        #facilitySelect {
            margin-bottom: 20px;
            padding: 8px;
            font-size: 16px;
        }

        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>School Visit Facility Report</h1>

    <select id="facilitySelect">
        <option value="">All Facilities</option>
        <option value="facility1">Facility 1</option>
        <option value="facility2">Facility 2</option>
        <option value="facility3">Facility 3</option>
        <option value="facility4">Facility 4</option>
        <option value="facility5">Facility 5</option>
        <option value="facility6">Facility 6</option>
        <option value="facility7">Facility 7</option>
        <option value="facility8">Facility 8</option>
        <option value="facility9">Facility 9</option>
        <option value="facility10">Facility 10</option>
        <option value="facility11">Facility 11</option>
        <option value="facility12">Facility 12</option>
    </select>

    <div id="container"></div>

    <script>
        let chart; // Global chart instance
        const facilitySelect = document.getElementById('facilitySelect');

        function fetchData(facility) {
            let url = `your_backend_file.php?facility=${facility}`; // Use your backend file here

            fetch(url)
                .then(response => response.text()) // Get as text since PHP directly outputs JS
                .then(jsCode => {
                    // Execute the PHP-generated JavaScript code
                    eval(jsCode); // WARNING: Using eval() can be risky.  See notes below.

                    // Now chartData should be available and the chart can be drawn
                    if (!chart) {
                         anychart.onDocumentReady(function () {
                            // Create 3D pie chart with fetched data
                             chart = anychart.pie(chartData);

                            // Chart settings
                            chart
                                .title('School Visit Facilities: Yes vs No')
                                .radius('45%')

                            // Set chart container and draw
                            chart.container('container');
                            chart.draw();
                        });

                    } else {
                        //Update chart
                        chart.data(chartData); // Update the chart with new data. The `.data()` method is KEY here.
                        chart.title('School Visit Facilities: Yes vs No');
                        chart.draw(); // Redraw the chart. Important for updates to be visible!
                    }

                })
                .catch(error => console.error('Error fetching data:', error));
        }

        // Event listener for facility selection
        facilitySelect.addEventListener('change', function() {
            const selectedFacility = this.value;
            fetchData(selectedFacility);
        });

        // Initial data load (all facilities)
        fetchData("");
    </script>

</body>
</html>