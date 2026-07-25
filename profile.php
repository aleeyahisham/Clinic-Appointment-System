<?php 
include("header.php"); 
include("../db_connect.php");

$pt = $_SESSION['patient'];  

$query = "SELECT * FROM patient WHERE patientID = ?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, 's', $pt);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($res, MYSQLI_ASSOC);

// Check if $row is empty or null
if ($row === null) {
    die("Error: No patient found with ID $pt or failed to fetch data.");
}

$updateMessage = '';
if (isset($_POST['update_pass'])) {
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $con_pass = $_POST['con_pass'];
    $error = array();

    $oldQuery = "SELECT password FROM patient WHERE patientID = ?";
    $oldStmt = mysqli_prepare($connect, $oldQuery);
    mysqli_stmt_bind_param($oldStmt, 's', $pt);
    mysqli_stmt_execute($oldStmt);
    $oldRes = mysqli_stmt_get_result($oldStmt);
    $rowOld = mysqli_fetch_array($oldRes, MYSQLI_ASSOC);
    $pass = $rowOld['password'];

    if (empty($old_pass)) {
        $error['p'] = "Enter old password.";
    } elseif (empty($new_pass)) {
        $error['p'] = "Enter new password.";
    } elseif (empty($con_pass)) {
        $error['p'] = "Confirm password.";
    } elseif ($old_pass !== $pass) {
        $error['p'] = "Incorrect old password.";
    } elseif ($new_pass !== $con_pass) {
        $error['p'] = "New passwords do not match.";
    } else {
        $updateQuery = "UPDATE patient SET password = ? WHERE patientID = ?";
        $updateStmt = mysqli_prepare($connect, $updateQuery);
        mysqli_stmt_bind_param($updateStmt, 'ss', $new_pass, $pt);
        mysqli_stmt_execute($updateStmt);

        if (mysqli_affected_rows($connect) > 0) {
            $updateMessage = "Password updated successfully.";
        } else {
            $updateMessage = "Failed to update password.";
        }
    }

    if (isset($error['p'])) {
        $e = $error['p'];
        $updateMessage .= "<br><h5 class='text-center alert alert-danger'>$e</h5>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .profile-container {
            margin-top: 80px;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-table {
            margin: auto;
            width: 80%;
        }
        .form-container {
            margin: auto;
            width: 50%;
            margin-top: 20px;
        }
        .green-btn {
            background-color: green;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .red-btn {
            background-color: red;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .alert {
            width: 50%;
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <div class="container-fluid profile-container">
        <div class="row">
            <div class="col-md-2">
                <?php include("sidenav.php"); ?>
            </div>
            <div class="col-md-10">
                <div class="col-md-12">
                    <h4 class="profile-header"><?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?> Profile</h4>
                    <?php if (!empty($updateMessage)): ?>
                        <h5 class="text-center alert alert-info"><?php echo $updateMessage; ?></h5>
                    <?php endif; ?>
                    <table class="table table-bordered profile-table">
                        <tr>
                            <th class="text-center">Details</th>
                            <th class="text-center">Information</th>
                        </tr>
                        <?php 
                        $fields = [
                            'full_name' => 'Full Name',
                            'gender' => 'Gender',
                            'patientID' => 'ID',
                            'email' => 'Email',
                            'password' => 'Password',
                            'phone' => 'Phone Number',
                            'emergency_contact' => 'Emergency Contact',
                            'age' => 'Age',
                            'dob' => 'Date of Birth',
                            'religion' => 'Religion',
                            'maritial_status' => 'Maritial Status',
                            'bloodGroup' => 'Blood Group',
                            'date_reg' => 'Date Registered'
                        ];

                        foreach ($fields as $key => $label) {
                            $value = isset($row[$key]) ? htmlspecialchars($row[$key]) : 'N/A';
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($label) . '</td>';
                            echo '<td>' . $value . '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                    <div class="form-container">
                        <form method="post">
                            <h5>Change Password</h5>
                            <div class="form-group">
                                <label>Old Password</label>
                                <input type="password" name="old_pass" class="form-control" placeholder="Enter Old Password">
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="new_pass" class="form-control" placeholder="Enter New Password">
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="con_pass" class="form-control" placeholder="Retype New Password">
                            </div>
                            <input type="submit" name="update_pass" value="Update Password" class="green-btn">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
