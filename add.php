<?php
require_once 'auth.php';
requireAdmin();
include 'config.php';

// Categories
$categories = mysqli_query(
    $conn,
    "SELECT id, name FROM categories ORDER BY name"
);

// Suppliers
$suppliers = mysqli_query(
    $conn,
    "SELECT id, name FROM suppliers ORDER BY name"
);

// Save new item
if (isset($_POST['submit'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $category_id = (int) $_POST['category_id'];
    $supplier_id = (int) $_POST['supplier_id'];

    $sql = "
        INSERT INTO products
        (
            name,
            description,
            price,
            stock,
            category_id,
            supplier_id
        )
        VALUES
        (
            '$name',
            '$description',
            $price,
            $stock,
            $category_id,
            $supplier_id
        )
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Item - Nena's Sari-sari Store</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>

<body>

<div class="container">

    <?php include 'navbar.php'; ?>

    <h1>Add New Item</h1>

    <p class="text-muted">
        Add a new product to the inventory.
    </p>

    <form method="POST">

        <label>Item Name</label>

        <input
            type="text"
            name="name"
            required
        >

        <br><br>

        <label>Description</label>

        <textarea
            name="description"
            required
        ></textarea>

        <br><br>

        <label>Price (₱)</label>

        <input
            type="number"
            step="0.01"
            name="price"
            required
        >

        <br><br>

        <label>Stock Quantity</label>

        <input
            type="number"
            name="stock"
            required
        >

        <br><br>

        <label>Category</label>

        <select
            name="category_id"
            required
        >

            <option value="">
                Select Category
            </option>

            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>

                <option value="<?php echo $cat['id']; ?>">

                    <?php echo htmlspecialchars($cat['name']); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <label>Supplier</label>

        <select
            name="supplier_id"
            required
        >

            <option value="">
                Select Supplier
            </option>

            <?php while ($sup = mysqli_fetch_assoc($suppliers)) { ?>

                <option value="<?php echo $sup['id']; ?>">

                    <?php echo htmlspecialchars($sup['name']); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <button
            type="submit"
            name="submit"
        >
            💾 Save Item
        </button>

        <a
            href="index.php"
            class="cancel-link"
        >
            Cancel
        </a>

    </form>

</div>

</body>

</html>