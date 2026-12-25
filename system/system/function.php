<?php

function createUser($conn, $username, $phonenumber){
    $sql = "INSERT INTO registration (username, phonenumber) VALUES (?, ?);";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)){
        header("Location:signup.php?error=stmtfailed");
        exit();
    }


    mysqli_stmt_bind_param($stmt, "ss", $username, $phonenumber);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: login.php");
    exit();
}

