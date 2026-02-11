<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anganwadi Children Categories</title>
    <!-- Include AnyChart library -->
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
    <style>
        /* Minimal styling, similar to the target example */
        html,
        body {
            /* Ensure body takes full height */
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            /* Prevent scrollbars if chart fits */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            /* Keep better font */
        }

        #chartContainer {
            width: 100%;
            /* Use full width */
            height: 100%;
            /* Use full height */
            /* Remove margin: auto; as it might interfere with full height/width */
        }

        /* Keep tooltip style */
        .anychart-tooltip {
            background-color: rgba(0, 0, 0, 0.7) !important;
            color: white !important;
            border-radius: 4px !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            line-height: 1.4 !important;
        }

        .anychart-tooltip .anychart-tooltip-title {
            padding-bottom: 4px !important;
            margin-bottom: 4px !important;
            border-bottom: 1px solid #555 !important;
        }

        /* Keep legend style */
        .anychart-legend-item text {
            font-size: 14px !important;
        }

        .anychart-credits {
            display: none;
        }

        /* Keep text styles for feedback */
        .loading-text,
        .error-text,
        .no-data-text {
            padding: 40px;
            font-size: 1.1em;
            color: #555;
            text-align: center;
            /* Center feedback text */
            position: absolute;
            /* Position feedback centrally */
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .error-text {
            color: #dc3545;
        }
    </style>
</head>

<body>

    <!-- Only the chart container -->
    <div id="chartContainer">
        <p class="loading-text">Loading chart data...</p>
    </div>

    <script>
        let chart; // Global chart instance
        const chartContainer = document.getElementById('chartContainer');

        // --- Main Function to Fetch Data and Draw Chart ---
        function fetchDataAndDrawChart(taluka = "") {
            // Show loading indicator (useful if fetch takes time)
            chartContainer.innerHTML = '<p class="loading-text">Loading chart data...</p>';

            let url = `yash_graphdb.php`; // Create separate PHP file for data
            if (taluka) {
                url += `?taluka=${encodeURIComponent(taluka)}`; // Append taluka if provided
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => {
                            throw new Error(`HTTP error! Status: ${response.status}, Message: ${text}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        throw new Error(`Server Error: ${data.error}`);
                    }
                    if (!data || typeof data !== 'object') {
                        console.error("Invalid data structure received:", data);
                        throw new Error('Invalid data format received from server.');
                    }

                    console.log("Data received:", data); // Debugging

                    // --- Prepare Chart Data ---
                    const chartData = [
                        {
                            x: "सर्वसाधारण वजन असलेले",
                            value: data.normal_weight_children || 0,
                            fill: "#5cb85c"
                        },
                        {
                            x: "SUW/MUW",
                            value: data.suw_muw_children || 0,
                            fill: "#f0ad4e"
                        },
                        { x: "SAM", value: data.sam_children || 0, fill: "#5bc0de" },
                        { x: "MAM", value: data.mam_children || 0, fill: "#777777" }
                    ].filter(item => item.value > 0); // Keep only slices with data

                    // --- Handle No Data ---
                    if (chartData.length === 0) {
                        chartContainer.innerHTML = '<p class="no-data-text">No data available.</p>';
                        if (chart) {
                            chart.dispose();
                            chart = null;
                        }
                        return;
                    }

                    // --- Clear Loading/Error and Prepare for Chart ---
                    chartContainer.innerHTML = ''; // Clear previous content

                    const chartTitle = `अंगणवाडी बालक${taluka ? ' - तालुका : ' + taluka : ''}`;

                    // --- Create or Update Chart ---
                    if (!chart) {
                        // Create chart instance
                        chart = anychart.pie();
                        chart.title(chartTitle); // Set title on creation

                        // Configure Tooltip (Show only count)
                        chart.tooltip()
                            .useHtml(true)
                            .titleFormat("{%x}")
                            .format(function () {
                                return `Count: <span style='font-weight:bold;'>${this.value}</span>`;
                            });

                        // Configure Legend
                        chart.legend()
                            .position("bottom")
                            .itemsLayout("horizontal")
                            .align("center");

                        // Set container, data, and draw
                        chart.container("chartContainer");
                        chart.data(chartData);
                        chart.draw();

                    } else {
                        // If chart exists, update data and title
                        chart.title().text(chartTitle); // Update title text
                        chart.data(chartData);
                    }
                })
                .catch(error => {
                    console.error('Error fetching or processing chart data:', error);
                    chartContainer.innerHTML = `<p class="error-text">Error loading chart: ${error.message}.</p>`;
                    if (chart) {
                        chart.dispose();
                        chart = null;
                    } // Dispose chart on error
                });
        }

        // --- Initial Load Logic ---
        // Get Taluka from URL parameter (if exists)
        const urlParams = new URLSearchParams(window.location.search);
        const selectedTaluka = urlParams.get('taluka') || ""; // Default to empty string if not present

        // Call the function to fetch data and draw the chart
        fetchDataAndDrawChart(selectedTaluka);
    </script>

</body>

</html>