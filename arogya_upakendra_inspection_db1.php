<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include("include/conn.php");

function sanitizeInput($conn, $data) {
    if ($data === null) return null; 
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $conn->real_escape_string($data);
}

function saveBase64Image($base64Data, $uploadDir = 'uploads/visit_images/') {
    if (empty($base64Data) || strpos($base64Data, 'base64,') === false) {
        return false;
    }

    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            error_log("Failed to create directory: " . $uploadDir); 
            return false;
        }
    }
    if (!is_writable($uploadDir)) {
         error_log("Directory not writable: " . $uploadDir); 
    }


    $image_parts = explode(";base64,", $base64Data);
    if (count($image_parts) !== 2) return false; 

    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1] ?? 'jpeg'; 
    $image_type = preg_replace('/[^a-zA-Z0-9]/', '', $image_type); 
    $image_base64 = base64_decode($image_parts[1], true);
    if ($image_base64 === false) {
        error_log("Failed to base64 decode image data.");
        return false;
    }

    $fileName = uniqid('img_', true) . '.' . $image_type;
    $filePath = $uploadDir . $fileName;
    $relativeFilePath = '/' . $filePath;

    if (file_put_contents($filePath, $image_base64)) {
        return $relativeFilePath;
    } else {
        error_log("Failed to save image file: " . $filePath); 
        return false;
    }
}

// if (isset($_POST['submit_health_inspection'])) {
//     echo "Inside submit_health_inspection block";
    $id = $_POST['id'];
    $id = $_POST['id'] ?? 'Not set';
    // echo "<script>console.log('ID from PHP: " . addslashes($id) . "');</script>";
    $sanrakshit_bhint_available = isset($_POST['sanrakshit_bhint_available']) ? mysqli_real_escape_string($conn, $_POST['sanrakshit_bhint_available']) : null;
    $sanrakshit_bhint_findings = isset($_POST['sanrakshit_bhint_findings']) ? mysqli_real_escape_string($conn, $_POST['sanrakshit_bhint_findings']) : null;
    $sanrakshit_bhint_action_taken = isset($_POST['sanrakshit_bhint_action_taken']) ? mysqli_real_escape_string($conn, $_POST['sanrakshit_bhint_action_taken']) : null;
    $lokhandi_darwaja_available = isset($_POST['lokhandi_darwaja_available']) ? mysqli_real_escape_string($conn, $_POST['lokhandi_darwaja_available']) : null;
    $kamaan_namphalak_available = isset($_POST['kamaan_namphalak_available']) ? mysqli_real_escape_string($conn, $_POST['kamaan_namphalak_available']) : null;
    $praveshdwar_findings = isset($_POST['praveshdwar_findings']) ? mysqli_real_escape_string($conn, $_POST['praveshdwar_findings']) : null;
    $praveshdwar_action_taken = isset($_POST['praveshdwar_action_taken']) ? mysqli_real_escape_string($conn, $_POST['praveshdwar_action_taken']) : null;
    $dishadarshak_phalak_available = isset($_POST['dishadarshak_phalak_available']) ? mysqli_real_escape_string($conn, $_POST['dishadarshak_phalak_available']) : null;
    $dishadarshak_phalak_findings = isset($_POST['dishadarshak_phalak_findings']) ? mysqli_real_escape_string($conn, $_POST['dishadarshak_phalak_findings']) : null;
    $dishadarshak_phalak_action_taken = isset($_POST['dishadarshak_phalak_action_taken']) ? mysqli_real_escape_string($conn, $_POST['dishadarshak_phalak_action_taken']) : null;
    $imarati_plaster_rangoti_available = isset($_POST['imarati_plaster_rangoti_available']) ? mysqli_real_escape_string($conn, $_POST['imarati_plaster_rangoti_available']) : null;
    $imarati_plaster_rangoti_findings = isset($_POST['imarati_plaster_rangoti_findings']) ? mysqli_real_escape_string($conn, $_POST['imarati_plaster_rangoti_findings']) : null;
    $imarati_plaster_rangoti_action_taken = isset($_POST['imarati_plaster_rangoti_action_taken']) ? mysqli_real_escape_string($conn, $_POST['imarati_plaster_rangoti_action_taken']) : null;
    $bahya_rugna_vibhag_available = isset($_POST['bahya_rugna_vibhag_available']) ? mysqli_real_escape_string($conn, $_POST['bahya_rugna_vibhag_available']) : null;
    $bahya_rugna_vibhag_findings = isset($_POST['bahya_rugna_vibhag_findings']) ? mysqli_real_escape_string($conn, $_POST['bahya_rugna_vibhag_findings']) : null;
    $bahya_rugna_vibhag_action_taken = isset($_POST['bahya_rugna_vibhag_action_taken']) ? mysqli_real_escape_string($conn, $_POST['bahya_rugna_vibhag_action_taken']) : null;
    $prasuti_24x7_available = isset($_POST['prasuti_24x7_available']) ? mysqli_real_escape_string($conn, $_POST['prasuti_24x7_available']) : null;
    $prasuti_24x7_findings = isset($_POST['prasuti_24x7_findings']) ? mysqli_real_escape_string($conn, $_POST['prasuti_24x7_findings']) : null;
    $prasuti_24x7_action_taken = isset($_POST['prasuti_24x7_action_taken']) ? mysqli_real_escape_string($conn, $_POST['prasuti_24x7_action_taken']) : null;
    $mofat_arogya_seva_available = isset($_POST['mofat_arogya_seva_available']) ? mysqli_real_escape_string($conn, $_POST['mofat_arogya_seva_available']) : null;
    $mofat_arogya_seva_findings = isset($_POST['mofat_arogya_seva_findings']) ? mysqli_real_escape_string($conn, $_POST['mofat_arogya_seva_findings']) : null;
    $mofat_arogya_seva_action_taken = isset($_POST['mofat_arogya_seva_action_taken']) ? mysqli_real_escape_string($conn, $_POST['mofat_arogya_seva_action_taken']) : null;
    $antargat_swachhata_available = isset($_POST['antargat_swachhata_available']) ? mysqli_real_escape_string($conn, $_POST['antargat_swachhata_available']) : null;
    $antargat_swachhata_findings = isset($_POST['antargat_swachhata_findings']) ? mysqli_real_escape_string($conn, $_POST['antargat_swachhata_findings']) : null;
    $antargat_swachhata_action_taken = isset($_POST['antargat_swachhata_action_taken']) ? mysqli_real_escape_string($conn, $_POST['antargat_swachhata_action_taken']) : null;
    $parisar_swachhata_available = isset($_POST['parisar_swachhata_available']) ? mysqli_real_escape_string($conn, $_POST['parisar_swachhata_available']) : null;
    $parisar_swachhata_findings = isset($_POST['parisar_swachhata_findings']) ? mysqli_real_escape_string($conn, $_POST['parisar_swachhata_findings']) : null;
    $parisar_swachhata_action_taken = isset($_POST['parisar_swachhata_action_taken']) ? mysqli_real_escape_string($conn, $_POST['parisar_swachhata_action_taken']) : null;
    $prasuti_grih_swachhata_available = isset($_POST['prasuti_grih_swachhata_available']) ? mysqli_real_escape_string($conn, $_POST['prasuti_grih_swachhata_available']) : null;
    $prasuti_grih_swachhata_findings = isset($_POST['prasuti_grih_swachhata_findings']) ? mysqli_real_escape_string($conn, $_POST['prasuti_grih_swachhata_findings']) : null;
    $prasuti_grih_swachhata_action_taken = isset($_POST['prasuti_grih_swachhata_action_taken']) ? mysqli_real_escape_string($conn, $_POST['prasuti_grih_swachhata_action_taken']) : null;
    $swachhata_sadhane_available = isset($_POST['swachhata_sadhane_available']) ? mysqli_real_escape_string($conn, $_POST['swachhata_sadhane_available']) : null;
    $swachhata_sadhane_findings = isset($_POST['swachhata_sadhane_findings']) ? mysqli_real_escape_string($conn, $_POST['swachhata_sadhane_findings']) : null;
    $swachhata_sadhane_action_taken = isset($_POST['swachhata_sadhane_action_taken']) ? mysqli_real_escape_string($conn, $_POST['swachhata_sadhane_action_taken']) : null;
    $electric_fitting_available = isset($_POST['electric_fitting_available']) ? mysqli_real_escape_string($conn, $_POST['electric_fitting_available']) : null;
    $electric_fitting_findings = isset($_POST['electric_fitting_findings']) ? mysqli_real_escape_string($conn, $_POST['electric_fitting_findings']) : null;
    $electric_fitting_action_taken = isset($_POST['electric_fitting_action_taken']) ? mysqli_real_escape_string($conn, $_POST['electric_fitting_action_taken']) : null;
    $tada_galanarya_bhinti_available = isset($_POST['tada_galanarya_bhinti_available']) ? mysqli_real_escape_string($conn, $_POST['tada_galanarya_bhinti_available']) : null;
    $tada_galanarya_bhinti_findings = isset($_POST['tada_galanarya_bhinti_findings']) ? mysqli_real_escape_string($conn, $_POST['tada_galanarya_bhinti_findings']) : null;
    $tada_galanarya_bhinti_action_taken = isset($_POST['tada_galanarya_bhinti_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tada_galanarya_bhinti_action_taken']) : null;
    $darwaje_khidkya_avastha_available = isset($_POST['darwaje_khidkya_avastha_available']) ? mysqli_real_escape_string($conn, $_POST['darwaje_khidkya_avastha_available']) : null;
    $darwaje_khidkya_avastha_findings = isset($_POST['darwaje_khidkya_avastha_findings']) ? mysqli_real_escape_string($conn, $_POST['darwaje_khidkya_avastha_findings']) : null;
    $darwaje_khidkya_avastha_action_taken = isset($_POST['darwaje_khidkya_avastha_action_taken']) ? mysqli_real_escape_string($conn, $_POST['darwaje_khidkya_avastha_action_taken']) : null;
    $chhat_safsafai_available = isset($_POST['chhat_safsafai_available']) ? mysqli_real_escape_string($conn, $_POST['chhat_safsafai_available']) : null;
    $chhat_safsafai_findings = isset($_POST['chhat_safsafai_findings']) ? mysqli_real_escape_string($conn, $_POST['chhat_safsafai_findings']) : null;
    $chhat_safsafai_action_taken = isset($_POST['chhat_safsafai_action_taken']) ? mysqli_real_escape_string($conn, $_POST['chhat_safsafai_action_taken']) : null;
    $pani_pipe_fitting_avastha_available = isset($_POST['pani_pipe_fitting_avastha_available']) ? mysqli_real_escape_string($conn, $_POST['pani_pipe_fitting_avastha_available']) : null;
    $pani_pipe_fitting_avastha_findings = isset($_POST['pani_pipe_fitting_avastha_findings']) ? mysqli_real_escape_string($conn, $_POST['pani_pipe_fitting_avastha_findings']) : null;
    $pani_pipe_fitting_avastha_action_taken = isset($_POST['pani_pipe_fitting_avastha_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pani_pipe_fitting_avastha_action_taken']) : null;
    $khurchi_table_available = isset($_POST['khurchi_table_available']) ? mysqli_real_escape_string($conn, $_POST['khurchi_table_available']) : null;
    $khurchi_table_findings = isset($_POST['khurchi_table_findings']) ? mysqli_real_escape_string($conn, $_POST['khurchi_table_findings']) : null;
    $khurchi_table_action_taken = isset($_POST['khurchi_table_action_taken']) ? mysqli_real_escape_string($conn, $_POST['khurchi_table_action_taken']) : null;
    $tapasani_table_stool_parda_available = isset($_POST['tapasani_table_stool_parda_available']) ? mysqli_real_escape_string($conn, $_POST['tapasani_table_stool_parda_available']) : null;
    $tapasani_table_stool_parda_findings = isset($_POST['tapasani_table_stool_parda_findings']) ? mysqli_real_escape_string($conn, $_POST['tapasani_table_stool_parda_findings']) : null;
    $tapasani_table_stool_parda_action_taken = isset($_POST['tapasani_table_stool_parda_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tapasani_table_stool_parda_action_taken']) : null;
    $sansthecha_nakasha_available = isset($_POST['sansthecha_nakasha_available']) ? mysqli_real_escape_string($conn, $_POST['sansthecha_nakasha_available']) : null;
    $sansthecha_nakasha_findings = isset($_POST['sansthecha_nakasha_findings']) ? mysqli_real_escape_string($conn, $_POST['sansthecha_nakasha_findings']) : null;
    $sansthecha_nakasha_action_taken = isset($_POST['sansthecha_nakasha_action_taken']) ? mysqli_real_escape_string($conn, $_POST['sansthecha_nakasha_action_taken']) : null;
    $arogya_pragati_chart_available = isset($_POST['arogya_pragati_chart_available']) ? mysqli_real_escape_string($conn, $_POST['arogya_pragati_chart_available']) : null;
    $arogya_pragati_chart_findings = isset($_POST['arogya_pragati_chart_findings']) ? mysqli_real_escape_string($conn, $_POST['arogya_pragati_chart_findings']) : null;
    $arogya_pragati_chart_action_taken = isset($_POST['arogya_pragati_chart_action_taken']) ? mysqli_real_escape_string($conn, $_POST['arogya_pragati_chart_action_taken']) : null;
    $seva_velapatrak_available = isset($_POST['seva_velapatrak_available']) ? mysqli_real_escape_string($conn, $_POST['seva_velapatrak_available']) : null;
    $seva_velapatrak_findings = isset($_POST['seva_velapatrak_findings']) ? mysqli_real_escape_string($conn, $_POST['seva_velapatrak_findings']) : null;
    $seva_velapatrak_action_taken = isset($_POST['seva_velapatrak_action_taken']) ? mysqli_real_escape_string($conn, $_POST['seva_velapatrak_action_taken']) : null;
    $updated_edd_epd_chart_available = isset($_POST['updated_edd_epd_chart_available']) ? mysqli_real_escape_string($conn, $_POST['updated_edd_epd_chart_available']) : null;
    $updated_edd_epd_chart_findings = isset($_POST['updated_edd_epd_chart_findings']) ? mysqli_real_escape_string($conn, $_POST['updated_edd_epd_chart_findings']) : null;
    $updated_edd_epd_chart_action_taken = isset($_POST['updated_edd_epd_chart_action_taken']) ? mysqli_real_escape_string($conn, $_POST['updated_edd_epd_chart_action_taken']) : null;
    $pneumonia_sepsis_atisar_protocols_available = isset($_POST['pneumonia_sepsis_atisar_protocols_available']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_protocols_available']) : null;
    $pneumonia_sepsis_atisar_protocols_findings = isset($_POST['pneumonia_sepsis_atisar_protocols_findings']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_protocols_findings']) : null;
    $pneumonia_sepsis_atisar_protocols_action_taken = isset($_POST['pneumonia_sepsis_atisar_protocols_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_protocols_action_taken']) : null;
    $pneumonia_sepsis_atisar_aushadhi_available = isset($_POST['pneumonia_sepsis_atisar_aushadhi_available']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_available']) : null;
    $pneumonia_sepsis_atisar_aushadhi_findings = isset($_POST['pneumonia_sepsis_atisar_aushadhi_findings']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_findings']) : null;
    $pneumonia_sepsis_atisar_aushadhi_action_taken = isset($_POST['pneumonia_sepsis_atisar_aushadhi_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_action_taken']) : null;
    $arogya_sevika_available = isset($_POST['arogya_sevika_available']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevika_available']) : null;
    $arogya_sevika_count = isset($_POST['arogya_sevika_count']) ? (int) $_POST['arogya_sevika_count'] : null;
    $arogya_sevika_findings = isset($_POST['arogya_sevika_findings']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevika_findings']) : null;
    $arogya_sevika_action_taken = isset($_POST['arogya_sevika_action_taken']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevika_action_taken']) : null;
    $arogya_sevak_available = isset($_POST['arogya_sevak_available']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevak_available']) : null;
    $arogya_sevak_count = isset($_POST['arogya_sevak_count']) ? (int) $_POST['arogya_sevak_count'] : null;
    $arogya_sevak_findings = isset($_POST['arogya_sevak_findings']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevak_findings']) : null;
    $arogya_sevak_action_taken = isset($_POST['arogya_sevak_action_taken']) ? mysqli_real_escape_string($conn, $_POST['arogya_sevak_action_taken']) : null;
    $part_time_staff_available = isset($_POST['part_time_staff_available']) ? mysqli_real_escape_string($conn, $_POST['part_time_staff_available']) : null;
    $part_time_staff_count = isset($_POST['part_time_staff_count']) ? (int) $_POST['part_time_staff_count'] : null;
    $part_time_staff_findings = isset($_POST['part_time_staff_findings']) ? mysqli_real_escape_string($conn, $_POST['part_time_staff_findings']) : null;
    $part_time_staff_action_taken = isset($_POST['part_time_staff_action_taken']) ? mysqli_real_escape_string($conn, $_POST['part_time_staff_action_taken']) : null;
    $aushadh_mandani_status = isset($_POST['aushadh_mandani_status']) ? mysqli_real_escape_string($conn, $_POST['aushadh_mandani_status']) : null;
    $aushadh_mandani_findings = isset($_POST['aushadh_mandani_findings']) ? mysqli_real_escape_string($conn, $_POST['aushadh_mandani_findings']) : null;
    $aushadh_mandani_action_taken = isset($_POST['aushadh_mandani_action_taken']) ? mysqli_real_escape_string($conn, $_POST['aushadh_mandani_action_taken']) : null;
    $aushadh_nond_vahi_available = isset($_POST['aushadh_nond_vahi_available']) ? mysqli_real_escape_string($conn, $_POST['aushadh_nond_vahi_available']) : null;
    $aushadh_nond_vahi_findings = isset($_POST['aushadh_nond_vahi_findings']) ? mysqli_real_escape_string($conn, $_POST['aushadh_nond_vahi_findings']) : null;
    $aushadh_nond_vahi_action_taken = isset($_POST['aushadh_nond_vahi_action_taken']) ? mysqli_real_escape_string($conn, $_POST['aushadh_nond_vahi_action_taken']) : null;
    $aefi_kit_available = isset($_POST['aefi_kit_available']) ? mysqli_real_escape_string($conn, $_POST['aefi_kit_available']) : null;
    $aefi_kit_findings = isset($_POST['aefi_kit_findings']) ? mysqli_real_escape_string($conn, $_POST['aefi_kit_findings']) : null;
    $aefi_kit_action_taken = isset($_POST['aefi_kit_action_taken']) ? mysqli_real_escape_string($conn, $_POST['aefi_kit_action_taken']) : null;
    $mudat_bahya_nond_available = isset($_POST['mudat_bahya_nond_available']) ? mysqli_real_escape_string($conn, $_POST['mudat_bahya_nond_available']) : null;
    $mudat_bahya_nond_findings = isset($_POST['mudat_bahya_nond_findings']) ? mysqli_real_escape_string($conn, $_POST['mudat_bahya_nond_findings']) : null;
    $mudat_bahya_nond_action_taken = isset($_POST['mudat_bahya_nond_action_taken']) ? mysqli_real_escape_string($conn, $_POST['mudat_bahya_nond_action_taken']) : null;
    $mudatbahya_aushadhi_found = isset($_POST['mudatbahya_aushadhi_found']) ? mysqli_real_escape_string($conn, $_POST['mudatbahya_aushadhi_found']) : null;
    $mudatbahya_aushadhi_findings = isset($_POST['mudatbahya_aushadhi_findings']) ? mysqli_real_escape_string($conn, $_POST['mudatbahya_aushadhi_findings']) : null;
    $mudatbahya_aushadhi_action_taken = isset($_POST['mudatbahya_aushadhi_action_taken']) ? mysqli_real_escape_string($conn, $_POST['mudatbahya_aushadhi_action_taken']) : null;
    $card_distribution_info_available = isset($_POST['card_distribution_info_available']) ? mysqli_real_escape_string($conn, $_POST['card_distribution_info_available']) : null;
    $card_distribution_info_findings = isset($_POST['card_distribution_info_findings']) ? mysqli_real_escape_string($conn, $_POST['card_distribution_info_findings']) : null;
    $card_distribution_info_action_taken = isset($_POST['card_distribution_info_action_taken']) ? mysqli_real_escape_string($conn, $_POST['card_distribution_info_action_taken']) : null;
    $card_conversion_info_available = isset($_POST['card_conversion_info_available']) ? mysqli_real_escape_string($conn, $_POST['card_conversion_info_available']) : null;
    $card_conversion_info_findings = isset($_POST['card_conversion_info_findings']) ? mysqli_real_escape_string($conn, $_POST['card_conversion_info_findings']) : null;
    $card_conversion_info_action_taken = isset($_POST['card_conversion_info_action_taken']) ? mysqli_real_escape_string($conn, $_POST['card_conversion_info_action_taken']) : null;
    $card_conversion_action_details = isset($_POST['card_conversion_action_details']) ? mysqli_real_escape_string($conn, $_POST['card_conversion_action_details']) : null;
    $card_conversion_correspondence = isset($_POST['card_conversion_correspondence']) ? mysqli_real_escape_string($conn, $_POST['card_conversion_correspondence']) : null;
    $sathrog_udrek_mahit_5yr_available = isset($_POST['sathrog_udrek_mahit_5yr_available']) ? mysqli_real_escape_string($conn, $_POST['sathrog_udrek_mahit_5yr_available']) : null;
    $sathrog_udrek_mahit_5yr_findings = isset($_POST['sathrog_udrek_mahit_5yr_findings']) ? mysqli_real_escape_string($conn, $_POST['sathrog_udrek_mahit_5yr_findings']) : null;
    $sathrog_udrek_mahit_5yr_action_taken = isset($_POST['sathrog_udrek_mahit_5yr_action_taken']) ? mysqli_real_escape_string($conn, $_POST['sathrog_udrek_mahit_5yr_action_taken']) : null;
    $specific_sathrog_mahit_available = isset($_POST['specific_sathrog_mahit_available']) ? mysqli_real_escape_string($conn, $_POST['specific_sathrog_mahit_available']) : null;
    $specific_sathrog_mahit_findings = isset($_POST['specific_sathrog_mahit_findings']) ? mysqli_real_escape_string($conn, $_POST['specific_sathrog_mahit_findings']) : null;
    $specific_sathrog_mahit_action_taken = isset($_POST['specific_sathrog_mahit_action_taken']) ? mysqli_real_escape_string($conn, $_POST['specific_sathrog_mahit_action_taken']) : null;
    $pani_srot_mahit_available = isset($_POST['pani_srot_mahit_available']) ? mysqli_real_escape_string($conn, $_POST['pani_srot_mahit_available']) : null;
    $pani_srot_mahit_findings = isset($_POST['pani_srot_mahit_findings']) ? mysqli_real_escape_string($conn, $_POST['pani_srot_mahit_findings']) : null;
    $pani_srot_mahit_action_taken = isset($_POST['pani_srot_mahit_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pani_srot_mahit_action_taken']) : null;
    $pani_shuddhikaran_register_patra_available = isset($_POST['pani_shuddhikaran_register_patra_available']) ? mysqli_real_escape_string($conn, $_POST['pani_shuddhikaran_register_patra_available']) : null;
    $pani_shuddhikaran_register_patra_findings = isset($_POST['pani_shuddhikaran_register_patra_findings']) ? mysqli_real_escape_string($conn, $_POST['pani_shuddhikaran_register_patra_findings']) : null;
    $pani_shuddhikaran_register_patra_action_taken = isset($_POST['pani_shuddhikaran_register_patra_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pani_shuddhikaran_register_patra_action_taken']) : null;
    $pani_namune_register_available = isset($_POST['pani_namune_register_available']) ? mysqli_real_escape_string($conn, $_POST['pani_namune_register_available']) : null;
    $pani_namune_register_findings = isset($_POST['pani_namune_register_findings']) ? mysqli_real_escape_string($conn, $_POST['pani_namune_register_findings']) : null;
    $pani_namune_register_action_taken = isset($_POST['pani_namune_register_action_taken']) ? mysqli_real_escape_string($conn, $_POST['pani_namune_register_action_taken']) : null;
    $hq_pani_namune_record_available = isset($_POST['hq_pani_namune_record_available']) ? mysqli_real_escape_string($conn, $_POST['hq_pani_namune_record_available']) : null;
    $hq_pani_namune_record_findings = isset($_POST['hq_pani_namune_record_findings']) ? mysqli_real_escape_string($conn, $_POST['hq_pani_namune_record_findings']) : null;
    $hq_pani_namune_record_action_taken = isset($_POST['hq_pani_namune_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['hq_pani_namune_record_action_taken']) : null;
    $tanker_purification_record_available = isset($_POST['tanker_purification_record_available']) ? mysqli_real_escape_string($conn, $_POST['tanker_purification_record_available']) : null;
    $tanker_purification_record_findings = isset($_POST['tanker_purification_record_findings']) ? mysqli_real_escape_string($conn, $_POST['tanker_purification_record_findings']) : null;
    $tanker_purification_record_action_taken = isset($_POST['tanker_purification_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tanker_purification_record_action_taken']) : null;
    $tcl_availability_record_available = isset($_POST['tcl_availability_record_available']) ? mysqli_real_escape_string($conn, $_POST['tcl_availability_record_available']) : null;
    $tcl_availability_record_findings = isset($_POST['tcl_availability_record_findings']) ? mysqli_real_escape_string($conn, $_POST['tcl_availability_record_findings']) : null;
    $tcl_availability_record_action_taken = isset($_POST['tcl_availability_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tcl_availability_record_action_taken']) : null;
    $tcl_purchase_record_available = isset($_POST['tcl_purchase_record_available']) ? mysqli_real_escape_string($conn, $_POST['tcl_purchase_record_available']) : null;
    $tcl_purchase_record_findings = isset($_POST['tcl_purchase_record_findings']) ? mysqli_real_escape_string($conn, $_POST['tcl_purchase_record_findings']) : null;
    $tcl_purchase_record_action_taken = isset($_POST['tcl_purchase_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tcl_purchase_record_action_taken']) : null;
    $tanker_sample_record_available = isset($_POST['tanker_sample_record_available']) ? mysqli_real_escape_string($conn, $_POST['tanker_sample_record_available']) : null;
    $tanker_sample_record_findings = isset($_POST['tanker_sample_record_findings']) ? mysqli_real_escape_string($conn, $_POST['tanker_sample_record_findings']) : null;
    $tanker_sample_record_action_taken = isset($_POST['tanker_sample_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['tanker_sample_record_action_taken']) : null;
    $low_chlorine_villages_record_available = isset($_POST['low_chlorine_villages_record_available']) ? mysqli_real_escape_string($conn, $_POST['low_chlorine_villages_record_available']) : null;
    $low_chlorine_villages_record_findings = isset($_POST['low_chlorine_villages_record_findings']) ? mysqli_real_escape_string($conn, $_POST['low_chlorine_villages_record_findings']) : null;
    $low_chlorine_villages_record_action_taken = isset($_POST['low_chlorine_villages_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['low_chlorine_villages_record_action_taken']) : null;
    $dansh_report_available = isset($_POST['dansh_report_available']) ? mysqli_real_escape_string($conn, $_POST['dansh_report_available']) : null;
    $dansh_report_findings = isset($_POST['dansh_report_findings']) ? mysqli_real_escape_string($conn, $_POST['dansh_report_findings']) : null;
    $dansh_report_action_taken = isset($_POST['dansh_report_action_taken']) ? mysqli_real_escape_string($conn, $_POST['dansh_report_action_taken']) : null;
    $salt_stool_sample_record_available = isset($_POST['salt_stool_sample_record_available']) ? mysqli_real_escape_string($conn, $_POST['salt_stool_sample_record_available']) : null;
    $salt_stool_sample_record_findings = isset($_POST['salt_stool_sample_record_findings']) ? mysqli_real_escape_string($conn, $_POST['salt_stool_sample_record_findings']) : null;
    $salt_stool_sample_record_action_taken = isset($_POST['salt_stool_sample_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['salt_stool_sample_record_action_taken']) : null;
    $vhsnc_meeting_record_available = isset($_POST['vhsnc_meeting_record_available']) ? mysqli_real_escape_string($conn, $_POST['vhsnc_meeting_record_available']) : null;
    $vhsnc_meeting_record_findings = isset($_POST['vhsnc_meeting_record_findings']) ? mysqli_real_escape_string($conn, $_POST['vhsnc_meeting_record_findings']) : null;
    $vhsnc_meeting_record_action_taken = isset($_POST['vhsnc_meeting_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['vhsnc_meeting_record_action_taken']) : null;
    $purification_chemicals_available = isset($_POST['purification_chemicals_available']) ? mysqli_real_escape_string($conn, $_POST['purification_chemicals_available']) : null;
    $purification_chemicals_findings = isset($_POST['purification_chemicals_findings']) ? mysqli_real_escape_string($conn, $_POST['purification_chemicals_findings']) : null;
    $purification_chemicals_action_taken = isset($_POST['purification_chemicals_action_taken']) ? mysqli_real_escape_string($conn, $_POST['purification_chemicals_action_taken']) : null;
    $sathrog_kit_ort_corner_available = isset($_POST['sathrog_kit_ort_corner_available']) ? mysqli_real_escape_string($conn, $_POST['sathrog_kit_ort_corner_available']) : null;
    $sathrog_kit_ort_corner_findings = isset($_POST['sathrog_kit_ort_corner_findings']) ? mysqli_real_escape_string($conn, $_POST['sathrog_kit_ort_corner_findings']) : null;
    $sathrog_kit_ort_corner_action_taken = isset($_POST['sathrog_kit_ort_corner_action_taken']) ? mysqli_real_escape_string($conn, $_POST['sathrog_kit_ort_corner_action_taken']) : null;
    $water_purification_training_record_available = isset($_POST['water_purification_training_record_available']) ? mysqli_real_escape_string($conn, $_POST['water_purification_training_record_available']) : null;
    $water_purification_training_record_findings = isset($_POST['water_purification_training_record_findings']) ? mysqli_real_escape_string($conn, $_POST['water_purification_training_record_findings']) : null;
    $water_purification_training_record_action_taken = isset($_POST['water_purification_training_record_action_taken']) ? mysqli_real_escape_string($conn, $_POST['water_purification_training_record_action_taken']) : null;
    $other_observations_dls = isset($_POST['other_observations_dls']) ? mysqli_real_escape_string($conn, $_POST['other_observations_dls']) : null;
    $opd_register_available = isset($_POST['opd_register_available']) ? mysqli_real_escape_string($conn, $_POST['opd_register_available']) : null;
    $opd_register_findings = isset($_POST['opd_register_findings']) ? mysqli_real_escape_string($conn, $_POST['opd_register_findings']) : null;
    $opd_register_action_taken = isset($_POST['opd_register_action_taken']) ? mysqli_real_escape_string($conn, $_POST['opd_register_action_taken']) : null;
    $ipd_register_available = isset($_POST['ipd_register_available']) ? mysqli_real_escape_string($conn, $_POST['ipd_register_available']) : null;
    $ipd_register_findings = isset($_POST['ipd_register_findings']) ? mysqli_real_escape_string($conn, $_POST['ipd_register_findings']) : null;
    $ipd_register_action_taken = isset($_POST['ipd_register_action_taken']) ? mysqli_real_escape_string($conn, $_POST['ipd_register_action_taken']) : null;
    $refer_register_available = isset($_POST['refer_register_available']) ? mysqli_real_escape_string($conn, $_POST['refer_register_available']) : null;
    $refer_register_findings = isset($_POST['refer_register_findings']) ? mysqli_real_escape_string($conn, $_POST['refer_register_findings']) : null;
    $refer_register_action_taken = isset($_POST['refer_register_action_taken']) ? mysqli_real_escape_string($conn, $_POST['refer_register_action_taken']) : null;
    $visit_book_available = isset($_POST['visit_book_available']) ? mysqli_real_escape_string($conn, $_POST['visit_book_available']) : null;
    $visit_book_findings = isset($_POST['visit_book_findings']) ? mysqli_real_escape_string($conn, $_POST['visit_book_findings']) : null;
    $visit_book_action_taken = isset($_POST['visit_book_action_taken']) ? mysqli_real_escape_string($conn, $_POST['visit_book_action_taken']) : null;
    $muster_roll_available = isset($_POST['muster_roll_available']) ? mysqli_real_escape_string($conn, $_POST['muster_roll_available']) : null;
    $muster_roll_findings = isset($_POST['muster_roll_findings']) ? mysqli_real_escape_string($conn, $_POST['muster_roll_findings']) : null;
    $muster_roll_action_taken = isset($_POST['muster_roll_action_taken']) ? mysqli_real_escape_string($conn, $_POST['muster_roll_action_taken']) : null;
    $movement_register_available = isset($_POST['movement_register_available']) ? mysqli_real_escape_string($conn, $_POST['movement_register_available']) : null;
    $movement_register_findings = isset($_POST['movement_register_findings']) ? mysqli_real_escape_string($conn, $_POST['movement_register_findings']) : null;
    $movement_register_action_taken = isset($_POST['movement_register_action_taken']) ? mysqli_real_escape_string($conn, $_POST['movement_register_action_taken']) : null;
    $master_file_available = isset($_POST['master_file_available']) ? mysqli_real_escape_string($conn, $_POST['master_file_available']) : null;
    $master_file_findings = isset($_POST['master_file_findings']) ? mysqli_real_escape_string($conn, $_POST['master_file_findings']) : null;
    $master_file_action_taken = isset($_POST['master_file_action_taken']) ? mysqli_real_escape_string($conn, $_POST['master_file_action_taken']) : null;
    $status = 'Completed';
    
    $imageFilenames = [];
    $latitudes = [];
    $longitudes = [];

    for ($i = 1; $i <= 4; $i++) {
        $imgKey = "captured_image_data_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";
        $existingImgKey = "existing_image_$i";

        $latitudes[$i] = $_POST[$latKey] ?? null;
        $longitudes[$i] = $_POST[$lonKey] ?? null;

        if (!empty($_POST[$imgKey])) {
            $savedFilename = saveBase64Image($_POST[$imgKey]);
            if ($savedFilename) {
                $imageFilenames[$i] = $savedFilename;
            } else {
                $_SESSION['message'] = "फोटो $i जतन करण्यात अयशस्वी.";
                $_SESSION['icon'] = "error";
                header("Location: schoolMeetForm2.php");
                exit();
            }
        } elseif (isset($_POST[$existingImgKey])) {
            $imageFilenames[$i] = $_POST[$existingImgKey];
        } else {
            $imageFilenames[$i] = '';
        }
    }

    $facility_fields = [];
    $image_fields = []; 
    $geo_fields = []; 

    $sanitized_data = [];

    foreach ($text_fields as $field) {
        $sanitized_data[$field] = isset($_POST[$field]) ? sanitizeInput($conn, $_POST[$field]) : null;
    }

    $inspection_officer = isset($_SESSION['username']) ? sanitizeInput($conn, $_SESSION['username']) : ''; 
    $facilities = [];
    for ($i = 1; $i <= 12; $i++) {
        $key = "facility$i";
        $value = isset($_POST[$key]) ? sanitizeInput($conn, $_POST[$key]) : 'no';
        $facilities[$key] = ($value === 'yes') ? 'yes' : 'no'; 
    }

    $imageFilenames = [];
    $latitudes = [];
    $longitudes = [];

    for ($i = 1; $i <= 4; $i++) {
        $imgKey = "captured_image_data_$i";
        $latKey = "latitude_$i";
        $lonKey = "longitude_$i";
        $existingImgKey = "existing_image_$i";

        $lat = isset($_POST[$latKey]) ? filter_var($_POST[$latKey], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $lon = isset($_POST[$lonKey]) ? filter_var($_POST[$lonKey], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) : null;
        $latitudes[$i] = ($lat !== false && $lat !== null) ? sanitizeInput($conn, $lat) : null; // Sanitize again after filtering
        $longitudes[$i] = ($lon !== false && $lon !== null) ? sanitizeInput($conn, $lon) : null;

        $imageFilenames[$i] = null; 

        if (!empty($_POST[$imgKey]) && strpos($_POST[$imgKey], 'base64,') !== false) {
            $savedFilename = saveBase64Image($_POST[$imgKey]);
            if ($savedFilename) {
                $imageFilenames[$i] = sanitizeInput($conn, $savedFilename);
            } else {
                $_SESSION['message'] = "फोटो $i जतन करण्यात अयशस्वी.";
                $_SESSION['icon'] = "error";
                header("Location: school_report.php");
                exit();
            }
        } elseif (!empty($_POST[$existingImgKey])) {
            $imageFilenames[$i] = sanitizeInput($conn, $_POST[$existingImgKey]);
        }
    }


    // echo "<pre>$sql</pre>";
    // Construct the update query
    $sql = "UPDATE health_subcenter_inspection SET
            sanrakshit_bhint_available = '$sanrakshit_bhint_available',
            sanrakshit_bhint_findings = '$sanrakshit_bhint_findings',
            sanrakshit_bhint_action_taken = '$sanrakshit_bhint_action_taken',
            lokhandi_darwaja_available = '$lokhandi_darwaja_available',
            kamaan_namphalak_available = '$kamaan_namphalak_available',
            praveshdwar_findings = '$praveshdwar_findings',
            praveshdwar_action_taken = '$praveshdwar_action_taken',
            dishadarshak_phalak_available = '$dishadarshak_phalak_available',
            dishadarshak_phalak_findings = '$dishadarshak_phalak_findings',
            dishadarshak_phalak_action_taken = '$dishadarshak_phalak_action_taken',
            imarati_plaster_rangoti_available = '$imarati_plaster_rangoti_available',
            imarati_plaster_rangoti_findings = '$imarati_plaster_rangoti_findings',
            imarati_plaster_rangoti_action_taken = '$imarati_plaster_rangoti_action_taken',
            bahya_rugna_vibhag_available = '$bahya_rugna_vibhag_available',
            bahya_rugna_vibhag_findings = '$bahya_rugna_vibhag_findings',
            bahya_rugna_vibhag_action_taken = '$bahya_rugna_vibhag_action_taken',
            prasuti_24x7_available = '$prasuti_24x7_available',
            prasuti_24x7_findings = '$prasuti_24x7_findings',
            prasuti_24x7_action_taken = '$prasuti_24x7_action_taken',
            mofat_arogya_seva_available = '$mofat_arogya_seva_available',
            mofat_arogya_seva_findings = '$mofat_arogya_seva_findings',
            mofat_arogya_seva_action_taken = '$mofat_arogya_seva_action_taken',
            antargat_swachhata_available = '$antargat_swachhata_available',
            antargat_swachhata_findings = '$antargat_swachhata_findings',
            antargat_swachhata_action_taken = '$antargat_swachhata_action_taken',
            parisar_swachhata_available = '$parisar_swachhata_available',
            parisar_swachhata_findings = '$parisar_swachhata_findings',
            parisar_swachhata_action_taken = '$parisar_swachhata_action_taken',
            prasuti_grih_swachhata_available = '$prasuti_grih_swachhata_available',
            prasuti_grih_swachhata_findings = '$prasuti_grih_swachhata_findings',
            prasuti_grih_swachhata_action_taken = '$prasuti_grih_swachhata_action_taken',
            swachhata_sadhane_available = '$swachhata_sadhane_available',
            swachhata_sadhane_findings = '$swachhata_sadhane_findings',
            swachhata_sadhane_action_taken = '$swachhata_sadhane_action_taken',
            electric_fitting_available = '$electric_fitting_available',
            electric_fitting_findings = '$electric_fitting_findings',
            electric_fitting_action_taken = '$electric_fitting_action_taken',
            tada_galanarya_bhinti_available = '$tada_galanarya_bhinti_available',
            tada_galanarya_bhinti_findings = '$tada_galanarya_bhinti_findings',
            tada_galanarya_bhinti_action_taken = '$tada_galanarya_bhinti_action_taken',
            darwaje_khidkya_avastha_available = '$darwaje_khidkya_avastha_available',
            darwaje_khidkya_avastha_findings = '$darwaje_khidkya_avastha_findings',
            darwaje_khidkya_avastha_action_taken = '$darwaje_khidkya_avastha_action_taken',
            chhat_safsafai_available = '$chhat_safsafai_available',
            chhat_safsafai_findings = '$chhat_safsafai_findings',
            chhat_safsafai_action_taken = '$chhat_safsafai_action_taken',
            pani_pipe_fitting_avastha_available = '$pani_pipe_fitting_avastha_available',
            pani_pipe_fitting_avastha_findings = '$pani_pipe_fitting_avastha_findings',
            pani_pipe_fitting_avastha_action_taken = '$pani_pipe_fitting_avastha_action_taken',
            khurchi_table_available = '$khurchi_table_available',
            khurchi_table_findings = '$khurchi_table_findings',
            khurchi_table_action_taken = '$khurchi_table_action_taken',
            tapasani_table_stool_parda_available = '$tapasani_table_stool_parda_available',
            tapasani_table_stool_parda_findings = '$tapasani_table_stool_parda_findings',
            tapasani_table_stool_parda_action_taken = '$tapasani_table_stool_parda_action_taken',
            sansthecha_nakasha_available = '$sansthecha_nakasha_available',
            sansthecha_nakasha_findings = '$sansthecha_nakasha_findings',
            sansthecha_nakasha_action_taken = '$sansthecha_nakasha_action_taken',
            arogya_pragati_chart_available = '$arogya_pragati_chart_available',
            arogya_pragati_chart_findings = '$arogya_pragati_chart_findings',
            arogya_pragati_chart_action_taken = '$arogya_pragati_chart_action_taken',
            seva_velapatrak_available = '$seva_velapatrak_available',
            seva_velapatrak_findings = '$seva_velapatrak_findings',
            seva_velapatrak_action_taken = '$seva_velapatrak_action_taken',
            updated_edd_epd_chart_available = '$updated_edd_epd_chart_available',
            updated_edd_epd_chart_findings = '$updated_edd_epd_chart_findings',
            updated_edd_epd_chart_action_taken = '$updated_edd_epd_chart_action_taken',
            pneumonia_sepsis_atisar_protocols_available = '$pneumonia_sepsis_atisar_protocols_available',
            pneumonia_sepsis_atisar_protocols_findings = '$pneumonia_sepsis_atisar_protocols_findings',
            pneumonia_sepsis_atisar_protocols_action_taken = '$pneumonia_sepsis_atisar_protocols_action_taken',
            pneumonia_sepsis_atisar_aushadhi_available = '$pneumonia_sepsis_atisar_aushadhi_available',
            pneumonia_sepsis_atisar_aushadhi_findings = '$pneumonia_sepsis_atisar_aushadhi_findings',
            pneumonia_sepsis_atisar_aushadhi_action_taken = '$pneumonia_sepsis_atisar_aushadhi_action_taken',
            arogya_sevika_available = '$arogya_sevika_available',
            arogya_sevika_count = " . ($arogya_sevika_count === null ? 'NULL' : $arogya_sevika_count) . ",
            arogya_sevika_findings = '$arogya_sevika_findings',
            arogya_sevika_action_taken = '$arogya_sevika_action_taken',
            arogya_sevak_available = '$arogya_sevak_available',
            arogya_sevak_count = " . ($arogya_sevak_count === null ? 'NULL' : $arogya_sevak_count) . ",
            arogya_sevak_findings = '$arogya_sevak_findings',
            arogya_sevak_action_taken = '$arogya_sevak_action_taken',
            part_time_staff_available = '$part_time_staff_available',
            part_time_staff_count = " . ($part_time_staff_count === null ? 'NULL' : $part_time_staff_count) . ",
            part_time_staff_findings = '$part_time_staff_findings',
            part_time_staff_action_taken = '$part_time_staff_action_taken',
            aushadh_mandani_status = '$aushadh_mandani_status',
            aushadh_mandani_findings = '$aushadh_mandani_findings',
            aushadh_mandani_action_taken = '$aushadh_mandani_action_taken',
            aushadh_nond_vahi_available = '$aushadh_nond_vahi_available',
            aushadh_nond_vahi_findings = '$aushadh_nond_vahi_findings',
            aushadh_nond_vahi_action_taken = '$aushadh_nond_vahi_action_taken',
            aefi_kit_available = '$aefi_kit_available',
            aefi_kit_findings = '$aefi_kit_findings',
            aefi_kit_action_taken = '$aefi_kit_action_taken',
            mudat_bahya_nond_available = '$mudat_bahya_nond_available',
            mudat_bahya_nond_findings = '$mudat_bahya_nond_findings',
            mudat_bahya_nond_action_taken = '$mudat_bahya_nond_action_taken',
            mudatbahya_aushadhi_found = '$mudatbahya_aushadhi_found',
            mudatbahya_aushadhi_findings = '$mudatbahya_aushadhi_findings',
            mudatbahya_aushadhi_action_taken = '$mudatbahya_aushadhi_action_taken',
            card_distribution_info_available = '$card_distribution_info_available',
            card_distribution_info_findings = '$card_distribution_info_findings',
            card_distribution_info_action_taken = '$card_distribution_info_action_taken',
            card_conversion_info_available = '$card_conversion_info_available',
            card_conversion_info_findings = '$card_conversion_info_findings',
            card_conversion_info_action_taken = '$card_conversion_info_action_taken',
            card_conversion_action_details = '$card_conversion_action_details',
            card_conversion_correspondence = '$card_conversion_correspondence',
            sathrog_udrek_mahit_5yr_available = '$sathrog_udrek_mahit_5yr_available',
            sathrog_udrek_mahit_5yr_findings = '$sathrog_udrek_mahit_5yr_findings',
            sathrog_udrek_mahit_5yr_action_taken = '$sathrog_udrek_mahit_5yr_action_taken',
            specific_sathrog_mahit_available = '$specific_sathrog_mahit_available',
            specific_sathrog_mahit_findings = '$specific_sathrog_mahit_findings',
            specific_sathrog_mahit_action_taken = '$specific_sathrog_mahit_action_taken',
            pani_srot_mahit_available = '$pani_srot_mahit_available',
            pani_srot_mahit_findings = '$pani_srot_mahit_findings',
            pani_srot_mahit_action_taken = '$pani_srot_mahit_action_taken',
            pani_shuddhikaran_register_patra_available = '$pani_shuddhikaran_register_patra_available',
            pani_shuddhikaran_register_patra_findings = '$pani_shuddhikaran_register_patra_findings',
            pani_shuddhikaran_register_patra_action_taken = '$pani_shuddhikaran_register_patra_action_taken',
            pani_namune_register_available = '$pani_namune_register_available',
            pani_namune_register_findings = '$pani_namune_register_findings',
            pani_namune_register_action_taken = '$pani_namune_register_action_taken',
            hq_pani_namune_record_available = '$hq_pani_namune_record_available',
            hq_pani_namune_record_findings = '$hq_pani_namune_record_findings',
            hq_pani_namune_record_action_taken = '$hq_pani_namune_record_action_taken',
            tanker_purification_record_available = '$tanker_purification_record_available',
            tanker_purification_record_findings = '$tanker_purification_record_findings',
            tanker_purification_record_action_taken = '$tanker_purification_record_action_taken',
            tcl_availability_record_available = '$tcl_availability_record_available',
            tcl_availability_record_findings = '$tcl_availability_record_findings',
            tcl_availability_record_action_taken = '$tcl_availability_record_action_taken',
            tcl_purchase_record_available = '$tcl_purchase_record_available',
            tcl_purchase_record_findings = '$tcl_purchase_record_findings',
            tcl_purchase_record_action_taken = '$tcl_purchase_record_action_taken',
            tanker_sample_record_available = '$tanker_sample_record_available',
            tanker_sample_record_findings = '$tanker_sample_record_findings',
            tanker_sample_record_action_taken = '$tanker_sample_record_action_taken',
            low_chlorine_villages_record_available = '$low_chlorine_villages_record_available',
            low_chlorine_villages_record_findings = '$low_chlorine_villages_record_findings',
            low_chlorine_villages_record_action_taken = '$low_chlorine_villages_record_action_taken',
            dansh_report_available = '$dansh_report_available',
            dansh_report_findings = '$dansh_report_findings',
            dansh_report_action_taken = '$dansh_report_action_taken',
            salt_stool_sample_record_available = '$salt_stool_sample_record_available',
            salt_stool_sample_record_findings = '$salt_stool_sample_record_findings',
            salt_stool_sample_record_action_taken = '$salt_stool_sample_record_action_taken',
            vhsnc_meeting_record_available = '$vhsnc_meeting_record_available',
            vhsnc_meeting_record_findings = '$vhsnc_meeting_record_findings',
            vhsnc_meeting_record_action_taken = '$vhsnc_meeting_record_action_taken',
            purification_chemicals_available = '$purification_chemicals_available',
            purification_chemicals_findings = '$purification_chemicals_findings',
            purification_chemicals_action_taken = '$purification_chemicals_action_taken',
            sathrog_kit_ort_corner_available = '$sathrog_kit_ort_corner_available',
            sathrog_kit_ort_corner_findings = '$sathrog_kit_ort_corner_findings',
            sathrog_kit_ort_corner_action_taken = '$sathrog_kit_ort_corner_action_taken',
            water_purification_training_record_available = '$water_purification_training_record_available',
            water_purification_training_record_findings = '$water_purification_training_record_findings',
            water_purification_training_record_action_taken = '$water_purification_training_record_action_taken',
            other_observations_dls = '$other_observations_dls',
            opd_register_available = '$opd_register_available',
            opd_register_findings = '$opd_register_findings',
            opd_register_action_taken = '$opd_register_action_taken',
            ipd_register_available = '$ipd_register_available',
            ipd_register_findings = '$ipd_register_findings',
            ipd_register_action_taken = '$ipd_register_action_taken',
            refer_register_available = '$refer_register_available',
            refer_register_findings = '$refer_register_findings',
            refer_register_action_taken = '$refer_register_action_taken',
            visit_book_available = '$visit_book_available',
            visit_book_findings = '$visit_book_findings',
            visit_book_action_taken = '$visit_book_action_taken',
            muster_roll_available = '$muster_roll_available',
            muster_roll_findings = '$muster_roll_findings',
            muster_roll_action_taken = '$muster_roll_action_taken',
            movement_register_available = '$movement_register_available',
            movement_register_findings = '$movement_register_findings',
            movement_register_action_taken = '$movement_register_action_taken',
            master_file_available = '$master_file_available',
            master_file_findings = '$master_file_findings',
            master_file_action_taken = '$master_file_action_taken',
            image_filename_1 = " . ($imageFilenames[1] ? "'" . $imageFilenames[1] . "'" : 'NULL') . ",
            image_filename_2 = " . ($imageFilenames[2] ? "'" . $imageFilenames[2] . "'" : 'NULL') . ",
            image_filename_3 = " . ($imageFilenames[3] ? "'" . $imageFilenames[3] . "'" : 'NULL') . ",
            image_filename_4 = " . ($imageFilenames[4] ? "'" . $imageFilenames[4] . "'" : 'NULL') . ",
            latitude_1 = " . ($latitudes[1] ?? 'NULL') . ",
            latitude_2 = " . ($latitudes[2] ?? 'NULL') . ",
            latitude_3 = " . ($latitudes[3] ?? 'NULL') . ",
            latitude_4 = " . ($latitudes[4] ?? 'NULL') . ",
            longitude_1 = " . ($longitudes[1] ?? 'NULL') . ",
            longitude_2 = " . ($longitudes[2] ?? 'NULL') . ",
            longitude_3 = " . ($longitudes[3] ?? 'NULL') . ",
            longitude_4 = " . ($longitudes[4] ?? 'NULL') . ",
            updated_at = Now(),
            status = '$status'
            WHERE id = '$id'";
            // echo "<pre>$sql</pre>";

    // // Execute the query
    echo "<script>console.log(" . json_encode($sql) . ");</script>";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "भेटीची नोंद झाली आहे !";
        $_SESSION['icon'] = "success";
    } else {
        $_SESSION['message'] = "Insert Error: " . mysqli_error($conn);
        $_SESSION['icon'] = "error";
    }

    mysqli_close($conn);
// }
?>
<!-- Include SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        <?php if (isset($_SESSION['message']) && isset($_SESSION['icon'])) { ?>
            Swal.fire({
                title: "<?php echo $_SESSION['message']; ?>",
                icon: "<?php echo $_SESSION['icon']; ?>",
                confirmButtonText: "ठीक आहे <?php $udise_code ?>"
            }).then(() => {
                window.location.href = "<?php echo ($_SESSION['icon'] == 'success') ? 'arogya_upakendra_report.php' : 'arogya_upakendra_report.php'; ?>";
            });
            <?php 
            unset($_SESSION['message']); 
            unset($_SESSION['icon']); 
        } ?>
    });
</script>
<script>
    // Prevent back button
    history.pushState(null, document.title, location.href);
    window.addEventListener('popstate', function () {
        history.pushState(null, document.title, location.href);
    });
</script>