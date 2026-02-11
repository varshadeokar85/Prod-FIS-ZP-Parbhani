<!DOCTYPE html>
<html lang="mr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>आरोग्य उपकेंद्र रुग्ण तपासणी कक्ष – उपलब्ध आहे का</title>
  <!-- AnyChart CDN -->
  <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif; /* Fallback font */
      text-align: center;
      margin: 0;
      padding: 20px;
    }
    #chartContainerExamRoom { /* New unique ID */
      width: 100%;
      /* Increased height due to 8 items and potentially long labels */
      height: 650px;
      margin: auto;
    }
    .anychart-credits {
      display: none !important; /* Hide AnyChart credits */
    }
  </style>
</head>
<body>
  <!-- Container with the new ID -->
  <div id="chartContainerExamRoom"></div>
  <?php
$taluka = isset($_GET['taluka']) ? $_GET['taluka'] : '';
?>
<script>
  const taluka = "<?php echo htmlspecialchars($taluka); ?>";
</script>
  <script>
    // Function to fetch JSON data from the PHP script for the examination room
    function fetchExaminationRoomData() {
      // *** IMPORTANT: Replace 'health_subcenter_exam_room_graph_db.php'
      // with the actual path to your PHP script ***
      fetch(`rugna_db.php?taluka=${encodeURIComponent(taluka)}`)
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          // Expected JSON format from PHP:
          // [
          //   ["खुर्ची आणि टेबल", yesCount, noCount],
          //   ["रुग्ण तपासणी टेबल, स्टुल व पडदा", yesCount, noCount],
          //   ["संस्थेचा नकाशा", yesCount, noCount],
          //   ["आरोग्य निर्देशांकातील प्रगती दर्शविणारे चार्ट", yesCount, noCount],
          //   ["आरोग्य विषयक सेवास्त्राचे वेळापत्रक", yesCount, noCount],
          //   ["Updated EDD & EPD चार्ट", yesCount, noCount],
          //   ["न्युमोनिया/सेप्सीस/अतिसार बाबत प्रोटोकॉल्स", yesCount, noCount],
          //   ["न्युमोनिया/सेप्सीस/अतिसार बाबत औषधी उपलब्धता", yesCount, noCount]
          // ]

          if (!data || !Array.isArray(data)) {
            console.error("Invalid data received from server:", data);
            document.getElementById('chartContainerExamRoom').innerText = 'Error: Invalid data received from server.';
            return;
          }
           if (data.length === 0) {
             console.warn("No data received from server.");
             document.getElementById('chartContainerExamRoom').innerText = 'माहिती उपलब्ध नाही (No data available).';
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

          // Set chart title (using title from image + availability)
          chart.title("रुग्ण तपासणी कक्ष – उपलब्ध आहे का?");

          // Configure the axes
          chart.xAxis().title("तपशील (Details)"); // X-axis label
          // Rotate labels more significantly due to length and number
          chart.xAxis().labels().rotation(-30);
          chart.yAxis().title("मोजणी (Count)");

          // Add the 'Yes' series
          chart.column(yesSeriesData)
               .name("उपलब्ध आहे (Available)") // Legend label for Yes
               .fill("#6A5ACD");  // Green color

          // Add the 'No' series
          chart.column(noSeriesData)
               .name("उपलब्ध नाही (Not Available)")  // Legend label for No
               .fill("#D2691E");  // Red color

          // Enable legend
          chart.legend(true);

          // Enable tooltips
          chart.tooltip().positionMode("point");
          chart.tooltip().format("{%SeriesName}: {%value}");

          // Set the container ID and draw the chart
          // *** Make sure this ID matches the div ID in the HTML body ***
          chart.container("chartContainerExamRoom");
          chart.draw();
        })
        .catch(error => {
            console.error("Error fetching or processing data:", error);
            // Display error message in the specific chart container
            document.getElementById('chartContainerExamRoom').innerText = `Error loading chart data: ${error.message}. Please check the console and verify the PHP script.`;
        });
    }

    // Call the fetch function when the page is ready
    anychart.onDocumentReady(function() {
      fetchExaminationRoomData();
    });
  </script>
</body>
</html>