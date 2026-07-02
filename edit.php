<?php
require_once 'auth.php';
requireAdmin();
include 'config.php';

$id = (int) $_GET['id'];

// Get product
$product = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id = $id"
    )
);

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

// Update item
if (isset($_POST['submit'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $category_id = (int) $_POST['category_id'];
    $supplier_id = (int) $_POST['supplier_id'];

    $sql = "
        UPDATE products
        SET
            name = '$name',
            description = '$description',
            price = $price,
            stock = $stock,
            category_id = $category_id,
            supplier_id = $supplier_id
        WHERE id = $id
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Item - Nena's Sari-sari Store</title>

    <link rel="stylesheet" href="style.css?v=2">

</head>

<body>

<div class="container">

    <?php include 'navbar.php'; ?>

    <h1>Edit Item</h1>

    <p class="text-muted">
        Update the details of this inventory item.
    </p>

    <form method="POST">

        <label>Item Name</label>

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($product['name']); ?>"
            required
        >

        <br><br>

        <label>Description</label>

        <textarea
            name="description"
            required
        ><?php echo htmlspecialchars($product['description']); ?></textarea>

        <br><br>

        <label>Price (₱)</label>

        <input
            type="number"
            step="0.01"
            name="price"
            value="<?php echo $product['price']; ?>"
            required
        >

        <br><br>

        <label>Stock Quantity</label>

        <input
            type="number"
            name="stock"
            value="<?php echo $product['stock']; ?>"
            required
        >

        <br><br>

        <label>Category</label>

        <select
            name="category_id"
            required
        >

            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>

                <option
                    value="<?php echo $cat['id']; ?>"
                    <?php if ($cat['id'] == $product['category_id']) echo "selected"; ?>
                >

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

            <?php while ($sup = mysqli_fetch_assoc($suppliers)) { ?>

                <option
                    value="<?php echo $sup['id']; ?>"
                    <?php if ($sup['id'] == $product['supplier_id']) echo "selected"; ?>
                >

                    <?php echo htmlspecialchars($sup['name']); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <button
            type="submit"
            name="submit"
        >
            ✅ Update Item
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