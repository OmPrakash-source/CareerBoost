<?php
// download.php
session_start();
require 'db.php';

if (!isset($_SESSION['user']) || !($id = (int)$_GET['id'])) {
    header('Location: login.php');
    exit;
}

// === 1. Get file path safely ===
$stmt = $conn->prepare("SELECT filename FROM files WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($path);
$stmt->fetch();

// === 2. CRITICAL: Free the result before next query ===
$stmt->free_result();  // This fixes "Commands out of sync"

if ($path && file_exists($path)) {
    // === 3. Increment download count ===
    $update = $conn->prepare("UPDATE files SET downloads = downloads + 1 WHERE id = ?");
    $update->bind_param('i', $id);
    $update->execute();
    $update->close(); // Optional: good practice

    // === 4. Send file ===
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($path) . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

echo 'File not found.';
?>