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

    $student_id = $_SESSION['studentid'];
    $get_data = "SELECT * FROM logre_fakbok WHERE studentid = '$student_id'";
    $result = mysqli_query($conn,$get_data);
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ส่งข้อความ</title>
    <link rel="stylesheet" href="style.css">

</head>


<body>
    
    <div class="header">
        <h2>ส่งข้อความ</h2>
    </div>

    
        
    <form action="sendprocess.php" method="post">
        <?php 

            $row = mysqli_fetch_assoc($result);
            
        ?>
        
            <input type="hidden" name="user_id" value="<?php echo $row['id'] ?>">

        
        <div class="input-item">
            <label for="fromsend">ผู้ส่งข้อความ</label>
            <input type="text" name="fromsend" placeholder="ถ้าไม่อยากระบุตัวตนไม่ต้องใส่ก็ได้**"><br><br>
        </div>

        <div class="input-item">
            <label for="message">สิ่งที่อยากบอก</label>
            <textarea name="message" require></textarea>
        </div>

        <div class="input-item" style="margin-top:20px">
            <label for="tosend">ส่งให้ใคร</label>
            <input type="text" name="tosend" placeholder="ถ้าไม่อยากระบุตัวตนไม่ต้องใส่ก็ได้**"><br><br>
        </div>

        <div class="input-item" style="margin-left: 480px;">
            <button type="submit" name="send_msg" class="btn">ส่งข้อความ</button>
        </div>
        
    </form>

        
    
</body>
</html>