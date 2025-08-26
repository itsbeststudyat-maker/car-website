<?php
   include 'dbconnect.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email=$_POST['userid'];
    $pass=$_POST['pass'];


    $sql="Select * from login where userid='$email' AND pass='$pass'";
    $result=mysqli_query($conn,$sql);
    $numRows=mysqli_num_rows($result);
  
    if($numRows==1){
       
            header("location:welcome.php");
                
            }
    else{
                header("location:index.php");
                echo "wrong password";
            }
      
// session_start();
// $_SESSION['loggedin']=true;
// $_SESSION['useremail']= $email;
// echo " loggedin" .$email;

// header("Location:/forum/index.php?login=true");
}

    



    


?>