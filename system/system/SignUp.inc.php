<?php

if (isset($_POST["submit"])) {
    
    $username = $_POST["username"];
    $phonenumber = $_POST["phonenumber"];

    require_once 'connection.php';
    require_once 'function.php';

    createUser($conn, $username, $phonenumber );

}
else {
    header("Location: signup.php");
    exit();
}