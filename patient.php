<?php
include("header.php");
include("../db_connect.php");

$doctor_id = $_SESSION['doctor'] ?? null;

if (!$doctor_id) {
    die("Session variable 'doctor' is not set. Please log in.");
}

// Fetch the doctor's full name using the correct column name
$query = "SELECT full_name FROM doctors WHERE doctorID = ?";
$stmt = $connect->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$doctor_name = $doctor['full_name'];

// Fetch patients assigned to the doctor using the correct column name
$query = "
    SELECT patientID, full_name, email, phone, gender, symptoms, appointment_date
    FROM appointment
    WHERE doctor = ?
";
$stmt = $connect->prepare($query);
$stmt->bind_param("s", $doctor_name);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patients Assigned to Doctor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <?php include("sidenav.php"); ?>
            </div>
            <div class="col-md-10">
                <h4 class="my-4">Patients Assigned to You</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Symptoms</th>
                            <th>Appointment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['patientID']); ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                <td><?php echo htmlspecialchars($row['symptoms']); ?></td>
                                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$stmt->close();
$connect->close();
?>
