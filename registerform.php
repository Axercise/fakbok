<?php 
    session_start();
    include("server.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
    <p>สมัครสมาชิก</p>
    </div>

    <form action="register.php" method="post">

        <?php include("error.php");?>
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
        <label for="firstname">ชื่อ</label>
        <input type="text" name="firstname"><br><br>
        </div>
        <div class="input-item">
        <label for="lastname">นามสกุล</label>
        <input type="text" name="lastname"><br><br>
        </div>
        <div class="input-item">
        <label for="studentid">เลขประจำตัวนักเรียน</label>
        <input type="text" name="studentid"><br><br>
        </div>
        <div class="input-item">
        <label for="citizenid_1">เลขประจำตัวประชาชน</label>
        <input type="password" name="citizenid_1"><br><br>
        </div>
        <div class="input-item">
        <label for="citizenid_2">เลขประจำตัวประชาชน (ยืนยัน)</label>
        <input type="password" name="citizenid_2"><br><br>
        </div>
        <div class="input-item">
        <button type="submit" name="reg_user" class="btn">สมัครสมาชิก</button>
        </div>
        <div class="input-item" >
        <p>มีสมาชิกอยู่เเล้ว ? <a href="loginform.php">เข้าสู่ระบบ</a></p>
        </div>
    </form>
</body>
</html>