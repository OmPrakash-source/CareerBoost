<?php
session_start(); require 'db.php';
if(!isset($_SESSION['user'])||$_SESSION['user']['role']!=='admin'||!isset($_GET['type'])||!isset($_GET['id'])) {header('Location: admin.php'); exit;}
$id=(int)$_GET['id']; $type=$_GET['type'];

if($type==='resource'){
  $f=$conn->query("SELECT filename,cover_image FROM files WHERE id=$id")->fetch_assoc();
  foreach(['filename','cover_image'] as $k) if($f[$k] && file_exists($f[$k])) unlink($f[$k]);
  $conn->query("DELETE FROM files WHERE id=$id");
  $conn->query("DELETE FROM likes WHERE file_id=$id");
  $conn->query("DELETE FROM feedback WHERE file_id=$id");
}elseif($type==='user' && $id!=$_SESSION['user']['id']){
  $fs=$conn->query("SELECT filename,cover_image FROM files WHERE user_id=$id");
  while($f=$fs->fetch_assoc()) foreach(['filename','cover_image'] as $k) if($f[$k] && file_exists($f[$k])) unlink($f[$k]);
  $conn->query("DELETE FROM files WHERE user_id=$id");
  $conn->query("DELETE FROM likes WHERE user_id=$id");
  $conn->query("DELETE FROM feedback WHERE user_id=$id");
  $conn->query("DELETE FROM users WHERE id=$id");
}
header('Location: admin.php'); exit;
?>