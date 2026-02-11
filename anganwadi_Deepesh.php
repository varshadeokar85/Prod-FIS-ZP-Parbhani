<!DOCTYPE html>
<?php
session_start();
include("include/sweetAlert.php");
include('include/conn.php');
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>अंगणवाडी माहिती</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <?php include('include/links.php'); ?>

    <style>
        /* Styling for table and dropdown */
        .filter-container {
            margin-bottom: 10px;
        }
        .filter-container label {
            font-weight: bold;
            margin-right: 10px;
        }
        .filter-container select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <?php include('include/sidebar.php'); ?>
    <div class="main-panel">
        <?php include('include/header.php'); ?>

        <div class="container">
            <div class="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">अंगणवाडी भेट माहिती</div>
                            </div>
                            <div class="card-body">

                                <!-- Taluka Filter Dropdown -->
                                <div class="filter-container">
                                    <label for="talukaFilter">तालुका निवडा:</label>
                                    <select id="talukaFilter">
                                        <option value="">सर्व तालुके</option>
                                        <?php
                                        $talukaQuery = "SELECT DISTINCT taluka FROM taluka_villages ORDER BY taluka ASC";  // Use taluka_villages
                                        $talukaResult = $conn->query($talukaQuery);
                                        if ($talukaResult->num_rows > 0) {
                                            while ($row = $talukaResult->fetch_assoc()) {
                                                echo "<option value='" . htmlspecialchars($row['taluka']) . "'>" . htmlspecialchars($row['taluka']) . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- Anganwadi Filter Dropdown -->
                                 <div class="filter-container">
                                    <label for="anganwadiFilter">अंगणवाडी निवडा:</label>
                                    <select id="anganwadiFilter">
                                        <option value="">सर्व अंगणवाडी</option>
                                        <?php
                                        // Fetch anganwadis.  No WHERE clause initially.
                                        $anganwadiQuery = "SELECT anganwadi_name, anganwadi_number FROM anganwadi ORDER BY anganwadi_name ASC";
                                        $anganwadiResult = $conn->query($anganwadiQuery);
                                        if ($anganwadiResult->num_rows > 0) {
                                            while ($row = $anganwadiResult->fetch_assoc()) {
                                                // Use both name and number for clarity
                                                echo "<option value='" . htmlspecialchars($row['anganwadi_number']) . "'>" . htmlspecialchars($row['anganwadi_name']) . " (" . htmlspecialchars($row['anganwadi_number']) . ")</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>


                                <table id="myTable" class="display responsive" width="100%">
                                    <thead>
                                    <tr>
                                        <th>अ. क्र.</th>
                                        <th>अंगणवाडी क्रमांक</th>
                                        <th>तालुका</th>
                                        <th>अंगणवाडी</th>
                                        <th>भेट दिनांक</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $sql = "SELECT 
                                                ai.id, 
                                                ai.angwandi_number, 
                                                ai.taluka, 
                                                a.anganwadi_name, 
                                                ai.inspection_date
                                            FROM 
                                                anganwadi_inspection ai
                                            JOIN 
                                                anganwadi a ON ai.angwandi_number = a.anganwadi_number";

                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        $serial_number = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $serial_number++ . "</td>";
                                            echo "<td>" . htmlspecialchars($row['angwandi_number']) . "</td>";
                                            echo "<td class='taluka'>" . htmlspecialchars($row['taluka']) . "</td>";
                                            // echo "<td>" . htmlspecialchars($row['village']) . "</td>";
                                            echo "<td>" . htmlspecialchars($row['anganwadi_name']) . "</td>";
                                            $date = DateTime::createFromFormat('Y-m-d', $row['inspection_date']);
                                            echo "<td>" . ($date ? $date->format('d-m-Y') : '') . "</td>";
                                            echo "<td><a href='anganwadi_inseption.php?id=" . $row['id'] . "' class='action-button'>Inspection Detail</a></td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>No data found</td></tr>";
                                    }
                                    // Don't close the connection here.  We need it for the anganwadi filter.
                                    // $conn->close(); 
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        var table = $('#myTable').DataTable({
            "columns": [
                null, // Serial Number
                null, // Angwandi Number
                null, // Taluka
                null, // Village
                null, // Anganwadi Name
                null, // Inspection Date
                { "orderable": false }  // Action (disable sorting)
            ]
        });

        // Taluka Filter
        $('#talukaFilter').on('change', function () {
            var selectedTaluka = $(this).val();
            table.column(2).search(selectedTaluka, false, false).draw();

             // --- Anganwadi Filter Update (AJAX) ---
            $.ajax({
                url: 'get_anganwadis.php', // Create this file!
                type: 'POST',
                data: {taluka: selectedTaluka},
                dataType: 'json', // Expect JSON response
                success: function(data) {
                    var anganwadiDropdown = $('#anganwadiFilter');
                    anganwadiDropdown.empty(); // Clear existing options
                    anganwadiDropdown.append('<option value="">सर्व अंगणवाडी</option>'); // Add default option

                    // Add new options based on the response
                    $.each(data, function(index, anganwadi) {
                        anganwadiDropdown.append($('<option>', {
                            value: anganwadi.anganwadi_number,
                            text: anganwadi.anganwadi_name + ' (' + anganwadi.anganwadi_number + ')'
                        }));
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching anganwadis:", error);
                    // Optionally, show an error message to the user
                }
            });
        });

        // Anganwadi Filter
        $('#anganwadiFilter').on('change', function () {
            var selectedAnganwadi = $(this).val();
            table.column(1).search(selectedAnganwadi, false, false).draw();
        });
    });
</script>

<?php include('include/scripts.php');
//Close connection now
$conn->close();
?>
</body>
</html>