<?php


$dbhost = "localhost";     
$dbuser = "root";          
$dbpwd  = "";                 
$dbname = "helphub";  

$con = mysqli_connect($dbhost, $dbuser, $dbpwd, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
