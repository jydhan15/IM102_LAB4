<?php
include 'config.php';

$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
$suppliers = mysqli_query($conn, "SELECT id, name FROM suppliers ORDER BY name");

if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];

    $sql = "
    INSERT INTO products
    (name, description, price, stock, category_id, supplier_id)
    VALUES
    ('$name', '$description', $price, $stock, $category_id, $supplier_id)
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Add Product</h1>

<form method="POST">

    <label>Product Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Stock</label><br>
    <input type="number" name="stock" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <option value="">Select Category</option>

        <?php while($cat = mysqli_fetch_assoc($categories)){ ?>

            <option value="<?php echo $cat['id']; ?>">
                <?php echo $cat['name']; ?>
            </option>

        <?php } ?>

    </select><br><br>

    <label>Supplier</label><br>
    <select name="supplier_id" required>
        <option value="">Select Supplier</option>

        <?php while($sup = mysqli_fetch_assoc($suppliers)){ ?>

            <option value="<?php echo $sup['id']; ?>">
                <?php echo $sup['name']; ?>
            </option>

        <?php } ?>

    </select><br><br>

    <button type="submit" name="submit">
        Save Product
    </button>

    <a href="index.php">Cancel</a>

</form>

</div>

</body>
</html>