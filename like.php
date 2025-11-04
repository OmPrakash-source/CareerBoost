<?php // like.php
session_start(); require 'db.php';
if(!isset($_SESSION['user'])|| !($id=(int)$_GET['id'])) {header('Location: login.php'); exit;}
$u=$_SESSION['user']['id'];
$stmt=$conn->prepare("SELECT 1 FROM likes WHERE user_id=? AND file_id=?");
$stmt->bind_param('ii',$u,$id); $stmt->execute(); $stmt->store_result();
if($stmt->num_rows==0){
  $conn->query("UPDATE files SET likes=likes+1 WHERE id=$id");
  $ins=$conn->prepare("INSERT INTO likes(user_id,file_id)VALUES(?,?)");
  $ins->bind_param('ii',$u,$id); $ins->execute();
}
header('Location: browse.php'); exit;
?>