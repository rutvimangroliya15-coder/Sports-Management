<?php

function connection(){
$host="localhost";
$username="root";
$password="";
$database="sports_management_system";
$con=  mysqli_connect($host, $username, $password, $database);
return $con;

}
echo("connection sucsees");
?>

