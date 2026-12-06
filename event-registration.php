<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <title>SQUmate - Event Registration Result</title>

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

            <h2>Event Registration Result</h2>
            <?php
            //connect to the database
            include __DIR__ . "/db_connect.php";

            //check if the form was submitted
            if (isset($_POST["student_name"]) && isset($_POST["student_email"]) && isset($_POST["student_id"]) && isset($_POST["college"]) && isset($_POST["club_name"]) && isset($_POST["event_type"]) && isset($_POST["interests"]) && isset($_POST["notes"])){
                // get the data from the form
                $name = trim($_POST["student_name"]);
                $email = trim($_POST["student_email"]);
                $studentId = trim($_POST["student_id"]);
                $college = $_POST["college"];
                $club = trim($_POST["club_name"]);
                $eventType = $_POST["event_type"];
                $notes = trim($_POST["notes"]);

                // convert the selected interests array into a string
                $interests = implode(", ", $_POST["interests"]);

                // check if any required field is empty
                if ($name == "" || $email == "" || $studentId == "" || $college == "" || $club == "" || $eventType == "" || $interests == ""){
                    echo "<p class='text-danger'>Please fill in all required fields.</p>";
                }

                // check the length of the additional information
                else if (strlen($notes) > 300){

                    echo "<p class='text-danger'>Notes must not exceed 300 characters.</p>";
                }

                // notes are required if the event type is other
                else if ($eventType == "other" && $notes == ""){

                    echo "<p class='text-danger'>Please specify the event type.</p>";
                }

                else{

                    // protect the SQL query from special characters
                    $name = mysqli_real_escape_string($conn, $name);
                    $email = mysqli_real_escape_string($conn, $email);
                    $studentId = mysqli_real_escape_string($conn, $studentId);
                    $college = mysqli_real_escape_string($conn, $college);
                    $club = mysqli_real_escape_string($conn, $club);
                    $eventType = mysqli_real_escape_string($conn, $eventType);
                    $interests = mysqli_real_escape_string($conn, $interests);
                    $notes = mysqli_real_escape_string($conn, $notes);

                    // specify the SQL query
                    $sql = "INSERT INTO event_registrations
                            (student_name, student_email,
                            student_id, college, club_name,
                            event_type, interests, notes)

                            VALUES ('$name', '$email',
                            '$studentId', '$college', '$club',
                            '$eventType', '$interests', '$notes')";

                    // excute the insert query
                    if (mysqli_query($conn, $sql)){
                        echo "<p class='text-success'>Registration submitted successfullt!</p>";

                        //get the id of the record
                        $id = mysqli_insert_id($conn);

                        // retrive the submitted record
                        $sql = "SELECT * FROM event_registrations WHERE id = $id";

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
                                echo "<th>University Email</th>";
                                echo "<td>" . htmlspecialchars($row["student_email"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Student ID</th>";
                                echo "<td>" . htmlspecialchars($row["student_id"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>College</th>";
                                echo "<td>" . htmlspecialchars($row["college"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Club Name</th>";
                                echo "<td>" . htmlspecialchars($row["club_name"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Event Type</th>";
                                echo "<td>" . htmlspecialchars($row["event_type"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Areas of Interest</th>";
                                echo "<td>" . htmlspecialchars($row["interests"]) . "</td>";
                                echo "</tr>";

                                echo "<tr>";
                                echo "<th>Additional Information</th>";
                                echo "<td>" . htmlspecialchars($row["notes"]) . "</td>";
                                echo "</tr>";
                            }

                            echo "</table>";
                        }
                    }

                    else{
                        echo "<p class='text-danger'>Failed to submit the registration.</p>";
                    }
                }
            }

            else{
                echo "<p class='text-danger'>Please complete the registration form.</p>";
            }

            // close the database connection
            mysqli_close($conn);

            ?>

            <a href="event-registeration.html" class="btn btn-primary mt-3">
                Back to Registration
            </a>

        </div>

    </section>

</body>
</html>