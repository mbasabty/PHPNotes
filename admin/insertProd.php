<!DOCTYPE html>
<!--
Inserts a new product onto the database
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Product Insertion</title>
        <link rel="stylesheet" href="../css/web.css">
    </head>
    <body>
        <h2>Product Insertion</h2>
        <?php
            include_once '../incl/dbconn.php';
            
            $sql1 = "INSERT INTO product (";
            $sql2 = ") VALUES (";
                foreach ($_POST as $key => $value) {
                    $sql1 .= $key .",";
                    if($key == "product_name") {
                        $sql2 .= "'$value'" . ",";
                    } else {
                        $sql2 .= $value . ",";
                    }
            }

            $query = substr($sql1, 0, strlen($sql1) - 1) .
                    substr($sql2, 0, strlen($sql2) - 1) . ")";
            echo $query;
            
            $result = $conn->query($query);
            if($result) {
                echo "<p>Product $_POST[product_name] was successfully inserted.</p>" .
                     "<p><a href='../index.php' target='blank'>View products</a></p>";
            } else {
                echo "<p><b>ERROR! </b>Product $_POST[product_name] could not be inserted.<br>" .
                $conn->error . "</p>";
            }
        ?>
        <p>
            <a href="addProd.php">Add another product</a>
        </p>
    </body>
</html>
