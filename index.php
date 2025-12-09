<!DOCTYPE html>
<?php
    session_start();

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "ilcloud";

    $conn = new mysqli($hostname, $username, $password, $database);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="accedi.html" <?php if (isset($_SESSION['user']) && isset($_SESSION['pass_hash'])) echo 'enabled="false"' ?>><button>Accedi</button></a>
</body>
</html>