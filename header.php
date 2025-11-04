<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CareerBoost</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<header class="bg-indigo-700 text-white p-4 shadow-md">
  <div class="max-w-6xl mx-auto flex justify-between items-center">
    <nav class="space-x-6">
      <a href="index.php" class="hover:underline font-medium">Home</a>
      <a href="browse.php" class="hover:underline font-medium">Browse</a>
      <a href="upload.php" class="hover:underline font-medium">Upload</a>
      <a href="library.php" class="hover:underline font-medium">My Library</a>
      <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="admin.php" class="hover:underline font-medium">Admin</a>
      <?php endif; ?>
    </nav>
    <div class="flex items-center gap-4">
      <span class="font-medium">Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
      <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded text-sm font-medium">Logout</a>
    </div>
  </div>
</header>
<main class="max-w-6xl mx-auto p-6">