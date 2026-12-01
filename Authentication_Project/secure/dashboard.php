<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Welcome to your Secure Dashboard!</h2>

    <p>
        Hello,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </p>

    <p>Your login was successful.</p>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>