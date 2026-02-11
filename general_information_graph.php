<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य केंद्र भेटी – होय/नाही</title>
  <!-- AnyChart CDN -->
  
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainer {
      width: 100%;
      height: 500px;
      margin: auto;
    }
    .anychart-credits {
      display: none !important;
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
    // Function to fetch JSON data from PHP script
    function fetchYesNoData() {
      // Change the URL below if needed
      fetch(`general_information_graph_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => response.json())
        .then(data => {
          // Expected JSON format is an array of arrays.
          // For example:
          // [
          //   ["फील्ड 1", yesCount, noCount],
          //   ["फील्ड 2", yesCount, noCount],
          //   ...
          // ]
          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received:", data);
            return;
          }

          // Create a data set for AnyChart
          var dataset = anychart.data.set(data);
          // Map each data point:
          //  - x: name of the field (data column 0)
          //  - value: yes count (data column 1)
          //  - value2: no count (data column 2)
          var yesSeries = dataset.mapAs({ x: 0, value: 1 });
          var noSeries  = dataset.mapAs({ x: 0, value: 2 });
          

          // Create a column chart
          var chart = anychart.column();
          chart.title("आरोग्य केंद्र भेटी – सवसाधारण मािहती  होय/नाही");
          chart.xAxis().title("फील्ड");
          chart.yAxis().title("मोजणी");

          
          // Add Yes series with Marathi label "होय"
          chart.column(yesSeries)
               .name("होय")
               .fill("#40E0D0");

          // Add No series with Marathi label "नाही"
          chart.column(noSeries)
               .name("नाही")
               .fill("#FF69B4");

                // Enable legend
          chart.legend(true);
          // Set container and draw the chart
          chart.container("chartContainer");
          chart.draw();
        })
        .catch(error => console.error("Error fetching data:", error));
    }

    // Call the fetch function on page load
    fetchYesNoData();
  </script>
</body>
</html>
