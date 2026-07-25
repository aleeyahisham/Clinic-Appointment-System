<?php 
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clinic_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $role = $_POST['role'];
    $id = $_POST['id']; 
    $password = $_POST['password'];

    $errors = "";

    switch ($role) {
        case 'admin':
            $query = $conn->prepare("SELECT * FROM admin WHERE adminID=? AND password=?");
            $query->bind_param("ss", $id, $password);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows == 1) {
                $_SESSION['admin'] = $id; 
                header("location:../admin/success.php");
                exit();
            } else {
                $errors = "Invalid Admin Login Details";
            }
            break;
        
        case 'doctor':
            $query = $conn->prepare("SELECT * FROM doctors WHERE doctorID=? AND password=?");
            $query->bind_param("ss", $id, $password);
            $query->execute();
            $result = $query->get_result();
            $row = $result->fetch_assoc();

            if ($row) {
                if ($row['status'] == "pending") {
                    $errors = "Please wait for admin approval";
                } elseif ($row['status'] == "rejected") {
                    $errors = "Please try again later.";
                } else {
                    $_SESSION['doctor'] = $id; 
                    header("location:../doctor/index.php");
                    exit();
                }
            } else {
                $errors = "Invalid Doctor Login Details";
            }
            break;

        case 'patient':
            $query = $conn->prepare("SELECT * FROM patient WHERE patientID=? AND password=?");
            $query->bind_param("ss", $id, $password);
            $query->execute();
            $result = $query->get_result();
            $row = $result->fetch_assoc();

            if ($row) {
                if ($row['status'] == "pending") {
                    $errors = "Please wait for admin approval";
                } elseif ($row['status'] == "rejected") {
                    $errors = "Please try again later.";
                } else {
                    $_SESSION['patient'] = $id; 
                    $_SESSION['patient_id'] = $row['patientID'];
                    header("location:../patient/index.php");
                    exit();
                }
            } else {
                $errors = "Invalid Patient Login Details";
            }
            break;

        default:
            $errors = "Invalid Role Selected";
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../login/style.css"> <!-- Corrected path -->
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form id="loginform" method="POST">
                <h4>Sign In As</h4>

                <select id="role" name="role" class="form-control" required>
                    <option value="admin">Admin</option>
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                </select>
                <input type="text" name="id" class="form-control" placeholder="Enter Your ID" required> 
                <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
                <button type="submit" class="btn btn-primary">Sign In</button>
                <?php
                if (!empty($errors)) {
                    echo '<div class="alert alert-danger" style="margin-top: 20px;">' . $errors . '</div>';
                }
                ?>
            </form>
        </div>
    </div>

    <div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signupModalLabel">Sign Up</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
