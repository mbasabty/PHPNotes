<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Product Insertion</title>
        <link rel="stylesheet" href="../css/web.css">
    </head>

    <body>

        <h2>Product Insertion</h2>

        <?php

            // Connect to database
            include_once '../incl/dbconn.php';

            // Get and validate input
            $product_name  = trim($_POST['product_name']);
            $product_price = (float) $_POST['product_price'];

            // Basic validation
            if(empty($product_name) || $product_price <= 0) {
                echo "<p><b>Error:</b> Invalid product data.</p>";
                exit;
            }

            // Prepare SQL (SAFE)
            $stmt = $conn->prepare(
                "INSERT INTO product (product_name, product_price) VALUES (?, ?)"
            );

            // Bind parameters (s = string, d = double)
            $stmt->bind_param("sd", $product_name, $product_price);

            // Execute query
            if($stmt->execute()) {

                echo "<p>Product <b>" . htmlspecialchars($product_name) . "</b> was successfully inserted.</p>";
                echo "<p><a href='../index.php' target='_blank'>View products</a></p>";

            } else {

                echo "<p><b>ERROR!</b> Product could not be inserted.<br>" . $stmt->error . "</p>";
            }

            // Close statement
            $stmt->close();

            ?>

        <p>
            <a href="addProd.php">Add another product</a>
        </p>

    </body>
</html>