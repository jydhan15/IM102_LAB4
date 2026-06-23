<?php
include 'config.php';

$id = (int)$_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id = $id")
);

$categories = mysqli_query(
    $conn,
    "SELECT id, name FROM categories ORDER BY name"
);

$suppliers = mysqli_query(
    $conn,
    "SELECT id, name FROM suppliers ORDER BY name"
);

if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $supplier_id = (int)$_POST['supplier_id'];

    $sql = "
    UPDATE products
    SET
        name='$name',
        description='$description',
        price=$price,
        stock=$stock,
        category_id=$category_id,
        supplier_id=$supplier_id
    WHERE id=$id
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Edit Product</h1>

<form method="POST">

    <label>Product Name</label><br>
    <input
        type="text"
        name="name"
        value="<?php echo $product['name']; ?>"
        required
    ><br><br>

    <label>Description</label><br>
    <textarea name="description" required><?php echo $product['description']; ?></textarea><br><br>

    <label>Price</label><br>
    <input
        type="number"
        step="0.01"
        name="price"
        value="<?php echo $product['price']; ?>"
        required
    ><br><br>

    <label>Stock</label><br>
    <input
        type="number"
        name="stock"
        value="<?php echo $product['stock']; ?>"
        required
    ><br><br>

    <label>Category</label><br>
    <select name="category_id" required>

        <?php while($cat = mysqli_fetch_assoc($categories)){ ?>

        <option
            value="<?php echo $cat['id']; ?>"
            <?php if($cat['id'] == $product['category_id']) echo 'selected'; ?>
        >
            <?php echo $cat['name']; ?>
        </option>

        <?php } ?>

    </select><br><br>

    <label>Supplier</label><br>
    <select name="supplier_id" required>

        <?php while($sup = mysqli_fetch_assoc($suppliers)){ ?>

        <option
            value="<?php echo $sup['id']; ?>"
            <?php if($sup['id'] == $product['supplier_id']) echo 'selected'; ?>
        >
            <?php echo $sup['name']; ?>
        </option>

        <?php } ?>

    </select><br><br>

    <button type="submit" name="submit">
        Update Product
    </button>

    <a href="index.php">Cancel</a>

</form>

</div>

</body>
</html>