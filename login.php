<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// If already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit();

    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login - Nena's Sari-sari Store</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>

<body class="auth-page">

<div class="auth-box">

    <div class="store-header">
        🏪
    </div>

    <h2>
        Nena's Sari-sari Store
        <br>
        Inventory System
    </h2>

    <?php if (!empty($error)) : ?>

        <p class="error-msg">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">
            Log In
        </button>

    </form>

    <p>

        No account?

        <a href="register.php">
            Register here
        </a>

    </p>

</div>

</body>

</html>