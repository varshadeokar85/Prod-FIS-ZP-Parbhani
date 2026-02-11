<?php
session_start();
include("include/sweetAlert.php");
include('include/conn.php');

function getUniqueValues($conn, $table, $column, $whereColumn = null, $whereValue = null) {
    $sql = "SELECT DISTINCT $column FROM $table";
    if ($whereColumn && $whereValue) {
        $whereValue = $conn->real_escape_string($whereValue);
        $sql .= " WHERE $whereColumn = '$whereValue'";
    }
    $sql .= " ORDER BY $column";
    $result = $conn->query($sql);

    if (!$result) {
        error_log("Error in getUniqueValues: " . $conn->error); // Log errors
        return [];
    }

    $values = [];
    while ($row = $result->fetch_assoc()) {
        $values[] = $row[$column];
    }
    $result->free_result(); // Free the result set
    return $values;
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>शाळेची माहिती</title>

    <!--  REQUIRED DataTables CSS and JS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",  "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () {  sessionStorage.fonts = true;  },
        });
    </script>
    <?php include('include/links.php'); ?>

    <style>
         table.dataTable {
            width: 100%;
            margin-top: 1rem;
            margin-bottom: 1rem;
            border-collapse: collapse;
        }

        table.dataTable th,
        table.dataTable td {
            padding: 8px 10px;
            border: 1px solid #dee2e6;
            text-align: left;
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
        }

        table.dataTable tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                text-align: center !important;
                margin-top: 10px;
            }
        }

        .dataTables_wrapper .dataTables_length select {
            padding-right: 25px;
        }

        /* Styles for the filter dropdowns */
        .filter-container {
            display: flex;
            gap: 20px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .filter-container label {
            margin-bottom: 5px;
            display: block;
            font-size: 14px;
            color:#212529;
        }

        .filter-container select {
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size:16px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 5'%3E%3Cpath fill='%23333' d='M0 0l4 4 4-4z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 8px 5px;
            width:100%;
        }
        .filter-container > div{
            width:45%;
            flex-grow: 1;
        }

        /* Style for the Show button */
        .filter-container .show-button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            height: 40px;
            margin-top: 23px;
        }

        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                gap: 10px;
            }

             .filter-container > div {
               width: 100%;
             }
            .filter-container .show-button{
                width: 30% !important;
                margin-top: 0px;
            }
        }
          .action-button {
            padding: 1px 5px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
          }

        /* Style for the export button (separate ID) */
        #excel-export-button {
            padding: 10px 15px;
            background-color: #28a745; /* Green color */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 1rem; /* Space below the button */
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
                                <div class="card-title">शाळेची माहिती</div>
                            </div>
                            <div class="card-body">
                                <!-- OFFICIAL DIVS START -->
                                 <!-- CONTENT GOES HERE -->
                                <!-- OFFICIAL DIVS END -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php include('include/scripts.php'); ?>
</body>
</html>