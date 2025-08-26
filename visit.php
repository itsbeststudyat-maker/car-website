<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <!-- <link rel="stylesheet" href="style2.css"> -->
    <!-- <link rel="stylesheet" href="style_welcome.css"> -->
    <!-- <link rel="stylesheet" href="form_style.css"> -->
    <style>
        h1 {
            align-items: center;
            justify-content: center;
            display: flex;
            margin-top: 55px;
            font-weight: bolder;
        }

        .category {
            margin-left: 23px;
            margin-top: 23px;
            padding: 32px;
        }

        a {
            text-decoration: none;
            margin-top: 90px;

        }

        .category {
            margin: 22pxpx;
            display: flex;
            flex-flow: wrap;
            -webkit-text-stroke-width: thin;
            margin-left: 200px;
            /* margin-top: -12px; */
            padding: 22px;



        }

        .card {
            margin: auto;
            padding: 0px;
            margin-top: 40px;
        }

        h1 {
    margin-top: -40px;
    margin-bottom: 21px;
    margin-left: -61px;
}

        .unsplas {
    margin-left: 8px;
    margin-top: 0px;
}

        h3 {
            margin-left: 509px;
    margin-top: 12px;
    justify-content: center;
    align-items: center;

        }

        form {
            font-size: 1.3rem;
            padding: 35px;
            margin-left: 427px;
            justify-content: center;
            align-items: center;
        }

        label {
            margin-left: -74px;

        }

        .btn5 {
            margin-left: -74px;
            height: 29px;
            background-color: aliceblue;
            border-radius: 9px;
            width: 148px;
        }
        h1 {
    margin-top: -57px;
    margin-bottom: 7px;
}
h1 {
    margin-bottom: 21px;
    margin-left: -63px;
}
h1 {
    align-items: center;
    justify-content: center;
    display: flex;
    margin-top: -60px;

    font-weight: bolder;
}

.h1, h1 {
    font-size: calc(1.375rem + 1.5vw);
}
        ol, ul {
    padding-left: 0;
}
.btn {
    margin-left: 59vw;
    font-weight: 120px;
}
.btn1 {
    padding: 14px;
    margin: 4px;
    height: 35px;
    color: black;
    cursor: pointer;
    border-color: green;
    border-radius: 8px;
    border: solid;
    border-width: 2px;
    background-color: black;
    color: green;
    padding-top: 3px;
}
.my-3 {
    margin-top: 4rem!important;
    margin-bottom: 1rem!important;
}
.category {
    margin-left: -41px;
    margin-top: -49px;
    padding: 32px;
}
.my-3 {
    margin-top: 4rem!important;
    margin-bottom: 1rem!important;
    width: 85%;
    margin-left: 91px;
}
.box {
    width: 64%;
    margin-left: 266px;
}
label {
    margin-left: 6px;
}
.btno {
    margin-left: 53vw;
    font-weight: 120px;
    margin-top: -98px;
}
.form-select{
    width: 98%;
}
.header .para {
    align-items: center;
    display: flex;
    padding: 11px;
    justify-content: center;
}
.header{
    width: 100%;
}
.form-select {
    width: 100%;
}
.col-md-4 {
    flex: 0 0 auto;
    width: 101%;
}
.row>* {
    flex-shrink: 0;
    /* width: 100%; */
    max-width: 105%;
    padding-right: calc(var(--bs-gutter-x) * .5);
    padding-left: calc(var(--bs-gutter-x) * .5);
    margin-top: var(--bs-gutter-y);
}
.btno {
    margin-left: 46vw;
    font-weight: 120px;
    margin-top: -98px;
}
.located{
    align-items: center;
    justify-content: center;
}
    </style>
</head>

<body>


    <div class="nav">
        <ul>
            <li><img src="rohit-1.jpg" alt="1"></li>
            <li>Home</li>
            <li>Service</li>
            <li>About</li>
            <div class="btn">
                <button class="btn1">Logout</button>
                <button class="btn1">CallUs</button>
            </div>
        </ul>
    </div>


    <div class="category">
        <?php
        include 'dbconnect.php';

        // $catid=$row['category_id']; 
        $id = $_GET['catid'];

        $sql = "SELECT * FROM `category` where category_id= '$id'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // echo $row['category_id'];
                // echo $row['category_name'];
                $cat = $row['category_name'];
                $desc = $row['category_discription'];
                $id = $row['category_id'];
                $location = $row['location'];
                echo '
      <div class="img">
<img class="unsplas" src="https://source.unsplash.com/random/?' . $cat . ',cars" height="450" width="1535"  alt=""><br><br> <br><br> 
<h1> NearBy Place ' . $cat . '</h1>
</div>
<div class="detail">
<h3 class="located">Located in:-  ' . $desc . '</h3>
</div>';
            }
        }
        ?>
    </div>
    <?php
            if (isset($_POST['sendmail'])) {
                if (mail($_POST['email'],$_POST['time'], $_POST['problem'], $_POST['number'],$_POST['name'])) {
                    echo "<script>alert('Your complaint is now registered!')</script>";
                } else {
                    echo "failed";
                }
            }
            ?>
            <?php include 'dbconnect.php' ?>
            <!-- <?php
    $method = $_SERVER['REQUEST_METHOD'];
    $showAlert = false;
    if ($method == 'POST') {

        // insert thread  into db 
        $time = $_POST['time'];
        $name = $_POST['name'];
        $sno = $_POST['sno'];
        $number = $_POST['number'];
        $problem = $_POST['problem'];
        $vechiletype = $_POST['type'];
        $vechilename = $_POST['vechilename'];
        $sql = "INSERT INTO `booking` (`time`, `name`, `sno`, `number`,`problem`, `type`,`vechilename`,`timestamp`) VALUES ('$time', '$name', '$sno', '$number','$problem','$vechiletype','$vechilename', current_timestamp())";
        $result = mysqli_query($conn, $sql);
        $showAlert = true;
        if ($showAlert) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert" mt-3>
        <strong>Thank You! </strong> Your thread has been added please wait for community to respond......
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
        }
    }

    ?>  -->

<div class="box">
    <form action="visit.php" method="post"  class="row g-3" enctype="multipart/form-data">
    <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">To Email:</label>
    <input type="email" class"form-control" id="email" name="email" maxlength="50" value="2007340400003@recbanda.ac.in">
  </div>
    <select name="time" id="time" class="form-select" aria-label="Default select example">
  <option selected>Select Your Time Slot</option>
  <option name="time" value="1">Urgent</option>
  <option name="time" value="1">9-10 Am</option>
  <option name="time" value="2">10-11 Am</option>
  <option name="time" value="3">12-1:30 Pm</option>
  <option name="time" value="3">2-3 Pm</option>
  <option name="time" value="3">3-4 Pm</option>
  <option name="time" value="3">4-5 Pm</option>
  <option name="time" value="3">5-6:30 Pm</option>
  <option name="time" value="3">6:30-8 Pm</option>
  <option name="time" value="3">8-9:30 Pm</option>
  <option name="time" value="3">10-11 Pm</option>
  <option name="time" value="3">11-8 Am</option>

</select>
  <div class="col-md-6">
    <label for="name" class="form-label">Name</label>
    <input type="name" name="name" class="form-control" id="name">
  </div>
  <div class="col-md-6">
    <label for="number" class="form-label">Contact Number</label>
    <input type="number" name="number" class="form-control" id="number">
  </div>
  <div class="col-12">
    <label for="vechilename" class="form-label">Vechile Name</label>
    <input type="vechilename" name="vechilename" class="form-control" id="vechilename" placeholder="ODI,BMW......">
  </div>
  <div class="col-12">
    <label for="problem" class="form-label">Problem Statement</label>
    <input type="problem" name="problem" class="form-control" id="problem" placeholder="There is a problem in.....">
  </div>
  
  <div class="col-md-4">
    <label for="type" class="form-label">Vechile Type</label>
    <select id="type" name="type" class="form-select">
      <option selected>Car</option>
      <option selected>Bike</option>
      <option selected>Truck</option>
      <option selected>E-Rickshaw</option>
      <option selected>Bi-cycle</option>
      <option selected>Mini-Jet</option>


      <option>...</option>
    </select>
  </div>
  
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" id="gridCheck">
      <label class="form-check-label" for="gridCheck">
        Check me out
      </label>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" name="sendmail" class="btn btno btn-primary">Book Your Appointment</button>
  </div>
    </form>
    
    </div>

    <div class="header">
    <p class="para">All Rights Reserved || @abhishekBajpai</p>
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>