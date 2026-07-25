<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Request</title>
    <link href="img/favicon.png" rel="icon">
    <link rel="stylesheet" href="doctor/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }
        .navbar-info {
            background-color: #17a2b8;
        }
        .navbar h5 {
            margin: 0;
        }
        .contact-info {
            position: fixed;
            top: 10px;
            right: 10px;
            color: black;
            text-align: right;
        }
        .contact-info a {
            color: black;
            margin-left: 15px;
            text-decoration: none;
        }
        .contact-info a:hover {
            color: #17a2b8;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .success-animation {
            text-align: center;
        }
        .checkmark {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4bb71b;
            fill: none;
            margin: 0 auto;
        }
        .checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4bb71b;
            fill: none;
            animation: strokeCircle 0.6s ease forwards;
        }
        .checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 46;
            stroke-dashoffset: 48;
            animation: drawCheck 0.6s ease forwards;
        }
        .success-message {
            margin-top: 20px;
            font-size: 18px;
            color: #333;
            animation: fadeIn 0.5s ease forwards 0.6s;
        }
        @keyframes strokeCircle {
            0% {
                stroke-dashoffset: 166;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }
        @keyframes drawCheck {
            0% {
                stroke-dashoffset: 48;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
        footer {
            text-align: center;
            padding: 20px;
            background-color: #f0f0f0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-info">
    <h5 class="text-white ml-3">Mesra Clinic Management System</h5>
</nav>

<div class="contact-info">
    <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
    <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
</div>

<div class="container">
    <div class="success-animation">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark-circle" cx="26" cy="26" r="25"/>
            <path class="checkmark-check" d="M14.1 27.2L21.7 34.8L38.3 18.2"/>
        </svg>
        <p class="success-message">
            Doctor Login Successful.<br>
            <strong>Here you need to add <b>Doctor Dashboard</b> code!</strong>
        </p>
    </div>
</div>

<footer>
    <?php include('footer.php'); ?>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
