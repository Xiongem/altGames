<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = $_POST["gameID"];

$stmt = $_SESSION["conn"] -> prepare("UPDATE `games` SET `ready` = 0 WHERE `gameID` = ?");
    $stmt -> bind_param("i",
                            $gameID);

if ($stmt -> execute() && $stmt -> affected_rows > 0) {
    header("Location: /parachute/play.php?gameID=$gameID");

    exit;
} else {
    die("failed to update ready status");
}