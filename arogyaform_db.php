<?php
session_start();

include("include/conn.php"); // Your database connection file
include("include/sweetAlert.php"); // Include SweetAlert (if you're using it)


// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $upkendra_sankhya = mysqli_real_escape_string($conn, $_POST["upkendra_sankhya"]);
    $gavanchi_sankhya = mysqli_real_escape_string($conn, $_POST["gavanchi_sankhya"]);
    $HealthCenterAvailability247 = mysqli_real_escape_string($conn, $_POST["HealthCenterAvailability247"]);
    $HealthCenterAvailabilityIPHS = mysqli_real_escape_string($conn, $_POST["HealthCenterAvailabilityIPHS"]);
    $RKS_Sthapan = mysqli_real_escape_string($conn, $_POST["RKS_Sthapan"]);
    $RKS_Nondani = mysqli_real_escape_string($conn, $_POST["RKS_Nondani"]);
    $RKS_Sabha_Niyamit = mysqli_real_escape_string($conn, $_POST["RKS_Sabha_Niyamit"]);
    $RKS_Ekun_Sabha = mysqli_real_escape_string($conn, $_POST["RKS_Ekun_Sabha"]);
    $Executive_Meetings = mysqli_real_escape_string($conn, $_POST["Executive_Meetings"]);
    $Government_Meetings = mysqli_real_escape_string($conn, $_POST["Government_Meetings"]);
    $bahya_parisara_swachata = mysqli_real_escape_string($conn, $_POST["bahya_parisara_swachata"]);
    $vruksharopan = mysqli_real_escape_string($conn, $_POST["vruksharopan"]);
    $biomedical_waste_vyavastha = mysqli_real_escape_string($conn, $_POST["biomedical_waste_vyavastha"]);
    $pani_purvatha = mysqli_real_escape_string($conn, $_POST["pani_purvatha"]);
    $vidyut_purvatha = mysqli_real_escape_string($conn, $_POST["vidyut_purvatha"]);
    $vahan_chalu = mysqli_real_escape_string($conn, $_POST["vahan_chalu"]);
    $aushadhancha_satha = mysqli_real_escape_string($conn, $_POST["aushadhancha_satha"]);
    $vaidyakiya_adhikari_opd = mysqli_real_escape_string($conn, $_POST["vaidyakiya_adhikari_opd"]);
    $lasikaran_divas = mysqli_real_escape_string($conn, $_POST["lasikaran_divas"]);
    $mahiti_adhikar_board = mysqli_real_escape_string($conn, $_POST["mahiti_adhikar_board"]);
    $sanrakshak_bhint = mysqli_real_escape_string($conn, $_POST["sanrakshak_bhint"]);
    $lokseva_hakk_board = mysqli_real_escape_string($conn, $_POST["lokseva_hakk_board"]);
    $vai_opd_diwas = mysqli_real_escape_string($conn, $_POST["vai_opd_diwas"]);
    $saha_rashtriya_aarogya = mysqli_real_escape_string($conn, $_POST["saha_rashtriya_aarogya"]);
    $rugnansathi_waiting = mysqli_real_escape_string($conn, $_POST["rugnansathi_waiting"]);
    $delivery_kit = mysqli_real_escape_string($conn, $_POST["delivery_kit"]);
    $baby_weight_machine = mysqli_real_escape_string($conn, $_POST["baby_weight_machine"]);
    $cot_bed = mysqli_real_escape_string($conn, $_POST["cot_bed"]);
    $prasuti_kakshat_protocol = mysqli_real_escape_string($conn, $_POST["prasuti_kakshat_protocol"]);
    $emergency_tray = mysqli_real_escape_string($conn, $_POST["emergency_tray"]);
    $adi_sirinj = mysqli_real_escape_string($conn, $_POST["adi_sirinj"]);
    $rugnana_kespaper = mysqli_real_escape_string($conn, $_POST["rugnana_kespaper"]);
    $baherun_aushadhi = mysqli_real_escape_string($conn, $_POST["baherun_aushadhi"]);
    $daily_expenditure = mysqli_real_escape_string($conn, $_POST["daily_expenditure"]);
    $kespaper_opd_fee = mysqli_real_escape_string($conn, $_POST["kespaper_opd_fee"]);
    $weight_machine_bp = mysqli_real_escape_string($conn, $_POST["weight_machine_bp"]);
    $delivery_room_swachata = mysqli_real_escape_string($conn, $_POST["delivery_room_swachata"]);
    $karmachari_ganveshat = mysqli_real_escape_string($conn, $_POST["karmachari_ganveshat"]);
    $iec_material = mysqli_real_escape_string($conn, $_POST["iec_material"]);
    $arv_asv_satha = mysqli_real_escape_string($conn, $_POST["arv_asv_satha"]);
    $ort_corner = mysqli_real_escape_string($conn, $_POST["ort_corner"]);
    $pani_namune_tapasani = mysqli_real_escape_string($conn, $_POST["pani_namune_tapasani"]);
    $opd_sankhya = mysqli_real_escape_string($conn, $_POST["opd_sankhya"]);
    $ipd_sankhya = mysqli_real_escape_string($conn, $_POST["ipd_sankhya"]);
    $delivery_sankhya = mysqli_real_escape_string($conn, $_POST["delivery_sankhya"]);
    $kutumb_kalyan_shasrkriya = mysqli_real_escape_string($conn, $_POST["kutumb_kalyan_shasrkriya"]);
    $referral_sankhya = mysqli_real_escape_string($conn, $_POST["referral_sankhya"]);
    $takraar_pustika = mysqli_real_escape_string($conn, $_POST["takraar_pustika"]);
    $rugnanchya_natewaikansathi_suvidha = mysqli_real_escape_string($conn, $_POST["rugnanchya_natewaikansathi_suvidha"]);
    $parisarat_sathichya_aajarancha_pradurbhav = mysqli_real_escape_string($conn, $_POST["parisarat_sathichya_aajarancha_pradurbhav"]);
    $mata_mrutyu_sandarbh = mysqli_real_escape_string($conn, $_POST["mata_mrutyu_sandarbh"]);
    $taas_atyavashyak_seva = mysqli_real_escape_string($conn, $_POST["24_taas_atyavashyak_seva"]);
    $paa_kendra_adiadchani = mysqli_real_escape_string($conn, $_POST["paa_kendra_adiadchani"]);
    $paa_kendramadhye_nikami_vastu = mysqli_real_escape_string($conn, $_POST["paa_kendramadhye_nikami_vastu"]);
    $vaia_karmachari_atyavashyak_seva = mysqli_real_escape_string($conn, $_POST["vaia_karmachari_atyavashyak_seva"]);
    $prashikshan_aavashyak_karmcharyache_naav = mysqli_real_escape_string($conn, $_POST["prashikshan_aavashyak_karmcharyache_naav"]);
    $drinking_water = mysqli_real_escape_string($conn, $_POST["drinking_water"]);
    $telephone = mysqli_real_escape_string($conn, $_POST["telephone"]);
    $generator_inverter = mysqli_real_escape_string($conn, $_POST["generator_inverter"]);
    $vehicle = mysqli_real_escape_string($conn, $_POST["vehicle"]);
    $computer_internet = mysqli_real_escape_string($conn, $_POST["computer_internet"]);
    $solar_water_heater = mysqli_real_escape_string($conn, $_POST["solar_water_heater"]);

    // 2. Construct the SQL Query

    $sql = "UPDATE `arogya_kendra_visit` SET 
    `upkendra_sankhya` = '$upkendra_sankhya',
    `gavanchi_sankhya` = '$gavanchi_sankhya',
    `HealthCenterAvailability247` = '$HealthCenterAvailability247',
    `HealthCenterAvailabilityIPHS` = '$HealthCenterAvailabilityIPHS',
    `RKS_Sthapan` = '$RKS_Sthapan',
    `RKS_Nondani` = '$RKS_Nondani',
    `RKS_Sabha_Niyamit` = '$RKS_Sabha_Niyamit',
    `RKS_Ekun_Sabha` = '$RKS_Ekun_Sabha',
    `Executive_Meetings` = '$Executive_Meetings',
    `Government_Meetings` = '$Government_Meetings',
    `bahya_parisara_swachata` = '$bahya_parisara_swachata',
    `vruksharopan` = '$vruksharopan',
    `biomedical_waste_vyavastha` = '$biomedical_waste_vyavastha',
    `pani_purvatha` = '$pani_purvatha',
    `vidyut_purvatha` = '$vidyut_purvatha',
    `vahan_chalu` = '$vahan_chalu',
    `aushadhancha_satha` = '$aushadhancha_satha',
    `vaidyakiya_adhikari_opd` = '$vaidyakiya_adhikari_opd',
    `lasikaran_divas` = '$lasikaran_divas',
    `mahiti_adhikar_board` = '$mahiti_adhikar_board',
    `sanrakshak_bhint` = '$sanrakshak_bhint',
    `lokseva_hakk_board` = '$lokseva_hakk_board',
    `vai_opd_diwas` = '$vai_opd_diwas',
    `saha_rashtriya_aarogya` = '$saha_rashtriya_aarogya',
    `rugnansathi_waiting` = '$rugnansathi_waiting',
    `delivery_kit` = '$delivery_kit',
    `baby_weight_machine` = '$baby_weight_machine',
    `cot_bed` = '$cot_bed',
    `prasuti_kakshat_protocol` = '$prasuti_kakshat_protocol',
    `emergency_tray` = '$emergency_tray',
    `adi_sirinj` = '$adi_sirinj',
    `rugnana_kespaper` = '$rugnana_kespaper',
    `baherun_aushadhi` = '$baherun_aushadhi',
    `daily_expenditure` = '$daily_expenditure',
    `kespaper_opd_fee` = '$kespaper_opd_fee',
    `weight_machine_bp` = '$weight_machine_bp',
    `delivery_room_swachata` = '$delivery_room_swachata',
    `karmachari_ganveshat` = '$karmachari_ganveshat',
    `iec_material` = '$iec_material',
    `arv_asv_satha` = '$arv_asv_satha',
    `ort_corner` = '$ort_corner',
    `pani_namune_tapasani` = '$pani_namune_tapasani',
    `opd_sankhya` = '$opd_sankhya',
    `ipd_sankhya` = '$ipd_sankhya',
    `delivery_sankhya` = '$delivery_sankhya',
    `kutumb_kalyan_shasrkriya` = '$kutumb_kalyan_shasrkriya',
    `referral_sankhya` = '$referral_sankhya',
    `takraar_pustika` = '$takraar_pustika',
    `rugnanchya_natewaikansathi_suvidha` = '$rugnanchya_natewaikansathi_suvidha',
    `parisarat_sathichya_aajarancha_pradurbhav` = '$parisarat_sathichya_aajarancha_pradurbhav',
    `mata_mrutyu_sandarbh` = '$mata_mrutyu_sandarbh',
    `24_taas_atyavashyak_seva` = '$taas_atyavashyak_seva',
    `paa_kendra_adiadchani` = '$paa_kendra_adiadchani',
    `paa_kendramadhye_nikami_vastu` = '$paa_kendramadhye_nikami_vastu',
    `vaia_karmachari_atyavashyak_seva` = '$vaia_karmachari_atyavashyak_seva',
    `prashikshan_aavashyak_karmcharyache_naav` = '$prashikshan_aavashyak_karmcharyache_naav',
    `drinking_water` = '$drinking_water',
    `telephone` = '$telephone',
    `generator_inverter` = '$generator_inverter',
    `vehicle` = '$vehicle',
    `computer_internet` = '$computer_internet',
    `solar_water_heater` = '$solar_water_heater'
WHERE id = '$id'";


    // 3. Execute the Query
    if (mysqli_query($conn, $sql)) {
        // Success!
        // You can redirect or display a success message.
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Data saved successfully.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(function() {
                    window.location = 'arogyaform2.php';
                });
              </script>";
    } else {
        // Error!
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error saving data: " . mysqli_error($conn) . "',
                });
              </script>";
    }

    // Close the database connection
    mysqli_close($conn);

} else {
    // If the form wasn't submitted properly, redirect or show an error.
    echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: 'This page should only be accessed after form submission.',
            }).then(function() {
                window.location = 'arogyaform2.php'; // Replace with your form page
            });
          </script>";
}
?>