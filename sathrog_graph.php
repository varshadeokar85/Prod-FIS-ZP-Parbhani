<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Fallback font */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainerRecordsMon { /* New unique ID */
      width: 100%;
      /* Significantly increased height for 19 items */
      height: 850px;
      margin: auto;
    }
    .anychart-credits {
      display: none !important; /* Hide AnyChart credits */
    }
  </style>
</head>
<body>
  <!-- Container with the new ID -->
  <div id="chartContainerRecordsMon"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script for records & monitoring
    function fetchRecordsMonitoringData() {
      // *** IMPORTANT: Replace 'health_subcenter_records_monitoring_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`sathrog_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP (19 items)
          // Based on the revised mapping in the thought process

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainerRecordsMon').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainerRecordsMon').innerText = 'माहिती उपलब्ध नाही (No data available).';
             return;
           }

          // Create a data set for AnyChart
          var dataset = anychart.data.set(data);

          // Map data for the 'Yes' series
          var yesSeriesData = dataset.mapAs({ x: 0, value: 1 });

          // Map data for the 'No' series
          var noSeriesData = dataset.mapAs({ x: 0, value: 2 });

          // Create a column chart
          var chart = anychart.column();

          // Set chart title
          chart.title("आरोग्य उपकेंद्र साथरोग नियंत्रण – होय/नाही?");

          // Configure the axes
          chart.xAxis().title("तपशील (Details)"); // X-axis label
          // Rotate labels significantly to prevent overlap
          chart.xAxis().labels().rotation(-45).fontSize(10); // Smaller font size might also help
          // Adjust bottom margin to accommodate rotated labels
          chart.padding().bottom(100);
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               .name("उपलब्ध आहे (Available)") // Legend label for Yes
               .fill("#00BCD");  // Green color

          // Add the 'No' series
          chart.column(noSeriesData)
               .name("उपलब्ध नाही (Not Available)")  // Legend label for No
               .fill("#9C27B0");  // Red color

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          // *** Make sure this ID matches the div ID in the HTML body ***
          chart.container("chartContainerRecordsMon");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display error message in the specific chart container
            document.getElementById('chartContainerRecordsMon').innerText = `Error loading chart data: ${error.message}. Please check the console and verify the PHP script.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchRecordsMonitoringData();
    });
  </script>
</body>
</html>