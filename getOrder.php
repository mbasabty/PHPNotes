<!DOCTYPE html>
<!--
Captures the order sent from index.php
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Your Order</title>
        <link rel="stylesheet" href="css/web.css"/>
    </head>
    <body>
        <h2>Your Order</h2>
        
        <?php
        //NOTE! In the video I used $amts, but this became superfluous as
        //soon as I defined $iamts[], so ignore $amts - I have removed it below
        
        include_once 'incl/dbconn.php';
        
        $sql = "SELECT product_id, product_name, product_price 
                FROM product 
                WHERE product_id IN(";
                
        $ids = "";
        $iamts = array();
        //$amts = "";
        $total = 0;
        
        foreach ($_POST as $key => $value) {
            if($value > 0) {
                //echo "$key -> $value<br>";
                $ids .= "$key, ";
                //$amts .= "$value, ";
                $iamts[$key] = $value;
            }
            //echo "$key -> $value<br>";
        }
        
        $sql .= substr($ids, 0, strlen($ids)-2) . ") ORDER BY product_name";
        //echo "<br>$sql<br><br>";
        
        $result = $conn->query($sql);
        if($result) {
            echo "<table>
                        <tr>
                            <th>Name</th>
                            <th>Price</th>". 
                            "<th>Quantity</th>
                            <th>Cost</th>
                        </tr>";

            foreach ($result as $row) {
                echo "<tr>
                    <td>" .$row['product_name'] . "</td>" .
                    "<td style='text-align: right'>" . $row['product_price'] ."</td>
                    <td style='text-align: center'>" . $iamts[$row['product_id']] . "</td>" .
                    "<td style='text-align: right'>" . $iamts[$row['product_id']] * $row['product_price'] ."</td></tr>\n";
                $total += $iamts[$row['product_id']] * $row['product_price'];
            }
            echo "<tr>
                    <td colspan='3' style='text-align: right'>" .
                        "<strong>Order Total: </strong>
                    </td>
                    <td><b>R " ."$total</b></td></tr>
                 </table>";
        } else {
            echo "DB query failed.";
        }
        
        mysqli_free_result($result);
        ?>
    </body>
</html>
