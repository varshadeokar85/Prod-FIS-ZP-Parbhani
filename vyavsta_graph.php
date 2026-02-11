<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र व्यवस्थापन – होय/नाही</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Fallback font */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainerManagement { /* New unique ID */
      width: 100%;
      /* Adjust height as needed, considering 5 labels */
      height: 550px;
      margin: auto;
    }
    .anychart-credits {
      display: none !important; /* Hide AnyChart credits */
    }
  </style>
</head>
<body>
  <!-- Container with the new ID -->
  <div id="chartContainerManagement"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script for management aspects
    function fetchSubcenterManagementData() {
      // *** IMPORTANT: Replace 'health_subcenter_management_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`vyavsta_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP:
          // [
          //   ["इलेक्ट्रीक फिटींग", yesCount, noCount],
          //   ["तडा गेलेल्या/ गळणाऱ्या भिंती", yesCount, noCount],
          //   ["दरवाजे व खिडक्यांची अवस्था", yesCount, noCount],
          //   ["छतावरील साफसफाई", yesCount, noCount],
          //   ["पाण्याच्या नळ/पाईप फिटींगची अवस्था", yesCount, noCount]
          // ]

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainerManagement').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainerManagement').innerText = 'माहिती उपलब्ध नाही (No data available).';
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

          // Set chart title (using the title from the image)
          chart.title("व्यवस्थापन – होय/नाही"); // Using 'व्यवस्थापन' as the main title

          // Configure the axes
          chart.xAxis().title("व्यवस्थापन मुद्दे (Management Aspects)"); // Updated X-axis label
          // Rotate labels slightly if they overlap
          chart.xAxis().labels().rotation(-15);
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               .name("होय (Yes/OK)") // Legend label for Yes
               .fill("#20B2AA");  // Green color

          // Add the 'No' series
          chart.column(noSeriesData)
               .name("नाही (No/Needs Attention)")  // Legend label for No
               .fill("#B22222");  // Red color

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          // *** Make sure this ID matches the div ID in the HTML body ***
          chart.container("chartContainerManagement");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display error message in the specific chart container
            document.getElementById('chartContainerManagement').innerText = `Error loading chart data: ${error.message}. Please check the console and verify the PHP script.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchSubcenterManagementData();
    });
  </script>
</body>
</html>