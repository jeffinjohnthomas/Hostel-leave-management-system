<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_registration";  // Change this to your actual database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize the message variable
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['aoEmail'];
    $password = $_POST['aoPassword'];

    // SQL query to search for AO by email
    $sql = "SELECT * FROM aos WHERE email = ?";

    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);

    // Check if the prepare was successful
    if ($stmt === false) {
        die("MySQL prepare error: " . $conn->error);
    }

    // Bind the email parameter to the SQL statement
    $stmt->bind_param("s", $email); // "s" means the email is a string
    $stmt->execute();

    // Get the result of the query
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows === 1) {
        // Fetch the user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Start a session and save the user's details
            session_start();
            $_SESSION['ao_id'] = $user['id'];
            $_SESSION['ao_name'] = $user['name'];
            $_SESSION['ao_email'] = $user['email'];

            // Redirect to a dashboard or another page after login
            header("Location: approve.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "No account found with that email.";
    }

    // Close the prepared statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AO Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #d4fcff, #a9dff7, #b8e8ff);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }
        .container {
            position: relative;
            max-width: 400px;
            padding: 30px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            z-index: 2;
        }
        .container:before, .container:after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(0, 176, 255, 0.2);
            border-radius: 50%;
            z-index: -1;
            animation: pulse 6s infinite ease-in-out;
        }
        .container:before {
            top: -60px;
            left: -60px;
        }
        .container:after {
            bottom: -60px;
            right: -60px;
            background: rgba(0, 123, 255, 0.2);
        }
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }
        h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input {
            margin-bottom: 15px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        input:focus {
            border-color: #007bff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
        }
        input[type="submit"] {
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #0056b3;
            transform: scale(1.05);
        }
        p.message {
            color: red;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .floating-elements {
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            z-index: -1;
        }
        .floating-elements:nth-child(1) {
            top: -50px;
            left: -50px;
        }
        .floating-elements:nth-child(2) {
            top: -50px;
            right: -50px;
            animation-delay: 2s;
        }
        .floating-elements:nth-child(3) {
            bottom: -50px;
            left: -50px;
            animation-delay: 4s;
        }
        .floating-elements:nth-child(4) {
            bottom: -50px;
            right: -50px;
            animation-delay: 6s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(20px); }
        }
    </style>
</head>
<body>
    <div class="floating-elements"></div>
    <div class="floating-elements"></div>
    <div class="floating-elements"></div>
    <div class="floating-elements"></div>
    <div class="container">
        <h1>AO Login</h1>
        <p>Don't have an account? <a href="ao_registration.php">Register here</a></p>

        <!-- Display the message if any -->
        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <!-- The login form -->
        <form action="ao_login.php" method="POST">
            <input type="email" name="aoEmail" placeholder="AO Email" required>
            <input type="password" name="aoPassword" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>