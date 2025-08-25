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

// Handle the approval actions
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
        $applications[] = $row;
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
    <!-- Style code omitted for brevity -->
</head>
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
            overflow: hidden;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }
        h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        .no-data {
            margin: 20px;
            color: #777;
            font-size: 1.2em;
        }
        .message {
            margin: 20px;
            color: green;
            font-size: 1.2em;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        .back-link:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        button {
            margin-right: 10px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease, transform 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
    </style>
<body>
    <div class="container">
        <h1>Approve Leave Applications</h1>
        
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
                    <th>Actions</th>
                </tr>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><?php echo htmlspecialchars($app['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($app['Student_name']); ?></td>
                    <td><?php echo htmlspecialchars($app['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['end_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['leave_reason']); ?></td>
                    <td><?php echo htmlspecialchars($app['status']); ?></td>
                    <td>
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <button type="submit" name="approve_ao">Approve by AO</button>
                        </form>
                        <p><a href="ao_login.php">Register here</a></p>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p class="no-data">No pending leave applications.</p>
        <?php endif; ?>
    </div>
</body>
</html>
