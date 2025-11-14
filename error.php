<!DOCTYPE html>
<html>

<!-- the head section -->
<head>
    <title>Library Book Manager</title>
    <link rel="stylesheet" type="text/css" href="main.css" />
</head>

<!-- the body section -->
<body>
    <header><h1>Library Book Manager</h1></header>

    <main>
        <h2 class="top">Error</h2>
        <p><?php echo $error; ?></p>
		
		<p><a href="add_product_form.php">Add Book</a></p>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> My Book Shop, Inc.</p>
    </footer>
</body>
</html>