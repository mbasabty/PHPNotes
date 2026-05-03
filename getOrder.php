<!DOCTYPE html>
<!-- HTML5 document declaration -->

<html>
<head>
    <meta charset="UTF-8">
    <title>Your Order</title>

    <!-- Link to CSS file -->
    <link rel="stylesheet" href="css/web.css"/>
</head>

<body>
        <!-- Page heading -->
        <h2>Your Order</h2>
        
        <?php

            // Connect to the database
            include_once 'incl/dbconn.php';
            
            // Start building SQL query
            // We will add product IDs dynamically based on what user selected
            $sql = "SELECT product_id, product_name, product_price 
                    FROM product 
                    WHERE product_id IN(";
                        
            // Will store product IDs as a string: "1, 2, 3"
            $ids = "";

            // Associative array: product_id => quantity
            $iamts = array();

            // Total cost accumulator
            $total = 0;
            
            // Loop through all submitted form data
            foreach ($_POST as $key => $value) {

                // Only include products where quantity > 0
                if($value > 0) {

                    // Add product ID to list
                    $ids .= "$key, ";

                    // Store quantity in array
                    $iamts[$key] = $value;
                }
            }
            
            // Remove last comma and space, then close SQL bracket
            $sql .= substr($ids, 0, strlen($ids)-2) . ") ORDER BY product_name";

            // Execute query
            $result = $conn->query($sql);

            // Check if query succeeded
            if($result) {

                // Start table output
                echo "<table>
                        <tr>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Cost</th>
                        </tr>";

                // Loop through each product returned from DB
                foreach ($result as $row) {

                    // Calculate cost for this product
                    $cost = $iamts[$row['product_id']] * $row['product_price'];

                    // Output row
                    echo "<tr>
                            <td>" .$row['product_name'] . "</td>
                            <td style='text-align: right'>" . $row['product_price'] ."</td>
                            <td style='text-align: center'>" . $iamts[$row['product_id']] . "</td>
                            <td style='text-align: right'>" . $cost ."</td>
                        </tr>\n";

                    // Add to total
                    $total += $cost;
                }

                // Output total row
                echo "<tr>
                        <td colspan='3' style='text-align: right'>
                            <strong>Order Total:</strong>
                        </td>
                        <td><b>R " . $total . "</b></td>
                    </tr>
                    </table>";

            } else {
                // If query fails
                echo "DB query failed.";
            }
            
            // Free memory used by result
            mysqli_free_result($result);
        ?>
    </body>
</html>