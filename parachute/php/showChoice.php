<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$choice = $_POST["choice"];
$gameID = $_POST["gameID"];

if ($choice == "inPerson") { ?>
    <div class="para-title-wrapper">
        <h1 class="para-title">Enter words for others to guess:</h1>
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
<?php } elseif ($choice == "online") { ?>
    <div class="para-title-wrapper">
        <h2 class="para-title">Scan the QR code below</h2>
    </div>
    <div class="qr-wrapper">
        <ion-icon size="large" name="caret-down-outline" id="open" onclick="showQRCode()"></ion-icon>
        <ion-icon size="large" name="caret-down-outline" id="close" onclick="closeQRCode()"></ion-icon>
        <div class="qr-code-container" id="qrCode">
            <div class="sqrcode"></div>
            <div class="qrcode"></div>
        </div>
    </div>
    <h2>Or click this link:</h2>
    <a href="https://altjetgames.com/parachute/wordOnline.php?gameID=<?=$gameID?>"><h1>Start!</h1></a>
    <input class="hide" type="url" id="text" value="https://altjetgames.com/parachute/wordOnline.php?gameID=<?=$gameID?>">

    <div class="button-wrapper space" id="begin">
        <h1 id="button">
            Words have been entered!
            <br>
            Press the button below to begin the game!
        </h1>
        <button class="pushable" onclick="startGame()">
            <span class="shadow"></span>
            <span class="edge"></span>
            <span class="front">Start!</span>
        </button>
    </div>

    <script>
        $(document).ready(function() {
            generateQr();
            setTimeout(checkReady, 5000);
        });

        

        // Script.js
        // create a new QRCode instance
        let qrcode = new QRCode(
            document.querySelector(".qrcode")
        );
        // Initial QR code generation
        // with a default message
        qrcode.makeCode("Why did you scan me?");
        // Function to generate QR
        // code based on user input
        function generateQr() {
            if (
                document.querySelector("input")
                    .value === "" ||
                document.querySelector("input")
                    .value === " ") {
                alert(
                    "Input Field Can not be blank!"
                );} 
            else {
                qrcode.makeCode(
                    document.querySelector(
                        "input"
                    ).value);
        }}

        function showQRCode() {
            $("#qrCode").css("display", "flex");
            $("#close").css("display", "block");
            $("#open").css("display", "none");
        }

        function closeQRCode() {
            $("#qrCode").css("display", "none");
            $("#close").css("display", "none");
            $("#open").css("display", "block");
        }

        function checkReady() {
            var gameID = <?=$gameID?>;

            $.ajax({
                url: "php/checkReady.php",
                method: "post",
                data: {gameID:gameID},
                success:function(result) {
                    if (result == 1) {
                        $("#begin").css("display", "flex");
                    }
                }
            })
            setTimeout(checkReady, 5000);
        }

        function startGame() {
            var gameID = <?=$gameID?>;

            $.ajax({
                url: "php/resetReady.php",
                method: "post",
                data: {gameID:gameID},
                success: function(result) {
                    if (result == 1) {
                        window.location.href='/parachute/play.php?gameID=<?=$gameID?>';
                    } else {
                        console.log("something went wrong");
                        
                    }
                }
            })
        }
    </script>
    <!-- <script src="https://unpkg.com/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script> -->
<?php }