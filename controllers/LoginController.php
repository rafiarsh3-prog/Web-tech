<?php

require "../models/User.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    unset(
        $_SESSION['usernameErrMsg'],
        $_SESSION['passwordErrMsg'],
        $_SESSION['globalErrMsg'],
        $_SESSION['oldUsername'],
        $_SESSION['oldPassword']
    );

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $_SESSION['oldUsername'] = $username;
    $_SESSION['oldPassword'] = $password;

    if ($username === '') {
        $_SESSION['usernameErrMsg'] = "Fill up the username properly";
    }

    if ($password === '') {
        $_SESSION['passwordErrMsg'] = "Fill up the password properly";
    }

    if (!empty($_SESSION['usernameErrMsg']) || !empty($_SESSION['passwordErrMsg'])) {
        header("Location: LoginIndexController.php");
        exit();
    }

    $isValidUser = creadentialsMatch($username, $password);

    if ($isValidUser) {
        $_SESSION['username'] = $username;

        unset($_SESSION['oldUsername'], $_SESSION['oldPassword']);

        header("Location: ../views/dashboard.php");
        exit();
    } else {
        $_SESSION['globalErrMsg'] = "Username or password does not match";
        header("Location: LoginIndexController.php");
        exit();
    }
} else {
    $_SESSION['globalErrMsg'] = "Something went wrong";
    header("Location: LoginIndexController.php");
    exit();
}
?>