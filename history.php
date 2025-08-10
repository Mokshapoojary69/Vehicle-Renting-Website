<?php
include 'config.php';
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header("location:login.php");
}
$userid=$_SESSION['id'];
$bookings=$admin->ret("select * from `bookings` inner join `product` on `bookings`.`vehicle_id`=`product`.`id` where `bookings`.`user_id`='$userid'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ccc;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row p {
            margin: 0;
            flex: 1;
            text-align: center;
            font-weight: 500;
        }

        .info-header {
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            padding: 10px;
        }

        .info-header p {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="info-row info-header">
            <?php while($row=$bookings->fetch(PDO::FETCH_ASSOC)){?>
            <p><strong>Name</strong> <?php echo $row['username']?></p>
            <p><strong>Email</strong> <?php echo $row['email']?></p>
            <p><strong>Start date</strong> <?php echo $row['pickup']?></p>
            <p><strong>Return date</strong> <?php echo $row['due']?></p>
            <p><strong>Status</strong> <?php echo $row['booking_status']?></p>
            
        </div>

        
        
    </div>
    <?php } ?>
</body>
</html>