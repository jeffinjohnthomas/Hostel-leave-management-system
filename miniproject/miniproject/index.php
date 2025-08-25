<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
    <style> /* General body styling */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Container styling */
.container {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    padding: 30px;
    text-align: center;
    width: 350px;
}

/* Heading styling */
.container h1 {
    color: #333;
    margin-bottom: 20px;
    font-size: 24px;
}

/* Button group styling */
.button-group {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Button styling */
.button-group a button {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    color: white;
    background-color: #007bff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.button-group a button:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
    <div class="container">
        <h1>Hostel Leave Management</h1>
        <div class="button-group">
            <a href="student_login.php"><button>Student Login</button></a>
            <a href="warden_login.php"><button>Warden Login</button></a>
            <a href="ao_login.php"><button>AO Login</button></a>
            <a href="pending.php"><button>Pending</button></a>
        </div>
    </div>
</body>
</html>
