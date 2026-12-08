<?php
session_start();

$usernameErrMsg = $_SESSION['usernameErrMsg'] ?? "";
$passwordErrMsg = $_SESSION['passwordErrMsg'] ?? "";
$globalErrMsg   = $_SESSION['globalErrMsg'] ?? "";

$oldUsername = $_SESSION['oldUsername'] ?? "";
$oldPassword = $_SESSION['oldPassword'] ?? "";

unset(
    $_SESSION['usernameErrMsg'],
    $_SESSION['passwordErrMsg'],
    $_SESSION['globalErrMsg'],
    $_SESSION['oldUsername'],
    $_SESSION['oldPassword']
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
</head>
<body>

    <form action="../controllers/LoginController.php" method="post" novalidate>
        Username: <input type="text" name="username" value="<?php echo htmlspecialchars($oldUsername, ENT_QUOTES, 'UTF-8'); ?>">
        <br><br>

        Password: <input type="password" name="password" value="<?php echo htmlspecialchars($oldPassword, ENT_QUOTES, 'UTF-8'); ?>">
        <br><br>

        <input type="submit" value="Login">

        <br><br>
        <?php if ($usernameErrMsg !== ""): ?>
            <div><?php echo htmlspecialchars($usernameErrMsg, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($passwordErrMsg !== ""): ?>
            <div><?php echo htmlspecialchars($passwordErrMsg, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($globalErrMsg !== ""): ?>
            <div><?php echo htmlspecialchars($globalErrMsg, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
    </form>

</body>
</html>