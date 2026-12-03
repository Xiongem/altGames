<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = $_POST["gameID"];

$groupID = $_POST["groupID"];

$sql2 = "SELECT * FROM `groups` WHERE `gameID` = $gameID";
    $result2 = $_SESSION["conn"]->query($sql2);
        $point = $result2->fetch_assoc();

        if (isset($point["group1_points"])) {
            $group1_points = $point["group1_points"];
        } else {
            $group1_points = 0;
        }
        if (isset($point["group2_points"])) {
            $group2_points = $point["group2_points"];
        } else {
            $group2_points = 0;
        }
        if (isset($point["group3_points"])) {
            $group3_points = $point["group3_points"];
        } else {
            $group3_points = 0;
        }if (isset($point["group4_points"])) {
            $group4_points = $point["group4_points"];
        } else {
            $group4_points = 0;
        }if (isset($point["group5_points"])) {
            $group5_points = $point["group5_points"];
        } else {
            $group5_points = 0;
        }if (isset($point["group6_points"])) {
            $group6_points = $point["group6_points"];
        } else {
            $group6_points = 0;
        }if (isset($point["group7_points"])) {
            $group7_points = $point["group7_points"];
        } else {
            $group7_points = 0;
        }
            

switch ($groupID) {
    case 1:
        $group1_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group1_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group1_points,
                                    $gameID);
        break;

    case 2:
        $group2_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group2_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group2_points,
                                    $gameID);
        break;

    case 3:
        $group3_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group3_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group3_points,
                                    $gameID);
        break;

    case 4:
        $group4_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group4_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group4_points,
                                    $gameID);
        break;

    case 5:
        $group5_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group5_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group5_points,
                                    $gameID);
        break;

    case 6:
        $group6_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group6_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group6_points,
                                    $gameID);
        break;

    case 7:
        $group7_points++;

        $stmt = $_SESSION["conn"] -> prepare("UPDATE `groups` SET `group7_points` = ? WHERE `gameID` = ?");
            $stmt -> bind_param("ii",
                                    $group7_points,
                                    $gameID);
        break;
}

if ($stmt -> execute() && $stmt -> affected_rows > 0) {
    echo 1;

    exit;
} else {
    // print_r("$stmt -> error");
    echo "GroupID: ".$group1_points. " GameID: ".$gameID;
}