<?php
require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $message = 'Invalid email format';
    } elseif (empty($password) || strlen($password) < 6) {
        $message = 'Password must be at least 6 characters';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (email, password) VALUES (:email, :password)"
        );

        try {
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword
            ]);
            $message = 'Signup successful';
        } catch (PDOException $e) {
            $message = 'Signup failed';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Sign Up</h1>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Sign Up</button>
    </form>

    <p class="message"><?= htmlspecialchars($message) ?></p>

    <a href="login.php">Already have an account?</a>
</div>

</body>
</html>
