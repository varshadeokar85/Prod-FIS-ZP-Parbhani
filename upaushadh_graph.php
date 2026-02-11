<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र औषधी व्यवस्थापन – होय/नाही</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Fallback font */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainerMedicine { /* New unique ID */
      width: 100%;
      height: 550px; /* Adjust height for 5 items */
      margin: auto;
    }
    .anychart-credits {
      display: none !important; /* Hide AnyChart credits */
    }
  </style>
</head>
<body>
  <!-- Container with the new ID -->
  <div id="chartContainerMedicine"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script for medicine management
    function fetchMedicineData() {
      // *** IMPORTANT: Replace 'health_subcenter_medicine_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`upaushadh_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP:
          // [
          //   ["औषधांची मांडणी", yesCount, noCount],
          //   ["साठा/उपलब्ध औषधांची नोंद वही", yesCount, noCount],
          //   ["एईएफआय किट", yesCount, noCount],
          //   ["मुदत बाह्य साठा नोंद", yesCount, noCount],
          //   ["तपासणी दरम्यान मुदतबाह्य औषधी आढळून आली काय", yesCount, noCount] // Yes = Found, No = Not Found
          // ]

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainerMedicine').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainerMedicine').innerText = 'माहिती उपलब्ध नाही (No data available).';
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

          // Set chart title (using title from image)
          chart.title("औषधी व्यवस्थापन – होय/नाही");

          // Configure the axes
          chart.xAxis().title("तपशील (Details)"); // X-axis label
          // Rotate labels if needed, especially the last one
          chart.xAxis().labels().rotation(-15);
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               // For the last item, 'Yes' means 'Found'. For others, 'Yes' means 'Available/OK'.
               .name("होय (Yes/Found)")
               .fill("#CDDC39");  // Green color

          // Add the 'No' series
           // For the last item, 'No' means 'Not Found'. For others, 'No' means 'Not Available/Not OK'.
          chart.column(noSeriesData)
               .name("नाही (No/Not Found)")
               .fill("#FF5252");  // Red color

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          // *** Make sure this ID matches the div ID in the HTML body ***
          chart.container("chartContainerMedicine");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display error message in the specific chart container
            document.getElementById('chartContainerMedicine').innerText = `Error loading chart data: ${error.message}. Please check the console and verify the PHP script.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchMedicineData();
    });
  </script>
</body>
</html>