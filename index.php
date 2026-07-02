<?php
require_once 'auth.php';
requireLogin();
include 'config.php';

// Search and category filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Product query
$sql = "
SELECT
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    c.name AS category,
    s.name AS supplier
FROM products p
JOIN categories c
    ON p.category_id = c.id
JOIN suppliers s
    ON p.supplier_id = s.id
WHERE 1=1
";

// Search filter
if (!empty($search)) {

    $search = mysqli_real_escape_string($conn, $search);

    $sql .= "
        AND
        (
            p.name LIKE '%$search%'
            OR
            p.description LIKE '%$search%'
        )
    ";
}

// Category filter
if (!empty($category)) {

    $category = mysqli_real_escape_string($conn, $category);

    $sql .= "
        AND c.name='$category'
    ";
}

$sql .= " ORDER BY p.id";

$result = mysqli_query($conn, $sql);

// Categories dropdown
$categories = mysqli_query(
    $conn,
    "SELECT DISTINCT name
     FROM categories
     ORDER BY name"
);

// Dashboard statistics
$stats_sql = "
SELECT
    COUNT(*) AS total_products,
    SUM(stock) AS total_stock,
    SUM(price * stock) AS total_value,
    SUM(
        CASE
            WHEN stock < 20 THEN 1
            ELSE 0
        END
    ) AS low_stock
FROM products p
JOIN categories c
    ON p.category_id = c.id
WHERE 1=1
";

if (!empty($search)) {

    $stats_sql .= "
        AND
        (
            p.name LIKE '%$search%'
            OR
            p.description LIKE '%$search%'
        )
    ";
}

if (!empty($category)) {

    $stats_sql .= "
        AND c.name='$category'
    ";
}

$stats = mysqli_fetch_assoc(
    mysqli_query($conn, $stats_sql)
);
?>

<!DOCTYPE html>

<html>

<head>

    <title>Nena's Sari-sari Store</title>

    <link
        rel="stylesheet"
        href="style.css?v=2"
    >

</head>

<body>

<div class="container">

    <?php include 'navbar.php'; ?>

    <h1>
        🏪 Nena's Sari-sari Store
    </h1>

    <p class="text-muted">
        Product Inventory Management
    </p>

    <div class="user-bar">

        <span class="user-info">

            Logged in as

            <strong>
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </strong>

            <span class="role-badge role-<?php echo strtolower($_SESSION['role']); ?>">

                <?php echo htmlspecialchars($_SESSION['role']); ?>

            </span>

        </span>

    </div>

        <?php if (isAdmin()) { ?>

        <a
            href="add.php"
            class="add-btn"
        >
            + Add Item
        </a>

    <?php } ?>

    <a
        href="report.php"
        class="add-btn"
    >
        📊 Reports
    </a>

    <a
        href="logout.php"
        class="add-btn"
    >
        Logout
    </a>

    <br><br>

    <!-- Dashboard Cards -->

    <div class="cards">

        <div class="card">

            <h3>Total Items</h3>

            <p>
                <?php echo $stats['total_products']; ?>
            </p>

        </div>

        <div class="card">

            <h3>Total Stock</h3>

            <p>
                <?php echo $stats['total_stock']; ?>
            </p>

        </div>

        <div class="card">

            <h3>Inventory Value</h3>

            <p>
                ₱<?php echo number_format($stats['total_value'], 2); ?>
            </p>

        </div>

        <div class="card">

            <h3>Low Stock Items</h3>

            <p>
                <?php echo $stats['low_stock']; ?>
            </p>

        </div>

    </div>

    <!-- Search -->

    <form method="GET">

        <input
            class="small-input"
            type="text"
            name="search"
            placeholder="Search item..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select
            class="small-input"
            name="category"
        >

            <option value="">
                All Categories
            </option>

            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?php echo $cat['name']; ?>"
                    <?php if ($category == $cat['name']) echo "selected"; ?>
                >

                    <?php echo htmlspecialchars($cat['name']); ?>

                </option>

            <?php } ?>

        </select>

        <button type="submit">
            Filter
        </button>

        <a
            href="index.php"
            class="cancel-link"
        >
            Clear
        </a>

    </form>

    <br>

    <!-- Product Table -->

    <table>

        <tr>

            <th>ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Supplier</th>

            <?php if (isAdmin()) { ?>

                <th>Actions</th>

            <?php } ?>

        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr class="<?php echo ($row['stock'] < 20) ? 'low-stock-row' : ''; ?>">

    <td>
        <?php echo $row['id']; ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['name']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['description']); ?>
    </td>

    <td>
        ₱<?php echo number_format($row['price'], 2); ?>
    </td>

    <td>

        <?php if ($row['stock'] < 20) { ?>

            <span class="low-stock-text">

                <?php echo $row['stock']; ?> ⚠️

            </span>

        <?php } else { ?>

            <?php echo $row['stock']; ?>

        <?php } ?>

    </td>

    <td>
        <?php echo htmlspecialchars($row['category']); ?>
    </td>

    <td>
        <?php echo htmlspecialchars($row['supplier']); ?>
    </td>

    <?php if (isAdmin()) { ?>

    <td>

        <a
            href="edit.php?id=<?php echo $row['id']; ?>"
        >
            Edit
        </a>

        |

        <a
            href="delete.php?id=<?php echo $row['id']; ?>"
            onclick="return confirm('Delete this item from the inventory?');"
            class="cancel-link"
        >
            Delete
        </a>

    </td>

    <?php } ?>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>