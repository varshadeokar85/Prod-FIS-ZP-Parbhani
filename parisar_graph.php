<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Using Arial as a fallback for Marathi script */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainer {
      width: 100%;
      height: 550px; /* Adjusted height slightly for potentially longer labels */
      margin: auto;
    }
    .anychart-credits {
      display: none !important; /* Hide AnyChart credits */
    }
  </style>
</head>
<body>
  <div id="chartContainer"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script
    function fetchSubcenterData() {
      // *** IMPORTANT: Replace 'health_subcenter_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`parisar_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP:
          // [
          //   ["संरक्षीत भिंत", yesCount_bhint, noCount_bhint],
          //   ["लोखंडी दरवाजा", yesCount_darwaja, noCount_darwaja],
          //   ["कमान व नामफलक", yesCount_namphalak, noCount_namphalak],
          //   ["दिशादर्शक फलक", yesCount_phalak, noCount_phalak],
          //   ["इमारतीचे प्लास्टर/रंगरंगोटी", yesCount_plaster, noCount_plaster]
          // ]
          // Note: The order should match the PHP script's output.
          // The label "प्रवेश द्वार" from the image is not included as no corresponding
          // database column was provided in the request.

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainer').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainer').innerText = 'माहिती उपलब्ध नाही (No data available).';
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

          // Set chart title (using a relevant title based on the fields)
          chart.title("आरोग्य उपकेंद्र बाह्य स्थिती – होय/नाही");

          // Configure the axes
          chart.xAxis().title("तपासणी मुद्दे (Inspection Points)");
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               .name("होय (Yes)") // Series name for legend
               .fill("#1DE9B6");  // Green color for Yes

          // Add the 'No' series
          chart.column(noSeriesData)
               .name("नाही (No)")  // Series name for legend
               .fill("#E53950");  // Red color for No

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          chart.container("chartContainer");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display a user-friendly error message on the page
            document.getElementById('chartContainer').innerText = `Error loading chart data: ${error.message}. Please check the console for details and verify the PHP script path/functionality.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchSubcenterData();
    });
  </script>
</body>
</html>