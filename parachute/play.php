<?php
require($_SERVER['DOCUMENT_ROOT'] . '/php/utilities.php');
dbConnect();

$gameID = $_GET["gameID"];

$sql = "SELECT * FROM `games` WHERE `gameID` = $gameID";
    $result = $_SESSION["conn"]->query($sql);
        $game = $result->fetch_assoc();
            $wordsDisplay = explode(",",$game["words"]);
            $words = $game["words"];
            $groups = explode(",", $game["groups"]);
            $groupNumber = $game["group_number"];

$sql2 = "SELECT * FROM `groups` WHERE `gameID` = $gameID";
    $result2 = $_SESSION["conn"]->query($sql2);
        $point = $result2->fetch_assoc();

        if (isset($point["group1_points"]) && $point["group1_points"] > 0) {
            $points1 = $point["group1_points"];
        } else {
            $points1 = 0;
        }

        if (isset($point["group2_points"]) && $point["group2_points"] > 0) {
            $points2 = $point["group2_points"];
        } else {
            $points2 = 0;
        }

        if (isset($point["group3_points"]) && $point["group3_points"] > 0) {
            $points3 = $point["group3_points"];
        } else {
            $points3 = 0;
        }

        if (isset($point["group4_points"]) && $point["group4_points"] > 0) {
            $points4 = $point["group4_points"];
        } else {
            $points4 = 0;
        }

        if (isset($point["group5_points"]) && $point["group5_points"] > 0) {
            $points5 = $point["group5_points"];
        } else {
            $points5 = 0;
        }

        if (isset($point["group6_points"]) && $point["group6_points"] > 0) {
            $points6 = $point["group6_points"];
        } else {
            $points6 = 0;
        }

        if (isset($point["group7_points"]) && $point["group7_points"] > 0) {
            $points7 = $point["group7_points"];
        } else {
            $points7 = 0;
        }
            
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
    <title>Parachute Play</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/play.css">
    <link rel="website icon" type="webp" href="../images/favicon.webp">
    <script src="javascript/scripts.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body id="body">
    <div class="popup-wrapper" id="endPopup">
        <div class="popup">
            <!--//! AJAX DISPLAY CONTENT BELOW -->
            <div class="popup-content" id="result"></div>
        </div>
    </div>
    <div class="popup-wrapper" id="restartPopup">
        <div class="popup">
            <div class="popup-content">
                <h1>Play Again?</h1>
                <div class="pushable" onclick="goBackSame()">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front">Play with Same Groups?</span>
                </div>
                <div class="pushable" onclick="window.location.href='/parachute/start.php'">
                    <span class="shadow"></span>
                    <span class="edge"></span>
                    <span class="front">Play with Different Groups?</span>
                </div>
            </div>
        </div>
    </div>
    <?= makeNav() ?>
    <div class="para-wrapper">
        <div class="layout-wrapper">
            <div class="groups-wrapper div1">
                <?php 
                $i = 0;
                foreach ($groups as $key => $groupName) {
                    $i++?>
                    <div class="group gradient-border" id="<?=$i?>" onclick='finishGame(1, "<?=$groupName?>", <?=$i?>);'>
                        <div class="inner-wrapper">
                            <div class="name-wrapper">
                                <?=$groupName?>
                            </div>
                            <div class="points-wrapper">
                                <?php switch ($i) {
                                    case 1:
                                        echo "Points: ".$points1;
                                        break;
                                    
                                    case 2:
                                        echo "Points: ".$points2;
                                        break;

                                    case 3:
                                        echo "Points: ".$points3;
                                        break;

                                    case 4:
                                        echo "Points: ".$points4;
                                        break;

                                    case 5:
                                        echo "Points: ".$points5;
                                        break;

                                    case 6:
                                        echo "Points: ".$points6;
                                        break;

                                    case 7:
                                        echo "Points: ".$points7;
                                        break;
                                }?>
                            </div>
                        </div>
                        <div class="inner-wrapper">
                            <ion-icon size="large" name="add-circle"></ion-icon>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="image-wrapper div2">
                <img class="game-image" id="gameImage" src="/parachute/images/game_image.png">
            </div>
            <div class="not-included-wrapper div3">
                <label class="warn">Not in Word:</label>
                <div class="not-included" id="notIncluded"></div>
            </div>
        
            <div class="content-wrapper div4">
                <div class="words" id="words"></div>
                <div class="check-wrapper" id="checkWrapper">
                    <div class="input-wrapper">
                        <label for="letter">Guess a Letter:</label>
                        <input type="text" name="letter" class="type-letter input" id="letter" maxlength="1" autocapitalize="off">
                    </div>
                    <div class="pushable" onclick="checkLetter(event)">
                        <span class="shadow"></span>
                        <span class="edge"></span>
                        <span class="front">Check</span>
                    </div>
                </div>
                <div class="finish-wrapper" id="finishWrapper">
                    <div class="pushable" onclick="showRestartPopup()">
                        <span class="shadow"></span>
                        <span class="edge"></span>
                        <span class="front">Play Again?</span>
                    </div>
                </div>
                <div class="warn-wrapper">
                    <div class="warn" id="warn"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            displayWords();
            $('#1').addClass("turn");
            $("#letter").focus();
        });
        function displayWords() {
            var i = 1;
            <?php $length = 0;
            foreach ($wordsDisplay as $key => $value) {
                $wordsDisplay[$i] = $value;
                $displayWord[$i] = str_split($wordsDisplay[$i]);?>

                $("#words").append([
                    $('<div/>',{ "class": "word-wrapper", id: "wordWrap"+i})
                ]);

                <?php foreach ($displayWord[$i] as $key => $value) {?>
                    $("#wordWrap"+i).append([
                        $('<div/>',{ "class": "letter-wrapper" }).append([
                            $('<h2/>',{ "class": "letter", text: "<?=$value?>" })
                        ])
                    ])
                <?php $length++;
                } ?>
                i++
            <?php } ?>            
        }

        var correct = 0;
        var wrong = 0;
        var turnCounter = 1;

        function checkLetter(event) {
            if (event.keyCode === 13) {
                var word = "<?=$words?>";  
                word = word.replace(/,/g , '');
                var output = word.split('');

                var v = $("#letter").val();
                
                if (v !== "") {
                    if (output.indexOf(v) != -1) {
                        console.log('contains ' + v);
                        $('h2:contains(' + v + ')').css("color", "black");
                        correct++;
                        console.log("Number of guesses: " + correct + " legnth: " + <?=$length?>);
                        
                        if (correct == <?=$length?>) {
                            finishGame(2);
                        }
                        turnTracking();
                    } else {
                        console.log(v + " not found");
                        wrong++;
                        changeImage(wrong);
                        turnTracking();
                        addWrongLetter(v)
                    }
                    $("#letter").val('');
                    $("#letter").focus();
                } else {
                    $("#warn").text("Please enter a letter.");
                    $("#letter").focus();
                    setTimeout(clearWarn, 1000);
                }
            } else {
                var word = "<?=$words?>";  
                word = word.replace(/,/g , '');
                var output = word.split('');

                var v = $("#letter").val();
                
                if (v !== "") {
                    if (output.indexOf(v) != -1) {
                        console.log('contains ' + v);
                        $('h2:contains(' + v + ')').css("color", "black");
                        correct++;
                        console.log("Number of guesses: " + correct + " legnth: " + <?=$length?>);
                        
                        if (correct == <?=$length?>) {
                            finishGame(2);
                        }
                        turnTracking();
                    } else {
                        console.log(v + " not found");
                        wrong++;
                        changeImage(wrong);
                        turnTracking();
                        addWrongLetter(v)
                    }
                    $("#letter").val('');
                    $("#letter").focus();
                } else {
                    $("#warn").text("Please enter a letter.");
                    $("#letter").focus();
                    setTimeout(clearWarn, 1000);
                }
            }
            
        }

        function addWrongLetter(letter) {
            $("#notIncluded").append([
                $('<div/>',{ "class": "wrongLetter", text: letter })
            ])
        }

        function clearWarn() {
            $("#warn").text("")
        }

        function turnTracking() {
            if (turnCounter == <?=$groupNumber?>) {
                $('#'+turnCounter).removeClass("turn");

                turnCounter = 1;

                $('#'+turnCounter).addClass("turn");
            } else {
                $('#'+turnCounter).removeClass("turn");

                turnCounter++;

                $('#'+turnCounter).addClass("turn");
            }
        }
        function changeImage(wrong) {
            function addShake() {
                $("#gameImage").addClass("shake-top");
            }
            function removeShake() {
                $("#gameImage").removeClass("shake-top");
            }
            switch (wrong) {
                case 1:
                    $("#gameImage").attr("src", "/parachute/images/parachuteEx1.png")

                    setTimeout(addShake, 100);
                    setTimeout(removeShake, 500);
                    setTimeout(changePhase, 700);
                    break;

                case 2:
                    $("#gameImage").attr("src", "/parachute/images/parachuteEx2.png")

                    setTimeout(addShake, 100);
                    setTimeout(removeShake, 500);
                    setTimeout(changePhase, 700);
                    break;
                
                case 3:
                    $("#gameImage").attr("src", "/parachute/images/parachuteEx3.png")

                    setTimeout(addShake, 100);
                    setTimeout(removeShake, 500);
                    setTimeout(changePhase, 700);
                    break;

                case 4:
                    $("#gameImage").attr("src", "/parachute/images/parachuteEx4.png")

                    setTimeout(addShake, 100);
                    setTimeout(removeShake, 500);
                    setTimeout(changePhase, 700);
                    break;

                case 5:
                    $("#gameImage").attr("src", "/parachute/images/parachuteEx5.png")

                    setTimeout(addShake, 100);
                    setTimeout(removeShake, 500);
                    setTimeout(changePhase, 700);
                    break;
            
                default:
                    break;
            }
            function changePhase() {
                switch (wrong) {
                    case 1:
                        $("#gameImage").attr("src", "/parachute/images/parachute1.png")
                        break;

                    case 2:
                        $("#gameImage").attr("src", "/parachute/images/parachute2.png")
                        break;

                    case 3:
                        $("#gameImage").attr("src", "/parachute/images/parachute3.png")
                        break;

                    case 4:
                        $("#gameImage").attr("src", "/parachute/images/parachute4.png")
                        break;

                    case 5:
                        $("#gameImage").attr("src", "/parachute/images/parachute5.png")
                        
                        setTimeout(gameOver, 200);
                        break;
                
                    default:
                        break;
                }
            }
            function gameOver() {
                $("#gameImage").attr("src", "/parachute/images/game_end1.png");

                setTimeout(function() {
                    $("#gameImage").attr("src", "/parachute/images/game_end2.png");
                }, 300);

                setTimeout(function() {
                    $("#gameImage").attr("src", "/parachute/images/game_end3.png");
                }, 600);

                setTimeout(function() {
                    $("#gameImage").attr("src", "/parachute/images/game_end4.png");
                    
                    $('h2').css("color", "black");
                }, 900);

                $("#checkWrapper").hide();
                $("#finishWrapper").css("display", "flex");
            }
        }

        function finishGame(winLose, groupName, groupID) {
            $("#endPopup").css("display", "flex");
            var endPopup = document.getElementById("endPopup");
            endPopup.scrollIntoView();
            setTimeout(hideBackground, 500);

            gameID = <?=$gameID?>;

            $.ajax({
                url: "php/showGameEndPopup.php",
                method: "post",
                data: {gameID:gameID,
                    winLose:winLose,
                    groupName:groupName,
                    groupID:groupID},
                success:function(result) {
                    $("#result").html(result);
                }
            })
        }
        function hideFinishGamePopup() {
            $("#endPopup").hide();
            $("#body").css({"height": "unset", "overflow": "unset"});
        }

        function showRestartPopup() {
            hideFinishGamePopup();
            $("#restartPopup").css("display", "flex");
            var restartPopup = document.getElementById("restartPopup");
            restartPopup.scrollIntoView();
            setTimeout(hideBackground, 500);
        }

        function updatePoints(gameID, groupID) {
            $.ajax({
                url: "php/process-updatePoints.php",
                method: "post",
                data: {gameID:gameID,
                    groupID:groupID},
                success:function(result) {
                    if (result == 1) {
                        showRestartPopup();
                    } else {
                        console.log(result);
                    }
                }
            })
        }

        function goBackSame() {
            window.location.href = "/parachute/word.php?gameID=<?= $gameID ?>";
        }
    </script>
<script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>
</html>