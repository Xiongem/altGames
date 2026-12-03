<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 'On');
ini_set('error_log', '/path/to/php_errors.log');

ob_start();
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php'); 
dbConnect();

$choice = $_POST["choice"];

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
    <div class="qr-code-container">
        <div id="qrcode"></div>
    </div>
    <input type="hidden" id="text" value="https://altjetgames.com/parachute/wordOnline.php?gameID=<?=$gameID?>">
    <script src="https://unpkg.com/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>
    <script>
        $(document).ready(function() {
            generateQR()
        });

        function generateQR() {
            const text = document.getElementById("text").value;

            if (!text) {
                alert("Please enter text or URL");
                return;
            }

            document.getElementById("qrcode").innerHTML = "";

            new QRCode(document.getElementById("qrcode"), {
                text: text,
                width: 200,
                height: 200
            });
        }
    </script>
<?php }