<?php
session_start();
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="logincsss.css">
    <title>Church Login</title>
</head>
<body>

<h1>Church Management Login</h1>

<div class="formdiv">
    <form method="POST" action="auth.php">
         Username: <input type="text" name="username" required><br><br>
         Password: <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

</div>

</body>
</html>