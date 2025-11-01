<?php 
    session_start();
    include("server.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <p>เข้าสู่ระบบ</p>
    </div>
    <form action="login.php" method="post">
        
        <?php if(isset($_SESSION['error'])) : ?>
            <div class="error">
                <h3>
                    <?php
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </h3>
            </div>
        <?php endif ?>

        <div class="input-item">
        <label for="studentid">เลขประจำตัวนักเรียน</label>
        <input type="text" name="studentid"><br><br>
        </div>
        <div class="input-item">
        <label for="citizenid">เลขประจำตัวประชาชน</label>
        <input type="password" name="citizenid"><br><br>
        </div>
        <div class="input-item">
        <button type="submit" name="login_user" class="btn">เข้าสู่ระบบ</button>
        </div>
        <div>
            <p>ยังไม่ได้สมัครสมาชิก ? <a href="registerform.php">สมัครสมาชิก</a></p>
        </div>
    </form>
</body>
</html>