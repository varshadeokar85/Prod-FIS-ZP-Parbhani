<?php
// Set header FIRST
header('Content-Type: application/json; charset=utf-8');

// Include the database connection file.
// Assumes 'include/conn.php' creates a mysqli connection object $conn and sets charset.
include('include/conn.php');

// --- Data Fetching Logic ---
$outputData = [];
$errorMessages = [];

// Check if the connection variable exists and is valid
if (!isset($conn) || !$conn instanceof mysqli) {
    echo json_encode(["error" => "Database connection failed. Check include/conn.php."]);
    exit();
}

// Check connection status
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection error reported: " . $conn->connect_error]);
    exit();
}


// --- Fetch Taluka Filter from GET Request ---
$talukaFilter = isset($_GET['taluka']) ? trim($_GET['taluka']) : '';
$useTalukaFilter = !empty($talukaFilter);

// Define the fields to query and their corresponding display names (mapped from image/columns)
// Using shortened labels where necessary for chart readability
$fields = [
    // DB Column Name                               => Shortened Display Name (Marathi)
    'card_distribution_info_available'            => "कार्ड वाटप माहिती (गट/वर्ग निहाय)",
    'card_conversion_info_available'              => "लाल व पिवळे कार्ड रूपांतर",
    'sathrog_udrek_mahit_5yr_available'           => "५ वर्षांतील साथरोग उद्रेक माहिती",
    'specific_sathrog_mahit_available'            => "विशिष्ट साथरोग माहिती (गाव/वर्ग निहाय)",
    'pani_srot_mahit_available'                   => "पाणी स्त्रोता बाबत (सद्य स्थिती)",
    'pani_shuddhikaran_register_patra_available'  => "पाणी शुध्दीकरणाबाबत रजिस्टर/पत्रव्यवहार",
    'pani_namune_register_available'              => "पाणी नमुने पाठवण्याचे रजिस्टर (उपकेंद्र/गाव)",
    'hq_pani_namune_record_available'             => "मुख्यालय पाणी नमुने पाठवल्याचे रेकॉर्ड",
    'tanker_purification_record_available'        => "टँकरद्वारे पाणी पुरवठा शुद्धीकरण रेकॉर्ड",
    'tcl_availability_record_available'           => "गाव निहाय टि.सी.एल. उपलब्धता",
    'tcl_purchase_record_available'               => "टि.सी.एल. खरेदी रेकॉर्ड",
    'tanker_sample_record_available'              => "टँकर नमुना पाठवण्याचे रेकॉर्ड", // Label based on column name context
    'low_chlorine_villages_record_available'      => "<२०% क्लोरीन असलेली गाव माहिती",
    'dansh_report_available'                      => "दंश अहवाल (श्वान, सर्प, विंचू इ.)",
    'salt_stool_sample_record_available'          => "मिठ/शेंब नमुना रेकॉर्ड",
    'vhsnc_meeting_record_available'              => "ग्राम आरोग्य समिती बैठक रेकॉर्ड",
    'purification_chemicals_available'            => "शुध्दीकरण औषधी उपलब्धता",
    'sathrog_kit_ort_corner_available'            => "साथरोग किट / ORT कॉर्नर",
    'water_purification_training_record_available'=> "पाणी शुद्धीकरण प्रशिक्षण इतिवृत्त"
];


$tableName = 'health_subcenter_inspection'; // Your table name

foreach ($fields as $dbColumn => $displayName) {
    // Basic check to prevent SQL injection via column names
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbColumn)) {
         $errorMessages[] = "Invalid column name detected: " . htmlspecialchars($dbColumn);
         continue; // Skip this field
    }

    // Query to count 'Yes' and 'No' for the current column
    // Assumes DB stores 'Yes'/'No' (case-sensitive comparison might depend on DB collation)
    $sql = "SELECT
                SUM(CASE WHEN `$dbColumn` = 'Yes' THEN 1 ELSE 0 END) as yes_count,
                SUM(CASE WHEN `$dbColumn` = 'No'  THEN 1 ELSE 0 END) as no_count
            FROM `$tableName`"; // Use backticks

if ($useTalukaFilter) {
    $sql .= " WHERE `taluka` = ?";
}

$stmt = $conn->prepare($sql);

if ($stmt) {
    if ($useTalukaFilter) {
        $stmt->bind_param("s", $talukaFilter);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $outputData[] = [
            $displayName,
            (int)$row['yes_count'],
            (int)$row['no_count']
        ];
    } else {
        $outputData[] = [$displayName, 0, 0];
    }

    $stmt->close();
} else {
    $errorMessages[] = "Query error for '$displayName'. " . $conn->error;
    $outputData[] = [$displayName, 0, 0];
}
}

// --- Output JSON ---
if (!empty($errorMessages) && !empty($outputData)) {
echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
} elseif (!empty($errorMessages)) {
echo json_encode(["error" => "Errors occurred during data retrieval.", "details" => $errorMessages]);
} elseif (empty($outputData) && empty($errorMessages)) {
echo json_encode([], JSON_UNESCAPED_UNICODE);
} else {
echo json_encode($outputData, JSON_UNESCAPED_UNICODE);
}
?>