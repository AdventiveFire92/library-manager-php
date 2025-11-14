<?php
require_once('database.php');

// Get product_id from POST or GET
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
if ($product_id === null) {
    $product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
}

if ($product_id === null || $product_id === false) {
    $error = 'Invalid book ID.';
} else {
    // Fetch product and its category
    $query = 'SELECT p.productID, p.productName, p.listPrice, p.categoryID, c.categoryName
              FROM products p
              JOIN categories c ON p.categoryID = c.categoryID
              WHERE p.productID = :product_id';
    $statement = $db->prepare($query);
    $statement->bindValue(':product_id', $product_id, PDO::PARAM_INT);
    $statement->execute();
    $product = $statement->fetch(PDO::FETCH_ASSOC);
    $statement->closeCursor();
    if (!$product) {
        $error = 'Book not found.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Library Book Manager - Modify</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<header>
    <h1>Library Book Manager</h1>
</header>

<main>
    <section>
        <h2>Modify Book</h2>

        <?php if (!empty($error)) : ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <p><a href="index.php">View Book List</a></p>
        <?php else: ?>
                <form id="add_product_form" action="modify_product.php" method="post">
                <input type="hidden" name="product_id" value="<?php echo (int)$product['productID']; ?>">
                <input type="hidden" name="category_id" value="<?php echo (int)$product['categoryID']; ?>">

                <label>Name:</label><br>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['productName']); ?>" required>
                <br><br>

                <label>Price:</label><br>
                <input type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars($product['listPrice']); ?>" required>
                <br>

                <label>&nbsp;</label><br>
                <input type="submit" value="Modify Book">
            </form>

            <p class="last_paragraph"><br>
                <a href="index.php?category_id=<?php echo (int)$product['categoryID']; ?>">View Book List</a>
            </p>
        <?php endif; ?>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> My Book Shop, Inc.</p>
</footer>
</body>
</html>
