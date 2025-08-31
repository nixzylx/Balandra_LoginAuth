<?php 
require 'database.php';
require 'auth.php';

$db = (new Database())->connect();
$auth = new Auth($db);

$message = "";

$auth->logout();
header("Location: login.php");
exit;
?>