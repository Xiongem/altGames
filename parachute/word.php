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
    <link rel="website icon" type="webp" href="../images/favicon.webp">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <?= makeNav() ?>
    <div class="para-wrapper">
        <div class="para-title-wrapper">
            <h1 class="para-title">Enter Words:</h1>
        </div>
    
        <form action="php/process-word.php" method="post" class="content-wrapper">
            <input type="hidden" name="gameID" value="<?=$gameID?>">
            <input type="text" id="words" name="words" maxlength="20" placeholder="Ex: pencil">
            <div class="button-wrapper">
                <button class="pushable" type="submit" id="submitBtn">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front">Start!</span>
                </button>
            </div>
        </form>
    </div>
    <script>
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