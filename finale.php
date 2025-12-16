<!DOCTYPE html>
<?php
    session_start();

    if (!isset($_SESSION['user']) || !isset($_SESSION['pass']))
        header("location: accedi.html", true);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a>Ciao</a>
</body>
</html>