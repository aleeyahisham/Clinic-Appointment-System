<?php
session_start();
if (!isset($_SESSION['patient'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../db_connect.php");
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .navbar {
            height: 60px;
        }
        .navbar-brand {
            font-size: 1.25rem;
        }
        .navbar-nav .nav-link {
            color: #fff;
            margin-right: 15px;
        }
        .navbar-nav .nav-link:hover {
            color: #ddd;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-info bg-info fixed-top">
        <a class="navbar-brand text-white" href="#">Mesra Clinic Management System</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <?php
                if (isset($_SESSION['patient'])) {
                    $user_id = $_SESSION['patient'];

                    $query = "SELECT * FROM patient WHERE patientID='$user_id'";
                    $result = mysqli_query($connect, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $patient_data = mysqli_fetch_assoc($result);

                        echo '<li class="nav-item d-flex align-items-center">
                                <a href="profile.php" class="nav-link">
                                    ' . htmlspecialchars($user_id) . '
                                </a>
                            </li>';
                    }

                    echo '<li class="nav-item">
                            <a href="logout.php" class="nav-link">Logout</a>
                        </li>';
                }
                ?>
            </ul>
        </div>
    </nav>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
