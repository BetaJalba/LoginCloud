<?php
    session_start();

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "ilcloud";

    $conn = new mysqli($hostname, $username, $password, $database);

    header("location: index.php", true);
?>