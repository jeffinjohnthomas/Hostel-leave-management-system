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

// Handle batch approval and rejection actions
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['selected_ids'])) {
        $ids = $_POST['selected_ids'];
        $action = $_POST['action'];

        if ($action === 'approve_ao') {
            $sql = "UPDATE leave_applications SET status='Approved by AO' WHERE id IN (" . implode(',', array_map('intval', $ids)) . ")";
        } elseif ($action === 'reject') {
            $sql = "UPDATE leave_applications SET status='Rejected' WHERE id IN (" . implode(',', array_map('intval', $ids)) . ")";
        }

        if (isset($sql)) {
            if ($conn->query($sql)) {
                $message = "Selected leave applications updated successfully.";
            } else {
                $message = "Error: " . $conn->error;
            }
        }
    } else {
        $message = "No applications selected.";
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
    <style>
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
            background-color: hsl(232, 92.70%, 32.40%);
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        form {
            margin-top: 20px;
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

        button {
            padding: 5px 10px;
            margin: 0 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .approve {
            background-color: #28a745;
            color: white;
        }

        .reject {
            background-color: #dc3545;
            color: white;
        }

        button:hover {
            opacity: 0.9;
        }
    </style>
    <script>
        function toggleSelectAll(source) {
            const checkboxes = document.querySelectorAll('.select-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
        }
    </script>
</head>
<body>

<div class="container">
    <h1>Approve Leave Applications</h1>
    
    <?php if (!empty($message)): ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    
    <?php if (!empty($applications)): ?>
        <form method="POST">
            <table>
                <tr>
                    <th><input type="checkbox" onclick="toggleSelectAll(this)"></th>
                    <th>USN</th>
                    <th>Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($applications as $app): ?>
                <tr>
                    <td><input type="checkbox" name="selected_ids[]" value="<?php echo htmlspecialchars($app['id']); ?>" class="select-checkbox"></td>
                    <td><?php echo htmlspecialchars($app['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($app['Student_name']); ?></td>
                    <td><?php echo htmlspecialchars($app['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['end_date']); ?></td>
                    <td><?php echo htmlspecialchars($app['leave_reason']); ?></td>
                    <td><?php echo htmlspecialchars($app['status']); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <button type="submit" name="action" value="approve_warden" class="approve">Approve AO</button>
            <button type="submit" name="action" value="reject" class="reject">Reject</button>
        </form>
    <?php else: ?>
        <p class="no-data">No pending leave applications.</p>
    <?php endif; ?>
</div>

</body>
</html>
