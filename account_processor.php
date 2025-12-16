<?php
    session_start();

    if ($_SERVER['REQUEST_METHOD'] != 'POST'){
        header("refresh: 3; url = index.php", true);
    }
        
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "ilcloud";

    $conn = new mysqli($hostname, $username, $password, $database);

    if ($_POST['type'] === "register"){
        $sql = "INSERT INTO utenti(username, password, email) VALUES (?, ?, ?)";
        $stmt = $conn -> prepare($sql);
        
        $stmt -> bind_param('sss', $_POST['username'], $_POST['password'], $_POST['email']);
        $stmt -> execute();
    }
    else if ($_POST['type'] === "login"){
        $sql = "SELECT * FROM utenti WHERE username = ? AND password = ?";
        $stmt = $conn -> prepare($sql);
        
        $stmt -> bind_param('ss', $_POST['username'], $_POST['password']);
        $stmt -> execute();
        $stmt -> store_result();

        $rowCount = $stmt -> num_rows;
        echo "Number of rows: $rowCount\n";

        if ($rowCount != 1){
            header("refresh: 3; url = index.php", true);
            return;
        }  
    }

    $stmt->free_result();
    $stmt -> close();
    $conn -> close();

    $_SESSION['user'] = $_POST['username'];
    $_SESSION['pass'] = $_POST['password'];

    header("refresh: 3; url = index.php", true);
?>
<html>
    <body>
        <p><?php if (isset($_SESSION['username'])) echo 'Login andato a buon fine'; else echo 'Login non riucito';?>, verrai presto reindirizzato alla pagina iniziale</p>
    </body>
</html>