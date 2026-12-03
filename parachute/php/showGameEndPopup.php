<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$gameID = $_POST["gameID"];

$winLose = $_POST["winLose"];

if (isset($_POST["groupID"])) {
    $groupID = $_POST["groupID"];
}
if (isset($_POST["groupName"])) {
    $groupName = $_POST["groupName"];
}


if ($winLose == 2) { ?> 
<!--//? Filled out all the letters but no one guessed the correct word -->
    <h1>No one Guessed the word in time</h1>
    <p>Better luck next time</p>
    <div class="button-wrapper">
        <div class="pushable" onclick="showRestartPopup()">
            <span class="shadow"></span>
            <span class="edge"></span>
            <span class="front">Play Again?</span>
        </div>
    </div>
<?php } elseif ($winLose == 1) { ?>
<!--//? A group guessed the correct word -->
    <h1>You Win!</h1>
    <p>Group <u><?=$groupName?></u> gets the point!</p>
    <div class="button-wrapper">
        <div class="pushable" onclick="updatePoints(<?=$gameID?>, <?=$groupID?>)">
            <span class="shadow"></span>
            <span class="edge"></span>
            <span class="front">Play Again?</span>
        </div>
    </div>
<?php } elseif ($winLose == 0) { ?>
<!--//? Players made too many wrong guesses and have lost -->
    <h1>You guessed wrong too many times...</h1>
    <p>Better luck next time</p>
    <div class="button-wrapper">
        <div class="pushable" onclick="showRestartPopup()">
            <span class="shadow"></span>
            <span class="edge"></span>
            <span class="front">Play Again?</span>
        </div>
    </div>
<?php } else { ?>
    <h2>Something went wrong. Please try again.</h2>
<?php }