<!DOCTYPE html>
<!--
Form for adding a new product to the remedies database
-->
<html>
    <head>
        <title>Add New Product</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/web.css"> <!-- links your css file -->
    </head>
    <body>
        <h2>Add New Product</h2>
        <div>
            <?php
                    if ($_COOKIE['logged'] && $_COOKIE['level'] <= 3) {
                        include_once '../incl/dbconn.php';
                        
                    echo "<form action='insertProd.php' method='post'>\n" .
                                "<p>
                                    <input type = 'text' 
                                           name = 'product_name' 
                                           placeholder = 'Product name'>
                                </p>\n".
                                "<p>
                                    <input type = 'text' 
                                           name = 'product_price' 
                                           placeholder = 'Product price'>
                                </p>\n".
                                "<p>
                                    <select name='supplier_id'>
                                        <option value='0'>None
                                    </option>";

                            $result = $conn->query("SELECT supplier_name, supplier_id 
                                                    FROM supplier 
                                                    ORDER BY supplier_name");
                            if($result) {
                                foreach ($result as $row) {
                                    echo "<option value='$row[supplier_id]'>
                                            $row[supplier_name]
                                          </option>\n";
                                }
                            }
                    
                             echo "</select>&nbsp;&nbsp;Supplier" .
                                 "<p>
                                    <input type = 'text' 
                                           name = 'units_in_stock' 
                                           size = '6' 
                                           placeholder = 'Units'>
                                 </p>\n" .
                                "<p>
                                    <input type = 'submit' 
                                           value = 'Submit'>
                                </p>";
            
                        mysqli_free_result($result);
                    
                    } else {
                        echo "<p style='color: #ff0000;
                                 font-weight : bold' >
                                 Unauthorised access!
                             </p>\n";
                    }
                    ?>
                    </form>
        </div>
        <p>
            
        </p>
    </body>
</html>
