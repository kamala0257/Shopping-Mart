<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // Use your database password
$dbname = "ecommerce"; // Your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the form data
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Validate and sanitize the data
    $name = $conn->real_escape_string($name);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
    } else {
        // Prepare an SQL query to insert data into the subscribers table
        $sql = "INSERT INTO subscribers (name, email) VALUES (?, ?)";

        // Prepare the statement
        if ($stmt = $conn->prepare($sql)) {
            // Bind parameters and execute the statement
            $stmt->bind_param("ss", $name, $email);
            $stmt->execute();

            // Check if the data was inserted successfully
            if ($stmt->affected_rows > 0) {
                echo "You have successfully subscribed!";
            } else {
                echo "There was an issue with your subscription.";
            }

            // Close the statement
            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    }
}

// Close the connection
$conn->close();
?>
