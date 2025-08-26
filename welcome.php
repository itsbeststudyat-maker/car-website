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
    <!-- <link rel="stylesheet" href="style_welcome.css"> -->
    <style>
        h1 {
            align-items: center;
            justify-content: center;
            display: flex;
            margin-top: 15px;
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
            margin-top: 41px;
            margin-bottom: -29px;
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
    <h1>Your NearBy</h1>

    <form class="d-flex my-3" method="get" role="search" action="mainsearch.php">
        <input class="form-control" name="search" type="search" placeholder="Search" aria-label="Search">
    <button class="btn btn-success ms-2" type="submit">Search</button>
                        
    </form>
    <div class="category">
        <?php
        include 'dbconnect.php';
        $sql = "SELECT * FROM `category`";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // echo $row['category_id'];
                // echo $row['category_name'];
                $cat = $row['category_name'];
                $desc = $row['category_discription'];
                $id = $row['category_id'];
                echo '<div class="col-md-4 my-4">
<div class="card" style="width: 18rem;">
<img src="rohit6.jpg" height="182px" width="182px"' . $cat . ' coding ,python" class="card-img-top" alt="...">
<div class="card-body">
    <h5 class="card-title"><a href="visit.php?catid=' . $id . '"><h3>' . $cat . '</h3></a></h5>
    <p class="card-text">' . substr($desc, 0, 50) . '......</p>
    <a href="visit.php?catid=' . $id . '" class="btn4 btn-primary" >Visit Center</a>
</div>
</div>
</div>';
            }
        }
        ?>
    </div>

    <div class="header">
    <p class="para">All Rights Reserved || @abhishekBajpai</p>
</div>





    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>