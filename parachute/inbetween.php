<?php
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$gameID = $_GET["gameID"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="ALT JET Games"> 
    <meta property="og:description" content="In class games and activities for ALTs."> 
    <meta property="og:image" content=""> 
    <meta property="og:url" content="">
    <title>Parachute In Between</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/word.css">
    <link rel="website icon" type="webp" href="../images/favicon.webp">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src=
"https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js">
    </script>
</head>
<body>
    <?= makeNav() ?>
    <div class="para-wrapper">
        <div class="para-title-wrapper">
            <h1 class="para-title">Word(s) set and ready!</h1>
        </div>
        <div class="choice-wrapper" id="choiceWrapper">
            <div class="choice-content">
                <div class="choice">
                    <h2>Begin Game?</h2>
                    <div class="pushable" onclick="onclick="window.location.href='/parachute/play.php?gameID=<?=$gameID?>'">
                        <span class="shadow"></span>
                        <span class="edge"></span>
                        <span class="front">Click Here</span>
                    </div>
                </div>
                <div class="choice">
                    <h2>Only Choosing the Word?</h2>
                    <p>Your job is done. You can now close this web page!</p>
                </div>
            </div>
        </div>
    </div>

<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>