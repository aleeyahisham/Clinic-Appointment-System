<?php
include('../db_connect.php');

if (isset($_POST['approve'])) {
    $appID = $_POST['appID'] ?? ''; // Use the correct primary key column name
    $status = 'approved';

    // Check for appointment overlap
    $query_check_overlap = "SELECT * FROM appointment 
                            WHERE doctor = (SELECT doctor FROM appointment WHERE appID = ?) 
                            AND appointment_date = (SELECT appointment_date FROM appointment WHERE appID = ?) 
                            AND time = (SELECT time FROM appointment WHERE appID = ?) 
                            AND appID != ?";
    $stmt_check = mysqli_prepare($connect, $query_check_overlap);
    mysqli_stmt_bind_param($stmt_check, 'ssss', $appID, $appID, $appID, $appID);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (mysqli_num_rows($result_check) > 0) {
        echo "<script>alert('Appointment overlaps with an existing appointment.');</script>";
    } else {
        // Approve the appointment
        $query_update = "UPDATE appointment SET status = ? WHERE appID = ?";
        $stmt_update = mysqli_prepare($connect, $query_update);
        mysqli_stmt_bind_param($stmt_update, 'ss', $status, $appID);
        $result_update = mysqli_stmt_execute($stmt_update);

        if ($result_update) {
            echo "<script>alert('Appointment approved successfully.');</script>";
        } else {
            echo "<script>alert('Failed to approve appointment.');</script>";
        }
    }
}

if (isset($_POST['delete'])) {
    $appID = $_POST['appID'] ?? ''; // Use the correct primary key column name

    // Delete the appointment
    $query_delete = "DELETE FROM appointment WHERE appID = ?";
    $stmt_delete = mysqli_prepare($connect, $query_delete);
    mysqli_stmt_bind_param($stmt_delete, 's', $appID);
    $result_delete = mysqli_stmt_execute($stmt_delete);

    if ($result_delete) {
        echo "<script>alert('Appointment deleted successfully.');</script>";
    } else {
        echo "<script>alert('Failed to delete appointment.');</script>";
    }
}

// Fetch pending appointments
$query = "SELECT * FROM appointment WHERE status = 'pending'";
$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Manage Appointments</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            text-align: left;
            padding: 12px;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Manage Appointments</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Doctor</th>
                    <th>Appointment Date</th>
                    <th>Appointment Time</th>
                    <th>Symptoms</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['time']); ?></td>
                        <td><?php echo htmlspecialchars($row['symptoms']); ?></td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="appID" value="<?php echo htmlspecialchars($row['appID']); ?>">
                                <button type="submit" name="approve" class="btn btn-success">Approve</button>
                            </form>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="appID" value="<?php echo htmlspecialchars($row['appID']); ?>">
                                <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
mysqli_close($connect);
?>
