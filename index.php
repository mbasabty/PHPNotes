<!DOCTYPE html>
<!--
Front page of the Remedies website
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Remedies For Sale</title>
        <link rel="stylesheet" href="css/web.css"/>
    </head>
    <body>
        <h2>Remedies For Sale</h2>
        <h3>Order Form</h3>
        <p>
            <form action="getOrder.php" method="post">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Product Name
                            </th>
                            <th>
                                Product Price
                            </th>
                            <th>
                                Quantity
                            </th>
                        </tr>
                    </thead>
                    <tbody>
        </p>
                        <?php
                        include_once 'incl/dbconn.php';
                        function lctrl($num, $pid) {
                            $str = "<select name='$pid'>\n";
                            for($i = 0; $i <= $num; ++$i) {
                                $str .= "<option value='$i'>$i</option>\n";
                            }
                            $str .= "</select>";
                            return $str;
                        }
                        $result = $conn->query("SELECT product_id, product_name, product_price 
                                                FROM product 
                                                ORDER BY product_name" );
                        if($result) {
                            foreach ($result as $row) {
                                echo "<tr>
                                        <td>" . $row['product_name']  . "</td>" .
                                       "<td>R". $row['product_price'] . "</td>" .
                                       "<td>" . lctrl(10, $row['product_id']) . "</td>
                                     </tr>\n";
                            }
                        } else {
                            echo "DB query failed.";
                        }
                        mysqli_free_result($result);
                        ?>
                    </tbody>
                 </table>
                <p>
                    <input type='submit' value='Submit Order'>
                </p>
            </form>
        <pre>
        </pre>
    </body>
</html>
