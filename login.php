<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>SQUmate - Login</title>

        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />

        <link rel="stylesheet" href="css/bootstrap.min.css" />
    </head>

<body class="my-bg3">
     <section class="container-fluid p-5">

        <a href="index.html">
            <img src="images/logo.png" width="200" alt="SQUmate logo" />
        </a>

        <div class="card p-5 mt-4">

            <h2>Login Result</h2>

            <?php

            //connect to the database
            // __DIR__ returns the directory of the current PHP file.
            // The dot (.) joins the directory path with the file name.
            // We use __DIR__ to ensure that the correct database connection file
            // is included regardless of the current working directory.
            include __DIR__ ."/db_connect.php";
            
                //get the data from the form
                if (isset($_POST["login_name"]) && isset($_POST["login_email"]) && isset($_POST["login_password"])){
                    $name = trim($_POST["login_name"]);
                    $email = trim($_POST["login_email"]);
                    $password = $_POST["login_password"];

                    //check if any field is empty
                    if ($name == "" || $email == "" || $password == ""){
                        echo "<p class='text-danger'>Please fill in all fields.</p>";
                    }

                    else{
                        // specify the sql query
                        $sql = "SELECT * FROM users";

                        // execute the query
                        $result = mysqli_query($conn , $sql);

                        $found = false;

                        //check if there are records
                        if (mysqli_num_rows($result) > 0){
                            //search for the user
                            while ($row = mysqli_fetch_assoc($result)){
                                if ($row["name"] === $name && $row["email"] === $email && $row["password"] === $password){
                                    $found = true;

                                    echo "<p class='text-success'>Login successful!</p>";

                                    //display the user info
                                    echo "<table class='table table-bordered'>";

                                    echo "<tr>
                                            <th>Full Name</th>
                                            <th>Email Address</th>
                                            </tr>";
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
                                    echo "</tr>";

                                    echo "</table>";

                                    break;
                                }
                            }
                        }

                        // if the user was not found
                        if ($found == false){
                            echo "<p class='text-danger'>Invalid login information.</p>";
                        }
                        
                    }
                }

                else{
                    echo "<p class='text-danger'>Please submit the login form first.</p>";
                }

                //close the database connection
                mysqli_close($conn);

                ?>
            <a href="index.html" class="btn btn-primary mt-3">Back to Home</a>

            </div>
            </section>
</body>
</html>