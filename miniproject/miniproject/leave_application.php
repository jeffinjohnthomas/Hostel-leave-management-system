<?php
// Database connection credentials
$host = "localhost"; // Replace with your database host
$dbname = "student_registration"; // Replace with your database name
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password

try {
    // Create a new PDO instance
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Retrieve and sanitize POST data
        $student_id = htmlspecialchars($_POST['student_id']); // Student ID
        $Student_name = htmlspecialchars($_POST['Student_name']); // Correct name field in PHP
        $leave_reason = htmlspecialchars($_POST['leave_reason']); // Leave Reason
        $start_date = $_POST['start_date']; // Start Date
        $end_date = $_POST['end_date']; // End Date

        // Validate input fields
        if (empty($student_id) || empty($Student_name) || empty($leave_reason) || empty($start_date) || empty($end_date)) {
            echo "<script>alert('All fields are required!');</script>";
            exit;
        }

        // Insert data into the database
        $stmt = $conn->prepare("
            INSERT INTO leave_applications (student_id, Student_name, leave_reason, start_date, end_date)
            VALUES (:student_id, :Student_name, :leave_reason, :start_date, :end_date)
        ");
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':Student_name', $Student_name);
        $stmt->bindParam(':leave_reason', $leave_reason);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);

        if ($stmt->execute()) {
            echo "<script>alert('Leave application submitted successfully!');</script>";
        } else {
            echo "<script>alert('Failed to submit the application.');</script>";
        }
    }
} catch (PDOException $e) {
    echo "<script>alert('Database connection failed: " . $e->getMessage() . "');</script>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application Form</title>
    <link rel="stylesheet" href="style.css">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap');

    body {
    font-family: 'Montserrat', sans-serif;
    background: linear-gradient(135deg, #d4fcff, #a9dff7, #b8e8ff);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: flex-start; /* Align items to the top to allow scrolling */
    min-height: 100vh; /* Ensures full height of the viewport */
    height: auto; /* Allows content to grow beyond the viewport */
    overflow-x: hidden; /* Prevent horizontal scrolling */
}

.container {
    position: relative;
    max-width: 400px;
    width: 90%;
    padding: 30px;
    margin-top: 20px; /* Adds spacing from the top of the page */
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    text-align: center;
    z-index: 2;
}

.container::before,
.container::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    background: rgba(0, 176, 255, 0.2);
    border-radius: 50%;
    z-index: -1;
    animation: pulse 6s infinite ease-in-out;
}

.container::before {
    top: -60px;
    left: -60px;
}

.container::after {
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
    font-size: 2em;
    margin-bottom: 20px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

input[type="text"],
input[type="date"],
textarea {
    width: 100%;
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    transition: all 0.3s ease;
    font-size: 1rem;
}

input[type="text"]:focus,
input[type="date"]:focus,
textarea:focus {
    border-color: #007bff;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
}

textarea {
    resize: none;
    height: 25px;
}

button {
    padding: 12px 20px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 2px;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.3s ease, transform 0.3s ease;
}

button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

button:focus {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

.floating-elements {
    position: absolute;
    width: 150px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
    z-index: -1;
}

.floating-elements:nth-child(1) {
    top: -30px;
    left: -30px;
}

.floating-elements:nth-child(2) {
    top: -30px;
    right: -30px;
    animation-delay: 2s;
}

.floating-elements:nth-child(3) {
    bottom: -30px;
    left: -30px;
    animation-delay: 4s;
}

.floating-elements:nth-child(4) {
    bottom: -30px;
    right: -30px;
    animation-delay: 6s;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(20px); }
}

/* Responsive Adjustments */
@media (max-width: 600px) {
    .container {
        padding: 20px;
    }

    .floating-elements {
        width: 100px;
        height: 100px;
    }
}

</style>

</head>
<body>
    <div class="container">
        <h1>Leave Application Form</h1>
        <form action="" method="POST">
            <label for="student_id">Student ID:</label>
            <input type="text" id="student_id" name="student_id" placeholder="Enter your Student ID" required><br><br>

            <label for="Student_name">Name:</label>
            <input type="text" id="Student_name" name="Student_name" placeholder="Enter your Name" required><br><br>


            <label for="leave_reason">Leave Reason:</label>
            <textarea id="leave_reason" name="leave_reason" placeholder="Enter your leave reason" required></textarea><br><br>

            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" required><br><br>

            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" required><br><br>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
