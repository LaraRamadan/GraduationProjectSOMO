<?php
$userName="root";
$host="localhost";
$password="";
$db_name="somo_db";

$conn=mysqli_connect($host, $userName, $password, $db_name);
if(!$conn){
    die("Connection failed:". mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
#echo"Connected Sucessfully!";

?>