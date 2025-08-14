<?php
session_start();
$hora = date('H:i');
$session_id = session_id();
$token = hash('sha256', $hora.$session_id);
 
$_SESSION['token'] = $token;
 
echo $_SESSION['token'];

$rest = substr($token, -6);

echo '<br>';

echo $rest;

?>