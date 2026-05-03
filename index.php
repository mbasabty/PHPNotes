<!DOCTYPE html>
<!-- Declares HTML5 document -->

<html>
<head>
    <meta charset="UTF-8">
    <title>Remedies For Sale</title>

    <!-- Link to external CSS file -->
    <link rel="stylesheet" href="css/web.css"/>
</head>

<body>

    <!-- Main page heading -->
    <h2>Remedies For Sale</h2>

    <!-- Section heading -->
    <h3>Order Form</h3> 

    <!-- Form starts here: sends data to getOrder.php using POST -->
    <form action="getOrder.php" method="post">

        <!-- Table to display products -->
        <table>

            <!-- Table header -->
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Product Price</th>
                    <th>Quantity</th>
                </tr>
            </thead>

            <!-- Table body where product rows will be added -->
            <tbody>

                <?php
                // Include database connection
                include_once 'incl/dbconn.php';

                // Function to create a dropdown list (0 to $num)
                function lctrl($num, $pid) {
                    $str = "<select name='$pid'>\n";

                    // Loop to create options (0–10)
                    for($i = 0; $i <= $num; ++$i) {
                        $str .= "<option value='$i'>$i</option>\n";
                    }

                    $str .= "</select>";
                    return $str;
                }

                // Query to get product data
                $result = $conn->query("
                    SELECT product_id, product_name, product_price 
                    FROM product 
                    ORDER BY product_name
                ");

                // Check if query worked
                if($result) {

                    // Loop through each product row
                    foreach ($result as $row) {

                        // Output a table row for each product
                        echo "<tr>
                                <td>" . $row['product_name']  . "</td>
                                <td>R" . $row['product_price'] . "</td>
                                <td>" . lctrl(10, $row['product_id']) . "</td>
                              </tr>\n";
                    }

                } else {
                    // If query fails
                    echo "DB query failed.";
                }

                // Free result memory
                mysqli_free_result($result);
                ?>

            </tbody>
        </table>

        <!-- Submit button -->
        <p>
            <input type='submit' value='Submit Order'>
        </p>

    </form>

</body>
</html>