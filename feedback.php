<?php // feedback.php
session_start(); require 'db.php';
if(!isset($_SESSION['user'])|| $_SERVER['REQUEST_METHOD']!=='POST') {header('Location: browse.php'); exit;}
$u=$_SESSION['user']['id']; $f=(int)$_POST['file_id'];
$c=trim($_POST['comment']); $r=(int)$_POST['rating'];
if($r>=1&&$r<=5&&$c){
  $stmt=$conn->prepare("INSERT INTO feedback(user_id,file_id,comment,rating)VALUES(?,?,?,?)");
  $stmt->bind_param('iisi',$u,$f,$c,$r); $stmt->execute();
}
header('Location: browse.php'); exit;
?>