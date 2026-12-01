<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST["username"];
    $pass = $_POST["password"];

    // INTENTIONALLY VULNERABLE SQL QUERY
    $sql = "SELECT * FROM users
            WHERE username = '$user'
            AND password = '$pass'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();

        session_regenerate_id(true);
        $_SESSION["username"] = $row["username"];

        header("Location: dashboard.php");
        exit();

    } else {
        $message = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Insecure Login</h2>

    <form method="POST">

        <input type="text" name="username"
               placeholder="Username" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">Login</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="register.php">Create Account</a>

</div>

</body>
</html>