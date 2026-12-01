<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = trim($_POST["username"]);
    $pass = $_POST["password"];

    if (strlen($pass) < 8) {

        $message = "Password must be at least 8 characters.";

    } else {

        // Hash the password
        $hashedPassword = password_hash(
            $pass,
            PASSWORD_DEFAULT
        );

        // Prepared SQL statement
        $sql = "INSERT INTO users (username, password_hash)
                VALUES (?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $user, $hashedPassword);

        if ($stmt->execute()) {
            $message = "Account created successfully!";
        } else {
            $message = "Username already exists!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Secure Registration</h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Enter username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Enter password (minimum 8 characters)"
            minlength="8"
            required
        >

        <button type="submit">Create Account</button>

    </form>

    <p><?php echo htmlspecialchars($message); ?></p>

    <a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>