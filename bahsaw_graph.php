<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र अंतर्गत व बाह्य स्वच्छता – होय/नाही</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Fallback font */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainerCleanliness { /* New unique ID */
      width: 100%;
      /* Increased height slightly due to potentially longer labels */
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
  <div id="chartContainerCleanliness"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script for cleanliness
    function fetchSubcenterCleanlinessData() {
      // *** IMPORTANT: Replace 'health_subcenter_cleanliness_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`bahsaw_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP:
          // [
          //   ["अंतर्गत स्वच्छता", yesCount, noCount],
          //   ["परिसर स्वच्छता", yesCount, noCount],
          //   ["प्रसुती गृहाची दैनंदिन स्वच्छता", yesCount, noCount],
          //   ["स्वच्छता राखण्यासाठी आवश्यक साधनाची उपलब्धता", yesCount, noCount]
          // ]

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainerCleanliness').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainerCleanliness').innerText = 'माहिती उपलब्ध नाही (No data available).';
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
          chart.title("अंतर्गत व बाह्य स्वच्छता – होय/नाही");

          // Configure the axes
          chart.xAxis().title("स्वच्छता मुद्दे (Cleanliness Aspects)"); // Updated X-axis label
          // Rotate labels slightly if they overlap due to length
          chart.xAxis().labels().rotation(-15);
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               .name("होय (Yes)") // Legend label for Yes
               .fill("#009688");  // Green color

          // Add the 'No' series
          chart.column(noSeriesData)
               .name("नाही (No)")  // Legend label for No
               .fill("#795548");  // Red color

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          // *** Make sure this ID matches the div ID in the HTML body ***
          chart.container("chartContainerCleanliness");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display error message in the specific chart container
            document.getElementById('chartContainerCleanliness').innerText = `Error loading chart data: ${error.message}. Please check the console and verify the PHP script.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchSubcenterCleanlinessData();
    });
  </script>
</body>
</html>