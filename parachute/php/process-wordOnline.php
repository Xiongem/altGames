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
$insertWords = strtolower($words);

$stmt = $_SESSION["conn"] -> prepare("UPDATE `games` SET `words` = ?, `ready` = 1 WHERE `gameID` = ?");
    $stmt -> bind_param("si",
                            $insertWords,
                            $gameID);

if ($stmt -> execute() && $stmt -> affected_rows > 0) {
    header("Location: /parachute/inbetween.php?gameID=$gameID");

    exit;
} else {
    die("failed to update game words");
}