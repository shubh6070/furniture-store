<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "furniture_db";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>