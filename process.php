<?php
    session_start();

    include 'connect.php';

    $username = $_POST['user'];
    $password = $_POST['pass'];

    $result = $conn -> query("SELECT * FROM users WHERE username = '$username'");

    echo "<pre>";
    var_dump($result);
    echo "</pre>";

    // check if username exist in the database
    if ($result->num_rows === 0){
       header('Location: login.php?error=invalid_credentials');
        exit();
    }

    $data = $result->fetch_all(MYSQLI_ASSOC);

    $passwordInDatabase = $data[0]['password'];

    if ($passwordInDatabase != $password){

        
        header('Location: login.php?error=invalid_credentials');
        exit();

    }


    // if condition is true proceed to admin page
    
    $_SESSION['username'] = $username;
    $_SESSION['password'] = $password;

    header("Location:admin.php");
    

?>
    