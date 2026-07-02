<?php
require_once 'auth.php';
requireLogin();
include 'config.php';

$summary = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT
            COUNT(*) AS total_products,
            SUM(stock) AS total_stock,
            SUM(price * stock) AS total_value
        FROM products
    ")
);

$categoryReport = mysqli_query($conn, "
    SELECT
        c.name,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock),0) AS total_stock,
        COALESCE(SUM(p.price * p.stock),0) AS total_value,
        COALESCE(AVG(p.price),0) AS avg_price
    FROM categories c
    LEFT JOIN products p
        ON c.id = p.category_id
    GROUP BY c.id, c.name
    ORDER BY total_value DESC
");

$supplierReport = mysqli_query($conn, "
    SELECT
        s.name,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock),0) AS total_stock
    FROM suppliers s
    LEFT JOIN products p
        ON s.id = p.supplier_id
    GROUP BY s.id, s.name
    ORDER BY products DESC
");

$lowStock = mysqli_query($conn, "
    SELECT
        p.name,
        p.stock,
        c.name AS category
    FROM products p
    JOIN categories c
        ON p.category_id = c.id
    WHERE p.stock < 20
    ORDER BY p.stock ASC
");
?>

<!DOCTYPE html>
<html>

<head>

    <title>Reports - Nena's Sari-sari Store</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>

<body>

<div class="container">

    <?php include 'navbar.php'; ?>

    <h1>📊 Inventory Reports</h1>

    <p class="text-muted">
        Overview of Nena's Sari-sari Store inventory.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Items</h3>
            <p><?php echo $summary['total_products']; ?></p>
        </div>

        <div class="card">
            <h3>Total Stock</h3>
            <p><?php echo $summary['total_stock']; ?></p>
        </div>

        <div class="card">
            <h3>Total Value</h3>
            <p>₱<?php echo number_format($summary['total_value'], 2); ?></p>
        </div>

    </div>

    <h2>By Category</h2>

    <table>

        <tr>
            <th>Category</th>
            <th>Items</th>
            <th>Total Stock</th>
            <th>Total Value</th>
            <th>Average Price</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($categoryReport)) { ?>

        <tr>

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo $row['products']; ?></td>

            <td><?php echo $row['total_stock']; ?></td>

            <td>₱<?php echo number_format($row['total_value'], 2); ?></td>

            <td>₱<?php echo number_format($row['avg_price'], 2); ?></td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <h2>By Supplier</h2>

    <table>

        <tr>
            <th>Supplier</th>
            <th>Items Supplied</th>
            <th>Total Stock</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($supplierReport)) { ?>

        <tr>

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo $row['products']; ?></td>

            <td><?php echo $row['total_stock']; ?></td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <h2>⚠️ Low Stock Alert (Below 20 Units)</h2>

    <table>

        <tr>
            <th>Item Name</th>
            <th>Category</th>
            <th>Remaining Stock</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($lowStock)) { ?>

        <tr class="low-stock-row">

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td class="low-stock-text">
                <?php echo $row['stock']; ?> ⚠️
            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>

</html>