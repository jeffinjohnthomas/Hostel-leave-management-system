<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Leave</title>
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
            max-width: 500px;
            padding: 40px;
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
            align-items: center;
        }
        label {
            font-size: 1.2em;
            margin-bottom: 15px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .radio-group input[type="radio"] {
            margin-right: 10px;
        }
        button {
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
        <h1>Do you want to apply for leave?</h1>
        <form id="leaveForm">
            <div class="radio-group">
                <label>
                    <input type="radio" name="applyLeave" value="yes" required>
                    Yes
                </label>
                <label>
                    <input type="radio" name="applyLeave" value="no" required>
                    No
                </label>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        document.getElementById('leaveForm').addEventListener('submit', function(event) {
            event.preventDefault();
            const applyLeave = document.querySelector('input[name="applyLeave"]:checked').value;
            
            if (applyLeave === 'yes') {
                window.location.href = 'leave_application.php';
            } else {
                window.location.href = 'index.php';
            }
        });
    </script>
</body>
</html>