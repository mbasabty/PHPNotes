<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="../css/web.css"> <!-- links your css file -->
    </head>
    <body>
        <h2>Login and Menu</h2>
        <?php
        include_once '../incl/dbconn.php'; // connnecting your database
        
        foreach ($_POST as $key => $value) { // helps debugging 
            echo "$key -> $value<br>";
        } 
        
        $sql = "SELECT * 
                FROM user 
                WHERE user_name = '$_POST[user_name]' AND user_pwd = '$_POST[user_pwd]'";
       
        $result = $conn->query($sql);
       
        if($result) {                                   //if result is true
            if($result->num_rows == 1) {                    // if result at the field name "num_row" =  1
                $row = $result->fetch_assoc();                  // then row is assigned to retrieve a single row
    
                setcookie("level",$row["user_level_id"]);
                setcookie("logged", 1);
                
                echo "<p>
                        <b>Welcome $row[User_full_name]!</b>
                     </p>";

                $hold .= "<p>
                            <b>Please choose the Administrative Function you need below:</b>
                         </p>".
                        
                        "<ol>\n".
                            "<li><a href='addProd.php'>Add a New Product</a></li>\n".
                            "<li><a href='delProd.php'>Delete a Product</a></li>\n".
                        "</ol>\n";

                echo $hold;
                mysqli_free_result($result);

            } else {
                echo "<p>
                        <b>Login failure.</b>
                     </p>
                     <p>
                        <a href='index.html'>Login</a>
                    </p>";
            }
        } else {
            echo "<p>$conn->error</p>";
        }
        ?>
    </body>
</html>
