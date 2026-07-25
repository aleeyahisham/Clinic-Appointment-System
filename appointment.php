<?php
include("../db_connect.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve and sanitize form data
    $phone = mysqli_real_escape_string($connect, $_POST['phone']);
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $department = mysqli_real_escape_string($connect, $_POST['department']);
    $doctor = mysqli_real_escape_string($connect, $_POST['doctor']);
    $symptoms = mysqli_real_escape_string($connect, $_POST['symptoms']);
    $time = mysqli_real_escape_string($connect, $_POST['time']);
    $patientID = $_SESSION['patient_id']; // Ensure patientID is set in session

    // Fetch patient details for insertion
    $patient_query = "SELECT full_name, email, gender FROM patient WHERE patientID = '$patientID'";
    $patient_result = mysqli_query($connect, $patient_query);
    $patient_data = mysqli_fetch_assoc($patient_result);
    $full_name = mysqli_real_escape_string($connect, $patient_data['full_name']);
    $email = mysqli_real_escape_string($connect, $patient_data['email']);
    $gender = mysqli_real_escape_string($connect, $patient_data['gender']);

    // Insert data into the database
    $insert_query = "INSERT INTO appointment (patientID, full_name, email, phone, gender, department, doctor, appointment_date, time, symptoms, date_booked, status) 
                     VALUES ('$patientID', '$full_name', '$email', '$phone', '$gender', '$department', '$doctor', '$date', '$time', '$symptoms', NOW(), 'pending')";
    $insert_result = mysqli_query($connect, $insert_query);

    if ($insert_result) {
        echo '<script>alert("Appointment Successful.");</script>';
    } else {
        echo '<script>alert("Appointment Failed: ' . mysqli_error($connect) . '");</script>';
    }

    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Booking Appointment from Patient Dashboard</title>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <?php include("sidenav.php"); ?>
            </div>
            <div class="col-md-9">
                <div class="jumbotron">
                    <h5>Appointment Form</h5>
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="date">Date</label>
                            <input type="date" name="date" id="date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="department">Select Department</label>
                            <select name="department" id="department" class="form-control" required>
                                <option value="" disabled selected>Select Department</option>
                                <option value="pediatric">Pediatric</option>
                                <option value="gynecologist">Gynecologist</option>
                                <option value="family_medicine">Family Medicine</option>
                                <option value="otolaryngologist">Otolaryngologist</option>
                                <option value="internal_specialist">Internal Specialist</option>
                                <option value="rehab">Rehab</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="doctor">Select Doctor</label>
                            <select name="doctor" id="doctor" class="form-control" required>
                                <option value="" disabled selected>Select Doctor</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="symptoms">Symptoms</label>
                            <input type="text" name="symptoms" id="symptoms" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="time">Time</label>
                            <select name="time" id="time" class="form-control" required>
                                <option value="" disabled selected>Select Time</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Book Appointment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var departmentSelect = document.getElementById('department');
        departmentSelect.addEventListener('change', populateDoctors);
        const dateInput = document.getElementById("date");
        const timeInput = document.getElementById("time");

        // Disable weekends in date picker
        dateInput.addEventListener("input", function() {
            const selectedDate = new Date(this.value);
            const day = selectedDate.getUTCDay();
            if (day === 0 || day === 6) {
                alert("Appointments cannot be booked on weekends. Please select a weekday.");
                this.value = "";
            }
        });

        // Populate time input with 30-minute intervals between 8:00 AM and 5:00 PM
        function populateTimeOptions() {
            for (let i = 8; i < 17; i++) {
                const hour = i.toString().padStart(2, "0");
                const option1 = document.createElement("option");
                option1.value = `${hour}:00`;
                option1.textContent = `${hour}:00`;
                timeInput.appendChild(option1);

                const option2 = document.createElement("option");
                option2.value = `${hour}:30`;
                option2.textContent = `${hour}:30`;
                timeInput.appendChild(option2);
            }
        }

        populateTimeOptions();
    });

    const doctorsByDepartment = {
        pediatric: ["DR. IMMA ISNIZA BINTI ISMAIL"],
        gynecologist: ["DR. KHADIJAH MOHD NOR"],
        family_medicine: ["DR. NURAIDA BINTI BAHARUDDIN"],
        otolaryngologist: ["DR. ATIQAH FARAH BINTI ZAKARIA"],
        internal_specialist: ["DR. RAJA ABDUL WAFY RAJA MUHAMMAD ROOSHDI"],
        rehab: ["DR. IZWAN ZUHRIN BIN ABDUL MALEK"]
    };

    function populateDoctors() {
        const departmentSelect = document.getElementById("department");
        const selectedDepartment = departmentSelect.value;
        const doctorSelect = document.getElementById("doctor");
        
        // Clear existing options
        doctorSelect.innerHTML = '<option value="" disabled selected>Select Doctor</option>';

        if (selectedDepartment in doctorsByDepartment) {
            doctorsByDepartment[selectedDepartment].forEach(function(doctor) {
                const option = document.createElement("option");
                option.value = doctor;
                option.textContent = doctor;
                doctorSelect.appendChild(option);
            });
        }
    }
    </script>
</body>
</html>
