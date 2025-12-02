<?php
if($_SERVER['HTTP_HOST'] === 'localhost') {
    $servername = "localhost";
    $database = "crud";
    $username = "root";
    $password = "";     
}
else
{
    $servername = "localhost";
    $database = "2209641-database1";
    $username = "crud.2";
    $password = "G3_flx987";
}
    $conn = new PDO("mysql:host=$servername;dbname=$database",$username, $password);
    ?>