<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = trim($_POST["username"]);
    $pass = $_POST["password"];

    // Prepared SQL statement
    $sql = "SELECT id, username, password_hash
            FROM users
            WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();

    $stmt->bind_result($id, $dbUser, $dbPassword);

    if ($stmt->fetch()) {

        // Verify password hash
        if (password_verify($pass, $dbPassword)) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $id;
            $_SESSION["username"] = $dbUser;

            $stmt->close();

            header("Location: dashboard.php");
            exit();

        }
    }

    $message = "Invalid username or password!";

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Secure Login</h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">Login Securely</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="register.php">Create an Account</a>

</div>

</body>
</html>