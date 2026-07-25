<?php 
include("header.php"); 
include("sidenav.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .dashboard-card {
            border-radius: 10px;
            padding: 20px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            height: 120px;
            width: 200px;
        }
        .dashboard-card i {
            font-size: 3rem;
        }
        .dashboard-card h5 {
            margin: 0;
        }
        .dashboard-card a {
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <?php include("sidenav.php"); ?>
            </div>
            <div class="col-md-10 offset-md-2">
                <h5 class="my-3">Patient Dashboard</h5>
                <div class="row" style="margin-top: 20px;">
                    <div class="bg-info mx-2 dashboard-card">
                        <div class="d-flex align-items-center justify-content-between h-100">
                            <div class="col-md-8">
                                <h5 class="text-white my-4">Profile</h5>
                            </div>
                            <div class="col-md-4 text-center">
                                <a href="profile.php">
                                    <i class="fa fa-user-circle fa-3x my-4"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="bg-warning mx-2 dashboard-card">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="col-md-12 text-center">
                                <h5 class="text-white my-7">Book Appointment</h5>
                                <a href="appointment.php">
                                    <i class="fa fa-calendar-plus fa-3x my-8"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

