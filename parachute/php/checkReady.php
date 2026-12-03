<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = $_POST["gameID"];

$sql = "SELECT `ready` FROM `games` WHERE `gameID` = $gameID";
    $result = $_SESSION["conn"]->query($sql);
        $ready = $result->fetch_assoc();

$status = $ready["ready"];

echo $status;