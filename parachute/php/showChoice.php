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
        <div class="qr-code"></div>
    </div>
    <input type="hidden" id="input_text" value="https://altjetgames.com/parachute/wordOnline.php?gameID=<?= $gameID ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        let qr_code_element = document.querySelector(".qr-code");

        $(document).ready(function() {
            let user_input = document.querySelector("#input_text");
            if (user_input.value != "") {
                if (qr_code_element.childElementCount == 0) {
                generate(user_input);
                } else {
                qr_code_element.innerHTML = "";
                generate(user_input);
                }
            } else {
                console.log("not valid input");
                qr_code_element.style = "display: none";
            }
        });

        function generate(user_input) {
            qr_code_element.style = "";

            let qrcode = new QRCode(qr_code_element, {
                text: `${user_input.value}`,
                width: 180, //128
                height: 180,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            let download = document.createElement("button");
            qr_code_element.appendChild(download);

            let download_link = document.createElement("a");
            download_link.setAttribute("download", "qr_code.png");
            download_link.innerHTML = `Download`;

            download.appendChild(download_link);

            let qr_code_img = document.querySelector(".qr-code img");
            let qr_code_canvas = document.querySelector("canvas");

            if (qr_code_img.getAttribute("src") == null) {
                setTimeout(() => {
                download_link.setAttribute("href", `${qr_code_canvas.toDataURL()}`);
                }, 300);
            } else {
                setTimeout(() => {
                download_link.setAttribute("href", `${qr_code_img.getAttribute("src")}`);
                }, 300);
            }
            }

            generate({
                value: "https://codepen.io/coding_dev_"
            });

    </script>
<?php }