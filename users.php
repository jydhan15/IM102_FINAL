<?php
require_once 'auth.php';
requireAdmin(); // Admin ra gyud pwede mo-view sa list sa users
include 'config.php';

// Kuha tanan users (admin ug staff)
$users = mysqli_query(
    $conn,
    "SELECT id, username, email, role FROM users ORDER BY id"
);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Users - Nena's Sari-sari Store</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>

<body>

<div class="container">

    <?php include 'navbar.php'; ?>

    <h1>👤 Manage Users</h1>

    <p class="text-muted">
        List of all registered accounts (admin and staff).
    </p>

    <table>

        <tr>

            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($users)) { ?>

        <tr>

            <td>
                <?php echo $row['id']; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['username']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['email']); ?>
            </td>

            <td>

                <span class="role-badge role-<?php echo strtolower($row['role']); ?>">

                    <?php echo htmlspecialchars($row['role']); ?>

                </span>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>

</html>