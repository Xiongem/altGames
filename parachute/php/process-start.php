<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = rand(1000,9999);
$created = date("Y-m-d H:i:s",time());
$expire = date("Y-m-d H:i:s",time() + 60 * 60);

$groupNumber = $_POST["groupNumber"];
$groupNames = $_POST["groupName"];

//if the number of groups is more than one, separate group names with commas
if ($groupNames > 1) {
    $insertGroupNames = implode(",", $groupNames);
}

$stmt1 = $_SESSION["conn"] -> prepare("INSERT INTO `games` (gameID, 
                                                            created, 
                                                            expiration,
                                                            `group_number`,
                                                            `groups`)
                                                    VALUES (?, ?, ?, ?, ?)");
    $stmt1 -> bind_param("issis",
                                $gameID,
                                $created,
                                $expire,
                                $groupNumber,
                                $insertGroupNames);

if ($stmt1 -> execute() && $stmt1 -> affected_rows > 0) {
    // switch ($groupNumber) {
    //     case 1:
    //         $stmt2 = $_SESSION["conn"] -> prepare("INSERT INTO `groups` (gameID,
    //                                                                     `group1_name`)
    //                                                     VALUES (?, ?)");
    //         break;
        
    //     default:
    //         # code...
    //         break;
    // }
    

    header("Location: /parachute/word.php?gameID=$gameID");
    exit;
} else {
    die("failed to insert game info");
}