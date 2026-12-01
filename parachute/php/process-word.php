<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = $_POST["gameID"];


$words = str_replace(" ", ",", $_POST["words"]);
$insertWords = preg_replace('/\s+/', '_', $words);

echo $insertWords;