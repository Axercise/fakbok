<?php

    include("server.php");

    session_start();
    if(!isset($_SESSION['studentid'])){
        $_SESSION['msg'] = "You must log in first";
        header('location: loginform.php');

    }

    if(isset($_GET['logout'])){
        session_destroy();
        unset($_SESSION['studentid']);
        header('location: loginform.php');
    }

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakbok Tepleela</title>
    <link rel="stylesheet" href="style.css">

</head>


<body>
    
    <div class="header">
        <h2>Fakbok Tepleela (beta test)</h2>
    </div>

    <div class="content">

        <?php
if (isset($_SESSION['successtosend'])) {
    echo "<p style='color: green; background-color:white'>" . $_SESSION['successtosend'] . "</p>";
    unset($_SESSION['successtosend']);
}
if (isset($_SESSION['error_send'])) {
    echo "<p style='color: red; background-color:white;'>" . $_SESSION['error_send'] . "</p>";
    unset($_SESSION['error_send']);
}
?>

        <?php if(isset($_SESSION['successtosend'])) :?>
            <div class="success">
                <h3>
                    <?php
                    echo $_SESSION['successtosend'];
                    unset($_SESSION['successtosend']);
                    ?>
                </h3>
            </div>
            <?php endif ?>
        <!-- notification message -->
        <?php if(isset($_SESSION['success'])) : ?>
            <div class="success">
                <h3>
                    <?php
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </h3>
            </div>
        <?php endif ?>

            <div>
                <h2 style="text-align:center;">สามารถฝากบอกข้อความถึงคนๆนั้นได้โดยเลือก <br>"ส่งข้อความ"</h2>
            </div>

            <div class="box" style="margin-left:105px">
                <a href="sendmsg.php"><h2>ส่งข้อความ</h2></a>
            </div>
            <div class="box">
                <a href="seemsg.php"><h2>ดูข้อความ</h2></a>
            </div>

            <div>
                <h2 style="text-align:center; margin-bottom:50px;">สามารถดูข้อความฝากบอกได้โดยเลือก <br> "ดูข้อความ"</h2>
            </div>


    <?php if(isset($_SESSION['studentid'])) : ?>

        <!-- โค้ดยินดีต้อนรับสมาชิก firstname คนนี้ ยังไม่เสร็จสมบูรณ์ เพราะฉันมึน มาก ทำไม่เป็นไว้ภายหลัง 5555 -->
        <!-- <p>Welcome <?php echo $_SESSION['firstname'];?></p> -->
        <div class="logout">
        <p><a href="index.php?logout='1'">Logout</a></p>
        </div>
    <?php endif?>
    </div>
    
</body>
</html>