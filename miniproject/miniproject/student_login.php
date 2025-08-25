<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_registration";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize a message variable
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['studentEmail'];
    $password = $_POST['studentPassword'];

    // Prepare and execute SQL query
    $sql = "SELECT * FROM students WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("MySQL prepare error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Start session and set session variables
            session_start();
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['student_name'] = $user['name'];
            $_SESSION['student_email'] = $user['email'];

            // Redirect to student dashboard
            header("Location: apply.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "No account found with that email.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <style>
        /* General body styling */
body {
    font-family: 'Montserrat', sans-serif; /* Use Montserrat font */
    background: linear-gradient(135deg, #d4fcff, #a9dff7); /* Background gradient */
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center; /* Center align content */
    align-items: center; /* Center align content vertically */
    height: 100vh; /* Full viewport height */
}

/* Container styling */
.container {
    background: #ffffff; /* White background for the container */
    border-radius: 15px; /* Rounded corners */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
    padding: 30px; /* Padding inside the container */
    max-width: 400px; /* Max width of the container */
    width: 90%; /* Responsive width */
    text-align: center; /* Center align text inside container */
}

/* Heading styling */
h1 {
    color: #333; /* Dark gray color for the heading */
    font-size: 2.5em; /* Font size for heading */
    margin-bottom: 20px; /* Space below heading */
}

/* Input field styling */
input[type="email"], input[type="password"] {
    width: 100%; /* Full width of the container */
    padding: 10px; /* Padding inside input fields */
    margin-bottom: 15px; /* Space below input fields */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 5px; /* Rounded corners for input fields */
    font-size: 16px; /* Font size for input fields */
}

/* Input focus effect */
input[type="email"]:focus, input[type="password"]:focus {
    border-color: #007bff; /* Change border color on focus */
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); /* Shadow effect on focus */
}

/* Button styling */
input[type="submit"] {
    background-color: #007bff; /* Blue background for button */
    color: white; /* White text color for button */
    border: none; /* Remove border for button */
    border-radius: 5px; /* Rounded corners for button */
    cursor: pointer; /* Pointer cursor on hover */
    padding: 10px; /* Padding inside button */
    font-size: 16px; /* Font size for button text */
}

/* Button hover effect */
input[type="submit"]:hover {
    background-color: #0056b3; /* Darker blue on hover */
}

/* Link styling */
p a {
    color: #007bff; /* Blue color for links */
    text-decoration: none; /* Remove underline from links */
}

p a:hover {
    text-decoration: underline; /* Underline on hover for links */
}

/* Message styling (for feedback)*/
.message {
    color: green; /* Green color for messages (success) */
}

    </style>
</head>
<body>
    <div class="container">
        <h1>Student Login</h1>
        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="email" name="studentEmail" placeholder="Email" required>
            <input type="password" name="studentPassword" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
        <p>Don't have an account? <a href="student_registration.php">Register here</a></p>
    </div>
</body>
</html>