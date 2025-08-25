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
    // Retrieve form data
    $name = $_POST['aoName'];
    $email = $_POST['aoEmail'];
    $password = password_hash($_POST['aoPassword'], PASSWORD_BCRYPT); // Encrypt password
    $designation = $_POST['designation'];
    $contact = $_POST['officeContact'];

    // Insert data into the database
    $sql = "INSERT INTO aos (name, email, password, designation, contact)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $password, $designation, $contact);

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . $conn->error;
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
    <title>AO Registration</title>
    <style>
        /* General body styling */
body {
    font-family: 'Montserrat', sans-serif; /* Use Montserrat font for a modern look */
    background: linear-gradient(135deg, #d4fcff, #a9dff7); /* Background gradient */
    margin: 0;
    padding: 0;
}

/* Container styling */
.container {
    max-width: 400px; /* Maximum width of the container */
    margin: 50px auto; /* Center the container with top margin */
    padding: 20px; /* Padding inside the container */
    background: #ffffff; /* White background for the container */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Subtle shadow effect */
}

/* Heading styling */
h1 {
    text-align: center; /* Center align heading text */
    margin-bottom: 20px; /* Space below heading */
    color: #333; /* Dark gray color for heading text */
}

/* Form styling */
form {
    display: flex; /* Use flexbox for layout */
    flex-direction: column; /* Stack form elements vertically */
}

/* Input field styling */
input[type="text"], input[type="email"], input[type="password"] {
    margin-bottom: 15px; /* Space below input fields */
    padding: 10px; /* Padding inside input fields */
    font-size: 16px; /* Font size for input fields */
    border: 1px solid #ccc; /* Light gray border for input fields */
    border-radius: 5px; /* Rounded corners for input fields */
}

/* Submit button styling */
input[type="submit"] {
    background-color: #007bff; /* Blue background for submit button */
    color: #fff; /* White text color for button */
    border: none; /* Remove border from button */
    cursor: pointer; /* Pointer cursor on hover */
}

/* Submit button hover effect */
input[type="submit"]:hover {
    background-color: #007bff; /* Darker green on hover */
}

/* Paragraph styling for links and messages */
p {
    text-align: center; /* Center align paragraph text */
}

/* Message styling (for feedback)*/
.message {
    text-align: center; /* Center align message text */
    color: Green; /* Green color for messages (success) */
}

    </style>
</head>
<body>
    <div class="container">
        <h1>AO Registration</h1>
        <?php if (!empty($message)): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="text" name="aoName" placeholder="Full Name" required>
            <input type="email" name="aoEmail" placeholder="Email" required>
            <input type="password" name="aoPassword" placeholder="Password" required>
            <input type="text" name="designation" placeholder="Designation" required>
            <input type="text" name="officeContact" placeholder="Contact Number" required>
            <input type="submit" value="Register">
        </form>
        <p>Already have an account? <a href="ao_login.php">Login here</a></p>
    </div>
</body>
</html>
