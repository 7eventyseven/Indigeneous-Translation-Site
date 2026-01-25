<?php
// ajax_translate.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include 'db.php';

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$query = trim($_POST['query'] ?? '');
$query = htmlspecialchars($query, ENT_QUOTES);

$targetLang = $_POST['target_language'] ?? 'english';

if (!$query) {
    echo json_encode(['success' => false, 'message' => 'Please enter a word or phrase']);
    exit;
}

// Function to fetch translation from a table
function fetchTranslation($conn, $table, $query) {
    $sql = "SELECT * FROM $table WHERE english=? OR ngas=? OR mwaghwavul=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $query, $query, $query);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res ?: null;
}

// Search translations table
$result = fetchTranslation($conn, 'translations', $query);

// If not found, search approved pending_translations
if (!$result) {
    $result = fetchTranslation($conn, 'pending_translations', $query);
    if ($result && $result['status'] !== 'approved') {
        $result = null;
    }
}

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => "No translation found for <strong>$query</strong>. <a href='contribute.php?word=$query' class='underline text-indigo-600 hover:text-indigo-800'>Add it?</a>"
    ]);
    exit;
}

// Prepare response
$translations = [
    'english' => $result['english'] ?? '',
    'ngas' => $result['ngas'] ?? '',
    'mwaghwavul' => $result['mwaghwavul'] ?? ''
];

$audio = [
    'english' => !empty($result['english_audio']) ? $result['english_audio'] : null,
    'ngas' => !empty($result['ngas_audio']) ? $result['ngas_audio'] : null,
    'mwaghwavul' => !empty($result['mwaghwavul_audio']) ? $result['mwaghwavul_audio'] : null
];

echo json_encode([
    'success' => true,
    'query' => htmlspecialchars($query),
    'translations' => $translations,
    'audio' => $audio
]);
exit;
