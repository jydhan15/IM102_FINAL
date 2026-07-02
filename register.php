<?php
require 'config.php';

$errors = [];
$success = "";

// Process registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Default role
    $role = "staff";

    // Validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($confirm_password)) {
        $errors[] = "Confirm Password is required.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check existing account
    $check = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'
        OR email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {
        $errors[] = "Username or Email already exists.";
    }

    // Save account
    if (empty($errors)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "
        INSERT INTO users
        (
            username,
            email,
            password_hash,
            role
        )
        VALUES
        (
            '$username',
            '$email',
            '$hashedPassword',
            '$role'
        )
        ";

        if (mysqli_query($conn, $sql)) {

            $success = "Registration successful! You can now log in.";

        } else {

            $errors[] = mysqli_error($conn);

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Register - Nena's Sari-sari Store</title>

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
        Create Account
    </h2>

    <?php foreach ($errors as $error) { ?>

        <p class="error-msg">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <?php if (!empty($success)) { ?>

        <p class="success-msg">
            <?php echo htmlspecialchars($success); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <label>Confirm Password</label>

        <input
            type="password"
            name="confirm_password"
            required
        >

        <button type="submit">
            Register
        </button>

    </form>

    <p>

        Already have an account?

        <a href="login.php">
            Login here
        </a>

    </p>

</div>

</body>

</html>