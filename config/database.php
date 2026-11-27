<?php
$userName="root";
$host="localhost";
$password="";
$db_name="somo_db";

$conn=mysqli_connect($host, $userName, $password, $db_name);
if(!$conn){
    die("Connection failed:". mysqli_connect_error());
}
#echo"Connected Sucessfully!";

?>