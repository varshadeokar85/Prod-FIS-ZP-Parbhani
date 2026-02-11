<?php
session_start();
include("include/conn.php");
// include("include/sweetAlert.php"); // Assuming this defines a function like alert_msg

// Turn on error reporting for development (remove/adjust for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// echo '<pre>';
// print_r($_POST);
// echo '</pre>';

// Check if the form was submitted
if (isset($_POST['submit_health_inspection'])) {

    // Check DB connection
    // if (!$conn) {
    //     $_SESSION['error_message'] = "Database connection failed: " . mysqli_connect_error();
    //     header("Location: arogya_upakendra_inspection.php?id=" . intval($_POST['id'])); // Redirect back with ID
    //     exit();
    // }

    // --- 1. Get and Sanitize the ID ---
    $id = $_POST['id'];

    // --- 2. Initialize variables and sanitize POST data ---
    $update_fields = []; // Array to hold "column = 'value'" parts for the query

    // Helper function for sanitization (since we're not using prepared statements)
    function sanitize_input($conn, $value) {
        if ($value === null) {
            return "NULL"; // Return SQL NULL keyword
        }
        // Trim whitespace and escape special characters
        $sanitized = mysqli_real_escape_string($conn, trim($value));
        return "'".$sanitized."'"; // Enclose in single quotes for SQL string
    }

    // Helper function for numeric values
    function sanitize_int($value, $default = 'NULL') {
        if ($value !== null && is_numeric($value)) {
            return intval($value);
        }
        return $default; // Return SQL NULL or 0 if invalid/null
    }

    // Sanitize all expected form fields (Match names with the HTML form)
    // Section 1
    $update_fields[] = "sanrakshit_bhint_available = " . sanitize_input($conn, $_POST['sanrakshit_bhint_available'] ?? null);
    $update_fields[] = "sanrakshit_bhint_findings = " . sanitize_input($conn, $_POST['sanrakshit_bhint_findings'] ?? null);
    $update_fields[] = "sanrakshit_bhint_action_taken = " . sanitize_input($conn, $_POST['sanrakshit_bhint_action_taken'] ?? null);
    $update_fields[] = "lokhandi_darwaja_available = " . sanitize_input($conn, $_POST['lokhandi_darwaja_available'] ?? null);
    $update_fields[] = "kamaan_namphalak_available = " . sanitize_input($conn, $_POST['kamaan_namphalak_available'] ?? null);
    $update_fields[] = "praveshdwar_findings = " . sanitize_input($conn, $_POST['praveshdwar_findings'] ?? null); 
    $update_fields[] = "praveshdwar_action_taken = " . sanitize_input($conn, $_POST['praveshdwar_action_taken'] ?? null); 
    // $update_fields[] = "kamaan_namphalak_findings = " . sanitize_input($conn, $_POST['kamaan_namphalak_findings'] ?? null); // Kamaan findings
    // $update_fields[] = "kamaan_namphalak_action_taken = " . sanitize_input($conn, $_POST['kamaan_namphalak_action_taken'] ?? null); // Kamaan action
    $update_fields[] = "dishadarshak_phalak_available = " . sanitize_input($conn, $_POST['dishadarshak_phalak_available'] ?? null);
    $update_fields[] = "dishadarshak_phalak_findings = " . sanitize_input($conn, $_POST['dishadarshak_phalak_findings'] ?? null);
    $update_fields[] = "dishadarshak_phalak_action_taken = " . sanitize_input($conn, $_POST['dishadarshak_phalak_action_taken'] ?? null);
    $update_fields[] = "imarati_plaster_rangoti_available = " . sanitize_input($conn, $_POST['imarati_plaster_rangoti_available'] ?? null);
    $update_fields[] = "imarati_plaster_rangoti_findings = " . sanitize_input($conn, $_POST['imarati_plaster_rangoti_findings'] ?? null);
    $update_fields[] = "imarati_plaster_rangoti_action_taken = " . sanitize_input($conn, $_POST['imarati_plaster_rangoti_action_taken'] ?? null);

    // Section 2
    $update_fields[] = "bahya_rugna_vibhag_available = " . sanitize_input($conn, $_POST['bahya_rugna_vibhag_available'] ?? null);
    $update_fields[] = "bahya_rugna_vibhag_findings = " . sanitize_input($conn, $_POST['bahya_rugna_vibhag_findings'] ?? null);
    $update_fields[] = "bahya_rugna_vibhag_action_taken = " . sanitize_input($conn, $_POST['bahya_rugna_vibhag_action_taken'] ?? null);
    $update_fields[] = "prasuti_24x7_available = " . sanitize_input($conn, $_POST['prasuti_24x7_available'] ?? null);
    $update_fields[] = "prasuti_24x7_findings = " . sanitize_input($conn, $_POST['prasuti_24x7_findings'] ?? null);
    $update_fields[] = "prasuti_24x7_action_taken = " . sanitize_input($conn, $_POST['prasuti_24x7_action_taken'] ?? null);
    $update_fields[] = "mofat_arogya_seva_available = " . sanitize_input($conn, $_POST['mofat_arogya_seva_available'] ?? null);
    $update_fields[] = "mofat_arogya_seva_findings = " . sanitize_input($conn, $_POST['mofat_arogya_seva_findings'] ?? null);
    $update_fields[] = "mofat_arogya_seva_action_taken = " . sanitize_input($conn, $_POST['mofat_arogya_seva_action_taken'] ?? null);

    // Section 3
    $update_fields[] = "antargat_swachhata_available = " . sanitize_input($conn, $_POST['antargat_swachhata_available'] ?? null);
    $update_fields[] = "antargat_swachhata_findings = " . sanitize_input($conn, $_POST['antargat_swachhata_findings'] ?? null);
    $update_fields[] = "antargat_swachhata_action_taken = " . sanitize_input($conn, $_POST['antargat_swachhata_action_taken'] ?? null);
    $update_fields[] = "parisar_swachhata_available = " . sanitize_input($conn, $_POST['parisar_swachhata_available'] ?? null);
    $update_fields[] = "parisar_swachhata_findings = " . sanitize_input($conn, $_POST['parisar_swachhata_findings'] ?? null);
    $update_fields[] = "parisar_swachhata_action_taken = " . sanitize_input($conn, $_POST['parisar_swachhata_action_taken'] ?? null);
    $update_fields[] = "prasuti_grih_swachhata_available = " . sanitize_input($conn, $_POST['prasuti_grih_swachhata_available'] ?? null);
    $update_fields[] = "prasuti_grih_swachhata_findings = " . sanitize_input($conn, $_POST['prasuti_grih_swachhata_findings'] ?? null);
    $update_fields[] = "prasuti_grih_swachhata_action_taken = " . sanitize_input($conn, $_POST['prasuti_grih_swachhata_action_taken'] ?? null);
    $update_fields[] = "swachhata_sadhane_available = " . sanitize_input($conn, $_POST['swachhata_sadhane_available'] ?? null);
    $update_fields[] = "swachhata_sadhane_findings = " . sanitize_input($conn, $_POST['swachhata_sadhane_findings'] ?? null);
    $update_fields[] = "swachhata_sadhane_action_taken = " . sanitize_input($conn, $_POST['swachhata_sadhane_action_taken'] ?? null);

    // Section 4
    $update_fields[] = "electric_fitting_available = " . sanitize_input($conn, $_POST['electric_fitting_available'] ?? null); // Note: Value might be 'yes'/'no' or 'व्यवस्थित'/'अव्यवस्थित' depending on implementation, ensure DB consistency
    $update_fields[] = "electric_fitting_findings = " . sanitize_input($conn, $_POST['electric_fitting_findings'] ?? null);
    $update_fields[] = "electric_fitting_action_taken = " . sanitize_input($conn, $_POST['electric_fitting_action_taken'] ?? null);
    $update_fields[] = "tada_galanarya_bhinti_available = " . sanitize_input($conn, $_POST['tada_galanarya_bhinti_available'] ?? null);
    $update_fields[] = "tada_galanarya_bhinti_findings = " . sanitize_input($conn, $_POST['tada_galanarya_bhinti_findings'] ?? null);
    $update_fields[] = "tada_galanarya_bhinti_action_taken = " . sanitize_input($conn, $_POST['tada_galanarya_bhinti_action_taken'] ?? null);
    $update_fields[] = "darwaje_khidkya_avastha_available = " . sanitize_input($conn, $_POST['darwaje_khidkya_avastha_available'] ?? null); // Note: Value might be 'yes'/'no' or 'चांगली'/'खराब'
    $update_fields[] = "darwaje_khidkya_avastha_findings = " . sanitize_input($conn, $_POST['darwaje_khidkya_avastha_findings'] ?? null);
    $update_fields[] = "darwaje_khidkya_avastha_action_taken = " . sanitize_input($conn, $_POST['darwaje_khidkya_avastha_action_taken'] ?? null);
    $update_fields[] = "chhat_safsafai_available = " . sanitize_input($conn, $_POST['chhat_safsafai_available'] ?? null); // Note: Value might be 'yes'/'no' or 'केलेली'/'केलेली नाही'
    $update_fields[] = "chhat_safsafai_findings = " . sanitize_input($conn, $_POST['chhat_safsafai_findings'] ?? null);
    $update_fields[] = "chhat_safsafai_action_taken = " . sanitize_input($conn, $_POST['chhat_safsafai_action_taken'] ?? null);
    $update_fields[] = "pani_pipe_fitting_avastha_available = " . sanitize_input($conn, $_POST['pani_pipe_fitting_avastha_available'] ?? null); // Note: Value might be 'yes'/'no' or 'चांगली'/'खराब'
    $update_fields[] = "pani_pipe_fitting_avastha_findings = " . sanitize_input($conn, $_POST['pani_pipe_fitting_avastha_findings'] ?? null);
    $update_fields[] = "pani_pipe_fitting_avastha_action_taken = " . sanitize_input($conn, $_POST['pani_pipe_fitting_avastha_action_taken'] ?? null);

    // Section 5
    $update_fields[] = "khurchi_table_available = " . sanitize_input($conn, $_POST['khurchi_table_available'] ?? null);
    $update_fields[] = "khurchi_table_findings = " . sanitize_input($conn, $_POST['khurchi_table_findings'] ?? null);
    $update_fields[] = "khurchi_table_action_taken = " . sanitize_input($conn, $_POST['khurchi_table_action_taken'] ?? null);
    $update_fields[] = "tapasani_table_stool_parda_available = " . sanitize_input($conn, $_POST['tapasani_table_stool_parda_available'] ?? null);
    $update_fields[] = "tapasani_table_stool_parda_findings = " . sanitize_input($conn, $_POST['tapasani_table_stool_parda_findings'] ?? null);
    $update_fields[] = "tapasani_table_stool_parda_action_taken = " . sanitize_input($conn, $_POST['tapasani_table_stool_parda_action_taken'] ?? null);
    $update_fields[] = "sansthecha_nakasha_available = " . sanitize_input($conn, $_POST['sansthecha_nakasha_available'] ?? null);
    $update_fields[] = "sansthecha_nakasha_findings = " . sanitize_input($conn, $_POST['sansthecha_nakasha_findings'] ?? null);
    $update_fields[] = "sansthecha_nakasha_action_taken = " . sanitize_input($conn, $_POST['sansthecha_nakasha_action_taken'] ?? null);
    $update_fields[] = "sansthecha_nakasha_action_taken = " . sanitize_input($conn, $_POST['arogya_pragati_chart_available'] ?? null);
    $update_fields[] = "arogya_pragati_chart_findings = " . sanitize_input($conn, $_POST['arogya_pragati_chart_findings'] ?? null);
    $update_fields[] = "arogya_pragati_chart_action_taken = " . sanitize_input($conn, $_POST['arogya_pragati_chart_action_taken'] ?? null);
    $update_fields[] = "seva_velapatrak_available = " . sanitize_input($conn, $_POST['seva_velapatrak_available'] ?? null);
    $update_fields[] = "seva_velapatrak_findings = " . sanitize_input($conn, $_POST['seva_velapatrak_findings'] ?? null);
    $update_fields[] = "seva_velapatrak_action_taken = " . sanitize_input($conn, $_POST['seva_velapatrak_action_taken'] ?? null);
    $update_fields[] = "updated_edd_epd_chart_available = " . sanitize_input($conn, $_POST['updated_edd_epd_chart_available'] ?? null);
    $update_fields[] = "updated_edd_epd_chart_findings = " . sanitize_input($conn, $_POST['updated_edd_epd_chart_findings'] ?? null);
    $update_fields[] = "updated_edd_epd_chart_action_taken = " . sanitize_input($conn, $_POST['updated_edd_epd_chart_action_taken'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_protocols_available = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_protocols_available'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_protocols_findings = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_protocols_findings'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_protocols_action_taken = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_protocols_action_taken'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_aushadhi_available = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_available'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_aushadhi_findings = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_findings'] ?? null);
    $update_fields[] = "pneumonia_sepsis_atisar_aushadhi_action_taken = " . sanitize_input($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_action_taken'] ?? null);

    // Section 6
    $update_fields[] = "arogya_sevika_available = " . sanitize_input($conn, $_POST['arogya_sevika_available'] ?? null);
    $update_fields[] = "arogya_sevika_count = " . sanitize_int($_POST['arogya_sevika_count'] ?? null, 0); 
    $update_fields[] = "arogya_sevika_findings = " . sanitize_input($conn, $_POST['arogya_sevika_findings'] ?? null);
    $update_fields[] = "arogya_sevika_action_taken = " . sanitize_input($conn, $_POST['arogya_sevika_action_taken'] ?? null);
    $update_fields[] = "arogya_sevak_available = " . sanitize_input($conn, $_POST['arogya_sevak_available'] ?? null);
    $update_fields[] = "arogya_sevak_count = " . sanitize_int($_POST['arogya_sevak_count'] ?? null, 0);
    $update_fields[] = "arogya_sevak_findings = " . sanitize_input($conn, $_POST['arogya_sevak_findings'] ?? null);
    $update_fields[] = "arogya_sevak_action_taken = " . sanitize_input($conn, $_POST['arogya_sevak_action_taken'] ?? null);
    $update_fields[] = "part_time_staff_available = " . sanitize_input($conn, $_POST['part_time_staff_available'] ?? null);
    $update_fields[] = "part_time_staff_count = " . sanitize_int($_POST['part_time_staff_count'] ?? null, 0);
    $update_fields[] = "part_time_staff_findings = " . sanitize_input($conn, $_POST['part_time_staff_findings'] ?? null);
    $update_fields[] = "part_time_staff_action_taken = " . sanitize_input($conn, $_POST['part_time_staff_action_taken'] ?? null);

    // Section 7
    $update_fields[] = "aushadh_mandani_status = " . sanitize_input($conn, $_POST['aushadh_mandani_status'] ?? null); 
    $update_fields[] = "aushadh_mandani_findings = " . sanitize_input($conn, $_POST['aushadh_mandani_findings'] ?? null);
    $update_fields[] = "aushadh_mandani_action_taken = " . sanitize_input($conn, $_POST['aushadh_mandani_action_taken'] ?? null);
    $update_fields[] = "aushadh_nond_vahi_available = " . sanitize_input($conn, $_POST['aushadh_nond_vahi_available'] ?? null);
    $update_fields[] = "aushadh_nond_vahi_findings = " . sanitize_input($conn, $_POST['aushadh_nond_vahi_findings'] ?? null);
    $update_fields[] = "aushadh_nond_vahi_action_taken = " . sanitize_input($conn, $_POST['aushadh_nond_vahi_action_taken'] ?? null);
    $update_fields[] = "aefi_kit_available = " . sanitize_input($conn, $_POST['aefi_kit_available'] ?? null);
    $update_fields[] = "aefi_kit_findings = " . sanitize_input($conn, $_POST['aefi_kit_findings'] ?? null);
    $update_fields[] = "aefi_kit_action_taken = " . sanitize_input($conn, $_POST['aefi_kit_action_taken'] ?? null);
    $update_fields[] = "mudat_bahya_nond_available = " . sanitize_input($conn, $_POST['mudat_bahya_nond_available'] ?? null);
    $update_fields[] = "mudat_bahya_nond_findings = " . sanitize_input($conn, $_POST['mudat_bahya_nond_findings'] ?? null);
    $update_fields[] = "mudat_bahya_nond_action_taken = " . sanitize_input($conn, $_POST['mudat_bahya_nond_action_taken'] ?? null);
    $update_fields[] = "mudatbahya_aushadhi_found = " . sanitize_input($conn, $_POST['mudatbahya_aushadhi_found'] ?? null);
    $update_fields[] = "mudatbahya_aushadhi_findings = " . sanitize_input($conn, $_POST['mudatbahya_aushadhi_findings'] ?? null);
    $update_fields[] = "mudatbahya_aushadhi_action_taken = " . sanitize_input($conn, $_POST['mudatbahya_aushadhi_action_taken'] ?? null);

    // Section 8
    $update_fields[] = "card_distribution_info_available = " . sanitize_input($conn, $_POST['card_distribution_info_available'] ?? null);
    $update_fields[] = "card_distribution_info_findings = " . sanitize_input($conn, $_POST['card_distribution_info_findings'] ?? null);
    $update_fields[] = "card_distribution_info_action_taken = " . sanitize_input($conn, $_POST['card_distribution_info_action_taken'] ?? null);
    $update_fields[] = "card_conversion_info_available = " . sanitize_input($conn, $_POST['card_conversion_info_available'] ?? null);
    $update_fields[] = "card_conversion_info_findings = " . sanitize_input($conn, $_POST['card_conversion_info_findings'] ?? null);
    $update_fields[] = "card_conversion_info_action_taken = " . sanitize_input($conn, $_POST['card_conversion_info_action_taken'] ?? null);
    $update_fields[] = "card_conversion_action_details = " . sanitize_input($conn, $_POST['card_conversion_action_details'] ?? null);
    $update_fields[] = "card_conversion_correspondence = " . sanitize_input($conn, $_POST['card_conversion_correspondence'] ?? null);

    $update_fields[] = "sathrog_udrek_mahit_5yr_available = " . sanitize_input($conn, $_POST['sathrog_udrek_mahit_5yr_available'] ?? null);
    $update_fields[] = "sathrog_udrek_mahit_5yr_findings = " . sanitize_input($conn, $_POST['sathrog_udrek_mahit_5yr_findings'] ?? null);
    $update_fields[] = "sathrog_udrek_mahit_5yr_action_taken = " . sanitize_input($conn, $_POST['sathrog_udrek_mahit_5yr_action_taken'] ?? null);
    $update_fields[] = "specific_sathrog_mahit_available = " . sanitize_input($conn, $_POST['specific_sathrog_mahit_available'] ?? null);
    $update_fields[] = "specific_sathrog_mahit_findings = " . sanitize_input($conn, $_POST['specific_sathrog_mahit_findings'] ?? null);
    $update_fields[] = "specific_sathrog_mahit_action_taken = " . sanitize_input($conn, $_POST['specific_sathrog_mahit_action_taken'] ?? null);
    $update_fields[] = "pani_srot_mahit_available = " . sanitize_input($conn, $_POST['pani_srot_mahit_available'] ?? null);
    $update_fields[] = "pani_srot_mahit_findings = " . sanitize_input($conn, $_POST['pani_srot_mahit_findings'] ?? null);
    $update_fields[] = "pani_srot_mahit_action_taken = " . sanitize_input($conn, $_POST['pani_srot_mahit_action_taken'] ?? null);
    $update_fields[] = "pani_shuddhikaran_register_patra_available = " . sanitize_input($conn, $_POST['pani_shuddhikaran_register_patra_available'] ?? null);
    $update_fields[] = "pani_shuddhikaran_register_patra_findings = " . sanitize_input($conn, $_POST['pani_shuddhikaran_register_patra_findings'] ?? null);
    $update_fields[] = "pani_shuddhikaran_register_patra_action_taken = " . sanitize_input($conn, $_POST['pani_shuddhikaran_register_patra_action_taken'] ?? null);
    $update_fields[] = "pani_namune_register_available = " . sanitize_input($conn, $_POST['pani_namune_register_available'] ?? null);
    $update_fields[] = "pani_namune_register_findings = " . sanitize_input($conn, $_POST['pani_namune_register_findings'] ?? null);
    $update_fields[] = "pani_namune_register_action_taken = " . sanitize_input($conn, $_POST['pani_namune_register_action_taken'] ?? null);
    $update_fields[] = "hq_pani_namune_record_available = " . sanitize_input($conn, $_POST['hq_pani_namune_record_available'] ?? null);
    $update_fields[] = "hq_pani_namune_record_findings = " . sanitize_input($conn, $_POST['hq_pani_namune_record_findings'] ?? null);
    $update_fields[] = "hq_pani_namune_record_action_taken = " . sanitize_input($conn, $_POST['hq_pani_namune_record_action_taken'] ?? null);
    $update_fields[] = "tanker_purification_record_available = " . sanitize_input($conn, $_POST['tanker_purification_record_available'] ?? null);
    $update_fields[] = "tanker_purification_record_findings = " . sanitize_input($conn, $_POST['tanker_purification_record_findings'] ?? null);
    $update_fields[] = "tanker_purification_record_action_taken = " . sanitize_input($conn, $_POST['tanker_purification_record_action_taken'] ?? null);
    $update_fields[] = "tcl_availability_record_available = " . sanitize_input($conn, $_POST['tcl_availability_record_available'] ?? null);
    $update_fields[] = "tcl_availability_record_findings = " . sanitize_input($conn, $_POST['tcl_availability_record_findings'] ?? null);
    $update_fields[] = "tcl_availability_record_action_taken = " . sanitize_input($conn, $_POST['tcl_availability_record_action_taken'] ?? null);
    $update_fields[] = "tcl_purchase_record_available = " . sanitize_input($conn, $_POST['tcl_purchase_record_available'] ?? null);
    $update_fields[] = "tcl_purchase_record_findings = " . sanitize_input($conn, $_POST['tcl_purchase_record_findings'] ?? null);
    $update_fields[] = "tcl_purchase_record_action_taken = " . sanitize_input($conn, $_POST['tcl_purchase_record_action_taken'] ?? null);
    $update_fields[] = "tanker_sample_record_available = " . sanitize_input($conn, $_POST['tanker_sample_record_available'] ?? null);
    $update_fields[] = "tanker_sample_record_findings = " . sanitize_input($conn, $_POST['tanker_sample_record_findings'] ?? null);
    $update_fields[] = "tanker_sample_record_action_taken = " . sanitize_input($conn, $_POST['tanker_sample_record_action_taken'] ?? null);
    $update_fields[] = "low_chlorine_villages_record_available = " . sanitize_input($conn, $_POST['low_chlorine_villages_record_available'] ?? null);
    $update_fields[] = "low_chlorine_villages_record_findings = " . sanitize_input($conn, $_POST['low_chlorine_villages_record_findings'] ?? null);
    $update_fields[] = "low_chlorine_villages_record_action_taken = " . sanitize_input($conn, $_POST['low_chlorine_villages_record_action_taken'] ?? null);
    $update_fields[] = "dansh_report_available = " . sanitize_input($conn, $_POST['dansh_report_available'] ?? null);
    $update_fields[] = "dansh_report_findings = " . sanitize_input($conn, $_POST['dansh_report_findings'] ?? null);
    $update_fields[] = "dansh_report_action_taken = " . sanitize_input($conn, $_POST['dansh_report_action_taken'] ?? null);
    $update_fields[] = "salt_stool_sample_record_available = " . sanitize_input($conn, $_POST['salt_stool_sample_record_available'] ?? null);
    $update_fields[] = "salt_stool_sample_record_findings = " . sanitize_input($conn, $_POST['salt_stool_sample_record_findings'] ?? null);
    $update_fields[] = "salt_stool_sample_record_action_taken = " . sanitize_input($conn, $_POST['salt_stool_sample_record_action_taken'] ?? null);
    $update_fields[] = "vhsnc_meeting_record_available = " . sanitize_input($conn, $_POST['vhsnc_meeting_record_available'] ?? null);
    $update_fields[] = "vhsnc_meeting_record_findings = " . sanitize_input($conn, $_POST['vhsnc_meeting_record_findings'] ?? null);
    $update_fields[] = "vhsnc_meeting_record_action_taken = " . sanitize_input($conn, $_POST['vhsnc_meeting_record_action_taken'] ?? null);
    $update_fields[] = "purification_chemicals_available = " . sanitize_input($conn, $_POST['purification_chemicals_available'] ?? null);
    $update_fields[] = "purification_chemicals_findings = " . sanitize_input($conn, $_POST['purification_chemicals_findings'] ?? null);
    $update_fields[] = "purification_chemicals_action_taken = " . sanitize_input($conn, $_POST['purification_chemicals_action_taken'] ?? null);
    $update_fields[] = "sathrog_kit_ort_corner_available = " . sanitize_input($conn, $_POST['sathrog_kit_ort_corner_available'] ?? null);
    $update_fields[] = "sathrog_kit_ort_corner_findings = " . sanitize_input($conn, $_POST['sathrog_kit_ort_corner_findings'] ?? null);
    $update_fields[] = "sathrog_kit_ort_corner_action_taken = " . sanitize_input($conn, $_POST['sathrog_kit_ort_corner_action_taken'] ?? null);
    $update_fields[] = "water_purification_training_record_available = " . sanitize_input($conn, $_POST['water_purification_training_record_available'] ?? null);
    $update_fields[] = "water_purification_training_record_findings = " . sanitize_input($conn, $_POST['water_purification_training_record_findings'] ?? null);
    $update_fields[] = "water_purification_training_record_action_taken = " . sanitize_input($conn, $_POST['water_purification_training_record_action_taken'] ?? null);
    $update_fields[] = "other_observations_dls = " . sanitize_input($conn, $_POST['other_observations_dls'] ?? null);

    // Section 9
    $update_fields[] = "opd_register_available = " . sanitize_input($conn, $_POST['opd_register_available'] ?? null);
    $update_fields[] = "opd_register_findings = " . sanitize_input($conn, $_POST['opd_register_findings'] ?? null);
    $update_fields[] = "opd_register_action_taken = " . sanitize_input($conn, $_POST['opd_register_action_taken'] ?? null);
    $update_fields[] = "ipd_register_available = " . sanitize_input($conn, $_POST['ipd_register_available'] ?? null);
    $update_fields[] = "ipd_register_findings = " . sanitize_input($conn, $_POST['ipd_register_findings'] ?? null);
    $update_fields[] = "ipd_register_action_taken = " . sanitize_input($conn, $_POST['ipd_register_action_taken'] ?? null);
    $update_fields[] = "refer_register_available = " . sanitize_input($conn, $_POST['refer_register_available'] ?? null);
    $update_fields[] = "refer_register_findings = " . sanitize_input($conn, $_POST['refer_register_findings'] ?? null);
    $update_fields[] = "refer_register_action_taken = " . sanitize_input($conn, $_POST['refer_register_action_taken'] ?? null);
    $update_fields[] = "visit_book_available = " . sanitize_input($conn, $_POST['visit_book_available'] ?? null);
    $update_fields[] = "visit_book_findings = " . sanitize_input($conn, $_POST['visit_book_findings'] ?? null);
    $update_fields[] = "visit_book_action_taken = " . sanitize_input($conn, $_POST['visit_book_action_taken'] ?? null);
    $update_fields[] = "muster_roll_available = " . sanitize_input($conn, $_POST['muster_roll_available'] ?? null);
    $update_fields[] = "muster_roll_findings = " . sanitize_input($conn, $_POST['muster_roll_findings'] ?? null);
    $update_fields[] = "muster_roll_action_taken = " . sanitize_input($conn, $_POST['muster_roll_action_taken'] ?? null);
    $update_fields[] = "movement_register_available = " . sanitize_input($conn, $_POST['movement_register_available'] ?? null);
    $update_fields[] = "movement_register_findings = " . sanitize_input($conn, $_POST['movement_register_findings'] ?? null);
    $update_fields[] = "movement_register_action_taken = " . sanitize_input($conn, $_POST['movement_register_action_taken'] ?? null);
    $update_fields[] = "master_file_available = " . sanitize_input($conn, $_POST['master_file_available'] ?? null);
    $update_fields[] = "master_file_findings = " . sanitize_input($conn, $_POST['master_file_findings'] ?? null);
    $update_fields[] = "master_file_action_taken = " . sanitize_input($conn, $_POST['master_file_action_taken'] ?? null);

    // --- 3. Handle Image Uploads ---
    $upload_dir = "uploads/visit_images/"; // Make sure this directory exists and is writable
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // Creates the directory recursively
    }

    for ($i = 1; $i <= 4; $i++) {
        $image_data_key = "captured_image_data_" . $i;
        $keep_existing_key = "keep_existing_image_" . $i;
        $latitude_key = "latitude_" . $i;
        $longitude_key = "longitude_" . $i;

        $image_filename_col = "image_filename_" . $i;
        $latitude_col = "latitude_" . $i;
        $longitude_col = "longitude_" . $i;

        $new_image_data = $_POST[$image_data_key] ?? null;
        $keep_existing = $_POST[$keep_existing_key] ?? '0'; // Default to '0' (replace) if not present

        if (!empty($new_image_data) && strpos($new_image_data, 'data:image/') !== false) {
            // New image was captured and sent
            try {
                // Decode base64 data
                list($type, $data) = explode(';', $new_image_data);
                list(, $data)      = explode(',', $data);
                $decoded_data = base64_decode($data);

                if ($decoded_data === false) {
                     throw new Exception("Failed to decode base64 image data for photo $i.");
                }

                // Generate unique filename
                $image_extension = str_replace('data:image/', '', $type); // Get extension (jpeg, png etc.)
                if ($image_extension == 'jpeg') $image_extension = 'jpg'; // Common practice
                $new_filename = "visit_" . $id . "_" . $i . "_" . uniqid() . "." . $image_extension;
                $file_path = $upload_dir . $new_filename;

                // Save the file
                if (file_put_contents($file_path, $decoded_data)) {
                    // Successfully saved, add fields to update
                    $update_fields[] = "$image_filename_col = " . sanitize_input($conn, $new_filename);
                    $update_fields[] = "$latitude_col = " . sanitize_input($conn, $_POST[$latitude_key] ?? null);
                    $update_fields[] = "$longitude_col = " . sanitize_input($conn, $_POST[$longitude_key] ?? null);
                } else {
                    throw new Exception("Failed to save image file for photo $i to $file_path.");
                }
            } catch (Exception $e) {
                 // Log error or set session message
                 error_log("Image Upload Error (ID: $id, Photo: $i): " . $e->getMessage());
                 $_SESSION['warning_message'] = ($_SESSION['warning_message'] ?? '') . " Could not process image $i.";
                 // Decide if you want to halt execution or continue without the image
            }

        } elseif ($keep_existing === '1') {
            // Keep existing image: DO NOTHING, these fields will not be in $update_fields
            // No need to add to $update_fields array
        } else {
             // No new image AND not keeping existing: Set fields to NULL
             // (This handles cases where an existing image might be cleared)
             // Check if column allows NULL before setting to NULL
             $update_fields[] = "$image_filename_col = NULL";
             $update_fields[] = "$latitude_col = NULL";
             $update_fields[] = "$longitude_col = NULL";
        }
    }

    // --- 4. Add Status and Finalize Query ---
    $update_fields[] = "status = 'Completed'"; // Set status to Completed

    // Ensure the updated_at column updates automatically via DB trigger (ON UPDATE CURRENT_TIMESTAMP)
    // If not, uncomment the line below:
    // $update_fields[] = "updated_at = NOW()";

    if (empty($update_fields)) {
         $_SESSION['info_message'] = "No changes detected to update.";
         header("Location: arogya_upakendra_inspection.php?id=" . $id);
         exit();
    }

    $update_sql = "UPDATE health_subcenter_inspection SET " . implode(", ", $update_fields) . " WHERE id = " . $id;

    // --- 5. Execute the Query ---
    $result = mysqli_query($conn, $update_sql);

    // --- 6. Provide Feedback and Redirect ---
    if ($result) {
        set_alert('success', 'यशस्वी!', 'तपासणी यशस्वीरित्या अपडेट केली आहे.');
        // ... redirect ...
    } else {
        set_alert('error', 'त्रुटी!', 'माहिती अपडेट करताना समस्या आली.');
        // ... redirect ...
    }
    // if ($result) {
    //      // Success
    //      $_SESSION['success_message'] = "आरोग्य उपकेंद्र तपासणी (ID: $id) यशस्वीरित्या अपडेट केली आहे.";
    //      // Use SweetAlert if configured
    //       if (function_exists('alert_msg')) {
    //          alert_msg('success', 'यशस्वी!', 'तपासणी यशस्वीरित्या अपडेट केली आहे.');
    //      }
    //      header("Location: arogya_upakendra_report.php"); // Redirect to list page
    //      exit();
    // } else {
    //     // Failure
    //     $error_message = "तपासणी अपडेट करताना त्रुटी आली: " . mysqli_error($conn); // Get specific SQL error
    //      error_log("SQL Error updating ID $id: " . $error_message . " | Query: " . $update_sql); // Log the error and query
    //     $_SESSION['error_message'] = $error_message;
    //      // Use SweetAlert if configured
    //      if (function_exists('alert_msg')) {
    //          alert_msg('error', 'त्रुटी!', 'माहिती अपडेट करताना समस्या आली.');
    //      }
    //     header("Location: arogya_upakendra_inspection.php?id=" . $id); // Redirect back to the form
    //     exit();
    // }

    mysqli_close($conn);

} else {
    // If not submitted via the button, redirect away
    $_SESSION['error_message'] = "Invalid access method.";
    // header("Location: arogya_upakendra_report.php"); // Or your dashboard/index page
    exit();
}
?>