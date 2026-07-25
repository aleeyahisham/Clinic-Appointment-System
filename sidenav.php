<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Side Navigation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .sidenav {
            height: 100vh;
            width: 250px;
            background-color: #17a2b8;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 60px; 
            z-index: 1000; 
        }

        .sidenav a {
            color: white;
            text-align: center;
            padding: 15px;
            display: block;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 0;
            transition: background-color 0.3s ease;
        }

        .sidenav a:hover {
            background-color: #138496;
        }

        .sidenav i {
            font-size: 20px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="sidenav">
        <a href="index.php">
            <i class="fas fa-tachometer-alt animate_animated animate_heartBeat"></i> Dashboard
        </a>
        <a href="appointment.php">
            <i class="fas fa-calendar-check animate_animated animate_heartBeat"></i> Book Appointment
        </a>
    </div>
</body>
</html>
