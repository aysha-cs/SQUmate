<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>SQUmate - Contact Result</title>

    <meta charset="utf-8" />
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

            <h2>Contact Result</h2>

            <?php

            //connect to the database
            include __DIR__ . "/db_connect.php";

            //check if the form was submitted
            if (isset($_POST["student_name"]) && isset($_POST["student_email"]) && isset($_POST["contact_topic"]) && isset($_POST["message"])){
                // get the data from the form
                $name = trim($_POST["student_name"]);
                $email = trim($_POST["student_email"]);
                $topic = $_POST["contact_topic"];
                $message = trim($_POST["message"]);

                // get the reply method
                $reply = "";

                if (isset($_POST["reply_method"])){
                    $reply = $_POST["reply_method"];
                }

                // check if the permission checkbox is selected
                $permission = "No";

                if (isset($_POST["permission"])){
                    $permission = "Yes";
                }

                // get the attachment file name
                $attachment = "";

                if (isset($_FILES["attachment"]["name"])){
                    $attachment = $_FILES["attachment"]["name"];
                }

                // check if any required field is empty
                if ($name == "" || $email == "" || $topic == "" || $message == ""){
                    echo "<p class='text-danger'>Please fill in all required fields.</p>";
                }

                else{

                    // protect the SQL query from special characters
                    $name = mysqli_real_escape_string($conn, $name);
                    $email = mysqli_real_escape_string($conn, $email);
                    $topic = mysqli_real_escape_string($conn, $topic);
                    $reply = mysqli_real_escape_string($conn, $reply);
                    $message = mysqli_real_escape_string($conn, $message);
                    $attachment = mysqli_real_escape_string($conn, $attachment);

                    // specify the SQL query to insert the data
                    $sql = "INSERT INTO contact_messages
                            (student_name, student_email,
                            contact_topic, reply_method,
                            message, attachment, permission)

                            VALUES ('$name', '$email',
                            '$topic', '$reply',
                            '$message', '$attachment', '$permission')";

                    // excute the insert query
                    if (mysqli_query($conn, $sql)){
                        echo "<p class='text-success'>Your message has been submitted successfullt!</p>";

                        //get the id of the record
                        $id = mysqli_insert_id($conn);

                        // retrive the submitted record
                        $sql = "SELECT * FROM contact_messages WHERE id = $id";

                        // execute the selected query
                        $result = mysqli_query($conn, $sql);

                        //check if there are records
                        if(mysqli_num_rows($result) > 0){
                            echo "<table class='table table-bordered'>";

                            // rettrieve the record
                            while ($row = mysqli_fetch_assoc($result)){

                                echo "<tr>";
                                echo "<th>Full Name</th>";
                                echo "<td>" . htmlspecialchars($row["student_name"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Email</th>";
                                echo "<td>" . htmlspecialchars($row["student_email"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Topic</th>";
                                echo "<td>" . htmlspecialchars($row["contact_topic"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Reply Method</th>";
                                echo "<td>" . htmlspecialchars($row["reply_method"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Message</th>";
                                echo "<td>" . htmlspecialchars($row["message"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Attachment</th>";
                                echo "<td>" . htmlspecialchars($row["attachment"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Permission</th>";
                                echo "<td>" . htmlspecialchars($row["permission"]) . "</td>";
                                echo "</tr>";
                            }

                            echo "</table>";
                        }
                    }

                    else{
                        echo "<p class='text-danger'>Failed to submit the message.</p>";
                    }
                }
            }

            else{
                echo "<p class='text-danger'>Please submit the contact form first.</p>";
            }
            
            //close the database connection
            mysqli_close($conn);
                    
            ?>
             <a href="contact.html" class="btn btn-primary mt-3">Back to Contact</a>

            </div>
            </section>
</body>
</html>

