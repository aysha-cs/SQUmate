<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>SQUmate - Questionnaire Result</title>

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

            <h2>Questionnaire Result</h2>

            <?php
                //connect to the database
                include __DIR__ . "/db_connect.php";

                //check if the form was submitted
                if (isset($_POST["fullName"]) && isset($_POST["studentEmail"]) && isset($_POST["studentId"]) && isset($_POST["rating"]) && isset($_POST["tools"]) && isset($_POST["comments"])){
                    // get the data from the form
                    $name = trim($_POST["fullName"]);
                    $email = trim($_POST["studentEmail"]);
                    $studentId = trim($_POST["studentId"]);
                    $rating = $_POST["rating"];
                    $comments = trim($_POST["comments"]);

                    // convert the selected tools array into a string
                    $tools = implode(", ", $_POST["tools"]);

                    //check if any field is empty
                    if ($name == "" || $email == "" || $studentId == "" || $rating == "" || $tools == "" || $comments == ""){
                        echo "<p class='text-danger'>Please fill in all fields.</p>";
                    }

                    else{

                    // protect the SQL query from special characters
                    $name = mysqli_real_escape_string($conn, $name);
                    $email = mysqli_real_escape_string($conn, $email);
                    $studentId = mysqli_real_escape_string($conn, $studentId);
                    $rating = mysqli_real_escape_string($conn, $rating);
                    $tools = mysqli_real_escape_string($conn, $tools);
                    $comments = mysqli_real_escape_string($conn, $comments);

                    // specify the SQL query to insert the data
                    $sql = "INSERT INTO feedback
                            (fullName, studentEmail,
                            studentId, rating,
                            tools, comments)

                            VALUES ('$name', '$email',
                            '$studentId', '$rating',
                            '$tools', '$comments')";

                    // excute the insert query
                    if (mysqli_query($conn, $sql)){
                        echo "<p class='text-success'>Thank you for your feedback!</p>";

                        //get the id of the record
                        $id = mysqli_insert_id($conn);

                        // retrive the submitted record
                        $sql = "SELECT * FROM feedback WHERE id = $id";

                        // execute the selected query
                        $result = mysqli_query($conn, $sql);

                        //check if there are records
                        if(mysqli_num_rows($result) > 0){
                            echo "<table class='table table-bordered'>";

                            // rettrieve the record
                            while ($row = mysqli_fetch_assoc($result)){

                                echo "<tr>";
                                echo "<th>Full Name</th>";
                                echo "<td>" . htmlspecialchars($row["fullName"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Student Email</th>";
                                echo "<td>" . htmlspecialchars($row["studentEmail"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Student ID</th>";
                                echo "<td>" . htmlspecialchars($row["studentId"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Rating</th>";
                                echo "<td>" . htmlspecialchars($row["rating"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Selected Tools</th>";
                                echo "<td>" . htmlspecialchars($row["tools"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Suggestions</th>";
                                echo "<td>" . htmlspecialchars($row["comments"]) . "</td>";
                                echo "</tr>";
                            }

                            echo "</table>";
                        }
                    }

                    else{
                        echo "<p class='text-danger'>Failed to submit the feedback.</p>";
                    }
                }
            }

            else{
                echo "<p class='text-danger'>Please complete the questionnaire.</p>";
            }



            // close the database connection
            mysqli_close($conn);

            ?>

            <a href="questionnaire.html" class="btn btn-primary mt-3">
                Back to Questionnaire
            </a>

        </div>

    </section>

</body>
</html>