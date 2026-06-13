<?php

function connection(){
$host="localhost";
$username="root";
$password="";
$database="sport_mangement_sytem";
$con=  mysqli_connect($host, $username, $password, $database);
return $con;
}
// echo("connection sucsees");
?>

