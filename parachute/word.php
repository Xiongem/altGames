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
    <title>Parachute Word</title>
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
    <div class="choice-wrapper" id="choiceWrapper">
        <div class="choice-content">
            <div class="choice">
                <h2>Playing in person?</h2>
                <div class="pushable" onclick="showChoice('inPerson')">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front">Click Here</span>
                </div>
            </div>
            <div class="choice">
                <h2>Playing online?</h2>
                <div class="pushable" onclick="showChoice('online')">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front">Click Me</span>
                </div>
            </div>
        </div>
    </div>
    <!--//! AJAX CREATE HTML BELOW -->
    <div class="para-wrapper" id="choice"></div>
    <script>
        function showChoice(choice) {
            $("#choiceWrapper").hide();

            var gameID = <?=$gameID?>

            $.ajax({
                url: "php/showChoice.php",
                method: "post",
                data: {choice:choice,
                    gameID:gameID},
                success:function(result) {
                    $("#choice").html(result);
                }
            })
        }
        $('#words').on('input', function() {
            var c = this.selectionStart,
                r = /[^a-z0-9_ ]/gi,
                v = $(this).val();
            if(r.test(v)) {
                $(this).val(v.replace(r, ''));
                c--;
            }
            this.setSelectionRange(c, c);
        });
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>