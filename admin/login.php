<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Login</title>

        <!-- Link to CSS -->
        <link rel="stylesheet" href="../css/web.css">
    </head>

    <body>

        <h2>Login and Menu</h2>

        <?php
            // Connect to database
            include_once '../incl/dbconn.php';

            // Get form input safely
            $username = $_POST['user_name'];
            $password = $_POST['user_pwd'];

            // Prepare SQL (safer than direct insertion)
            $stmt = $conn->prepare("SELECT * FROM user WHERE user_name = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();

            // Get result
            $result = $stmt->get_result();

            if($result && $result->num_rows == 1) {

                // Fetch user row
                $row = $result->fetch_assoc();

                // Verify password (assumes password is hashed in DB)
                if(password_verify($password, $row['user_pwd'])) {

                    // Set cookies
                    setcookie("level", $row["user_level_id"]);
                    setcookie("logged", 1);

                    // Welcome message
                    echo "<p>
                            <b>Welcome {$row['User_full_name']}!</b>
                        </p>";

                    // Menu options
                    echo "<p>
                            <b>Please choose the Administrative Function you need below:</b>
                        </p>
                        <ol>
                            <li><a href='addProd.php'>Add a New Product</a></li>
                            <li><a href='delProd.php'>Delete a Product</a></li>
                        </ol>";

                } else {
                    // Wrong password
                    echo "<p><b>Invalid password.</b></p>";
                    echo "<p><a href='index.html'>Login</a></p>";
                }

            } else {
                // User not found
                echo "<p><b>Login failure.</b></p>";
                echo "<p><a href='index.html'>Login</a></p>";
            }

            // Close statement
            $stmt->close();

        ?>

    </body>
</html>