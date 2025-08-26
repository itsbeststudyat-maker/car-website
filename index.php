<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Road Side EV Mechenics</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style2.css">
    <style>
        span h3{
            margin-left: 530px;
            margin-bottom: -61px;
            color: #cd24cd;
            box-shadow: solid black 5px;
        }

    </style>
</head>

<body>
    <?php include 'dbconnect.php' ?>

    <div class="nav">
        <ul>
            <li><img src="rohit-1.jpg" alt="1"></li>
            <li>Home</li>
            <li>Service</li>
            <li>About</li>
            <div class="btn">
                <button class="btn1">Login</button>
                <button class="btn1">Signup</button>
            </div>
        </ul>
    </div>
    <div class="form">
        <form action="login.php" method="post">
            <label  for="userid"  >Userid</label>
        <br> <br>
        <input type="email" id="userid" name="userid">
        <br> <br>
        <label  for="pass"  >Password</label>
        <br><br>
        <input type="password" id="pass" name= "pass">
        <br> <br>
        <button type="submit" class="btn3">Login</button>
    </form>
    <span> <h3>Welcome TO Road Side EV Mechenics </h3> </span>
</div>
    <div class="services">
        <img src="rohit4.jpg" alt="">
        <img src="rohit5.jpg" alt="">
        <img src="rohit6.jpg" alt="">
    </div>
<div class="header">
    <p class="para">All Rights Reserved || @abhishekBajpai</p>
</div>
</body>

</html>