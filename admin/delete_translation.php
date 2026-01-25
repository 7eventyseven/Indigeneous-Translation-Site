<?php
session_start();
include '../db.php';

// ✅ Protect page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get translation ID
if (!isset($_GET['id'])) {
    header("Location: manage_translations.php");
    exit();
}

$id = intval($_GET['id']);

// Optional: move audio files to backup folder before deleting
$translation = $conn->query("SELECT * FROM translations WHERE id = $id")->fetch_assoc();
if ($translation) {
    $audioFields = ['english_audio', 'ngas_audio', 'mwaghwavul_audio'];
    $backupDir = "../backup_audios/";
    if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

    foreach ($audioFields as $field) {
        if (!empty($translation[$field]) && file_exists("../" . $translation[$field])) {
            $fileName = basename($translation[$field]);
            rename("../" . $translation[$field], $backupDir . $fileName);
        }
    }

    // Delete translation from database
    $stmt = $conn->prepare("DELETE FROM translations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redirect back
header("Location: manage_translations.php");
exit();
?>
