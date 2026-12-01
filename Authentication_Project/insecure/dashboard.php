<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Welcome to your Dashboard!</h2>

    <p>
        Hello,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </p>

    <p>You are successfully logged in.</p>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>