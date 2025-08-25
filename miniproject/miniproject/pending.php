<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_registration";

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle approval actions
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    if (isset($_POST['approve_ao'])) {
        $sql = "UPDATE leave_applications SET status='Approved by AO' WHERE id=?";
    } elseif (isset($_POST['approve_warden'])) {
        $sql = "UPDATE leave_applications SET status='Approved by Warden' WHERE id=?";
    }

    if (isset($sql)) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "Leave application updated successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }

        $stmt->close();
    }
}

// Fetch pending leave applications from the database
$sql = "SELECT * FROM leave_applications WHERE status = 'Pending'";
$result = $conn->query($sql);

$applications = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row; // Store each application in the array
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Page</title>
    <style>
        /* Styling for the table and page */
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color:hsl(232, 92.70%, 32.40%);
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            color: #777;
            font-size: 1.2em;
        }
        
        .message {
            text-align: center;
            color: green;
            font-size: 1.2em;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Pending Leave Applications</h1>
    
    <?php if (!empty($message)): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    
    <?php if (!empty($applications)): ?>
        <table>
            <tr>
                <th>USN</th>
                <th>Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Reason</th>
                <th>Status</th>
            </tr>
            <?php foreach ($applications as $app): ?>
            <tr>
            <td><?php echo htmlspecialchars($app['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($app['Student_name']); ?></td>
                    <td><?php echo htmlspecialchars($app['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['end_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['leave_reason']); ?></td>
                    <td><?php echo htmlspecialchars($app['status']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="no-data">No pending leave applications.</p>
    <?php endif; ?>
</div>

</body>
</html>