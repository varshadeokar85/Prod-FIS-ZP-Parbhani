<?php
session_start();
include('include/conn.php'); // Make sure this path is correct

// --- User Specific Condition ---
$user_id_safe = "";
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
}
// --- End User Specific Condition ---

// --- Data for Anganwadi Location Table Filters ---
$projects_loc = [];
$project_query_loc = mysqli_query($conn, "SELECT DISTINCT Project FROM anganwadi WHERE Project IS NOT NULL AND Project != '' ORDER BY Project");
if ($project_query_loc) {
    while ($row = mysqli_fetch_assoc($project_query_loc)) {
        $projects_loc[] = $row['Project'];
    }
    mysqli_free_result($project_query_loc);
}

$sectors_loc = [];
$sector_query_loc = mysqli_query($conn, "SELECT DISTINCT Sector FROM anganwadi WHERE Sector IS NOT NULL AND Sector != '' ORDER BY Sector");
if ($sector_query_loc) {
    while ($row = mysqli_fetch_assoc($sector_query_loc)) {
        $sectors_loc[] = $row['Sector'];
    }
    mysqli_free_result($sector_query_loc);
}

$talukas_loc = []; // For the location table's taluka filter
$taluka_query_loc_table = mysqli_query($conn, "SELECT DISTINCT taluka FROM anganwadi WHERE taluka IS NOT NULL AND taluka != '' ORDER BY taluka");
if ($taluka_query_loc_table) {
    while ($row = mysqli_fetch_assoc($taluka_query_loc_table)) {
        $talukas_loc[] = $row['taluka'];
    }
    mysqli_free_result($taluka_query_loc_table);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>जिल्हा परिषद, परभणी - डॅशबोर्ड</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico?v=1" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [ "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"], // Ensure this path is correct
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS Files -->
    <?php include('include/links.php'); // Make sure this path is correct ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


    <style>
        td.dt-center, th.dt-center { text-align: center !important; vertical-align: middle !important; }
        table.dataTable { width: 100%; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse; }
        table.dataTable th, table.dataTable td { padding: 8px 10px; border: 1px solid #dee2e6; text-align: left; }
        table.dataTable thead th { background-color: #f8f9fa; font-weight: bold; border-bottom: 2px solid #dee2e6; cursor: pointer; }
        table.dataTable tbody tr:nth-child(even) { background-color: #f2f2f2; }
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 8px; }
        @media (max-width: 768px) { .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { text-align: center !important; margin-top: 10px; } }
        .dataTables_wrapper .dataTables_length select { padding-right: 25px; }
        .alert-secondary { display: none !important; }
        .h{ text-align: center !important; color: #4a449b !important; font-weight: 600; }

        #anganwadiLocationTable td.editable input[type="text"] { width: 120px; padding: 0.25rem 0.5rem; font-size: 0.875rem; line-height: 1.5; box-sizing: border-box; border: 1px solid #ced4da; border-radius: 0.2rem; }
        #anganwadiLocationTable .action-cell .btn { margin-left: 2px; margin-right: 2px; padding: 0.25rem 0.5rem; font-size: 0.8rem;}
        .editing-row { background-color: #fff3cd !important; }
        .filter-form-row { margin-bottom: 15px; }
        .filter-form-row label { font-weight: 500; margin-bottom: .3rem; display: block; }
        .location-fetch-status { font-size: 0.75rem; margin-left: 5px; font-style: italic; display: inline-block; min-width: 100px; /* Give some space for messages */ }
    </style>
</head>
<body>
    <div class="wrapper">
        <?php include('include/sidebar.php'); ?>
        <div class="main-panel">
            <?php include('include/header.php'); ?>

            <div class="container">
                <div class="page-inner">
                    <h3 class="fw-bold mb-3">डॅशबोर्ड</h3>

                    <div class="row mt-4">
                        <div class="col-sm-12 col-md-12">
                            <div class="card card-stats card-round">
                                <div class="card-header">
                                    <h4 class="card-title">अंगणवाडी स्थान माहिती (Anganwadi Location Information)</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row filter-form-row">
                                        <div class="col-md-4">
                                            <label for="projectFilterLocation">प्रकल्प (Project):</label>
                                            <select id="projectFilterLocation" class="form-control form-control-sm">
                                                <option value="">सर्व प्रकल्प</option>
                                                <?php foreach ($projects_loc as $project) { echo '<option value="' . htmlspecialchars($project) . '">' . htmlspecialchars($project) . '</option>'; } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sectorFilterLocation">सेक्टर (Sector):</label>
                                            <select id="sectorFilterLocation" class="form-control form-control-sm">
                                                <option value="">सर्व सेक्टर</option>
                                                <?php foreach ($sectors_loc as $sector) { echo '<option value="' . htmlspecialchars($sector) . '">' . htmlspecialchars($sector) . '</option>'; } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="talukaFilterLocation">तालुका (Taluka/Beat):</label>
                                            <select id="talukaFilterLocation" class="form-control form-control-sm">
                                                <option value="">सर्व तालुके</option>
                                                <?php foreach ($talukas_loc as $taluka) { echo '<option value="' . htmlspecialchars($taluka) . '">' . htmlspecialchars($taluka) . '</option>'; } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table id="anganwadiLocationTable" class="display nowrap table table-striped table-bordered" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="dt-center">अ. क्र.</th>
                                                    <th>प्रकल्प (Project)</th>
                                                    <th>सेक्टर (Sector)</th>
                                                    <th>अंगणवाडीचे नाव</th>
                                                    <th>अंगणवाडी क्रमांक</th>
                                                    <th>तालुका</th>
                                                    <th>अक्षांश (Latitude) <span class="location-fetch-status lat-status-header"></span></th>
                                                    <th>रेखांश (Longitude) <span class="location-fetch-status lon-status-header"></span></th>
                                                    <th class="dt-center">क्रिया (Action)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($conn) {
                                                    $sql_anganwadi_loc = "SELECT id, Project, Sector, anganwadi_name, anganwadi_number, taluka, Latitude, Longitude FROM anganwadi ORDER BY taluka, Project, Sector, anganwadi_name";
                                                    $result_anganwadi_loc = mysqli_query($conn, $sql_anganwadi_loc);
                                                    if ($result_anganwadi_loc && mysqli_num_rows($result_anganwadi_loc) > 0) {
                                                        $loc_i = 1;
                                                        while ($row_loc = mysqli_fetch_assoc($result_anganwadi_loc)) {
                                                            echo "<tr data-id='" . htmlspecialchars($row_loc['id']) . "'>";
                                                            echo "<td class='dt-center'>" . $loc_i++ . "</td>";
                                                            echo "<td>" . htmlspecialchars($row_loc['Project'] ?? '') . "</td>";
                                                            echo "<td>" . htmlspecialchars($row_loc['Sector'] ?? '') . "</td>";
                                                            echo "<td>" . htmlspecialchars($row_loc['anganwadi_name']) . "</td>";
                                                            echo "<td>" . htmlspecialchars($row_loc['anganwadi_number']) . "</td>";
                                                            echo "<td>" . htmlspecialchars($row_loc['taluka']) . "</td>";
                                                            echo "<td class='editable latitude-cell' data-field='Latitude'><span>" . htmlspecialchars($row_loc['Latitude']) . "</span></td>";
                                                            echo "<td class='editable longitude-cell' data-field='Longitude'><span>" . htmlspecialchars($row_loc['Longitude']) . "</span></td>";
                                                            echo "<td class='dt-center action-cell'>";
                                                            echo "<button class='btn btn-sm btn-warning edit-loc-btn' title='संपादित करा'><i class='fas fa-edit'></i> संपादित करा</button>";
                                                            echo "<button class='btn btn-sm btn-success save-loc-btn' title='जतन करा' style='display:none;'><i class='fas fa-save'></i> जतन करा</button>"; // Initially disabled in JS
                                                            echo "<button class='btn btn-sm btn-danger cancel-loc-btn' title='रद्द करा' style='display:none;'><i class='fas fa-times'></i> रद्द करा</button>";
                                                            echo "</td>";
                                                            echo "</tr>";
                                                        }
                                                    } else {
                                                        $error_msg = $result_anganwadi_loc ? 'कोणतीही अंगणवाडी स्थान माहिती उपलब्ध नाही.' : 'माहिती आणण्यात त्रुटी: ' . mysqli_error($conn);
                                                        echo '<tr><td colspan="9" class="text-center' . (!$result_anganwadi_loc ? ' text-danger' : '') . '">' . $error_msg . '</td></tr>';
                                                    }
                                                    if($result_anganwadi_loc) mysqli_free_result($result_anganwadi_loc);
                                                } else {
                                                    echo '<tr><td colspan="9" class="text-center text-danger">डाटाबेस कनेक्शन त्रुटी.</td></tr>';
                                                }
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
            <?php include('include/footer.php'); ?>
        </div>
    </div>

    <?php include('include/scripts.php'); ?>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    <script>
        function initializeDataTable(tableId) {
            $.fn.dataTable.ext.errMode = 'none';
            $('#' + tableId).on('error.dt', function(e, settings, techNote, message) {
                console.warn('DataTables Error for table #' + tableId + ':', message);
            });

            if ($.fn.DataTable.isDataTable('#' + tableId)) {
                $('#' + tableId).DataTable().destroy();
            }

            var dt = $('#' + tableId).DataTable({
                responsive: true,
                language: { search: "शोधा:", lengthMenu: "प्रति पृष्ठ _MENU_ नोंदी दर्शवा", info: "_TOTAL_ पैकी _START_ ते _END_ नोंदी दर्शवित आहे", infoEmpty: "कोणत्याही नोंदी उपलब्ध नाहीत", infoFiltered: "(एकूण _MAX_ नोंदींमधून फिल्टर केले)", paginate: { first: "पहिले", last: "शेवटचे", next: "पुढील", previous: "मागील" }, zeroRecords: "कोणत्याही जुळणाऱ्या नोंदी आढळल्या नाहीत" },
                autoWidth: false,
                columnDefs: [
                   { targets: [-1], orderable: false, searchable: false, className: 'dt-center action-cell' },
                   { targets: [0], className: 'dt-center' }
                ],
                 order: [[0, 'asc']],
                 drawCallback: function(settings) {
                    var tooltipTriggerList = [].slice.call(this.api().table().body().querySelectorAll('[title]:not([data-bs-toggle="tooltip"])'));
                    tooltipTriggerList.map(function (tooltipTriggerEl) {
                        if (!tooltipTriggerEl.hasAttribute('data-bs-toggle')) { tooltipTriggerEl.setAttribute('data-bs-toggle', 'tooltip'); }
                        return new bootstrap.Tooltip(tooltipTriggerEl, { placement: 'top', trigger: 'hover focus' });
                    });
                 }
            });

            setTimeout(function() {
                 if ($.fn.DataTable.isDataTable('#' + tableId)) {
                    dt.columns.adjust().responsive.recalc();
                 }
            }, 250);
            return dt;
        }

        // Helper function to fetch and populate location
        function autoFetchAndSetLocation(rowElement, callbackAfterFetch) {
            var $row = $(rowElement);
            var $saveButton = $row.find('.save-loc-btn');
            var $latStatus = $('.lat-status-header'); // Target header status span
            var $lonStatus = $('.lon-status-header'); // Target header status span

            // Clear previous statuses globally for headers
            $('.location-fetch-status').empty();

            $latStatus.html('<i class="fas fa-spinner fa-spin"></i> मिळवत आहे...');
            $lonStatus.html('<i class="fas fa-spinner fa-spin"></i> मिळवत आहे...');
            $saveButton.prop('disabled', true); // Disable save button during fetch

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude.toFixed(6);
                    var lon = position.coords.longitude.toFixed(6);
                    $row.find('.latitude-cell input').val(lat);
                    $row.find('.longitude-cell input').val(lon);
                    
                    $latStatus.html('<i class="fas fa-check-circle text-success"></i> प्राप्त').show();
                    $lonStatus.html('<i class="fas fa-check-circle text-success"></i> प्राप्त').show();
                    setTimeout(function() { $latStatus.fadeOut(function(){ $(this).empty(); }); $lonStatus.fadeOut(function(){ $(this).empty(); }); }, 3000);

                    toastr.success('सध्याचे स्थान स्वयंचलितपणे भरले आहे.', 'स्थान प्राप्त', {timeOut: 3000, positionClass: 'toast-bottom-right'});
                    $saveButton.prop('disabled', false); // IMPORTANT: Enable save button
                    if (callbackAfterFetch) callbackAfterFetch(true);

                }, function(error) {
                    var message = 'स्वयं. स्थान त्रुटी: ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED: message += "परवानगी नाकारली."; break;
                        case error.POSITION_UNAVAILABLE: message += "माहिती उपलब्ध नाही."; break;
                        case error.TIMEOUT: message += "वेळ संपली."; break;
                        default: message += "अज्ञात त्रुटी."; break;
                    }
                    $latStatus.html('<i class="fas fa-times-circle text-danger"></i> ' + message).show();
                    $lonStatus.html('<i class="fas fa-times-circle text-danger"></i> ' + message).show();
                    setTimeout(function() { $latStatus.fadeOut(function(){ $(this).empty(); }); $lonStatus.fadeOut(function(){ $(this).empty(); }); }, 4000);
                    toastr.warning(message, 'स्थान मिळवण्यात अयशस्वी', {timeOut: 4000, positionClass: 'toast-bottom-right'});
                    $saveButton.prop('disabled', false); // IMPORTANT: Enable save button even on failure for manual entry
                    if (callbackAfterFetch) callbackAfterFetch(false);
                }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
            } else {
                var noGeoMsg = "ब्राउझर भौगोलिक स्थान समर्थित करत नाही.";
                $latStatus.html('<i class="fas fa-exclamation-triangle text-warning"></i> ' + noGeoMsg).show();
                $lonStatus.html('<i class="fas fa-exclamation-triangle text-warning"></i> ' + noGeoMsg).show();
                setTimeout(function() { $latStatus.fadeOut(function(){ $(this).empty(); }); $lonStatus.fadeOut(function(){ $(this).empty(); }); }, 4000);
                toastr.info(noGeoMsg, 'भौगोलिक स्थान नाही', {timeOut: 4000, positionClass: 'toast-bottom-right'});
                $saveButton.prop('disabled', false); // IMPORTANT: Enable save button
                if (callbackAfterFetch) callbackAfterFetch(false);
            }
        }


        $(document).ready(function() {
            toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right" };

            var anganwadiLocationTable = initializeDataTable('anganwadiLocationTable');
            var originalValues = {};

            $('#projectFilterLocation').on('change', function() { anganwadiLocationTable.column(1).search(this.value).draw(); });
            $('#sectorFilterLocation').on('change', function() { anganwadiLocationTable.column(2).search(this.value).draw(); });
            $('#talukaFilterLocation').on('change', function() { anganwadiLocationTable.column(5).search(this.value).draw(); });

            $('#anganwadiLocationTable tbody').on('click', '.edit-loc-btn', function() {
                var $row = $(this).closest('tr');
                if ($row.hasClass('editing-row')) return;

                var $otherEditingRow = $('tr.editing-row');
                if ($otherEditingRow.length > 0 && $otherEditingRow[0] !== $row[0]) {
                    $otherEditingRow.find('.cancel-loc-btn').click();
                }

                $row.addClass('editing-row');
                var rowId = $row.data('id');
                originalValues[rowId] = {};

                $row.find('td.editable').each(function() {
                    var $cell = $(this);
                    var currentValue = $cell.find('span').text();
                    var fieldName = $cell.data('field');
                    originalValues[rowId][fieldName] = currentValue;
                    $cell.html('<input type="text" class="form-control form-control-sm" value="' + currentValue + '">');
                });
                
                $row.find('.save-loc-btn').prop('disabled', true); // Disable save initially
                $row.find('.edit-loc-btn').hide();
                $row.find('.save-loc-btn, .cancel-loc-btn').show();
                
                autoFetchAndSetLocation($row[0], function(fetchSuccess) {
                    // Save button is already handled inside autoFetchAndSetLocation
                    // You could add more logic here if needed after fetch completes
                    console.log("Geolocation fetch attempt completed. Success:", fetchSuccess);
                });
            });

            $('#anganwadiLocationTable tbody').on('click', '.cancel-loc-btn', function() {
                var $row = $(this).closest('tr');
                if (!$row.hasClass('editing-row')) return;
                $row.removeClass('editing-row');
                var rowId = $row.data('id');

                $row.find('td.editable').each(function() {
                    var $cell = $(this);
                    var fieldName = $cell.data('field');
                    if (originalValues[rowId] && typeof originalValues[rowId][fieldName] !== 'undefined') {
                        $cell.html('<span>' + originalValues[rowId][fieldName] + '</span>');
                    } else {
                        $cell.html('<span></span>');
                    }
                });
                $('.location-fetch-status').empty().hide(); // Clear global header statuses
                $row.find('.save-loc-btn, .cancel-loc-btn').hide();
                $row.find('.edit-loc-btn').show();
                if (originalValues[rowId]) delete originalValues[rowId];
            });

            $('#anganwadiLocationTable tbody').on('click', '.save-loc-btn', function() {
                var $row = $(this).closest('tr');
                if (!$row.hasClass('editing-row')) return;
                var $saveButton = $(this);
                var recordId = $row.data('id');
                var newLatitude = $row.find('.latitude-cell input').val();
                var newLongitude = $row.find('.longitude-cell input').val();

                if ($.trim(newLatitude) === '' || isNaN(parseFloat(newLatitude)) || parseFloat(newLatitude) < -90 || parseFloat(newLatitude) > 90) {
                    Swal.fire('अवैध अक्षांश', 'अक्षांश -90 आणि 90 दरम्यान एक वैध संख्या असणे आवश्यक आहे.', 'error');
                    $row.find('.latitude-cell input').focus(); return;
                }
                if ($.trim(newLongitude) === '' || isNaN(parseFloat(newLongitude)) || parseFloat(newLongitude) < -180 || parseFloat(newLongitude) > 180) {
                    Swal.fire('अवैध रेखांश', 'रेखांश -180 आणि 180 दरम्यान एक वैध संख्या असणे आवश्यक आहे.', 'error');
                    $row.find('.longitude-cell input').focus(); return;
                }

                $.ajax({
                    url: 'update_anganwadi_location.php', type: 'POST',
                    data: { id: recordId, latitude: newLatitude, longitude: newLongitude },
                    dataType: 'json',
                    beforeSend: function() { $saveButton.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> जतन करत आहे...'); },
                    success: function(response) {
                        if (response.status === 'success' || response.status === 'info') {
                            Swal.fire(response.status === 'success' ? 'यशस्वी!' : 'माहिती', response.message, response.status);
                            var latCellNode = $row.find('td.latitude-cell').get(0);
                            var lonCellNode = $row.find('td.longitude-cell').get(0);
                            $(latCellNode).html('<span>' + newLatitude + '</span>');
                            $(lonCellNode).html('<span>' + newLongitude + '</span>');
                            if (anganwadiLocationTable) {
                                anganwadiLocationTable.cell(latCellNode).data('<span>' + newLatitude + '</span>').draw(false);
                                anganwadiLocationTable.cell(lonCellNode).data('<span>' + newLongitude + '</span>').draw(false);
                            }
                            $row.removeClass('editing-row');
                            $('.location-fetch-status').empty().hide(); // Clear global header statuses
                            $row.find('.save-loc-btn, .cancel-loc-btn').hide();
                            $row.find('.edit-loc-btn').show();
                            if (originalValues[rowId]) delete originalValues[rowId];
                        } else {
                            Swal.fire('त्रुटी!', response.message || 'स्थान अद्यतनित करण्यात अयशस्वी.', 'error');
                             $saveButton.prop('disabled', false); // Re-enable save on backend failure
                        }
                    },
                    error: function(xhr, status, error) { 
                        Swal.fire('AJAX त्रुटी!', 'सर्व्हरशी संवाद साधण्यात समस्या: ' + error, 'error'); 
                        $saveButton.prop('disabled', false); // Re-enable save on AJAX failure
                    },
                    complete: function() { 
                        // Ensure button text is reset if not already re-enabled by success/error
                        if($saveButton.prop('disabled')) { // Only if it's still disabled for some reason
                           // This case should ideally not be hit if success/error handles it
                        } else {
                           $saveButton.html('<i class="fas fa-save"></i> जतन करा'); // Reset text
                        }
                    }
                });
            });
            
            var tooltipTriggerListGlobal = [].slice.call(document.querySelectorAll('[title]:not([data-bs-toggle="tooltip"])'));
            tooltipTriggerListGlobal.map(function (tooltipTriggerEl) {
                if (!tooltipTriggerEl.hasAttribute('data-bs-toggle')) { tooltipTriggerEl.setAttribute('data-bs-toggle', 'tooltip'); }
                return new bootstrap.Tooltip(tooltipTriggerEl, { placement: 'top', trigger: 'hover focus' });
            });
        });
    </script>
</body>
</html>