<?php
session_start();
include('include/conn.php'); 
include("include/sweetAlert.php");

function sanitizeInput($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = $conn->real_escape_string($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit_health_inspection'])) {
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = sanitizeInput($conn, $_POST['id']);
            
            $isUpdate = true;

            //Section 1
            $sanrakshit_bhint_available = (isset($_POST['sanrakshit_bhint_available']) && $_POST['sanrakshit_bhint_available'] == 'yes') ? 'yes' : 'no';
            $sanrakshit_bhint_findings = isset($_POST['sanrakshit_bhint_findings']) ? sanitizeInput($conn, $_POST['sanrakshit_bhint_findings']) : '';
            $sanrakshit_bhint_action_taken = isset($_POST['sanrakshit_bhint_action_taken']) ? sanitizeInput($conn, $_POST['sanrakshit_bhint_action_taken']) : '';

            $lokhandi_darwaja_available = (isset($_POST['lokhandi_darwaja_available']) && $_POST['lokhandi_darwaja_available'] == 'yes') ? 'yes' : 'no';
            $kamaan_namphalak_available = (isset($_POST['kamaan_namphalak_available']) && $_POST['kamaan_namphalak_available'] == 'yes') ? 'yes' : 'no';
            $praveshdwar_findings = isset($_POST['praveshdwar_findings']) ? sanitizeInput($conn, $_POST['praveshdwar_findings']) : '';
            $praveshdwar_action_taken = isset($_POST['praveshdwar_action_taken']) ? sanitizeInput($conn, $_POST['praveshdwar_action_taken']) : '';

            $dishadarshak_phalak_available = (isset($_POST['dishadarshak_phalak_available']) && $_POST['dishadarshak_phalak_available'] == 'yes') ? 'yes' : 'no';
            $dishadarshak_phalak_findings = isset($_POST['dishadarshak_phalak_findings']) ? sanitizeInput($conn, $_POST['dishadarshak_phalak_findings']) : '';
            $dishadarshak_phalak_action_taken = isset($_POST['dishadarshak_phalak_action_taken']) ? sanitizeInput($conn, $_POST['dishadarshak_phalak_action_taken']) : '';

            $imarati_plaster_rangoti_available = (isset($_POST['imarati_plaster_rangoti_available']) && $_POST['imarati_plaster_rangoti_available'] == 'yes') ? 'yes' : 'no';
            $imarati_plaster_rangoti_findings = isset($_POST['imarati_plaster_rangoti_findings']) ? sanitizeInput($conn, $_POST['imarati_plaster_rangoti_findings']) : '';
            $imarati_plaster_rangoti_action_taken = isset($_POST['imarati_plaster_rangoti_action_taken']) ? sanitizeInput($conn, $_POST['imarati_plaster_rangoti_action_taken']) : '';
            //End of Section 1


            //Section 2  आरोग्य उपकेंद्रात उपलब्ध असलेल्या सेवा
            $bahya_rugna_vibhag_available = (isset($_POST['bahya_rugna_vibhag_available']) && $_POST['bahya_rugna_vibhag_available'] == 'yes') ? 'yes' : 'no';
            $bahya_rugna_vibhag_findings = isset($_POST['bahya_rugna_vibhag_findings']) ? sanitizeInput($conn, $_POST['bahya_rugna_vibhag_findings']) : '';
            $bahya_rugna_vibhag_action_taken = isset($_POST['bahya_rugna_vibhag_action_taken']) ? sanitizeInput($conn, $_POST['bahya_rugna_vibhag_action_taken']) : '';

            $prasuti_24x7_available = (isset($_POST['prasuti_24x7_available']) && $_POST['prasuti_24x7_available'] == 'yes') ? 'yes' : 'no';
            $prasuti_24x7_findings = isset($_POST['prasuti_24x7_findings']) ? sanitizeInput($conn, $_POST['prasuti_24x7_findings']) : '';
            $prasuti_24x7_action_taken = isset($_POST['prasuti_24x7_action_taken']) ? sanitizeInput($conn, $_POST['prasuti_24x7_action_taken']) : '';

            $mofat_arogya_seva_available = (isset($_POST['mofat_arogya_seva_available']) && $_POST['mofat_arogya_seva_available'] == 'yes') ? 'yes' : 'no';
            $mofat_arogya_seva_findings = isset($_POST['mofat_arogya_seva_findings']) ? sanitizeInput($conn, $_POST['mofat_arogya_seva_findings']) : '';
            $mofat_arogya_seva_action_taken = isset($_POST['mofat_arogya_seva_action_taken']) ? sanitizeInput($conn, $_POST['mofat_arogya_seva_action_taken']) : '';
            //End of Section 2


            //Section 3 अंतर्गत व बाह्य स्वच्छता
            $antargat_swachhata_available = (isset($_POST['antargat_swachhata_available']) && $_POST['antargat_swachhata_available'] == 'yes') ? 'yes' : 'no';
            $antargat_swachhata_findings = isset($_POST['antargat_swachhata_findings']) ? sanitizeInput($conn, $_POST['antargat_swachhata_findings']) : '';
            $antargat_swachhata_action_taken = isset($_POST['antargat_swachhata_action_taken']) ? sanitizeInput($conn, $_POST['antargat_swachhata_action_taken']) : '';

            $parisar_swachhata_available = (isset($_POST['parisar_swachhata_available']) && $_POST['parisar_swachhata_available'] == 'yes') ? 'yes' : 'no';
            $parisar_swachhata_findings = isset($_POST['parisar_swachhata_findings']) ? sanitizeInput($conn, $_POST['parisar_swachhata_findings']) : '';
            $parisar_swachhata_action_taken = isset($_POST['parisar_swachhata_action_taken']) ? sanitizeInput($conn, $_POST['parisar_swachhata_action_taken']) : '';

            $prasuti_grih_swachhata_available = (isset($_POST['prasuti_grih_swachhata_available']) && $_POST['prasuti_grih_swachhata_available'] == 'yes') ? 'yes' : 'no';
            $prasuti_grih_swachhata_findings = isset($_POST['prasuti_grih_swachhata_findings']) ? sanitizeInput($conn, $_POST['prasuti_grih_swachhata_findings']) : '';
            $prasuti_grih_swachhata_action_taken = isset($_POST['prasuti_grih_swachhata_action_taken']) ? sanitizeInput($conn, $_POST['prasuti_grih_swachhata_action_taken']) : '';

            $swachhata_sadhane_available = (isset($_POST['swachhata_sadhane_available']) && $_POST['swachhata_sadhane_available'] == 'yes') ? 'yes' : 'no';
            $swachhata_sadhane_findings = isset($_POST['swachhata_sadhane_findings']) ? sanitizeInput($conn, $_POST['swachhata_sadhane_findings']) : '';
            $swachhata_sadhane_action_taken = isset($_POST['swachhata_sadhane_action_taken']) ? sanitizeInput($conn, $_POST['swachhata_sadhane_action_taken']) : '';
            //End of Section 3


            //Section 4 व्यवस्थापन
            $electric_fitting_available = (isset($_POST['electric_fitting_available']) && $_POST['electric_fitting_available'] == 'yes') ? 'yes' : 'no';
            $electric_fitting_findings = isset($_POST['electric_fitting_findings']) ? sanitizeInput($conn, $_POST['electric_fitting_findings']) : '';
            $electric_fitting_action_taken = isset($_POST['electric_fitting_action_taken']) ? sanitizeInput($conn, $_POST['electric_fitting_action_taken']) : '';

            $tada_galanarya_bhinti_available = (isset($_POST['tada_galanarya_bhinti_available']) && $_POST['tada_galanarya_bhinti_available'] == 'yes') ? 'yes' : 'no';
            $tada_galanarya_bhinti_findings = isset($_POST['tada_galanarya_bhinti_findings']) ? sanitizeInput($conn, $_POST['tada_galanarya_bhinti_findings']) : '';
            $tada_galanarya_bhinti_action_taken = isset($_POST['tada_galanarya_bhinti_action_taken']) ? sanitizeInput($conn, $_POST['tada_galanarya_bhinti_action_taken']) : '';

            $darwaje_khidkya_avastha_available = (isset($_POST['darwaje_khidkya_avastha_available']) && $_POST['darwaje_khidkya_avastha_available'] == 'yes') ? 'yes' : 'no';
            $darwaje_khidkya_avastha_findings = isset($_POST['darwaje_khidkya_avastha_findings']) ? sanitizeInput($conn, $_POST['darwaje_khidkya_avastha_findings']) : '';
            $darwaje_khidkya_avastha_action_taken = isset($_POST['darwaje_khidkya_avastha_action_taken']) ? sanitizeInput($conn, $_POST['darwaje_khidkya_avastha_action_taken']) : '';

            $chhat_safsafai_available = (isset($_POST['chhat_safsafai_available']) && $_POST['chhat_safsafai_available'] == 'yes') ? 'yes' : 'no';
            $chhat_safsafai_findings = isset($_POST['chhat_safsafai_findings']) ? sanitizeInput($conn, $_POST['chhat_safsafai_findings']) : '';
            $chhat_safsafai_action_taken = isset($_POST['chhat_safsafai_action_taken']) ? sanitizeInput($conn, $_POST['chhat_safsafai_action_taken']) : '';

            $pani_pipe_fitting_avastha_available = (isset($_POST['pani_pipe_fitting_avastha_available']) && $_POST['pani_pipe_fitting_avastha_available'] == 'yes') ? 'yes' : 'no';
            $pani_pipe_fitting_avastha_findings = isset($_POST['pani_pipe_fitting_avastha_findings']) ? sanitizeInput($conn, $_POST['pani_pipe_fitting_avastha_findings']) : '';
            $pani_pipe_fitting_avastha_action_taken = isset($_POST['pani_pipe_fitting_avastha_action_taken']) ? sanitizeInput($conn, $_POST['pani_pipe_fitting_avastha_action_taken']) : '';
            //End Section 4


            //Section 5
            $khurchi_table_available = (isset($_POST['khurchi_table_available']) && $_POST['khurchi_table_available'] == 'yes') ? 'yes' : 'no';
            $khurchi_table_findings = isset($_POST['khurchi_table_findings']) ? sanitizeInput($conn, $_POST['khurchi_table_findings']) : '';
            $khurchi_table_action_taken = isset($_POST['khurchi_table_action_taken']) ? sanitizeInput($conn, $_POST['khurchi_table_action_taken']) : '';

            $tapasani_table_stool_parda_available = (isset($_POST['tapasani_table_stool_parda_available']) && $_POST['tapasani_table_stool_parda_available'] == 'yes') ? 'yes' : 'no';
            $tapasani_table_stool_parda_findings = isset($_POST['tapasani_table_stool_parda_findings']) ? sanitizeInput($conn, $_POST['tapasani_table_stool_parda_findings']) : '';
            $tapasani_table_stool_parda_action_taken = isset($_POST['tapasani_table_stool_parda_action_taken']) ? sanitizeInput($conn, $_POST['tapasani_table_stool_parda_action_taken']) : '';

            $sansthecha_nakasha_available = (isset($_POST['sansthecha_nakasha_available']) && $_POST['sansthecha_nakasha_available'] == 'yes') ? 'yes' : 'no';
            $sansthecha_nakasha_findings = isset($_POST['sansthecha_nakasha_findings']) ? sanitizeInput($conn, $_POST['sansthecha_nakasha_findings']) : '';
            $sansthecha_nakasha_action_taken = isset($_POST['sansthecha_nakasha_action_taken']) ? sanitizeInput($conn, $_POST['sansthecha_nakasha_action_taken']) : '';

            $arogya_pragati_chart_available = (isset($_POST['arogya_pragati_chart_available']) && $_POST['arogya_pragati_chart_available'] == 'yes') ? 'yes' : 'no';
            $arogya_pragati_chart_findings = isset($_POST['arogya_pragati_chart_findings']) ? sanitizeInput($conn, $_POST['arogya_pragati_chart_findings']) : '';
            $arogya_pragati_chart_action_taken = isset($_POST['arogya_pragati_chart_action_taken']) ? sanitizeInput($conn, $_POST['arogya_pragati_chart_action_taken']) : '';

            $seva_velapatrak_available = (isset($_POST['seva_velapatrak_available']) && $_POST['seva_velapatrak_available'] == 'yes') ? 'yes' : 'no';
            $seva_velapatrak_findings = isset($_POST['seva_velapatrak_findings']) ? sanitizeInput($conn, $_POST['seva_velapatrak_findings']) : '';
            $seva_velapatrak_action_taken = isset($_POST['seva_velapatrak_action_taken']) ? sanitizeInput($conn, $_POST['seva_velapatrak_action_taken']) : '';

            $updated_edd_epd_chart_available = (isset($_POST['updated_edd_epd_chart_available']) && $_POST['updated_edd_epd_chart_available'] == 'yes') ? 'yes' : 'no';
            $updated_edd_epd_chart_findings = isset($_POST['updated_edd_epd_chart_findings']) ? sanitizeInput($conn, $_POST['updated_edd_epd_chart_findings']) : '';
            $updated_edd_epd_chart_action_taken = isset($_POST['updated_edd_epd_chart_action_taken']) ? sanitizeInput($conn, $_POST['updated_edd_epd_chart_action_taken']) : '';

            $pneumonia_sepsis_atisar_protocols_available = (isset($_POST['pneumonia_sepsis_atisar_protocols_available']) && $_POST['pneumonia_sepsis_atisar_protocols_available'] == 'yes') ? 'yes' : 'no';
            $pneumonia_sepsis_atisar_protocols_findings = isset($_POST['pneumonia_sepsis_atisar_protocols_findings']) ? sanitizeInput($conn, $_POST['pneumonia_sepsis_atisar_protocols_findings']) : '';
            $pneumonia_sepsis_atisar_protocols_action_taken = isset($_POST['pneumonia_sepsis_atisar_protocols_action_taken']) ? sanitizeInput($conn, $_POST['pneumonia_sepsis_atisar_protocols_action_taken']) : '';

            $pneumonia_sepsis_atisar_aushadhi_available = (isset($_POST['pneumonia_sepsis_atisar_aushadhi_available']) && $_POST['pneumonia_sepsis_atisar_aushadhi_available'] == 'yes') ? 'yes' : 'no';
            $pneumonia_sepsis_atisar_aushadhi_findings = isset($_POST['pneumonia_sepsis_atisar_aushadhi_findings']) ? sanitizeInput($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_findings']) : '';
            $pneumonia_sepsis_atisar_aushadhi_action_taken = isset($_POST['pneumonia_sepsis_atisar_aushadhi_action_taken']) ? sanitizeInput($conn, $_POST['pneumonia_sepsis_atisar_aushadhi_action_taken']) : '';
            // End of Section 5

            // Prepare and execute the UPDATE query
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
                        status = 'Completed',
                        updated_date = NOW()
                    WHERE id = '$id'";
            
            if ($conn->query($sql) === TRUE) {
                $_SESSION['message'] = "आरोग्य उपकेंद्र तपासणी माहिती यशस्वीरित्या नोंद झाली आहे !";
                $_SESSION['icon'] = "success";
            } else {
                $_SESSION['message'] = "Error: " . $sql . "<br>" . $conn->error;
                $_SESSION['icon'] = "error";
            }


            header("Location: arogya_upakendra_report.php"); // Redirect back to the form page.  Important to redirect AFTER processing the data.
            exit(); // Ensure no further code is executed after the redirect
        } else {
            $_SESSION['message'] = "Error: ID is missing!";
            $_SESSION['icon'] = "error";
            header("Location: arogya_upakendra_report.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Error: Form not submitted!";
        $_SESSION['icon'] = "error";
        header("Location: arogya_upakendra_report.php");
        exit();
    }
} else {
    // Neither submit nor update button was pressed.  This is an error.
    $_SESSION['message'] = "Error: Invalid form submission.";
    $_SESSION['icon'] = "error";
    header("Location: arogya_upakendra_report.php"); // Redirect to the form page
    exit();
}

$conn->close(); // Close the connection after everything is done.
?>