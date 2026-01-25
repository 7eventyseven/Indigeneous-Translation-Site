<?php
session_start();
include '../db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit();
}

$id = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$id || !$action) {
    echo json_encode(['success'=>false,'message'=>'Invalid request']);
    exit();
}

// Fetch the pending record
$stmt = $conn->prepare("SELECT * FROM pending_translations WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    echo json_encode(['success'=>false,'message'=>'Record not found']);
    exit();
}

if ($action==='approve') {
    $english = $_POST['english'] ?? $row['english'];
    $ngas = $_POST['ngas'] ?? $row['ngas'];
    $mwaghwavul = $_POST['mwaghwavul'] ?? $row['mwaghwavul'];

    $audioFields = ['english_audio','ngas_audio','mwaghwavul_audio'];
    $uploads = [];

    foreach($audioFields as $field){
        if (isset($_FILES[$field]) && $_FILES[$field]['tmp_name']){
            $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
            $targetDir = "../uploads/audio/";
            if(!is_dir($targetDir)) mkdir($targetDir,0777,true);
            $filename = $field.'_'.$id.'_'.time().'.'.$ext;
            $targetFile = $targetDir.$filename;
            if (move_uploaded_file($_FILES[$field]['tmp_name'], $targetFile)){
                $uploads[$field] = "uploads/audio/$filename";
            }
        } else {
            $uploads[$field] = $row[$field]; // keep existing audio
        }
    }

    $stmt2 = $conn->prepare("INSERT INTO translations 
        (english, ngas, mwaghwavul, english_audio, ngas_audio, mwaghwavul_audio) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("ssssss",$english,$ngas,$mwaghwavul,$uploads['english_audio'],$uploads['ngas_audio'],$uploads['mwaghwavul_audio']);
    $stmt2->execute();

    $stmt3 = $conn->prepare("DELETE FROM pending_translations WHERE id=?");
    $stmt3->bind_param("i",$id);
    $stmt3->execute();

    echo json_encode(['success'=>true,'message'=>'Translation approved successfully']);
    exit();
}

if ($action==='reject'){
    $stmt = $conn->prepare("UPDATE pending_translations SET status='rejected' WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    echo json_encode(['success'=>true,'message'=>'Translation rejected']);
    exit();
}

echo json_encode(['success'=>false,'message'=>'Unknown action']);
?>
