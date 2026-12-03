<?php
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();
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
    <title>Parachute Start</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/start.css">
    <link rel="website icon" type="webp" href="../images/favicon.webp">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <?= makeNav() ?>
    <div class="para-title-wrapper">
        <h1 class="para-title">Parachute</h1>
    </div>
    <div class="wrapper">
        <div class="wobble-wrapper">
            <img class="wobble-hor-top" id="wiggle-left" src="/parachute/images/parachute.png" alt="black and white stick figure parachuting">
        </div>

        <div class="group-wrapper">
            <form action="php/process-start.php" method="post" class="group-content" id="groupForm">
                <div class="select-wrapper">
                    <label class="label" for="groupNumber">Choose the number of groups:</label>
                    <select class="group-select" id="groupSelect" name="groupNumber" onchange="createGroupInputs()">
                        <option>--</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                    </select>
                </div>
                <div class="groups" id="groups"></div>
                <div class="button-wrapper">
                    <button class="pushable" type="submit" id="submitBtn">
                        <span class="shadow"></span>
                        <span class="edge"></span>
                        <span class="front">Start!</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="wobble-wrapper">
            <img class="wobble-hor-top" id="wiggle-right" src="/parachute/images/parachuteBackwards.png" alt="black and white stick figure parachuting">
        </div>
    </div>
    <script>
        function createGroupInputs() {
            $("#submitBtn").css("display", "flex")
            var groupNum = $("#groupSelect").val();
            var container = document.getElementById("groups");

            while (container.hasChildNodes()) {
                container.removeChild(container.lastChild);
            }

            for (let i = 0; i < groupNum; i++) {
                $('#groups').append([
                    $('<div/>',{ "class": "input-wrapper" }).append([
                        $('<label/>',{ "class": "label", for: "groupName", text: "Group Name:" }),
                        $('<input>',{ type: "text", "class": "inputs", name: "groupName[]", maxlength: "20" })
                    ])
                ]);   
            }         
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>