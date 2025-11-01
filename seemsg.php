<?php
    session_start();

    include("server.php");

    if(!isset($_SESSION['studentid'])){
        $_SESSION['msg'] = "You must log in first";
        header('location:loginform.php');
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
    <title>ดูข้อความ</title>
    <link rel="stylesheet" href="styleseemsg.css">
</head>

<body>

    <div class="header">
        <h2>ดูข้อความ</h2>
    </div>

    <?php
    
    $sql = "SELECT * FROM msg ";
    $result = mysqli_query($conn,$sql);
    $count = 1;
    while($rows = mysqli_fetch_array($result)){
    ?>
    
    <div class="content">
        <!-- <p><u><?php echo $rows['id']?></u></p>
        <p><u><?php echo $rows['date']?></u></p> -->
        <p><u>ผู้ส่ง</u> &nbsp;<?php echo $rows['fromsend']?></p>
        <p><u>ข้อความฝากบอก</u> &nbsp;<?php echo $rows['message']?></p>
        <p><u>ส่งให้</u>&nbsp;<?php echo $rows['tosend']?></p>
    </div>
    

    <?php } //End of while loop ?>
</body>
</html