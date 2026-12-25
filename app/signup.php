<?php
include("conn.php");

function checkUsername($db, $username)
{
    $stmt = $db->prepare("SELECT username FROM users WHERE username =?");
    $stmt->execute([$username]);
    return (bool) $stmt->fetch();
}

function signup($db, $username, $password)
{
    // Check if username already exists
    if (checkUsername($db, $username)) {
        echo "Username already exists";
        return;
    }

    // Hash credentials, add user to db and set session
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);
    session_regenerate_id(true);
    $_SESSION['BID'] = $db->lastInsertId();
    $_SESSION['username'] = $username;

    echo '<script>window.location.href = "main.php";</script>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // prevent XSS by using hmtlspecialchars
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    signup($db, $username, $password);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
</head>

<body>
    <div class="container">
        <h2>Signup</h2>
        <form id="demo-form" method="post" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-success" id="signup-button"
                style="background-color: #007bff; border-color: #007bff;">Signup</button>
        </form>
    </div>
</body>
</html>
