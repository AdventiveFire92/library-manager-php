<?php
require_once('database.php');

// Get category ID (same fallback as index.php)
$category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
if ($category_id == NULL || $category_id == FALSE) { $category_id = 1; }

// Category info
$queryCategory = 'SELECT * FROM categories WHERE categoryID = :category_id';
$statement1 = $db->prepare($queryCategory);
$statement1->bindValue(':category_id', $category_id, PDO::PARAM_INT);
$statement1->execute();
$category = $statement1->fetch();
$statement1->closeCursor();

// All categories (for left nav)
$queryAllCategories = 'SELECT * FROM categories ORDER BY categoryID';
$statement2 = $db->prepare($queryAllCategories);
$statement2->execute();
$categories = $statement2->fetchAll();
$statement2->closeCursor();

// Products for this category, SORTED ASC by name
$queryProducts = 'SELECT * FROM products WHERE categoryID = :category_id ORDER BY productName DESC';
$statement3 = $db->prepare($queryProducts);
$statement3->bindValue(':category_id', $category_id, PDO::PARAM_INT);
$statement3->execute();
$products = $statement3->fetchAll();
$statement3->closeCursor();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Library Book Manager</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<header>
    <h1>Library Book Manager</h1>
</header>
<main>
    <h1>Book List</h1>
    <aside>
        <h2>Categories</h2>
        <nav>
            <ul>
                <?php foreach ($categories as $c) : ?>
                    <li><a href="?category_id=<?php echo $c['categoryID']; ?>"><?php echo htmlspecialchars($c['categoryName']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </aside>
    <section>
        <h2><?php echo htmlspecialchars($category['categoryName']); ?> (Z–A)</h2>
        <table>
            <tr>
                <th>Name</th>
                <th class="right">Price</th>
            </tr>
            <?php foreach ($products as $product) : ?>
            <tr>
                <td><?php echo htmlspecialchars($product['productName']); ?></td>
                <td class="right"><?php echo number_format($product['listPrice'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <p class="last_paragraph"><a href="index.php?category_id=<?php echo $category_id; ?>">View Book List</a></p>
    </section>
</main>
<footer>
    <p>&copy; <?php echo date('Y'); ?> My Book Shop, Inc.</p>
</footer>
</body>
</html>
