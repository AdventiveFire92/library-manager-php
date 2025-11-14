<?php
require_once('database.php');

// Read inputs
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$name = filter_input(INPUT_POST, 'name');
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);

$errors = [];

if ($product_id === false || $product_id === null) { $errors[] = 'ID de producto inválido.'; }
if ($category_id === false || $category_id === null) { $errors[] = 'Categoría inválida.'; }
if ($name === null || trim($name) === '') { $errors[] = 'El nombre es obligatorio.'; }
if ($price === false || $price === null) { $errors[] = 'Precio inválido.'; }

if ($errors) {
    include('error.php');
    exit;
}

// Update product
$query = 'UPDATE products
          SET productName = :name, listPrice = :price
          WHERE productID = :product_id';
$statement = $db->prepare($query);
$statement->bindValue(':name', $name);
$statement->bindValue(':price', $price);
$statement->bindValue(':product_id', $product_id, PDO::PARAM_INT);
$statement->execute();
$statement->closeCursor();

// Redirect back to the list (same category)
header('Location: index.php?category_id=' . urlencode($category_id));
exit;
