<?PHP
// Script to connect to  the databse
$servername= "localhost";
$username="root";
$password="";
$database="roadside";


$conn= mysqli_connect($servername, $username, $password, $database);
if(!$conn){
  
    die("error:".mysqli_connect_error());
}
?>