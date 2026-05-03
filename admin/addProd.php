<!DOCTYPE html>
<html>
    <head>
        <title>Add New Product</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/web.css">
    </head>

    <body>

        <h2>Add New Product</h2>

        <div>

        <?php

            // Secure cookie check
            if (isset($_COOKIE['logged'], $_COOKIE['level']) && $_COOKIE['logged'] == 1 && $_COOKIE['level'] <= 3) {
                include_once '../incl/dbconn.php';
                echo "<form action='insertProd.php' method='post'>";
                // Product name
                echo "<p>
                        <input type='text' 
                            name='product_name' 
                            placeholder='Product name'
                            required>
                    </p>";
                // Product price
                echo "<p>
                        <input type='number' 
                            name='product_price' 
                            step='0.01'
                            placeholder='Product price'
                            required>
                    </p>";
                    
                // Supplier dropdown
                echo "<p>
                        <select name='supplier_id'>
                            <option value='0'>None</option>";

                $result = $conn->query("
                    SELECT supplier_name, supplier_id 
                    FROM supplier 
                    ORDER BY supplier_name
                ");

                if ($result) {
                    foreach ($result as $row) {

                        // Escape output
                        $name = htmlspecialchars($row['supplier_name']);
                        $id   = (int)$row['supplier_id'];

                        echo "<option value='$id'>$name</option>";
                    }
                }

                echo "</select> Supplier</p>";

                // Units in stock
                echo "<p>
                        <input type='number' 
                            name='units_in_stock' 
                            min='0'
                            placeholder='Units'
                            required>
                    </p>";

                // Submit button
                echo "<p>
                        <input type='submit' value='Submit'>
                    </p>";

                echo "</form>";

                mysqli_free_result($result);

            } else {

                echo "<p style='color:red; font-weight:bold;'>
                        Unauthorised access!
                    </p>";
            }

        ?>

        </div>

    </body>
</html>