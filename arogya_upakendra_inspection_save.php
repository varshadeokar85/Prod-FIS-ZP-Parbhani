<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("include/conn.php");

/**
 * Saves a base64 encoded image string to a file.
 *
 * @param string $base64_string The base64 data URL from the form.
 * @param string $relative_dir The RELATIVE directory path to save the image.
 * @return string|null The relative path of the saved image for DB, or null on failure.
 */
function handle_image_upload($base64_string, $relative_dir) {
    if (empty($base64_string) || strpos($base64_string, 'base64,') === false) {
        return null;
    }

    $absolute_dir = __DIR__ . '/' . trim($relative_dir, '/');
    if (!is_dir($absolute_dir) && !mkdir($absolute_dir, 0777, true)) {
        error_log("Failed to create directory: " . $absolute_dir);
        return null;
    }

    list(, $data) = explode(',', $base64_string);
    $decoded_data = base64_decode($data);
    
    if ($decoded_data === false) {
        error_log("Failed to decode base64 image data.");
        return null;
    }

    $filename = 'img_' . uniqid() . '.jpg';
    $absolute_filepath = $absolute_dir . '/' . $filename;

    if (file_put_contents($absolute_filepath, $decoded_data)) {
        return trim($relative_dir, '/') . '/' . $filename;
    }
    
    error_log("Failed to save image file to: " . $absolute_filepath);
    return null;
}

// CORRECTED: Check for a reliable field like 'form_id' instead of the disabled submit button.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_id'])) {
    
    // This array will hold all the sanitized data to be saved to the database.
    $data = [];

    // CORRECTED: Use 'phc_id' and 'upakendra_id' to match the form's hidden inputs.
    $data['phc_id'] = $_POST['phc_id'] ?? null;
    $data['upakendra_id'] = $_POST['upakendra_id'] ?? null;
    
    // Convert date format
    if (!empty($_POST['inspection_date'])) {
        $date = DateTime::createFromFormat('d-m-Y', $_POST['inspection_date']);
        $data['inspection_date'] = $date ? $date->format('Y-m-d') : null;
    }

    // Set form_id to NULL if it's 0 or empty, so it works with the database structure.
    $data['form_id'] = empty($_POST['form_id']) ? null : $_POST['form_id'];

    // List of all other expected fields
    $other_fields = [
        'subcentre_location', 'govt_building', 'building_condition', 'electricity_backup', 'water_supply_24x7', 'anm_quarter_available', 'anm_residing_at_sc', 'functional_labour_room', 'functional_clean_toilet', 'functional_nbcc', 'general_cleanliness', 'complaint_box_available', 'deep_burial_pit_available',
        'pregnancy_kits_available', 'urine_testing_kit_available', 'ocps_available', 'ec_pills_available', 'iucds_available', 'sanitary_napkins_available',
        'qpf_measure_bp', 'qpf_measure_hemoglobin', 'qpf_measure_urine', 'qpf_identify_high_risk_pregnancy', 'qpf_awareness_referral_phc', 'qpf_use_of_partograph', 'qpf_newborn_care', 'qpf_insert_iucd', 'qpf_administer_vaccine', 'qpf_adherence_imep', 'qpf_waste_segregation', 'qpf_breastfeeding_guidance', 'qpf_identify_pneumonia', 'qpf_awareness_immunization_schedule', 'qpf_awareness_vaccine_site', 'qpf_functionality_avd_system',
        'iec_approach_roads_directions', 'iec_citizen_charter', 'iec_timings_display', 'iec_anm_visit_schedule', 'iec_anm_area_distribution', 'iec_sba_protocol_posters', 'iec_jssk_entitlements', 'iec_immunization_schedule_display', 'iec_jsy_entitlements', 'iec_other_material',
        'hr_anm_number', 'hr_anm_training', 'hr_2nd_anm_number', 'hr_2nd_anm_training', 'hr_mpw_male_number', 'hr_mpw_male_training', 'hr_others_number', 'hr_others_training', 'hr_remark',
        'eq_hb_meter_functional', 'eq_hb_meter_non_functional', 'eq_hb_meter_na', 'eq_other_hb_method_functional', 'eq_other_hb_method_non_functional', 'eq_other_hb_method_na', 'eq_sugar_kits_functional', 'eq_sugar_kits_non_functional', 'eq_sugar_kits_na', 'eq_bp_instrument_functional', 'eq_bp_instrument_non_functional', 'eq_bp_instrument_na', 'eq_delivery_equip_functional', 'eq_delivery_equip_non_functional', 'eq_delivery_equip_na', 'eq_neonatal_ambu_bag_functional', 'eq_neonatal_ambu_bag_non_functional', 'eq_neonatal_ambu_bag_na', 'eq_adult_weighing_machine_functional', 'eq_adult_weighing_machine_non_functional', 'eq_adult_weighing_machine_na', 'eq_infant_weighing_machine_functional', 'eq_infant_weighing_machine_non_functional', 'eq_infant_weighing_machine_na', 'eq_needle_cutter_functional', 'eq_needle_cutter_non_functional', 'eq_needle_cutter_na', 'eq_color_bins_functional', 'eq_color_bins_non_functional', 'eq_color_bins_na', 'eq_rbsk_toolkit_functional', 'eq_rbsk_toolkit_non_functional', 'eq_rbsk_toolkit_na', 'eq_remark',
        'sd_est_pregnancies_q1', 'sd_est_pregnancies_q2', 'sd_women_reg_first_tri_q1', 'sd_women_reg_first_tri_q2', 'sd_pw_given_ifa_q1', 'sd_pw_given_ifa_q2', 'sd_deliveries_at_sc_q1', 'sd_deliveries_at_sc_q2', 'sd_deliveries_at_home_q1', 'sd_deliveries_at_home_q2', 'sd_neonates_breastfeeding_1hr_q1', 'sd_neonates_breastfeeding_1hr_q2', 'sd_children_screened_rbsk_q1', 'sd_children_screened_rbsk_q2', 'sd_sick_children_referred_q1', 'sd_sick_children_referred_q2', 'sd_pw_referred_q1', 'sd_pw_referred_q2', 'sd_anc1_registration_q1', 'sd_anc1_registration_q2', 'sd_anc3_coverage_q1', 'sd_anc3_coverage_q2', 'sd_anc4_coverage_q1', 'sd_anc4_coverage_q2', 'sd_iucd_insertions_q1', 'sd_iucd_insertions_q2', 'sd_children_fully_immunized_q1', 'sd_children_fully_immunized_q2', 'sd_measles_coverage_q1', 'sd_measles_coverage_q2', 'sd_children_ors_zinc_q1', 'sd_children_ors_zinc_q2', 'sd_children_vitamin_a_q1', 'sd_children_vitamin_a_q2', 'sd_children_ifa_syrup_q1', 'sd_children_ifa_syrup_q2', 'sd_maternal_deaths_q1', 'sd_maternal_deaths_q2', 'sd_still_births_q1', 'sd_still_births_q2', 'sd_neonatal_deaths_q1', 'sd_neonatal_deaths_q2', 'sd_vhnsc_meetings_attended_q1', 'sd_vhnsc_meetings_attended_q2', 'sd_data_submitted_mcts_q1', 'sd_data_submitted_mcts_q2', 'sd_remark',
        'rm_untied_funds_exp_uptodate', 'rm_untied_funds_exp_not_maintained', 'rm_untied_funds_exp_na', 'rm_annual_maint_grant_uptodate', 'rm_annual_maint_grant_not_maintained', 'rm_annual_maint_grant_na', 'rm_jsy_payments_uptodate', 'rm_jsy_payments_not_maintained', 'rm_jsy_payments_na', 'rm_vhnd_plan_uptodate', 'rm_vhnd_plan_not_maintained', 'rm_vhnd_plan_na', 'rm_vhsns_minutes_uptodate', 'rm_vhsns_minutes_not_maintained', 'rm_vhsns_minutes_na', 'rm_eligible_couple_register_uptodate', 'rm_eligible_couple_register_not_maintained', 'rm_eligible_couple_register_na', 'rm_mch_register_uptodate', 'rm_mch_register_not_maintained', 'rm_mch_register_na', 'rm_delivery_register_uptodate', 'rm_delivery_register_not_maintained', 'rm_delivery_register_na', 'rm_stock_register_uptodate', 'rm_stock_register_not_maintained', 'rm_stock_register_na', 'rm_due_lists_uptodate', 'rm_due_lists_not_maintained', 'rm_due_lists_na', 'rm_mcp_cards_uptodate', 'rm_mcp_cards_not_maintained', 'rm_mcp_cards_na', 'rm_village_register_uptodate', 'rm_village_register_not_maintained', 'rm_village_register_na', 'rm_referral_registers_uptodate', 'rm_referral_registers_not_maintained', 'rm_referral_registers_na', 'rm_rbsk_children_list_uptodate', 'rm_rbsk_children_list_not_maintained', 'rm_rbsk_children_list_na', 'rm_anemic_pw_list_uptodate', 'rm_anemic_pw_list_not_maintained', 'rm_anemic_pw_list_na', 'rm_updated_microplan_uptodate', 'rm_updated_microplan_not_maintained', 'rm_updated_microplan_na', 'rm_vaccine_supply_uptodate', 'rm_vaccine_supply_not_maintained', 'rm_vaccine_supply_na', 'rm_due_list_from_mcts_uptodate', 'rm_due_list_from_mcts_not_maintained', 'rm_due_list_from_mcts_na', 'rm_remark',
        'ref_home_to_facility_transport', 'ref_home_to_facility_women', 'ref_home_to_facility_infants', 'ref_home_to_facility_payment', 'ref_inter_facility_transport', 'ref_inter_facility_women', 'ref_inter_facility_infants', 'ref_inter_facility_payment', 'ref_facility_to_home_transport', 'ref_facility_to_home_women', 'ref_facility_to_home_infants', 'ref_facility_to_home_payment', 'ref_remark',
        'sv1_name_designation', 'sv1_posting_place', 'sv1_visit_date', 'sv2_name_designation', 'sv2_posting_place', 'sv2_visit_date', 'sv3_name_designation', 'sv3_posting_place', 'sv3_visit_date', 'sv4_name_designation', 'sv4_posting_place', 'sv4_visit_date', 'sv5_name_designation', 'sv5_posting_place', 'sv5_visit_date', 'sv_remark'
    ];
    foreach ($other_fields as $field) {
        $data[$field] = $_POST[$field] ?? null;
    }

    // Handle Image and Location Uploads
    $upload_dir = 'uploads/health_inspection/'; 
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($_POST['captured_image_data_' . $i])) {
            $image_path = handle_image_upload($_POST['captured_image_data_' . $i], $upload_dir);
            if ($image_path) {
                $data['image_filename_' . $i] = $image_path;
                $data['latitude_' . $i] = $_POST['latitude_' . $i] ?? null;
                $data['longitude_' . $i] = $_POST['longitude_' . $i] ?? null;
            }
        }
    }

    // --- Database Operation: INSERT ---
    $data['user_id'] = $_SESSION['user_id'] ?? null; // Add user ID from session
    $form_id = $_POST['form_id'];

    // Filter out null values so we only insert columns that have data
    $data = array_filter($data, function($value) { return $value !== null; });
    
    $columns = array_keys($data);
    $placeholders = array_fill(0, count($columns), '?');
    
    $sql = "INSERT INTO `health_subcenter_inspection_new` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $placeholders) . ")";
    
    $queryStatus = mysqli_query($conn,"UPDATE health_subcenter_inspection SET status='Completed' WHERE id='$form_id' ");

    
    $stmt = $conn->prepare($sql);
    if ($stmt === false) { die("Error Preparing Statement: " . $conn->error); }

    $types = str_repeat('s', count($data));
    $values = array_values($data);
    $stmt->bind_param($types, ...$values);

    // --- Execute and Give Feedback ---
    if ($stmt->execute()) {
        $_SESSION['success'] = "Inspection data has been saved successfully!";
        header("Location: arogya_upakendra_report.php"); // IMPORTANT: Change to your report page
        exit();
    } else {
        $_SESSION['error'] = "Error saving data: " . $stmt->error;
        header("Location: " . $_SERVER['HTTP_REFERER']); // Go back to the form
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // If form wasn't submitted correctly, redirect to the dashboard.
    header("Location: arogya_upakendra_report.php"); // IMPORTANT: Change to your dashboard page
    exit();
}
?>