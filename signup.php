<?php 
include('../db_connect.php'); 

if (isset($_POST['register'])) {
    $patientID = $_POST['patientID'] ?? ''; 
    $full_name = $_POST['full_name'] ?? ''; 
    $gender = $_POST['gender'] ?? ''; 
    $password = $_POST['password'] ?? ''; 
    $phone = $_POST['phone'] ?? ''; 
    $email = $_POST['email'] ?? ''; 
    $emergency_contact = $_POST['emergency_contact'] ?? ''; 
    $age = $_POST['age'] ?? ''; 
    $dob = $_POST['dob'] ?? '';     
    $religion = $_POST['religion'] ?? ''; 
    $maritial_status = $_POST['maritial_status'] ?? ''; 
    $bloodGroup = $_POST['bloodGroup'] ?? ''; 

    $errors = array();
    if (empty($patientID)) {
        $errors['register'] = "Enter Your ID";
    } elseif (empty($full_name)) {
        $errors['register'] = "Enter Your Full Name";
    } elseif (empty($gender)) {
        $errors['register'] = "Select Your Gender";
    } elseif (empty($password)) {
        $errors['register'] = "Enter Your Password";
    } elseif (empty($phone)) {
        $errors['register'] = "Enter Your Phone Number";
    } elseif (empty($email)) {
        $errors['register'] = "Enter Your Email";
    } elseif (empty($emergency_contact)) {
        $errors['register'] = "Enter Your Emergency Contact";
    } elseif (empty($age)) {
        $errors['register'] = "Enter Your Age";
    } elseif (empty($dob)) {
        $errors['register'] = "Select Your Birthdate";
    } elseif (empty($religion)) {
        $errors['register'] = "Select Your Religion";
    } elseif (empty($maritial_status)) {
        $errors['register'] = "Select Your Maritial Status";
    } elseif (empty($bloodGroup)) {
        $errors['register'] = "Select Your Blood Group";
    }

    if (count($errors) == 0) {
        // Check if patientID already exists
        $check_query = "SELECT patientID FROM patient WHERE patientID = ?";
        $stm_check = mysqli_prepare($connect, $check_query);
        mysqli_stmt_bind_param($stm_check, "s", $patientID);
        mysqli_stmt_execute($stm_check);
        mysqli_stmt_store_result($stm_check);

        if (mysqli_stmt_num_rows($stm_check) > 0) {
            $errors['register'] = "Patient ID already exists. Please use a different ID.";
        } else {
            $query = "INSERT INTO patient (patientID, full_name, gender, password, phone, email, emergency_contact, age, dob, religion, maritial_status, bloodGroup, date_reg) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stm = mysqli_prepare($connect, $query);
            mysqli_stmt_bind_param($stm, "ssssssssssss", $patientID, $full_name, $gender, $password, $phone, $email, $emergency_contact, $age, $dob, $religion, $maritial_status, $bloodGroup);

            $result = mysqli_stmt_execute($stm); 

            if ($result) {
                echo "<script>alert('Patient Registered Successfully'); 
                window.location.href = '../index.php';</script>";
            } else {
                echo "<script>alert('Failed to Register: " . mysqli_error($connect) . "');</script>";
            }
        }
        mysqli_stmt_close($stm_check);
    }
}

$show_error = isset($errors['register']) ? "<div class='alert alert-danger'>{$errors['register']}</div>" : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf8mb4">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css"> 
    <title>Patient Registration Form</title>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form id="signupForm" action="" method="POST">
                <h4> Registration Form</h4>
                <?php echo $show_error; ?>
                <div class="form-group">
                    <input type="text" name="patientID" class="form-control" placeholder="Enter Your ID" value="<?php echo isset($patientID) ? htmlspecialchars($patientID) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="full_name" class="form-control" placeholder="Enter Your Full Name" value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <select name="gender" class="form-control" required>
                        <option value="" disabled selected>Select Your Gender</option>
                        <option value="male" <?php echo isset($gender) && $gender === 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo isset($gender) && $gender === 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" class="form-control" placeholder="Enter Your Phone Number" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Enter Your Email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="emergency_contact" class="form-control" placeholder="Enter Your Emergency Contact" value="<?php echo isset($emergency_contact) ? htmlspecialchars($emergency_contact) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="number" name="age" class="form-control" placeholder="Enter Your Age" value="<?php echo isset($age) ? htmlspecialchars($age) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <input type="date" name="dob" class="form-control" placeholder="Select Your Birthdate" value="<?php echo isset($dob) ? htmlspecialchars($dob) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <select name="religion" class="form-control" required>
                        <option value="" disabled selected>Select Your Religion</option>
                        <option value="Islam" <?php echo isset($religion) && $religion === 'Islam' ? 'selected' : ''; ?>>Islam</option>
                        <option value="Christianity" <?php echo isset($religion) && $religion === 'Christianity' ? 'selected' : ''; ?>>Christianity</option>
                        <option value="Hinduism" <?php echo isset($religion) && $religion === 'Hinduism' ? 'selected' : ''; ?>>Hinduism</option>
                        <option value="Buddhism" <?php echo isset($religion) && $religion === 'Buddhism' ? 'selected' : ''; ?>>Buddhism</option>
                        <option value="Other" <?php echo isset($religion) && $religion === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="maritial_status" class="form-control" required>
                        <option value="" disabled selected>Select Your Maritial Status</option>
                        <option value="single" <?php echo isset($maritial_status) && $maritial_status === 'single' ? 'selected' : ''; ?>>Single</option>
                        <option value="married" <?php echo isset($maritial_status) && $maritial_status === 'married' ? 'selected' : ''; ?>>Married</option>
                        <option value="divorced" <?php echo isset($maritial_status) && $maritial_status === 'divorced' ? 'selected' : ''; ?>>Divorced</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="bloodGroup" class="form-control" required>
                        <option value="" disabled selected>Select Your Blood Group</option>
                        <option value="A+" <?php echo isset($bloodGroup) && $bloodGroup === 'A+' ? 'selected' : ''; ?>>A+</option>
                        <option value="A-" <?php echo isset($bloodGroup) && $bloodGroup === 'A-' ? 'selected' : ''; ?>>A-</option>
                        <option value="B+" <?php echo isset($bloodGroup) && $bloodGroup === 'B+' ? 'selected' : ''; ?>>B+</option>
                        <option value="B-" <?php echo isset($bloodGroup) && $bloodGroup === 'B-' ? 'selected' : ''; ?>>B-</option>
                        <option value="O+" <?php echo isset($bloodGroup) && $bloodGroup === 'O+' ? 'selected' : ''; ?>>O+</option>
                        <option value="O-" <?php echo isset($bloodGroup) && $bloodGroup === 'O-' ? 'selected' : ''; ?>>O-</option>
                        <option value="AB+" <?php echo isset($bloodGroup) && $bloodGroup === 'AB+' ? 'selected' : ''; ?>>AB+</option>
                        <option value="AB-" <?php echo isset($bloodGroup) && $bloodGroup === 'AB-' ? 'selected' : ''; ?>>AB-</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" name="register" class="btn btn-primary">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
