<?php
$conn = new mysqli('localhost','root','','career_platform');
$conn->set_charset('utf8mb4');
if($conn->connect_error) die('DB error');